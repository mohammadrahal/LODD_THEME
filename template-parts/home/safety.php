<?php
/**
 * Home: safety & privacy (green band with screen-blended fingerprint art).
 *
 * @package Lodd
 *
 * @var array $args See lodd_get_home_safety().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="lodd-safety text-white relative overflow-hidden" aria-labelledby="lodd-safety-heading">
	<div class="lodd-safety__art" aria-hidden="true"></div>
	<div class="container mx-auto relative">
		<div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:items-center" data-lodd-reveal>
			<div>
				<h2 id="lodd-safety-heading" class="lodd-safety__title mb-0"><?php echo esc_html( $args['title'] ); ?></h2>
			</div>
			<div>
				<div class="lodd-safety__copy">
					<?php echo wp_kses_post( $args['body'] ); ?>
				</div>
			</div>
		</div>
	</div>
</section>
<?php
lodd_rule();
