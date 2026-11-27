<?php
/*
Template Name: News Page
*/
?>

<?php get_header(); ?>

<main id="main" class="container mx-auto py-12 grow">
	<h1 class="text-4xl font-bold text-lodd-text mb-8"><?php echo esc_html( get_the_title() ); ?></h1>
	<div class="text-lodd-muted">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</div>
</main>

<?php get_footer(); ?>
