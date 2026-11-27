<?php
/*
Template Name: Sectors Page
*/
?>

<?php get_header(); ?>

<main id="main" class="bg-lodd-charcoal text-white grow">
	<div class="container mx-auto py-12">
		<h1 class="text-4xl font-bold mb-8"><?php echo esc_html( get_the_title() ); ?></h1>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<div class="max-w-3xl text-white/50 mb-4">
				<?php the_content(); ?>
			</div>
		<?php endwhile; ?>
	</div>
</main>

<?php get_footer(); ?>
