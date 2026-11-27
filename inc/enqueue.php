<?php
/**
 * Theme scripts and stylesheets.
 *
 * @package Lodd
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Version string for a theme asset: file mtime when available (cache-busts on rebuild).
 *
 * @param string $relative_path Path relative to the theme root.
 * @return string
 */
function lodd_asset_version( $relative_path ) {
	$path = get_template_directory() . '/' . ltrim( $relative_path, '/' );
	return file_exists( $path ) ? (string) filemtime( $path ) : LODD_THEME_VERSION;
}

/**
 * Site-wide assets: fonts, Tailwind utilities, global tokens, nav script.
 */
function lodd_enqueue_assets() {
	$theme_uri = get_template_directory_uri();

	wp_enqueue_style(
		'lodd-fonts',
		'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Readex+Pro:wght@300;400;500&display=swap',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts URL is versioned by its query.
	);

	wp_enqueue_style( 'lodd-tailwind', $theme_uri . '/assets/css/tailwind.css', array( 'lodd-fonts' ), lodd_asset_version( 'assets/css/tailwind.css' ) );
	wp_enqueue_style( 'lodd-global', $theme_uri . '/assets/css/lodd-global.css', array( 'lodd-tailwind' ), lodd_asset_version( 'assets/css/lodd-global.css' ) );
	wp_enqueue_style( 'lodd-style', get_stylesheet_uri(), array( 'lodd-global' ), LODD_THEME_VERSION );

	wp_enqueue_script(
		'lodd-nav',
		$theme_uri . '/assets/js/lodd-nav.js',
		array(),
		lodd_asset_version( 'assets/js/lodd-nav.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'lodd_enqueue_assets' );

/**
 * Home-only assets: section styles, hero video control, interactions, scroll reveal.
 */
function lodd_enqueue_home_assets() {
	if ( ! lodd_is_home_page() ) {
		return;
	}

	$theme_uri = get_template_directory_uri();

	wp_enqueue_style( 'lodd-home', $theme_uri . '/assets/css/lodd-home.css', array( 'lodd-global' ), lodd_asset_version( 'assets/css/lodd-home.css' ) );

	foreach ( array( 'lodd-hero-video', 'lodd-home-sections', 'lodd-reveal' ) as $handle ) {
		wp_enqueue_script(
			$handle,
			$theme_uri . '/assets/js/' . $handle . '.js',
			array(),
			lodd_asset_version( 'assets/js/' . $handle . '.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	wp_localize_script(
		'lodd-hero-video',
		'loddHeroI18n',
		array(
			'play'  => __( 'Play background video', 'lodd-theme' ),
			'pause' => __( 'Pause background video', 'lodd-theme' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'lodd_enqueue_home_assets', 20 );

/**
 * Add a `lodd-js` class to <html> before paint so reveal styles only apply when JS runs.
 */
function lodd_js_detection() {
	echo "<script>document.documentElement.classList.add('lodd-js');</script>\n";
}
add_action( 'wp_head', 'lodd_js_detection', 0 );
