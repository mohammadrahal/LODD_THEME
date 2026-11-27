<?php
/**
 * Site footer: light panel with logo, menu and social icons, then the legal bar.
 *
 * @package Lodd
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lodd_site_name = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'LODD Autonomous Logistics';
?>
<footer class="lodd-site-footer mt-auto">
	<div class="lodd-site-footer__panel">
		<div class="container mx-auto">
			<div class="lodd-site-footer__grid">
				<a class="lodd-site-footer__brand" href="<?php echo esc_url( lodd_pll_home_url() ); ?>">
					<img
						src="<?php echo esc_url( lodd_get_footer_logo_url() ); ?>"
						width="103"
						height="54"
						alt="<?php echo esc_attr( $lodd_site_name ); ?>"
						loading="lazy"
						decoding="async"
					>
				</a>

				<div class="lodd-site-footer__menu-col">
					<p class="lodd-site-footer__menu-title"><?php lodd_e( 'Quick Links' ); ?></p>
					<nav aria-label="<?php echo esc_attr( lodd__( 'Quick Links' ) ); ?>">
						<?php lodd_render_menu( lodd_footer_menu_location( 'quick' ), 'lodd-site-footer__menu', 'lodd-site-footer__link' ); ?>
					</nav>
				</div>

				<div class="lodd-site-footer__menu-col">
					<p class="lodd-site-footer__menu-title"><?php lodd_e( 'Contact' ); ?></p>
					<nav aria-label="<?php echo esc_attr( lodd__( 'Contact' ) ); ?>">
						<?php lodd_render_menu( lodd_footer_menu_location( 'contact' ), 'lodd-site-footer__menu', 'lodd-site-footer__link' ); ?>
					</nav>
				</div>

				<?php $lodd_social = lodd_get_social_links(); ?>
				<?php if ( $lodd_social ) : ?>
					<div class="lodd-site-footer__menu-col">
						<p class="lodd-site-footer__menu-title"><?php lodd_e( 'Follow us' ); ?></p>
						<ul class="lodd-site-footer__social" aria-label="<?php echo esc_attr( lodd__( 'Follow us' ) ); ?>">
							<?php foreach ( $lodd_social as $lodd_key => $lodd_link ) : ?>
								<li>
									<a href="<?php echo esc_url( $lodd_link['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $lodd_link['label'] ); ?>">
										<?php get_template_part( 'template-parts/components/social-icon', null, array( 'network' => $lodd_key ) ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</div>

			<?php get_template_part( 'template-parts/components/rule', null, array( 'variant' => 'light', 'nested' => true, 'class' => 'lodd-rule--footer' ) ); ?>

			<div class="lodd-site-footer__legal">
				<p class="lodd-site-footer__copy mb-0">
					&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
					LODD.
					<?php lodd_e( 'All rights reserved.' ); ?>
				</p>
				<?php lodd_render_menu( 'legal', 'lodd-site-footer__legal-menu', 'lodd-site-footer__legal-link' ); ?>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
