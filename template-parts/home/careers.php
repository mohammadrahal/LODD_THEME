<?php
/**
 * Home: careers (photo with frosted card).
 *
 * @package Lodd
 *
 * @var array $args See lodd_get_home_careers().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="lodd-careers" aria-labelledby="lodd-careers-heading">
	<div class="lodd-container">
		<div class="lodd-careers__stage">
			<img class="lodd-careers__img" src="<?php echo esc_url( $args['image'] ); ?>" alt="" loading="lazy" decoding="async">
			<div class="lodd-careers__card" data-lodd-reveal>
				<h2 id="lodd-careers-heading" class="lodd-careers__title"><?php echo esc_html( $args['title'] ); ?></h2>
				<div class="lodd-careers__text">
					<?php echo wp_kses_post( $args['body'] ); ?>
				</div>
				<?php lodd_button( array_merge( $args['button'], array( 'style' => 'green' ) ) ); ?>
			</div>
		</div>
	</div>
</section>
<?php
lodd_rule();
