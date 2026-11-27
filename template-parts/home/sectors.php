<?php
/**
 * Home: sectors (dark band, card slider with prev/next controls).
 *
 * @package Lodd
 *
 * @var array $args See lodd_get_home_sectors().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="lodd-sectors lodd-band text-white" aria-labelledby="lodd-sectors-heading">
	<div class="container mx-auto">
		<?php
		lodd_section_head(
			array(
				'id'    => 'lodd-sectors-heading',
				'title' => $args['title'],
				'intro' => $args['intro'],
				'dark'  => true,
			)
		);
		?>
		<div
			id="lodd-sectors-track"
			class="lodd-sectors__track"
			data-lodd-sectors-track
			tabindex="0"
			role="region"
			aria-roledescription="<?php esc_attr_e( 'carousel', 'lodd-theme' ); ?>"
			aria-label="<?php echo esc_attr( $args['title'] ); ?>"
		>
			<?php foreach ( $args['cards'] as $lodd_index => $lodd_card ) : ?>
				<article
					class="lodd-sector-card"
					data-lodd-reveal
					style="--lodd-reveal-delay: <?php echo esc_attr( (string) ( $lodd_index * 100 ) ); ?>ms"
					aria-label="<?php echo esc_attr( sprintf( /* translators: 1: slide number, 2: total slides. */ __( '%1$d of %2$d', 'lodd-theme' ), $lodd_index + 1, count( $args['cards'] ) ) ); ?>"
				>
					<div class="lodd-sector-card__media">
						<?php lodd_image( $lodd_card['image'], '(min-width: 768px) 467px, 82vw', array( 'class' => 'lodd-sector-card__img', 'draggable' => 'false' ) ); ?>
					</div>
					<h3 class="lodd-sector-card__title"><?php echo esc_html( $lodd_card['title'] ); ?></h3>
					<p class="lodd-sector-card__text mb-0"><?php echo esc_html( $lodd_card['text'] ); ?></p>
					<a
						class="lodd-sector-card__more"
						href="<?php echo esc_url( $lodd_card['url'] ); ?>"
						aria-label="<?php echo esc_attr( sprintf( /* translators: %s: sector name. */ __( 'More about %s', 'lodd-theme' ), $lodd_card['title'] ) ); ?>"
					>
						<img src="<?php echo esc_url( lodd_get_home_image_url( 'icon-sector-add.svg' ) ); ?>" alt="" width="24" height="24">
					</a>
				</article>
			<?php endforeach; ?>
		</div>
		<div class="lodd-sectors__footer">
			<?php lodd_button( array_merge( $args['button'], array( 'style' => 'green' ) ) ); ?>
			<div class="lodd-sectors__nav" role="group" aria-label="<?php esc_attr_e( 'Sector carousel', 'lodd-theme' ); ?>">
				<button type="button" class="lodd-sectors__nav-btn" data-lodd-sectors-prev aria-controls="lodd-sectors-track" aria-label="<?php esc_attr_e( 'Previous', 'lodd-theme' ); ?>">
					<img src="<?php echo esc_url( lodd_get_home_image_url( 'icon-chevron-prev.svg' ) ); ?>" alt="" width="20" height="20">
				</button>
				<button type="button" class="lodd-sectors__nav-btn" data-lodd-sectors-next aria-controls="lodd-sectors-track" aria-label="<?php esc_attr_e( 'Next', 'lodd-theme' ); ?>">
					<img src="<?php echo esc_url( lodd_get_home_image_url( 'icon-chevron-next.svg' ) ); ?>" alt="" width="20" height="20">
				</button>
			</div>
		</div>
	</div>
</section>
