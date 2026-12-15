<?php
/**
 * Updates from GitHub. Each site checks the Canvas45/c45-digital-card repository and shows
 * new versions on its Plugins and Updates screens, like any other plugin update, so WP
 * Umbrella and the normal "Update now" link both work.
 *
 * Sites follow the "stable" branch, so pushing work-in-progress to main never reaches them.
 * Release a new version: raise the version in c45-digital-card.php and readme.txt, merge it into
 * main, then open and merge a pull request from main into stable (both branches are protected).
 *
 * A private repository needs a read-only access token on each site. Add this line to
 * wp-config.php:  define( 'C45DC_GITHUB_TOKEN', 'github_pat_...' );
 *
 * @package C45DigitalCard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'C45DC_UPDATE_REPO' ) ) {
	define( 'C45DC_UPDATE_REPO', 'https://github.com/Canvas45/c45-digital-card/' );
}

$c45dc_puc = C45DC_DIR . 'lib/plugin-update-checker/plugin-update-checker.php';
if ( is_readable( $c45dc_puc ) ) {
	require_once $c45dc_puc;

	$c45dc_updater = \YahnisElsts\PluginUpdateChecker\v6\PucFactory::buildUpdateChecker(
		C45DC_UPDATE_REPO,
		C45DC_FILE,
		'c45-digital-card'
	);
	$c45dc_updater->setBranch( 'stable' );

	if ( defined( 'C45DC_GITHUB_TOKEN' ) && C45DC_GITHUB_TOKEN ) {
		$c45dc_updater->setAuthentication( C45DC_GITHUB_TOKEN );
	}
}
unset( $c45dc_puc );
