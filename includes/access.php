<?php
/**
 * Who can do what with cards:
 * - Card capabilities (so cards have their own permissions, separate from posts).
 * - The "Card Editor" role for clients: edit their own card and upload images, nothing else.
 * - The address lock: once a card is published, only card managers can change its web address.
 *
 * @package C45DigitalCard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Bump this when roles or capabilities change, so existing sites pick up the change. */
define( 'C45DC_CAPS_VERSION', '2' );

/** Capability that allows changing a published card's address, owner and status. */
define( 'C45DC_MANAGE_CAP', 'c45dc_manage_cards' );

/** Role slug for client logins. */
define( 'C45DC_EDITOR_ROLE', 'c45_card_editor' );

/**
 * Every primitive capability for cards.
 *
 * @return string[]
 */
function c45dc_all_card_caps() {
	return array(
		'edit_c45_cards',
		'edit_others_c45_cards',
		'edit_published_c45_cards',
		'edit_private_c45_cards',
		'publish_c45_cards',
		'read_private_c45_cards',
		'delete_c45_cards',
		'delete_others_c45_cards',
		'delete_published_c45_cards',
		'delete_private_c45_cards',
		'create_c45_cards',
	);
}

/**
 * Capabilities for leads. Only administrators get them: leads hold visitors' contact details.
 *
 * @return string[]
 */
function c45dc_all_lead_caps() {
	return array(
		'edit_c45_leads',
		'edit_others_c45_leads',
		'edit_published_c45_leads',
		'edit_private_c45_leads',
		'publish_c45_leads',
		'read_private_c45_leads',
		'delete_c45_leads',
		'delete_others_c45_leads',
		'delete_published_c45_leads',
		'delete_private_c45_leads',
	);
}

/**
 * Add the Card Editor role and give administrators and editors the card capabilities.
 * Runs on activation and whenever C45DC_CAPS_VERSION changes, because uploading a new
 * version of a plugin does not run its activation hook.
 */
function c45dc_sync_roles() {
	foreach ( array( 'administrator', 'editor' ) as $role_name ) {
		$role = get_role( $role_name );
		if ( ! $role ) {
			continue;
		}
		foreach ( c45dc_all_card_caps() as $cap ) {
			$role->add_cap( $cap );
		}
	}
	$admin = get_role( 'administrator' );
	if ( $admin ) {
		$admin->add_cap( C45DC_MANAGE_CAP );
		foreach ( c45dc_all_lead_caps() as $cap ) {
			$admin->add_cap( $cap );
		}
	}

	remove_role( C45DC_EDITOR_ROLE );
	add_role(
		C45DC_EDITOR_ROLE,
		__( 'Card Editor', 'c45-digital-card' ),
		array(
			'read'                     => true,
			'upload_files'             => true,
			'edit_c45_cards'           => true,
			'edit_published_c45_cards' => true,
		)
	);

	update_option( 'c45dc_caps_version', C45DC_CAPS_VERSION );
}

add_action( 'init', 'c45dc_maybe_sync_roles', 1 );
function c45dc_maybe_sync_roles() {
	if ( get_option( 'c45dc_caps_version' ) !== C45DC_CAPS_VERSION ) {
		c45dc_sync_roles();
	}
}

/**
 * True when the current user is a client-style login: can edit cards but not regular posts.
 *
 * @return bool
 */
function c45dc_is_card_only_user() {
	return is_user_logged_in() && current_user_can( 'edit_c45_cards' ) && ! current_user_can( 'edit_posts' );
}

/* -------------------------------------------------------------------------
 * Address lock
 * ---------------------------------------------------------------------- */

/**
 * Once a card is published, keep its address, status, password and owner as they are
 * unless the person saving it is a card manager. Printed QR codes and NFC chips point
 * at the address, so changing it would break every card already handed out.
 */
add_filter( 'wp_insert_post_data', 'c45dc_lock_published_card', 10, 2 );
function c45dc_lock_published_card( $data, $postarr ) {
	// Only logged-in non-managers are locked; code running with no user (WP-CLI, cron) is trusted.
	if ( C45DC_CPT !== $data['post_type'] || empty( $postarr['ID'] ) || ! is_user_logged_in() || current_user_can( C45DC_MANAGE_CAP ) ) {
		return $data;
	}
	$old = get_post( (int) $postarr['ID'] );
	if ( ! $old || C45DC_CPT !== $old->post_type || 'publish' !== $old->post_status ) {
		return $data;
	}

	$data['post_name']     = $old->post_name;
	$data['post_password'] = $old->post_password;
	$data['post_author']   = $old->post_author;
	if ( 'trash' !== $data['post_status'] ) {
		$data['post_status'] = 'publish';
	}
	return $data;
}

/**
 * Replace the editable permalink under the title with a plain, locked address for
 * non-managers, and a warning for managers.
 */
add_filter( 'get_sample_permalink_html', 'c45dc_permalink_html', 10, 5 );
function c45dc_permalink_html( $html, $post_id, $new_title, $new_slug, $post ) {
	if ( ! $post || C45DC_CPT !== $post->post_type || 'publish' !== $post->post_status ) {
		return $html;
	}
	if ( current_user_can( C45DC_MANAGE_CAP ) ) {
		return $html . '<p class="description c45dc-slug-warning">' . esc_html__( 'Changing this address breaks every printed QR code and NFC card that points to it.', 'c45-digital-card' ) . '</p>';
	}
	$url = get_permalink( $post );
	return '<strong>' . esc_html__( 'Card address:', 'c45-digital-card' ) . '</strong> <a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( $url ) . '</a> <span class="description">' . esc_html__( '(locked so your printed QR codes keep working)', 'c45-digital-card' ) . '</span>';
}

/** No Quick Edit for non-managers: it exposes the address and status. */
add_filter( 'post_row_actions', 'c45dc_remove_quick_edit', 20, 2 );
function c45dc_remove_quick_edit( $actions, $post ) {
	if ( C45DC_CPT === $post->post_type && ! current_user_can( C45DC_MANAGE_CAP ) ) {
		unset( $actions['inline hide-if-no-js'] );
	}
	return $actions;
}

/** Hide the status and visibility controls in the Publish box for non-managers. */
add_action( 'admin_head-post.php', 'c45dc_hide_publish_controls' );
function c45dc_hide_publish_controls() {
	$screen = get_current_screen();
	if ( $screen && C45DC_CPT === $screen->post_type && ! current_user_can( C45DC_MANAGE_CAP ) ) {
		echo '<style>#minor-publishing,#delete-action{display:none}</style>';
	}
}

/* -------------------------------------------------------------------------
 * Card owner
 * ---------------------------------------------------------------------- */

/** Show the owner box with a clearer name and a hint, for people who can assign owners. */
add_action( 'add_meta_boxes_' . C45DC_CPT, 'c45dc_owner_box' );
function c45dc_owner_box() {
	remove_meta_box( 'authordiv', C45DC_CPT, 'normal' );
	if ( current_user_can( 'edit_others_c45_cards' ) ) {
		add_meta_box( 'c45dc_owner', __( 'Card owner', 'c45-digital-card' ), 'c45dc_render_owner_box', C45DC_CPT, 'side', 'default' );
	}
}

function c45dc_render_owner_box( $post ) {
	post_author_meta_box( $post );
	echo '<p class="description">' . esc_html__( 'The owner can log in and edit this card. For a client, add a user with the Card Editor role, then pick them here.', 'c45-digital-card' ) . '</p>';
}

/* -------------------------------------------------------------------------
 * Card Editor experience
 * ---------------------------------------------------------------------- */

/**
 * Find the cards a user owns.
 *
 * @param int $user_id User ID.
 * @return int[]
 */
function c45dc_user_card_ids( $user_id ) {
	return get_posts(
		array(
			'post_type'      => C45DC_CPT,
			'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
			'author'         => (int) $user_id,
			'posts_per_page' => 2,
			'fields'         => 'ids',
		)
	);
}

/**
 * Where a card-only user should land: their card if they own exactly one, otherwise the list.
 *
 * @param int $user_id User ID.
 * @return string
 */
function c45dc_card_home_url( $user_id ) {
	$ids = c45dc_user_card_ids( $user_id );
	if ( 1 === count( $ids ) ) {
		return admin_url( 'post.php?post=' . (int) $ids[0] . '&action=edit' );
	}
	return admin_url( 'edit.php?post_type=' . C45DC_CPT );
}

/** Send Card Editors straight to their card after logging in. */
add_filter( 'login_redirect', 'c45dc_login_redirect', 10, 3 );
function c45dc_login_redirect( $redirect_to, $requested, $user ) {
	if ( $user instanceof WP_User && $user->has_cap( 'edit_c45_cards' ) && ! $user->has_cap( 'edit_posts' ) ) {
		return c45dc_card_home_url( $user->ID );
	}
	return $redirect_to;
}

/** The empty dashboard is no use to a Card Editor, so take them to their card instead. */
add_action( 'load-index.php', 'c45dc_dashboard_redirect' );
function c45dc_dashboard_redirect() {
	if ( c45dc_is_card_only_user() ) {
		wp_safe_redirect( c45dc_card_home_url( get_current_user_id() ) );
		exit;
	}
}

/** In the cards list, Card Editors only see their own cards. */
add_action( 'pre_get_posts', 'c45dc_limit_card_list' );
function c45dc_limit_card_list( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() || C45DC_CPT !== $query->get( 'post_type' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_others_c45_cards' ) ) {
		$query->set( 'author', get_current_user_id() );
	}
}

/**
 * A short "How to edit your card" page under Digital Cards.
 *
 * Besides helping clients, this keeps the Digital Cards menu from collapsing to a single
 * item for Card Editors. When it collapses, WordPress treats the cards list as part of the
 * Posts menu, which Card Editors can't use, and refuses to open it.
 */
add_action( 'admin_menu', 'c45dc_help_menu' );
function c45dc_help_menu() {
	add_submenu_page(
		'edit.php?post_type=' . C45DC_CPT,
		__( 'How to edit your card', 'c45-digital-card' ),
		__( 'How to edit', 'c45-digital-card' ),
		'edit_c45_cards',
		'c45dc-help',
		'c45dc_render_help_page'
	);
}

function c45dc_render_help_page() {
	$home = c45dc_card_home_url( get_current_user_id() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'How to edit your card', 'c45-digital-card' ); ?></h1>
		<p><a class="button button-primary" href="<?php echo esc_url( $home ); ?>"><?php esc_html_e( 'Edit my card', 'c45-digital-card' ); ?></a></p>
		<h2><?php esc_html_e( 'Change your details', 'c45-digital-card' ); ?></h2>
		<p><?php esc_html_e( 'Open your card, change any field, then click Update. Your card page changes right away, and your QR code keeps working.', 'c45-digital-card' ); ?></p>
		<h2><?php esc_html_e( 'Change your headshot or logo', 'c45-digital-card' ); ?></h2>
		<p><?php esc_html_e( 'Click Choose image under Headshot or Logo, upload the new picture, then click Update. A square photo works best for your headshot. For the logo, crop it close to its edges and use a transparent background so it shows up as large as possible.', 'c45-digital-card' ); ?></p>
		<h2><?php esc_html_e( 'Change your brand color', 'c45-digital-card' ); ?></h2>
		<p><?php esc_html_e( 'Pick a color under Brand color, then click Update. Button text switches between black and white automatically so it stays easy to read.', 'c45-digital-card' ); ?></p>
		<h2><?php esc_html_e( 'Change your theme', 'c45-digital-card' ); ?></h2>
		<p><?php esc_html_e( 'Under Theme, pick Light, Dim or Dark, then click Update. Auto matches each visitor\'s phone, so people in dark mode see the dark version.', 'c45-digital-card' ); ?></p>
		<h2><?php esc_html_e( 'Download your QR code', 'c45-digital-card' ); ?></h2>
		<p><?php esc_html_e( 'In the QR code box on the right of your card, click Download SVG for printing (business cards, signs, name badges) or Download PNG for email signatures and social media.', 'c45-digital-card' ); ?></p>
		<h2><?php esc_html_e( 'Your card address', 'c45-digital-card' ); ?></h2>
		<p><?php esc_html_e( 'Your card address is locked so the QR codes you have printed keep working. If you need it changed, contact your web designer.', 'c45-digital-card' ); ?></p>
	</div>
	<?php
}

/** In the media library, Card Editors only see images they uploaded themselves. */
add_filter( 'ajax_query_attachments_args', 'c45dc_limit_media' );
function c45dc_limit_media( $args ) {
	if ( c45dc_is_card_only_user() ) {
		$args['author'] = get_current_user_id();
	}
	return $args;
}
