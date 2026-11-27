<?php
/**
 * Home: news CTA (grey strip, centred title + green button).
 *
 * @package Lodd
 *
 * @var array $args See lodd_get_home_news_cta().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="lodd-news-cta" aria-labelledby="lodd-news-cta-heading">
	<div class="container mx-auto lodd-news-cta__inner" data-lodd-reveal>
		<h2 id="lodd-news-cta-heading" class="lodd-news-cta__title mb-0">
			<?php echo esc_html( $args['title'] ); ?>
		</h2>
		<?php lodd_button( array_merge( $args['button'], array( 'style' => 'green' ) ) ); ?>
	</div>
</section>
<?php
lodd_rule();
