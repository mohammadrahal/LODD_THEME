<?php
/**
 * Template tags: asset URLs and thin wrappers around reusable template parts.
 *
 * @package Lodd
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Header logo (white wordmark on a black plate — used on the dark header).
 *
 * @return string
 */
function lodd_get_logo_url() {
	return get_template_directory_uri() . '/assets/lodd-logo.png';
}

/**
 * Footer logo (charcoal + green wordmark for the light footer panel).
 *
 * @return string
 */
function lodd_get_footer_logo_url() {
	return lodd_get_home_image_url( 'footer-logo.svg' );
}

/**
 * Default hero background video (override via ACF on the Home page).
 *
 * @return string
 */
function lodd_get_hero_video_url() {
	return get_template_directory_uri() . '/assets/video/hero-drone-delivery.mp4';
}

/**
 * URL of an image in assets/images/home/, falling back to a generic drone image if missing.
 *
 * @param string $filename Basename.
 * @param string $fallback Fallback basename.
 * @return string
 */
function lodd_get_home_image_url( $filename, $fallback = 'who-we-are-drone.png' ) {
	$basename = ltrim( (string) $filename, '/' );
	$dir      = get_template_directory() . '/assets/images/home/';

	if ( ! file_exists( $dir . $basename ) && $fallback && file_exists( $dir . $fallback ) ) {
		$basename = $fallback;
	}

	return get_template_directory_uri() . '/assets/images/home/' . $basename;
}

/**
 * Print an image from lodd_acf_image() data.
 *
 * Media Library images go through wp_get_attachment_image(), so WordPress adds
 * srcset/sizes (and width/height) and browsers download a size that fits the screen.
 * Theme fallback files are printed as a plain <img>.
 *
 * @param array  $image {id, url}.
 * @param string $sizes Value for the sizes attribute.
 * @param array  $attr  Extra attributes (class, loading, …).
 */
function lodd_image( array $image, $sizes = '100vw', array $attr = array() ) {
	$attr = array_merge(
		array(
			'alt'      => '',
			'loading'  => 'lazy',
			'decoding' => 'async',
			'sizes'    => $sizes,
		),
		$attr
	);

	if ( ! empty( $image['id'] ) ) {
		echo wp_get_attachment_image( (int) $image['id'], 'full', false, $attr );
		return;
	}

	if ( empty( $image['url'] ) ) {
		return;
	}

	unset( $attr['sizes'] );
	$html = '<img src="' . esc_url( $image['url'] ) . '"';
	foreach ( $attr as $name => $value ) {
		$html .= ' ' . esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
	}
	echo $html . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- every part escaped above.
}

/**
 * CTA button.
 *
 * @param array $button {title, url, target?, style?: white|green}.
 */
function lodd_button( array $button ) {
	get_template_part( 'template-parts/components/button', null, $button );
}

/**
 * Section divider with drone mark.
 *
 * @param string $variant light|dark.
 */
function lodd_rule( $variant = 'light' ) {
	get_template_part( 'template-parts/components/rule', null, array( 'variant' => $variant ) );
}

/**
 * Section header row (title + lead).
 *
 * @param array $args {id, title, intro, dark}.
 */
function lodd_section_head( array $args ) {
	get_template_part( 'template-parts/components/section-head', null, $args );
}
