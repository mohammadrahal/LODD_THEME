<?php
/*
Template Name: Careers Page
*/
?>

<?php get_header(); ?>

<main id="main" class="container mx-auto py-12 grow">
	<div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
		<div class="lg:col-span-7">
			<h1 class="text-4xl font-bold text-lodd-text mb-4"><?php echo esc_html( get_the_title() ); ?></h1>
			<div class="text-lodd-muted mb-0">
				<?php
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
				?>
			</div>
		</div>
		<div class="lg:col-span-5">
			<div class="border border-lodd-border shadow-sm">
				<div class="p-4">
					<h2 class="text-lg font-bold text-lodd-text mb-3"><?php esc_html_e( 'Join our team', 'lodd-theme' ); ?></h2>
					<p class="text-lodd-muted text-sm mb-4">
						<?php esc_html_e( 'We are always looking for people who want to shape the future of logistics.', 'lodd-theme' ); ?>
					</p>
					<a class="inline-flex w-full items-center justify-center rounded-lodd-btn bg-lodd-green px-4 py-3 font-semibold text-white no-underline hover:bg-lodd-green-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lodd-green" href="<?php echo esc_url( lodd_pll_page_url( 'contact' ) ); ?>">
						<?php esc_html_e( 'Get in touch', 'lodd-theme' ); ?>
					</a>
				</div>
			</div>
		</div>
	</div>
</main>

<?php get_footer(); ?>
