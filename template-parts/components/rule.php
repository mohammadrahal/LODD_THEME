<?php
/**
 * Section divider: dashed line with drone mark, centre and end ticks.
 *
 * @package Lodd
 *
 * @var array $args {
 *     @type string $variant light|dark. Default light.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lodd_is_dark = isset( $args['variant'] ) && 'dark' === $args['variant'];
?>
<div class="lodd-rule<?php echo $lodd_is_dark ? ' lodd-rule--dark' : ''; ?>" aria-hidden="true">
	<div class="container mx-auto">
		<div class="lodd-rule__inner">
			<span class="lodd-rule__tick lodd-rule__tick--mid"></span>
			<span class="lodd-rule__tick lodd-rule__tick--end"></span>
			<img class="lodd-rule__drone" src="<?php echo esc_url( lodd_get_home_image_url( $lodd_is_dark ? 'rule-drone-dark.png' : 'rule-drone.png' ) ); ?>" alt="" width="48" height="48" loading="lazy" decoding="async">
		</div>
	</div>
</div>
