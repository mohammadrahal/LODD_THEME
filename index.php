<?php get_header(); ?>

<main id="main" class="lodd-container py-12 grow">
	<div class="max-w-3xl">
		<h1 class="text-4xl font-bold text-lodd-text mb-4"><?php esc_html_e( 'Latest', 'lodd-theme' ); ?></h1>
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<article <?php post_class( 'border border-lodd-border mb-4 shadow-sm' ); ?>>
					<div class="p-4">
						<h2 class="text-xl font-semibold mb-2">
							<a class="text-lodd-green no-underline hover:text-lodd-green-dark" href="<?php the_permalink(); ?>">
								<?php the_title(); ?>
							</a>
						</h2>
						<p class="text-lodd-muted text-sm mb-3"><?php echo esc_html( get_the_date() ); ?></p>
						<p class="text-lodd-muted mb-0"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 32 ) ); ?></p>
					</div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p class="text-lodd-muted"><?php esc_html_e( 'No posts found.', 'lodd-theme' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
