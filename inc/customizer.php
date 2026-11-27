<?php
/**
 * Customizer: site-wide social links shown in the footer.
 *
 * @package Lodd
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Social networks supported by the footer (key => label + default URL).
 *
 * @return array<string, array{label:string, default:string}>
 */
function lodd_get_social_networks() {
	return array(
		'youtube'  => array(
			'label'   => 'YouTube',
			'default' => 'https://www.youtube.com/',
		),
		'x'        => array(
			'label'   => 'X (Twitter)',
			'default' => 'https://x.com/',
		),
		'linkedin' => array(
			'label'   => 'LinkedIn',
			'default' => 'https://www.linkedin.com/company/lodd-autonomous',
		),
	);
}

/**
 * Register Customizer settings (Appearance → Customize → Social links).
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function lodd_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'lodd_social',
		array(
			'title'    => __( 'Social links', 'lodd-theme' ),
			'priority' => 160,
		)
	);

	foreach ( lodd_get_social_networks() as $key => $network ) {
		$setting = 'lodd_social_' . $key;
		$wp_customize->add_setting(
			$setting,
			array(
				'default'           => $network['default'],
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			$setting,
			array(
				'label'       => $network['label'],
				'description' => __( 'Leave empty to hide this icon.', 'lodd-theme' ),
				'section'     => 'lodd_social',
				'type'        => 'url',
			)
		);
	}
}
add_action( 'customize_register', 'lodd_customize_register' );

/**
 * Social links with a URL set.
 *
 * @return array<string, array{label:string, url:string}>
 */
function lodd_get_social_links() {
	$links = array();
	foreach ( lodd_get_social_networks() as $key => $network ) {
		$url = get_theme_mod( 'lodd_social_' . $key, $network['default'] );
		if ( $url ) {
			$links[ $key ] = array(
				'label' => $network['label'],
				'url'   => $url,
			);
		}
	}
	return $links;
}
