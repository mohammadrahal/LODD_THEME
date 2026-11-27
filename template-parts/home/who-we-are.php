<?php
/**
 * Home: who we are (full-bleed drone photo + green card).
 *
 * @package Lodd
 *
 * @var array $args See lodd_get_home_who_we_are().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="lodd-who-we-are relative overflow-hidden w-full" aria-labelledby="lodd-who-heading">
	<img
		class="lodd-who-we-are__img absolute top-0 start-0 w-full h-full"
		src="<?php echo esc_url( $args['image'] ); ?>"
		alt=""
		loading="lazy"
		decoding="async"
	>
	<div class="lodd-container lodd-who-we-are__wrap">
		<div class="lodd-who-we-are__card" data-lodd-reveal>
			<div class="lodd-who-we-are__body">
				<p class="lodd-who-we-are__eyebrow mb-0">
					<span class="lodd-eyebrow-mark__diamond" aria-hidden="true"></span>
					<?php echo esc_html( $args['eyebrow'] ); ?>
				</p>
				<h2 id="lodd-who-heading" class="lodd-who-we-are__title mb-0"><?php echo esc_html( $args['title'] ); ?></h2>
				<p class="lodd-who-we-are__text mb-0">
					<?php echo esc_html( $args['text'] ); ?>
				</p>
			</div>
			<?php lodd_button( $args['button'] ); ?>
		</div>
	</div>
</section>
