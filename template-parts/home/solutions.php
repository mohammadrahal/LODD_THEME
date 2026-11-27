<?php
/**
 * Home: solutions (dark band, faded drone art, two green cards).
 *
 * @package Lodd
 *
 * @var array $args See lodd_get_home_solutions().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="lodd-solutions lodd-band text-white" aria-labelledby="lodd-solutions-heading">
	<div class="lodd-solutions__art" aria-hidden="true"></div>
	<div class="container mx-auto">
		<?php
		lodd_section_head(
			array(
				'id'    => 'lodd-solutions-heading',
				'title' => $args['title'],
				'intro' => $args['intro'],
				'dark'  => true,
			)
		);
		?>
		<div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lodd-solutions__cards">
			<?php foreach ( $args['cards'] as $lodd_index => $lodd_card ) : ?>
				<div data-lodd-reveal style="--lodd-reveal-delay: <?php echo esc_attr( (string) ( $lodd_index * 120 ) ); ?>ms">
					<article class="lodd-solution-card h-full">
						<div class="lodd-solution-card__iconbox" aria-hidden="true">
							<img src="<?php echo esc_url( $lodd_card['icon'] ); ?>" alt="" width="40" height="40">
						</div>
						<div class="lodd-solution-card__body">
							<h3 class="lodd-solution-card__title"><?php echo esc_html( $lodd_card['title'] ); ?></h3>
							<p class="lodd-solution-card__text"><?php echo esc_html( $lodd_card['text'] ); ?></p>
						</div>
						<?php lodd_button( $lodd_card['button'] ); ?>
					</article>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php lodd_rule( 'dark' ); ?>
</section>
