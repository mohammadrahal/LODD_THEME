<?php
/**
 * Theme setup: translations, supports, menus.
 *
 * @package Lodd
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme features.
 */
function lodd_theme_setup() {
	load_theme_textdomain( 'lodd-theme', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'lodd-theme' ),
			'footer'  => __( 'Footer menu', 'lodd-theme' ),
			'legal'   => __( 'Footer legal links', 'lodd-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'lodd_theme_setup' );
