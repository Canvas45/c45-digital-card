<?php
/**
 * Plugin Name:       C45 Digital Card
 * Description:       Digital business cards with a QR code. Scanning the code opens a mobile profile page with a one-tap "Save Contact" button, booking link, social links and an optional "share your info" form.
 * Version:           1.2.1
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Canvas 45 Web Design
 * Author URI:        https://canvas45webdesign.com
 * License:           GPL-2.0-or-later
 * Text Domain:       c45-digital-card
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'C45DC_VERSION', '1.2.1' );
define( 'C45DC_FILE', __FILE__ );
define( 'C45DC_DIR', plugin_dir_path( __FILE__ ) );
define( 'C45DC_URL', plugin_dir_url( __FILE__ ) );
define( 'C45DC_CPT', 'c45_card' );
define( 'C45DC_LEAD_CPT', 'c45_card_lead' );

require_once C45DC_DIR . 'includes/access.php';
require_once C45DC_DIR . 'includes/updates.php';

/* -------------------------------------------------------------------------
 * Field definitions
 * ---------------------------------------------------------------------- */

/**
 * All card fields, grouped into sections for the edit screen.
 *
 * @return array
 */
function c45dc_field_groups() {
	return array(
		'about'   => array(
			'label'  => __( 'About you', 'c45-digital-card' ),
			'fields' => array(
				'first_name' => array( 'label' => 'First name', 'type' => 'text' ),
				'last_name'  => array( 'label' => 'Last name', 'type' => 'text' ),
				'job_title'  => array( 'label' => 'Job title', 'type' => 'text', 'placeholder' => 'Owner & Web Designer' ),
				'company'    => array( 'label' => 'Company', 'type' => 'text' ),
				'location'   => array( 'label' => 'Location', 'type' => 'text', 'placeholder' => 'Traverse City, Michigan' ),
				'bio'        => array( 'label' => 'Short bio', 'type' => 'textarea', 'help' => 'One or two sentences. Shown on the card and saved in the contact notes.' ),
			),
		),
		'contact' => array(
			'label'  => __( 'Contact details', 'c45-digital-card' ),
			'fields' => array(
				'phone'     => array( 'label' => 'Mobile phone', 'type' => 'tel', 'placeholder' => '(231) 555-0123' ),
				'show_text' => array( 'label' => 'Show a "Text" button for this number', 'type' => 'checkbox', 'default' => '1' ),
				'phone_2'   => array( 'label' => 'Office phone (optional)', 'type' => 'tel' ),
				'email'     => array( 'label' => 'Email', 'type' => 'email' ),
				'website'   => array( 'label' => 'Website', 'type' => 'url', 'placeholder' => 'https://' ),
			),
		),
		'look'    => array(
			'label'  => __( 'Photo, logo, color and theme', 'c45-digital-card' ),
			'fields' => array(
				'photo_id' => array( 'label' => 'Headshot', 'type' => 'image', 'help' => 'Square works best, at least 400 × 400 px. Also saved into the contact.' ),
				'logo_id'  => array( 'label' => 'Logo', 'type' => 'image', 'help' => 'Shown at the top of the card. A wide logo on a transparent background works best.' ),
				'accent'   => array( 'label' => 'Brand color', 'type' => 'color', 'default' => '#1f5f6b' ),
				'theme'    => array(
					'label'   => 'Theme',
					'type'    => 'choice',
					'default' => 'light',
					'options' => array(
						'light' => 'Light',
						'dim'   => 'Dim',
						'dark'  => 'Dark',
						'auto'  => 'Auto',
					),
					'help'    => 'Auto follows the visitor\'s phone: light in light mode, dark in dark mode.',
				),
			),
		),
		'booking' => array(
			'label'  => __( 'Booking', 'c45-digital-card' ),
			'fields' => array(
				'booking_url'   => array( 'label' => 'Booking link', 'type' => 'url', 'placeholder' => 'https://', 'help' => 'Calendly, Dubsado scheduler, Google appointment page, etc.' ),
				'booking_label' => array( 'label' => 'Button text', 'type' => 'text', 'placeholder' => 'Book a call', 'default' => 'Book a call' ),
			),
		),
		'social'  => array(
			'label'  => __( 'Social links', 'c45-digital-card' ),
			'fields' => array(
				'linkedin'  => array( 'label' => 'LinkedIn', 'type' => 'url', 'placeholder' => 'https://' ),
				'facebook'  => array( 'label' => 'Facebook', 'type' => 'url', 'placeholder' => 'https://' ),
				'instagram' => array( 'label' => 'Instagram', 'type' => 'url', 'placeholder' => 'https://' ),
				'x'         => array( 'label' => 'X (Twitter)', 'type' => 'url', 'placeholder' => 'https://' ),
				'youtube'   => array( 'label' => 'YouTube', 'type' => 'url', 'placeholder' => 'https://' ),
				'tiktok'    => array( 'label' => 'TikTok', 'type' => 'url', 'placeholder' => 'https://' ),
				'pinterest' => array( 'label' => 'Pinterest', 'type' => 'url', 'placeholder' => 'https://' ),
			),
		),
		'leads'   => array(
			'label'  => __( 'Lead form and tracking', 'c45-digital-card' ),
			'fields' => array(
				'lead_form'  => array( 'label' => 'Show a "Share your info with me" form', 'type' => 'checkbox', 'default' => '1' ),
				'lead_email' => array( 'label' => 'Send new leads to', 'type' => 'email', 'help' => 'Leave blank to use the card email above. Every lead is also saved under Digital Cards → Leads.' ),
				'ga4_id'     => array( 'label' => 'GA4 Measurement ID (optional)', 'type' => 'text', 'placeholder' => 'G-XXXXXXXXXX', 'help' => 'Tracks card views plus save_contact, book_click and lead_submit events.' ),
			),
		),
	);
}

/**
 * Social networks in display order.
 *
 * @return array key => label
 */
function c45dc_social_networks() {
	return array(
		'linkedin'  => 'LinkedIn',
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'x'         => 'X',
		'youtube'   => 'YouTube',
		'tiktok'    => 'TikTok',
		'pinterest' => 'Pinterest',
	);
}

/**
 * Flat list of field key => definition.
 *
 * @return array
 */
function c45dc_fields() {
	$flat = array();
	foreach ( c45dc_field_groups() as $group ) {
		$flat = array_merge( $flat, $group['fields'] );
	}
	return $flat;
}

/**
 * Read a card field, falling back to its default.
 *
 * @param int    $post_id Card ID.
 * @param string $key     Field key.
 * @return string
 */
function c45dc_get( $post_id, $key ) {
	$fields = c45dc_fields();
	$value  = get_post_meta( $post_id, '_c45dc_' . $key, true );
	if ( '' === $value && ! metadata_exists( 'post', $post_id, '_c45dc_' . $key ) && isset( $fields[ $key ]['default'] ) ) {
		return $fields[ $key ]['default'];
	}
	return (string) $value;
}

/**
 * Sanitize a value by field type.
 *
 * @param string $type  Field type.
 * @param mixed  $value Raw value.
 * @return string
 */
function c45dc_sanitize( $type, $value ) {
	$value = is_string( $value ) ? wp_unslash( $value ) : $value;
	switch ( $type ) {
		case 'textarea':
			return sanitize_textarea_field( $value );
		case 'email':
			return sanitize_email( $value );
		case 'url':
			return esc_url_raw( trim( (string) $value ) );
		case 'tel':
			return trim( preg_replace( '/[^0-9+().\-\s]/', '', (string) $value ) );
		case 'image':
			return (string) absint( $value );
		case 'color':
			$color = sanitize_hex_color( $value );
			return $color ? $color : '#1f5f6b';
		case 'checkbox':
			return empty( $value ) ? '0' : '1';
		default:
			return sanitize_text_field( $value );
	}
}

/* -------------------------------------------------------------------------
 * Post types
 * ---------------------------------------------------------------------- */

add_action( 'init', 'c45dc_register_post_types' );
function c45dc_register_post_types() {
	register_post_type(
		C45DC_CPT,
		array(
			'labels'              => array(
				'name'          => __( 'Digital Cards', 'c45-digital-card' ),
				'singular_name' => __( 'Digital Card', 'c45-digital-card' ),
				'add_new_item'  => __( 'Add New Card', 'c45-digital-card' ),
				'edit_item'     => __( 'Edit Card', 'c45-digital-card' ),
				'view_item'     => __( 'View Card', 'c45-digital-card' ),
				'all_items'     => __( 'All Cards', 'c45-digital-card' ),
				'menu_name'     => __( 'Digital Cards', 'c45-digital-card' ),
			),
			'public'              => true,
			'exclude_from_search' => true,
			'show_in_nav_menus'   => false,
			'show_in_rest'        => false,
			'has_archive'         => false,
			'menu_icon'           => 'dashicons-id-alt',
			'menu_position'       => 25,
			'supports'            => array( 'title', 'author' ),
			'capability_type'     => array( 'c45_card', 'c45_cards' ),
			'capabilities'        => array( 'create_posts' => 'create_c45_cards' ),
			'map_meta_cap'        => true,
			'rewrite'             => array(
				'slug'       => 'card',
				'with_front' => false,
			),
		)
	);

	register_post_type(
		C45DC_LEAD_CPT,
		array(
			'labels'          => array(
				'name'          => __( 'Leads', 'c45-digital-card' ),
				'singular_name' => __( 'Lead', 'c45-digital-card' ),
				'edit_item'     => __( 'Lead', 'c45-digital-card' ),
				'all_items'     => __( 'Leads', 'c45-digital-card' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'edit.php?post_type=' . C45DC_CPT,
			'show_in_rest'    => false,
			'supports'        => array( 'title' ),
			// Own capabilities, so only administrators see leads (names, emails, phone numbers).
			'capability_type' => array( 'c45_lead', 'c45_leads' ),
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}

register_activation_hook( __FILE__, 'c45dc_activate' );
function c45dc_activate() {
	c45dc_sync_roles();
	c45dc_register_post_types();
	flush_rewrite_rules();
}

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

add_filter( 'enter_title_here', 'c45dc_title_placeholder', 10, 2 );
function c45dc_title_placeholder( $text, $post ) {
	if ( C45DC_CPT === $post->post_type ) {
		return __( 'Card name, e.g. Sheila McRae (sets the web address)', 'c45-digital-card' );
	}
	return $text;
}

/* -------------------------------------------------------------------------
 * Edit screen
 * ---------------------------------------------------------------------- */

add_action( 'add_meta_boxes', 'c45dc_meta_boxes' );
function c45dc_meta_boxes() {
	add_meta_box( 'c45dc_details', __( 'Card details', 'c45-digital-card' ), 'c45dc_render_details_box', C45DC_CPT, 'normal', 'high' );
	add_meta_box( 'c45dc_qr', __( 'QR code', 'c45-digital-card' ), 'c45dc_render_qr_box', C45DC_CPT, 'side', 'high' );
	add_meta_box( 'c45dc_lead', __( 'Lead details', 'c45-digital-card' ), 'c45dc_render_lead_box', C45DC_LEAD_CPT, 'normal', 'high' );
}

function c45dc_render_details_box( $post ) {
	wp_nonce_field( 'c45dc_save', 'c45dc_nonce' );
	echo '<div class="c45dc-admin">';
	foreach ( c45dc_field_groups() as $group_key => $group ) {
		echo '<fieldset class="c45dc-group c45dc-group-' . esc_attr( $group_key ) . '">';
		echo '<legend>' . esc_html( $group['label'] ) . '</legend>';
		foreach ( $group['fields'] as $key => $field ) {
			c45dc_render_field( $post->ID, $key, $field );
		}
		echo '</fieldset>';
	}
	echo '</div>';
}

function c45dc_render_field( $post_id, $key, $field ) {
	$name        = 'c45dc[' . $key . ']';
	$id          = 'c45dc-' . $key;
	$value       = c45dc_get( $post_id, $key );
	$placeholder = isset( $field['placeholder'] ) ? $field['placeholder'] : '';

	echo '<div class="c45dc-field c45dc-type-' . esc_attr( $field['type'] ) . '">';

	switch ( $field['type'] ) {
		case 'checkbox':
			printf(
				'<label><input type="hidden" name="%1$s" value="0"><input type="checkbox" id="%2$s" name="%1$s" value="1" %3$s> %4$s</label>',
				esc_attr( $name ),
				esc_attr( $id ),
				checked( '1', $value, false ),
				esc_html( $field['label'] )
			);
			break;

		case 'textarea':
			printf( '<label for="%s">%s</label>', esc_attr( $id ), esc_html( $field['label'] ) );
			printf( '<textarea id="%s" name="%s" rows="3" placeholder="%s">%s</textarea>', esc_attr( $id ), esc_attr( $name ), esc_attr( $placeholder ), esc_textarea( $value ) );
			break;

		case 'image':
			$src = $value ? wp_get_attachment_image_url( (int) $value, 'thumbnail' ) : '';
			printf( '<label>%s</label>', esc_html( $field['label'] ) );
			echo '<div class="c45dc-image" data-field="' . esc_attr( $key ) . '">';
			printf( '<input type="hidden" name="%s" value="%s" class="c45dc-image-id">', esc_attr( $name ), esc_attr( $value ) );
			printf( '<div class="c45dc-image-preview">%s</div>', $src ? '<img src="' . esc_url( $src ) . '" alt="">' : '' );
			printf( '<button type="button" class="button c45dc-image-select">%s</button> ', esc_html__( 'Choose image', 'c45-digital-card' ) );
			printf( '<button type="button" class="button-link c45dc-image-remove"%s>%s</button>', $value ? '' : ' hidden', esc_html__( 'Remove', 'c45-digital-card' ) );
			echo '</div>';
			break;

		case 'choice':
			echo '<fieldset class="c45dc-choices">';
			printf( '<legend>%s</legend>', esc_html( $field['label'] ) );
			foreach ( $field['options'] as $opt_value => $opt_label ) {
				printf(
					'<label class="c45dc-choice c45dc-choice-%1$s"><input type="radio" name="%2$s" value="%1$s" %3$s> <span>%4$s</span></label>',
					esc_attr( $opt_value ),
					esc_attr( $name ),
					checked( $opt_value, $value, false ),
					esc_html( $opt_label )
				);
			}
			echo '</fieldset>';
			break;

		case 'color':
			printf( '<label for="%s">%s</label>', esc_attr( $id ), esc_html( $field['label'] ) );
			printf( '<input type="text" id="%s" name="%s" value="%s" class="c45dc-color" data-default-color="%s">', esc_attr( $id ), esc_attr( $name ), esc_attr( $value ), esc_attr( $field['default'] ) );
			break;

		default:
			$type = in_array( $field['type'], array( 'email', 'url', 'tel' ), true ) ? $field['type'] : 'text';
			printf( '<label for="%s">%s</label>', esc_attr( $id ), esc_html( $field['label'] ) );
			printf( '<input type="%s" id="%s" name="%s" value="%s" placeholder="%s" class="widefat">', esc_attr( $type ), esc_attr( $id ), esc_attr( $name ), esc_attr( $value ), esc_attr( $placeholder ) );
	}

	if ( ! empty( $field['help'] ) ) {
		echo '<p class="description">' . esc_html( $field['help'] ) . '</p>';
	}
	echo '</div>';
}

function c45dc_render_qr_box( $post ) {
	if ( 'publish' !== $post->post_status ) {
		echo '<p>' . esc_html__( 'Publish the card to get its QR code.', 'c45-digital-card' ) . '</p>';
		return;
	}
	$url  = get_permalink( $post );
	$slug = sanitize_title( $post->post_title );
	echo '<div class="c45dc-qr" data-url="' . esc_attr( $url ) . '" data-name="' . esc_attr( $slug ? $slug : 'card' ) . '">';
	echo '<div class="c45dc-qr-image" aria-label="' . esc_attr__( 'QR code for this card', 'c45-digital-card' ) . '"></div>';
	echo '<p class="c45dc-qr-url"><a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( $url ) . '</a></p>';
	echo '<p><button type="button" class="button c45dc-qr-png">' . esc_html__( 'Download PNG', 'c45-digital-card' ) . '</button> ';
	echo '<button type="button" class="button c45dc-qr-svg">' . esc_html__( 'Download SVG', 'c45-digital-card' ) . '</button></p>';
	echo '<p class="description">' . esc_html__( 'Use the SVG for print (business cards, signs, name badges). The code points to this page, so it keeps working when you edit your details. The address is locked once the card is published.', 'c45-digital-card' ) . '</p>';
	echo '</div>';
}

add_action( 'save_post_' . C45DC_CPT, 'c45dc_save_card', 10, 2 );
function c45dc_save_card( $post_id, $post ) {
	if ( ! isset( $_POST['c45dc_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['c45dc_nonce'] ) ), 'c45dc_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field below.
	$input = isset( $_POST['c45dc'] ) && is_array( $_POST['c45dc'] ) ? $_POST['c45dc'] : array();

	foreach ( c45dc_fields() as $key => $field ) {
		if ( ! array_key_exists( $key, $input ) ) {
			continue;
		}
		$value = c45dc_sanitize( $field['type'], $input[ $key ] );
		if ( 'choice' === $field['type'] && ! isset( $field['options'][ $value ] ) ) {
			$value = $field['default'];
		}
		if ( 'image' === $field['type'] && ! c45dc_can_use_image( (int) $value, $post_id, $key ) ) {
			continue; // Keep the current image.
		}
		if ( 'ga4_id' === $key && '' !== $value && ! preg_match( '/^G-[A-Z0-9]{4,20}$/i', $value ) ) {
			$value = '';
		}
		update_post_meta( $post_id, '_c45dc_' . $key, $value );
	}
}

/**
 * Whether the current user may put this image on a card. Card managers can use any image;
 * everyone else only images they uploaded (or the image the card already has).
 *
 * @param int    $attachment_id Attachment ID (0 removes the image).
 * @param int    $post_id       Card ID.
 * @param string $key           Field key.
 * @return bool
 */
function c45dc_can_use_image( $attachment_id, $post_id, $key ) {
	if ( 0 === $attachment_id ) {
		return true;
	}
	if ( (string) $attachment_id === get_post_meta( $post_id, '_c45dc_' . $key, true ) ) {
		return true;
	}
	$attachment = get_post( $attachment_id );
	if ( ! $attachment || 'attachment' !== $attachment->post_type || ! wp_attachment_is_image( $attachment ) ) {
		return false;
	}
	return current_user_can( 'edit_others_c45_cards' ) || (int) $attachment->post_author === get_current_user_id();
}

add_action( 'admin_enqueue_scripts', 'c45dc_admin_assets' );
function c45dc_admin_assets( $hook ) {
	$screen = get_current_screen();
	if ( ! $screen || C45DC_CPT !== $screen->post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_style( 'c45dc-admin', C45DC_URL . 'assets/admin.css', array(), C45DC_VERSION );
	wp_enqueue_script( 'c45dc-qrcode', C45DC_URL . 'assets/qrcode.js', array(), '1.4.4', true );
	wp_enqueue_script( 'c45dc-admin', C45DC_URL . 'assets/admin.js', array( 'jquery', 'wp-color-picker', 'c45dc-qrcode' ), C45DC_VERSION, true );
}

/* -------------------------------------------------------------------------
 * Front end: card page and vCard
 * ---------------------------------------------------------------------- */

add_filter( 'template_include', 'c45dc_template' );
function c45dc_template( $template ) {
	if ( is_singular( C45DC_CPT ) ) {
		return C45DC_DIR . 'templates/card.php';
	}
	return $template;
}

/* -------------------------------------------------------------------------
 * Keep card pages out of search engines
 * ---------------------------------------------------------------------- */

// Robots header for the card page and the ?vcard download.
add_action( 'template_redirect', 'c45dc_noindex_header', 1 );
function c45dc_noindex_header() {
	if ( is_singular( C45DC_CPT ) && ! headers_sent() ) {
		header( 'X-Robots-Tag: noindex, nofollow', true );
	}
}

// WordPress core sitemap.
add_filter( 'wp_sitemaps_post_types', 'c45dc_sitemap_post_types' );
function c45dc_sitemap_post_types( $post_types ) {
	unset( $post_types[ C45DC_CPT ] );
	return $post_types;
}

// Yoast SEO sitemap.
add_filter( 'wpseo_sitemap_exclude_post_type', 'c45dc_sitemap_exclude', 10, 2 );
// Rank Math sitemap.
add_filter( 'rank_math/sitemap/exclude_post_type', 'c45dc_sitemap_exclude', 10, 2 );
function c45dc_sitemap_exclude( $exclude, $post_type ) {
	return C45DC_CPT === $post_type ? true : $exclude;
}

add_action( 'template_redirect', 'c45dc_maybe_send_vcard' );
function c45dc_maybe_send_vcard() {
	if ( ! is_singular( C45DC_CPT ) || ! isset( $_GET['vcard'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	$post = get_queried_object();
	if ( ! $post || 'publish' !== $post->post_status ) {
		return;
	}
	$vcard    = c45dc_build_vcard( $post->ID );
	$filename = sanitize_file_name( c45dc_display_name( $post->ID ) );
	$filename = $filename ? $filename : 'contact';

	nocache_headers();
	header( 'Content-Type: text/vcard; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="' . $filename . '.vcf"' );
	header( 'Content-Length: ' . strlen( $vcard ) );
	echo $vcard; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- vCard text, escaped in builder.
	exit;
}

/**
 * Full name for a card.
 */
function c45dc_display_name( $post_id ) {
	$name = trim( c45dc_get( $post_id, 'first_name' ) . ' ' . c45dc_get( $post_id, 'last_name' ) );
	return $name ? $name : get_the_title( $post_id );
}

/**
 * Escape a vCard text value.
 */
function c45dc_vcard_escape( $text ) {
	$text = str_replace( array( '\\', ',', ';' ), array( '\\\\', '\\,', '\\;' ), (string) $text );
	return str_replace( array( "\r\n", "\r", "\n" ), '\\n', $text );
}

/**
 * Fold a vCard line to 75 octets as RFC 6350 requires, without splitting UTF-8 characters.
 */
function c45dc_vcard_fold( $line ) {
	$out   = '';
	$chunk = '';
	$limit = 75;
	$chars = preg_split( '//u', $line, -1, PREG_SPLIT_NO_EMPTY );
	foreach ( $chars as $char ) {
		if ( strlen( $chunk ) + strlen( $char ) > $limit ) {
			$out  .= $chunk . "\r\n ";
			$chunk = '';
			$limit = 74; // Continuation lines start with a space.
		}
		$chunk .= $char;
	}
	return $out . $chunk . "\r\n";
}

/**
 * Build the vCard 3.0 text for a card. Version 3.0 is the one iPhone and Android both import cleanly.
 */
function c45dc_build_vcard( $post_id ) {
	$g     = function ( $key ) use ( $post_id ) {
		return c45dc_get( $post_id, $key );
	};
	$e     = 'c45dc_vcard_escape';
	$lines = array( 'BEGIN:VCARD', 'VERSION:3.0' );

	$lines[] = 'N:' . $e( $g( 'last_name' ) ) . ';' . $e( $g( 'first_name' ) ) . ';;;';
	$lines[] = 'FN:' . $e( c45dc_display_name( $post_id ) );

	if ( $g( 'company' ) ) {
		$lines[] = 'ORG:' . $e( $g( 'company' ) );
	}
	if ( $g( 'job_title' ) ) {
		$lines[] = 'TITLE:' . $e( $g( 'job_title' ) );
	}
	if ( $g( 'phone' ) ) {
		$lines[] = 'TEL;TYPE=CELL,VOICE:' . $e( $g( 'phone' ) );
	}
	if ( $g( 'phone_2' ) ) {
		$lines[] = 'TEL;TYPE=WORK,VOICE:' . $e( $g( 'phone_2' ) );
	}
	if ( $g( 'email' ) ) {
		$lines[] = 'EMAIL;TYPE=INTERNET,WORK:' . $e( $g( 'email' ) );
	}
	if ( $g( 'website' ) ) {
		$lines[] = 'URL;TYPE=WORK:' . $e( $g( 'website' ) );
	}
	if ( $g( 'booking_url' ) ) {
		$lines[] = 'item1.URL:' . $e( $g( 'booking_url' ) );
		$lines[] = 'item1.X-ABLabel:' . $e( $g( 'booking_label' ) ? $g( 'booking_label' ) : 'Booking' );
	}
	if ( $g( 'location' ) ) {
		$lines[] = 'ADR;TYPE=WORK:;;;' . $e( $g( 'location' ) ) . ';;;';
	}
	foreach ( c45dc_social_networks() as $key => $label ) {
		if ( $g( $key ) ) {
			$type    = 'x' === $key ? 'twitter' : $key;
			$lines[] = 'X-SOCIALPROFILE;TYPE=' . $type . ':' . $e( $g( $key ) );
		}
	}

	$note = $g( 'bio' );
	$note = trim( $note . "\n\nDigital card: " . get_permalink( $post_id ) );
	$lines[] = 'NOTE:' . $e( $note );

	$photo = c45dc_vcard_photo( (int) $g( 'photo_id' ) );
	if ( $photo ) {
		$lines[] = 'PHOTO;ENCODING=b;TYPE=' . $photo['type'] . ':' . $photo['data'];
	}

	$lines[] = 'REV:' . gmdate( 'Ymd\THis\Z', (int) get_post_modified_time( 'U', true, $post_id ) );
	$lines[] = 'END:VCARD';

	return implode( '', array_map( 'c45dc_vcard_fold', $lines ) );
}

/**
 * Base64 headshot for the vCard, kept small so the contact imports quickly.
 *
 * @return array|null type + data
 */
function c45dc_vcard_photo( $attachment_id ) {
	if ( ! $attachment_id ) {
		return null;
	}
	$path = get_attached_file( $attachment_id );
	if ( ! $path || ! file_exists( $path ) ) {
		return null;
	}

	$editor = wp_get_image_editor( $path );
	if ( ! is_wp_error( $editor ) ) {
		$editor->resize( 400, 400, true );
		$editor->set_quality( 80 );
		$tmp   = trailingslashit( get_temp_dir() ) . 'c45dc-' . wp_generate_password( 12, false ) . '.jpg';
		$saved = $editor->save( $tmp, 'image/jpeg' );
		if ( ! is_wp_error( $saved ) && file_exists( $saved['path'] ) ) {
			$data = file_get_contents( $saved['path'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			wp_delete_file( $saved['path'] );
			return array(
				'type' => 'JPEG',
				'data' => base64_encode( $data ), // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
			);
		}
	}

	// Fallback: original file if it is a reasonable size.
	$mime = get_post_mime_type( $attachment_id );
	if ( in_array( $mime, array( 'image/jpeg', 'image/png' ), true ) && filesize( $path ) < 300 * 1024 ) {
		return array(
			'type' => 'image/png' === $mime ? 'PNG' : 'JPEG',
			'data' => base64_encode( file_get_contents( $path ) ), // phpcs:ignore
		);
	}
	return null;
}

/**
 * Pick black or white text for a background color.
 */
function c45dc_contrast_text( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) ) {
		return '#ffffff';
	}
	$lin = function ( $c ) {
		$c = $c / 255;
		return $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 );
	};
	$l = 0.2126 * $lin( hexdec( substr( $hex, 0, 2 ) ) ) + 0.7152 * $lin( hexdec( substr( $hex, 2, 2 ) ) ) + 0.0722 * $lin( hexdec( substr( $hex, 4, 2 ) ) );
	// Contrast against white vs. against near-black (#111).
	return ( 1.05 / ( $l + 0.05 ) ) >= ( ( $l + 0.05 ) / 0.0556 ) ? '#ffffff' : '#111111';
}

/* -------------------------------------------------------------------------
 * Lead form
 * ---------------------------------------------------------------------- */

add_action( 'admin_post_nopriv_c45dc_lead', 'c45dc_handle_lead' );
add_action( 'admin_post_c45dc_lead', 'c45dc_handle_lead' );
function c45dc_handle_lead() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- public form on a cacheable page; protected by honeypot, timing and rate limit instead.
	$card_id = isset( $_POST['card_id'] ) ? absint( $_POST['card_id'] ) : 0;
	$card    = $card_id ? get_post( $card_id ) : null;

	if ( ! $card || C45DC_CPT !== $card->post_type || 'publish' !== $card->post_status || '1' !== c45dc_get( $card_id, 'lead_form' ) ) {
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}
	$back = get_permalink( $card_id );

	// Spam checks: hidden field must be empty and the form must not be submitted instantly.
	$honeypot = isset( $_POST['company_site'] ) ? trim( (string) wp_unslash( $_POST['company_site'] ) ) : '';
	$rendered = isset( $_POST['ts'] ) ? absint( $_POST['ts'] ) : 0;
	if ( '' !== $honeypot || ( $rendered && time() - $rendered < 3 ) ) {
		wp_safe_redirect( add_query_arg( 'shared', '1', $back ) . '#share' );
		exit;
	}

	$ip      = c45dc_client_ip();
	$rl_key  = 'c45dc_rl_' . md5( $ip );
	$count   = (int) get_transient( $rl_key );
	if ( $count >= 5 ) {
		wp_safe_redirect( add_query_arg( 'shared', 'limit', $back ) . '#share' );
		exit;
	}
	set_transient( $rl_key, $count + 1, HOUR_IN_SECONDS );

	$name    = isset( $_POST['lead_name'] ) ? sanitize_text_field( wp_unslash( $_POST['lead_name'] ) ) : '';
	$email   = isset( $_POST['lead_email'] ) ? sanitize_email( wp_unslash( $_POST['lead_email'] ) ) : '';
	$phone   = isset( $_POST['lead_phone'] ) ? c45dc_sanitize( 'tel', $_POST['lead_phone'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$company = isset( $_POST['lead_company'] ) ? sanitize_text_field( wp_unslash( $_POST['lead_company'] ) ) : '';
	$message = isset( $_POST['lead_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['lead_message'] ) ) : '';
	// phpcs:enable

	if ( '' === $name || ( '' === $email && '' === $phone ) ) {
		wp_safe_redirect( add_query_arg( 'shared', 'missing', $back ) . '#share' );
		exit;
	}

	$lead_id = wp_insert_post(
		array(
			'post_type'   => C45DC_LEAD_CPT,
			'post_status' => 'publish',
			'post_title'  => $name,
		)
	);
	if ( $lead_id && ! is_wp_error( $lead_id ) ) {
		update_post_meta( $lead_id, '_lead_email', $email );
		update_post_meta( $lead_id, '_lead_phone', $phone );
		update_post_meta( $lead_id, '_lead_company', $company );
		update_post_meta( $lead_id, '_lead_message', $message );
		update_post_meta( $lead_id, '_lead_card_id', $card_id );
	}

	$to = c45dc_get( $card_id, 'lead_email' );
	$to = $to ? $to : c45dc_get( $card_id, 'email' );
	$to = $to ? $to : get_option( 'admin_email' );

	$body  = "Someone shared their info from your digital card.\n\n";
	$body .= "Name: {$name}\n";
	$body .= $company ? "Company: {$company}\n" : '';
	$body .= $email ? "Email: {$email}\n" : '';
	$body .= $phone ? "Phone: {$phone}\n" : '';
	$body .= $message ? "\nMessage:\n{$message}\n" : '';
	$body .= "\nCard: " . get_the_title( $card_id ) . "\n";
	$body .= 'All leads: ' . admin_url( 'edit.php?post_type=' . C45DC_LEAD_CPT ) . "\n";

	$headers = array();
	if ( $email && is_email( $email ) ) {
		$headers[] = 'Reply-To: ' . str_replace( array( "\r", "\n", '<', '>' ), '', $name ) . ' <' . $email . '>';
	}
	/* translators: %s: lead name */
	wp_mail( $to, sprintf( __( 'New contact from your digital card: %s', 'c45-digital-card' ), $name ), $body, $headers );

	wp_safe_redirect( add_query_arg( 'shared', '1', $back ) . '#share' );
	exit;
}

/**
 * The visitor's IP address, for the lead form's rate limit.
 *
 * Behind Cloudflare, REMOTE_ADDR is a Cloudflare server shared by many visitors, so the real
 * address is read from the CF-Connecting-IP header. That header is only trusted when the
 * request really came from Cloudflare; otherwise anyone could fake it to dodge the limit.
 * If the server already restores real IPs (mod_remoteip), REMOTE_ADDR is used as is.
 *
 * @return string
 */
function c45dc_client_ip() {
	$remote = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$cf     = isset( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ) : '';
	if ( $cf && filter_var( $cf, FILTER_VALIDATE_IP ) && c45dc_ip_in_ranges( $remote, c45dc_trusted_proxies() ) ) {
		return $cf;
	}
	return $remote;
}

/**
 * Proxy ranges whose CF-Connecting-IP header is trusted. Cloudflare's published list
 * (cloudflare.com/ips). Sites behind another proxy can change it with the
 * c45dc_trusted_proxies filter.
 *
 * @return string[]
 */
function c45dc_trusted_proxies() {
	$ranges = array(
		'173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22', '141.101.64.0/18',
		'108.162.192.0/18', '190.93.240.0/20', '188.114.96.0/20', '197.234.240.0/22', '198.41.128.0/17',
		'162.158.0.0/15', '104.16.0.0/13', '104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22',
		'2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32', '2405:8100::/32',
		'2a06:98c0::/29', '2c0f:f248::/32',
	);
	return (array) apply_filters( 'c45dc_trusted_proxies', $ranges );
}

/**
 * Whether an IPv4 or IPv6 address is inside any of the given CIDR ranges.
 *
 * @param string   $ip     Address.
 * @param string[] $ranges CIDR ranges.
 * @return bool
 */
function c45dc_ip_in_ranges( $ip, $ranges ) {
	$addr = @inet_pton( $ip ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	if ( false === $addr ) {
		return false;
	}
	foreach ( $ranges as $range ) {
		$parts = explode( '/', (string) $range, 2 );
		$net   = @inet_pton( $parts[0] ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		if ( false === $net || strlen( $net ) !== strlen( $addr ) ) {
			continue;
		}
		$bits  = isset( $parts[1] ) ? (int) $parts[1] : strlen( $net ) * 8;
		$bytes = intdiv( $bits, 8 );
		if ( substr( $addr, 0, $bytes ) !== substr( $net, 0, $bytes ) ) {
			continue;
		}
		$rest = $bits % 8;
		if ( 0 === $rest ) {
			return true;
		}
		$mask = chr( ( 0xff << ( 8 - $rest ) ) & 0xff );
		if ( ( $addr[ $bytes ] & $mask ) === ( $net[ $bytes ] & $mask ) ) {
			return true;
		}
	}
	return false;
}

function c45dc_render_lead_box( $post ) {
	$card_id = (int) get_post_meta( $post->ID, '_lead_card_id', true );
	$rows    = array(
		'Email'    => get_post_meta( $post->ID, '_lead_email', true ),
		'Phone'    => get_post_meta( $post->ID, '_lead_phone', true ),
		'Company'  => get_post_meta( $post->ID, '_lead_company', true ),
		'Message'  => get_post_meta( $post->ID, '_lead_message', true ),
		'From card' => $card_id ? get_the_title( $card_id ) : '',
		'Received' => get_the_date( 'M j, Y g:i a', $post ),
	);
	echo '<table class="form-table"><tbody>';
	foreach ( $rows as $label => $value ) {
		echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>';
		if ( 'Email' === $label && $value ) {
			echo '<a href="mailto:' . esc_attr( $value ) . '">' . esc_html( $value ) . '</a>';
		} elseif ( 'Phone' === $label && $value ) {
			echo '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $value ) ) . '">' . esc_html( $value ) . '</a>';
		} else {
			echo nl2br( esc_html( $value ) );
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

add_filter( 'manage_' . C45DC_LEAD_CPT . '_posts_columns', 'c45dc_lead_columns' );
function c45dc_lead_columns( $cols ) {
	return array(
		'cb'       => isset( $cols['cb'] ) ? $cols['cb'] : '',
		'title'    => __( 'Name', 'c45-digital-card' ),
		'c45_email' => __( 'Email', 'c45-digital-card' ),
		'c45_phone' => __( 'Phone', 'c45-digital-card' ),
		'c45_card'  => __( 'Card', 'c45-digital-card' ),
		'date'     => __( 'Date', 'c45-digital-card' ),
	);
}

add_action( 'manage_' . C45DC_LEAD_CPT . '_posts_custom_column', 'c45dc_lead_column_value', 10, 2 );
function c45dc_lead_column_value( $col, $post_id ) {
	if ( 'c45_email' === $col ) {
		echo esc_html( get_post_meta( $post_id, '_lead_email', true ) );
	} elseif ( 'c45_phone' === $col ) {
		echo esc_html( get_post_meta( $post_id, '_lead_phone', true ) );
	} elseif ( 'c45_card' === $col ) {
		$card_id = (int) get_post_meta( $post_id, '_lead_card_id', true );
		echo $card_id ? esc_html( get_the_title( $card_id ) ) : '';
	}
}

/* Leads have no editable fields, so hide the publish box clutter. */
add_action( 'admin_head', 'c45dc_lead_admin_css' );
function c45dc_lead_admin_css() {
	$screen = get_current_screen();
	if ( $screen && C45DC_LEAD_CPT === $screen->post_type ) {
		echo '<style>#post-body-content #titlediv #title{pointer-events:none;background:#f6f7f7}#minor-publishing{display:none}</style>';
	}
}

/* Add "QR code" link in the cards list. */
add_filter( 'post_row_actions', 'c45dc_row_actions', 10, 2 );
function c45dc_row_actions( $actions, $post ) {
	if ( C45DC_CPT === $post->post_type && 'publish' === $post->post_status ) {
		$actions['c45dc_vcf'] = '<a href="' . esc_url( add_query_arg( 'vcard', '1', get_permalink( $post ) ) ) . '">' . esc_html__( 'Test contact file', 'c45-digital-card' ) . '</a>';
	}
	return $actions;
}
