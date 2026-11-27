<?php
/**
 * Home: our technologies (accordion — active panel expands in green, others collapse into rails).
 *
 * @package Lodd
 *
 * @var array $args See lodd_get_home_technologies().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="lodd-technologies bg-white" aria-labelledby="lodd-tech-heading">
	<div class="container mx-auto">
		<?php
		lodd_section_head(
			array(
				'id'    => 'lodd-tech-heading',
				'title' => $args['title'],
				'intro' => $args['intro'],
			)
		);
		?>
		<div class="lodd-tech" data-lodd-tech data-lodd-reveal>
			<?php foreach ( $args['panels'] as $lodd_index => $lodd_panel ) : ?>
				<?php
				$lodd_is_active  = 0 === $lodd_index;
				$lodd_content_id = 'lodd-tech-' . $lodd_panel['id'];
				?>
				<div class="lodd-tech__panel<?php echo $lodd_is_active ? ' is-active' : ''; ?>" data-lodd-tech-panel>
					<button
						type="button"
						class="lodd-tech__rail"
						data-lodd-tech-toggle
						aria-expanded="<?php echo $lodd_is_active ? 'true' : 'false'; ?>"
						aria-controls="<?php echo esc_attr( $lodd_content_id ); ?>"
					>
						<span class="lodd-tech__toggle" aria-hidden="true">
							<img class="lodd-tech__toggle-open" src="<?php echo esc_url( lodd_get_home_image_url( 'icon-tech-active.svg' ) ); ?>" alt="" width="40" height="40">
							<img class="lodd-tech__toggle-closed" src="<?php echo esc_url( lodd_get_home_image_url( 'icon-tech-add.svg' ) ); ?>" alt="" width="40" height="40">
						</span>
						<span class="lodd-tech__label"><?php echo esc_html( $lodd_panel['label'] ); ?></span>
						<span class="lodd-tech__iconbox" aria-hidden="true">
							<img src="<?php echo esc_url( $lodd_panel['icon'] ); ?>" alt="" width="34" height="34">
						</span>
					</button>
					<div class="lodd-tech__content" id="<?php echo esc_attr( $lodd_content_id ); ?>"<?php echo $lodd_is_active ? '' : ' hidden'; ?>>
						<?php lodd_image( $args['image'], '(min-width: 992px) 588px, 100vw', array( 'class' => 'lodd-tech__img' ) ); ?>
						<div class="lodd-tech__copy">
							<h3 class="lodd-tech__title"><?php echo esc_html( $lodd_panel['label'] ); ?></h3>
							<p class="lodd-tech__text mb-0"><?php echo esc_html( $lodd_panel['text'] ); ?></p>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php lodd_rule(); ?>
</section>
