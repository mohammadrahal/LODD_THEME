<?php
/*
Template Name: About Page
*/
?>

<?php get_header(); ?>

<main id="main" class="container mx-auto py-12 grow">
	<div class="flex justify-center">
		<div class="w-full max-w-3xl">
			<h1 class="text-4xl font-bold text-lodd-text mb-4"><?php echo esc_html( get_the_title() ); ?></h1>
			<div class="text-lodd-muted">
				<?php
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
				?>
			</div>
		</div>
	</div>
</main>

<?php get_footer(); ?>
