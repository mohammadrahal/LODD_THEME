<?php
/**
 * LODD theme bootstrap.
 *
 * @package Lodd
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LODD_THEME_VERSION', '2.1.1' );

$lodd_includes = array(
	'inc/setup.php',         // Text domain, theme supports, menu locations.
	'inc/template-tags.php', // Asset URLs + reusable component wrappers.
	'inc/polylang.php',      // Language helpers, UI strings, language switcher.
	'inc/nav.php',           // Header/footer menus with fallbacks.
	'inc/customizer.php',    // Footer social links.
	'inc/acf.php',           // ACF helpers + Home Page field group.
	'inc/home.php',          // Home template detection + section data.
	'inc/enqueue.php',       // Styles and scripts.
);

foreach ( $lodd_includes as $lodd_include ) {
	require_once get_template_directory() . '/' . $lodd_include;
}
unset( $lodd_includes, $lodd_include );
