<?php
/**
 * 404: page not found.
 *
 * @package Lodd
 */

get_header();
?>

<main id="main" class="container mx-auto grow flex items-center py-24">
	<div class="max-w-2xl">
		<p class="font-readex text-lodd-green text-lg mb-4">404</p>
		<h1 class="font-readex text-lodd-charcoal text-4xl lg:text-6xl font-medium leading-tight mb-6">
			<?php esc_html_e( 'Page not found', 'lodd-theme' ); ?>
		</h1>
		<p class="font-readex text-lodd-charcoal/75 text-lg mb-10">
			<?php esc_html_e( 'Sorry, the page you are looking for does not exist or has been moved.', 'lodd-theme' ); ?>
		</p>
		<?php
		lodd_button(
			array(
				'title' => __( 'Back to home', 'lodd-theme' ),
				'url'   => lodd_pll_home_url(),
				'style' => 'green',
			)
		);
		?>
	</div>
</main>

<?php
get_footer();
