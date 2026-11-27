<?php
/**
 * Section divider: dashed line with drone mark, centre and end ticks.
 *
 * @package Lodd
 *
 * @var array $args {
 *     @type string $variant light|dark. Default light.
 *     @type bool   $nested  Skip outer container (e.g. footer panel). Default false.
 *     @type string $class   Extra class on the root element.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lodd_is_dark   = isset( $args['variant'] ) && 'dark' === $args['variant'];
$lodd_nested    = ! empty( $args['nested'] );
$lodd_extra_cls = ! empty( $args['class'] ) ? ' ' . sanitize_html_class( $args['class'] ) : '';
?>
<div class="lodd-rule<?php echo $lodd_is_dark ? ' lodd-rule--dark' : ''; ?><?php echo esc_attr( $lodd_extra_cls ); ?>" aria-hidden="true">
	<?php if ( ! $lodd_nested ) : ?>
	<div class="container mx-auto">
	<?php endif; ?>
		<div class="lodd-rule__inner">
			<span class="lodd-rule__tick lodd-rule__tick--mid"></span>
			<span class="lodd-rule__tick lodd-rule__tick--end"></span>
			<img class="lodd-rule__drone" src="<?php echo esc_url( lodd_get_home_image_url( $lodd_is_dark ? 'rule-drone-dark.png' : 'rule-drone.png' ) ); ?>" alt="" width="48" height="48" loading="lazy" decoding="async">
		</div>
	<?php if ( ! $lodd_nested ) : ?>
	</div>
	<?php endif; ?>
</div>
