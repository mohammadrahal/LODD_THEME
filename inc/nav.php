<?php
/**
 * Navigation: menu locations with sensible fallbacks.
 *
 * Editors can manage the menus under Appearance → Menus (one menu per language with
 * Polylang). Until a menu is assigned, the fallback link lists below are used.
 *
 * @package Lodd
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fallback links per menu location: page slug => English label.
 *
 * @param string $location primary|footer|legal.
 * @return array<string, string>
 */
function lodd_get_fallback_menu_items( $location ) {
	$items = array(
		'primary' => array(
			'about'     => 'About',
			'solutions' => 'Solutions',
			'sectors'   => 'Sectors',
			'news'      => 'News',
			'careers'   => 'Careers',
		),
		'footer'  => array(
			'home_page' => 'Home',
			'about'     => 'About',
			'solutions' => 'Solutions',
			'sectors'   => 'Sectors',
			'news'      => 'News',
			'careers'   => 'Careers',
			'contact'   => 'Contact',
		),
		'legal'   => array(
			'terms-of-use'   => 'Terms of use',
			'privacy-policy' => 'Privacy Policy',
		),
	);

	return isset( $items[ $location ] ) ? $items[ $location ] : array();
}

/**
 * Render a menu location as a flat <ul>, or the fallback links.
 *
 * @param string $location   Menu location.
 * @param string $ul_class   Class for the <ul>.
 * @param string $link_class Class for each <a>.
 */
function lodd_render_menu( $location, $ul_class, $link_class ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location'  => $location,
				'container'       => false,
				'menu_class'      => $ul_class,
				'depth'           => 1,
				'fallback_cb'     => false,
				'lodd_link_class' => $link_class,
			)
		);
		return;
	}
	?>
	<ul class="<?php echo esc_attr( $ul_class ); ?>">
		<?php foreach ( lodd_get_fallback_menu_items( $location ) as $slug => $label ) : ?>
			<?php $url = 'home_page' === $slug ? lodd_pll_home_url() : lodd_pll_page_url( $slug ); ?>
			<li>
				<a class="<?php echo esc_attr( $link_class ); ?>" href="<?php echo esc_url( $url ); ?>">
					<?php echo esc_html( lodd_pll_page_label( $slug, $label ) ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}

/**
 * Add the theme link class to wp_nav_menu() anchors.
 *
 * @param array    $atts Link attributes.
 * @param WP_Post  $item Menu item.
 * @param stdClass $args wp_nav_menu() args.
 * @return array
 */
function lodd_nav_menu_link_attributes( $atts, $item, $args ) {
	if ( ! empty( $args->lodd_link_class ) ) {
		$atts['class'] = trim( ( isset( $atts['class'] ) ? $atts['class'] . ' ' : '' ) . $args->lodd_link_class );
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'lodd_nav_menu_link_attributes', 10, 3 );

/**
 * Header navigation: primary links, language switcher, contact CTA.
 */
function lodd_primary_nav() {
	?>
	<div class="lodd-navbar-inner w-full lg:flex lg:items-center">
		<?php lodd_render_menu( 'primary', 'lodd-nav-list list-none m-0 p-0 flex flex-col lg:flex-row lg:mx-auto lg:items-center text-center lg:text-start', 'lodd-nav-link' ); ?>
		<div class="lodd-navbar-actions flex flex-wrap items-center justify-center gap-3 mt-3 lg:mt-0 lg:ms-auto">
			<?php lodd_render_language_switcher(); ?>
			<a class="lodd-header-cta" href="<?php echo esc_url( lodd_pll_page_url( 'contact' ) ); ?>">
				<?php lodd_e( 'Contact us' ); ?>
			</a>
		</div>
	</div>
	<?php
}
