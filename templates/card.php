<?php
/**
 * Digital card page. A standalone page that skips the theme so it loads fast and looks the same on every site.
 *
 * @package C45DigitalCard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

the_post();
$c45_id = get_the_ID();
$c      = function ( $key ) use ( $c45_id ) {
	return c45dc_get( $c45_id, $key );
};

$c45_name     = c45dc_display_name( $c45_id );
$c45_accent   = $c( 'accent' ) ? $c( 'accent' ) : '#1f5f6b';
$c45_on       = c45dc_contrast_text( $c45_accent );
$c45_theme    = in_array( $c( 'theme' ), array( 'light', 'dim', 'dark', 'auto' ), true ) ? $c( 'theme' ) : 'light';
$c45_photo    = $c( 'photo_id' ) ? wp_get_attachment_image_url( (int) $c( 'photo_id' ), 'medium' ) : '';
$c45_logo     = $c( 'logo_id' ) ? wp_get_attachment_image_url( (int) $c( 'logo_id' ), 'medium' ) : '';
$c45_url      = get_permalink();
$c45_vcf      = add_query_arg( 'vcard', '1', $c45_url );
$c45_tel      = preg_replace( '/[^0-9+]/', '', $c( 'phone' ) );
$c45_subtitle = implode( ' · ', array_filter( array( $c( 'job_title' ), $c( 'company' ) ) ) );
$c45_desc     = $c( 'bio' ) ? $c( 'bio' ) : $c45_subtitle;
$c45_ga       = $c( 'ga4_id' );
$c45_initials = strtoupper( mb_substr( $c( 'first_name' ), 0, 1 ) . mb_substr( $c( 'last_name' ), 0, 1 ) );
$c45_initials = $c45_initials ? $c45_initials : strtoupper( mb_substr( $c45_name, 0, 1 ) );

$c45_socials = array();
foreach ( c45dc_social_networks() as $key => $label ) {
	if ( $c( $key ) ) {
		$c45_socials[ $key ] = array( 'label' => $label, 'url' => $c( $key ) );
	}
}

/* Simple line icons (24×24, stroke = currentColor). */
$c45_icons = array(
	'phone'  => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
	'text'   => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1.2-4.6A8 8 0 1 1 21 12z"/>',
	'email'  => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
	'web'    => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
	'save'   => '<circle cx="10" cy="8" r="4"/><path d="M3 20a7 7 0 0 1 11-5.7M19 14v6M16 17h6"/>',
	'cal'    => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
	'qr'     => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v.01M14 20h.01M17 20h4v-3"/>',
	'share'  => '<path d="M12 3v12M7 8l5-5 5 5M5 14v5a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-5"/>',
	'pin'    => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
	'arrow'  => '<path d="M9 6l6 6-6 6"/>',
	'close'  => '<path d="M6 6l12 12M18 6 6 18"/>',
);
$c45_icon = function ( $name ) use ( $c45_icons ) {
	return '<svg class="c45-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $c45_icons[ $name ] . '</svg>';
};
?><!doctype html>
<html <?php language_attributes(); ?> data-c45-theme="<?php echo esc_attr( $c45_theme ); ?>">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html( $c45_name . ( $c45_subtitle ? ' | ' . $c45_subtitle : '' ) ); ?></title>
<meta name="description" content="<?php echo esc_attr( wp_strip_all_tags( $c45_desc ) ); ?>">
<meta name="theme-color" content="<?php echo esc_attr( $c45_accent ); ?>">
<link rel="canonical" href="<?php echo esc_url( $c45_url ); ?>">
<meta property="og:type" content="profile">
<meta property="og:title" content="<?php echo esc_attr( $c45_name ); ?>">
<meta property="og:description" content="<?php echo esc_attr( wp_strip_all_tags( $c45_desc ) ); ?>">
<meta property="og:url" content="<?php echo esc_url( $c45_url ); ?>">
<?php if ( $c45_photo ) : ?>
<meta property="og:image" content="<?php echo esc_url( $c45_photo ); ?>">
<link rel="apple-touch-icon" href="<?php echo esc_url( $c45_photo ); ?>">
<?php endif; ?>
<link rel="stylesheet" href="<?php echo esc_url( C45DC_URL . 'assets/card.css?ver=' . C45DC_VERSION ); ?>">
<style>:root{--c45-accent:<?php echo esc_html( $c45_accent ); ?>;--c45-on-accent:<?php echo esc_html( $c45_on ); ?>}</style>
<?php if ( $c45_ga ) : ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $c45_ga ); ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config',<?php echo wp_json_encode( $c45_ga ); ?>);</script>
<?php endif; ?>
</head>
<body class="c45-card-page">
<main class="c45-card" data-url="<?php echo esc_attr( $c45_url ); ?>" data-name="<?php echo esc_attr( $c45_name ); ?>">

	<header class="c45-hero">
		<?php if ( $c45_logo ) : ?>
			<img class="c45-logo" src="<?php echo esc_url( $c45_logo ); ?>" alt="<?php echo esc_attr( $c( 'company' ) ? $c( 'company' ) : $c45_name ); ?>">
		<?php endif; ?>
	</header>

	<section class="c45-profile">
		<div class="c45-avatar">
			<?php if ( $c45_photo ) : ?>
				<img src="<?php echo esc_url( $c45_photo ); ?>" alt="<?php echo esc_attr( $c45_name ); ?>" width="132" height="132">
			<?php else : ?>
				<span aria-hidden="true"><?php echo esc_html( $c45_initials ); ?></span>
			<?php endif; ?>
		</div>
		<h1 class="c45-name"><?php echo esc_html( $c45_name ); ?></h1>
		<?php if ( $c( 'job_title' ) ) : ?>
			<p class="c45-title"><?php echo esc_html( $c( 'job_title' ) ); ?></p>
		<?php endif; ?>
		<?php if ( $c( 'company' ) ) : ?>
			<p class="c45-company"><?php echo esc_html( $c( 'company' ) ); ?></p>
		<?php endif; ?>
		<?php if ( $c( 'location' ) ) : ?>
			<p class="c45-location"><?php echo $c45_icon( 'pin' ); // phpcs:ignore ?> <?php echo esc_html( $c( 'location' ) ); ?></p>
		<?php endif; ?>

		<a class="c45-btn c45-btn-primary" href="<?php echo esc_url( $c45_vcf ); ?>" data-event="save_contact">
			<?php echo $c45_icon( 'save' ); // phpcs:ignore ?> <span>Save contact</span>
		</a>

		<?php
		$c45_actions = array();
		if ( $c45_tel ) {
			$c45_actions[] = array( 'href' => 'tel:' . $c45_tel, 'icon' => 'phone', 'label' => 'Call', 'event' => 'call_click' );
			if ( '1' === $c( 'show_text' ) ) {
				$c45_actions[] = array( 'href' => 'sms:' . $c45_tel, 'icon' => 'text', 'label' => 'Text', 'event' => 'text_click' );
			}
		}
		if ( $c( 'email' ) ) {
			$c45_actions[] = array( 'href' => 'mailto:' . $c( 'email' ), 'icon' => 'email', 'label' => 'Email', 'event' => 'email_click' );
		}
		if ( $c( 'website' ) ) {
			$c45_actions[] = array( 'href' => $c( 'website' ), 'icon' => 'web', 'label' => 'Website', 'event' => 'website_click', 'external' => true );
		}
		if ( $c45_actions ) :
			?>
			<nav class="c45-actions" aria-label="Contact options">
				<?php foreach ( $c45_actions as $a ) : ?>
					<a href="<?php echo esc_url( $a['href'], array( 'http', 'https', 'tel', 'sms', 'mailto' ) ); ?>" data-event="<?php echo esc_attr( $a['event'] ); ?>"<?php echo ! empty( $a['external'] ) ? ' target="_blank" rel="noopener"' : ''; ?>>
						<?php echo $c45_icon( $a['icon'] ); // phpcs:ignore ?>
						<span><?php echo esc_html( $a['label'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
	</section>

	<?php if ( $c( 'bio' ) ) : ?>
		<section class="c45-section c45-bio">
			<p><?php echo nl2br( esc_html( $c( 'bio' ) ) ); ?></p>
		</section>
	<?php endif; ?>

	<?php if ( $c( 'booking_url' ) ) : ?>
		<section class="c45-section">
			<a class="c45-btn c45-btn-outline" href="<?php echo esc_url( $c( 'booking_url' ) ); ?>" target="_blank" rel="noopener" data-event="book_click">
				<?php echo $c45_icon( 'cal' ); // phpcs:ignore ?> <span><?php echo esc_html( $c( 'booking_label' ) ? $c( 'booking_label' ) : 'Book a call' ); ?></span>
			</a>
		</section>
	<?php endif; ?>

	<?php if ( $c45_socials ) : ?>
		<section class="c45-section">
			<h2 class="c45-h2">Find me online</h2>
			<ul class="c45-links">
				<?php foreach ( $c45_socials as $key => $s ) : ?>
					<li><a href="<?php echo esc_url( $s['url'] ); ?>" target="_blank" rel="noopener me" data-event="social_click" data-network="<?php echo esc_attr( $key ); ?>">
						<span><?php echo esc_html( $s['label'] ); ?></span><?php echo $c45_icon( 'arrow' ); // phpcs:ignore ?>
					</a></li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>

	<?php if ( '1' === $c( 'lead_form' ) ) : ?>
		<section class="c45-section c45-share" id="share">
			<h2 class="c45-h2">Share your info with me</h2>
			<p class="c45-muted">Send me your details and I'll follow up.</p>
			<div class="c45-notice" role="status" aria-live="polite" hidden></div>
			<form class="c45-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="c45dc_lead">
				<input type="hidden" name="card_id" value="<?php echo esc_attr( $c45_id ); ?>">
				<input type="hidden" name="ts" value="<?php echo esc_attr( time() ); ?>">
				<div class="c45-hp" aria-hidden="true">
					<label>Leave this empty <input type="text" name="company_site" tabindex="-1" autocomplete="off"></label>
				</div>
				<label><span>Name <span class="c45-req" aria-hidden="true">*</span></span>
					<input type="text" name="lead_name" autocomplete="name" required>
				</label>
				<label>Email
					<input type="email" name="lead_email" autocomplete="email" inputmode="email">
				</label>
				<label>Phone
					<input type="tel" name="lead_phone" autocomplete="tel" inputmode="tel">
				</label>
				<label>Company
					<input type="text" name="lead_company" autocomplete="organization">
				</label>
				<label>Message
					<textarea name="lead_message" rows="3"></textarea>
				</label>
				<p class="c45-muted c45-small">Add an email or a phone number so I can reach you.</p>
				<button type="submit" class="c45-btn c45-btn-primary">Send my info</button>
			</form>
		</section>
	<?php endif; ?>

	<section class="c45-section c45-tools">
		<button type="button" class="c45-tool" data-action="qr"><?php echo $c45_icon( 'qr' ); // phpcs:ignore ?> <span>Show QR code</span></button>
		<button type="button" class="c45-tool" data-action="share"><?php echo $c45_icon( 'share' ); // phpcs:ignore ?> <span>Share card</span></button>
	</section>

</main>

<dialog class="c45-qr-dialog" aria-label="QR code for this card">
	<button type="button" class="c45-qr-close" aria-label="Close"><?php echo $c45_icon( 'close' ); // phpcs:ignore ?></button>
	<p class="c45-qr-name"><?php echo esc_html( $c45_name ); ?></p>
	<div class="c45-qr-code"></div>
	<p class="c45-muted c45-small">Scan with a phone camera to open this card.</p>
</dialog>

<script src="<?php echo esc_url( C45DC_URL . 'assets/qrcode.js?ver=1.4.4' ); ?>" defer></script>
<script src="<?php echo esc_url( C45DC_URL . 'assets/card.js?ver=' . C45DC_VERSION ); ?>" defer></script>
</body>
</html>
