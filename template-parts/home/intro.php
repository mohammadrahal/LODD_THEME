<?php
/**
 * Home: intro (headline + lead in the start column, body in the end column).
 *
 * @package Lodd
 *
 * @var array $args See lodd_get_home_intro().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="lodd-home-intro bg-white" aria-labelledby="lodd-home-intro-heading">
	<div class="container mx-auto">
		<div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lodd-home-intro__row">
			<div data-lodd-reveal>
				<h2 id="lodd-home-intro-heading" class="lodd-intro-title mb-0">
					<?php echo esc_html( $args['title'] ); ?>
				</h2>
				<p class="lodd-intro-lead mb-0">
					<?php echo esc_html( $args['lead'] ); ?>
				</p>
			</div>
			<div data-lodd-reveal style="--lodd-reveal-delay: 120ms">
				<div class="lodd-intro-body">
					<?php echo wp_kses_post( $args['body'] ); ?>
				</div>
			</div>
		</div>
	</div>
	<?php lodd_rule(); ?>
</section>
