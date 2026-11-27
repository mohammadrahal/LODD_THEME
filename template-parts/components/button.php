<?php
/**
 * CTA button: white (dark text) or green (white text), 5px radius, arrow icon.
 *
 * @package Lodd
 *
 * @var array $args {
 *     @type string $title  Button label.
 *     @type string $url    Destination URL.
 *     @type string $style  white|green. Default white.
 *     @type string $target Optional link target.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lodd_btn = wp_parse_args(
	$args,
	array(
		'title'  => '',
		'url'    => '',
		'style'  => 'white',
		'target' => '',
	)
);

if ( '' === $lodd_btn['title'] || '' === $lodd_btn['url'] ) {
	return;
}

$lodd_is_white = 'white' === $lodd_btn['style'];
?>
<a
	class="lodd-btn-figma <?php echo $lodd_is_white ? 'lodd-btn-figma--white' : 'lodd-btn-figma--green'; ?>"
	href="<?php echo esc_url( $lodd_btn['url'] ); ?>"
	<?php if ( $lodd_btn['target'] ) : ?>
		target="<?php echo esc_attr( $lodd_btn['target'] ); ?>"
		<?php echo '_blank' === $lodd_btn['target'] ? 'rel="noopener noreferrer"' : ''; ?>
	<?php endif; ?>
>
	<span><?php echo esc_html( $lodd_btn['title'] ); ?></span>
	<img class="lodd-btn-figma__arrow" src="<?php echo esc_url( lodd_get_home_image_url( $lodd_is_white ? 'icon-arrow-forward-dark.svg' : 'icon-arrow-forward.svg' ) ); ?>" alt="" width="20" height="20">
</a>
