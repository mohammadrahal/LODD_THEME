<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'min-h-screen flex flex-col font-sans text-lodd-text antialiased' ); ?>>
<?php wp_body_open(); ?>

<?php
$lodd_header_classes = 'lodd-site-header';
if ( lodd_is_home_page() ) {
	$lodd_header_classes .= ' lodd-site-header--overlay';
} else {
	$lodd_header_classes .= ' sticky top-0 z-50';
}
?>
<a class="lodd-skip-link" href="#main"><?php echo esc_html( lodd__( 'Skip to content' ) ); ?></a>

<header class="<?php echo esc_attr( $lodd_header_classes ); ?>">
	<div class="container mx-auto">
		<div class="lodd-site-header__inner flex flex-wrap items-center w-full">
		<a class="py-0 lg:me-4" href="<?php echo esc_url( lodd_pll_home_url() ); ?>">
			<img
				class="lodd-logo"
				src="<?php echo esc_url( lodd_get_logo_url() ); ?>"
				width="131"
				height="68"
				alt="<?php echo esc_attr( get_bloginfo( 'name' ) ?: 'LODD Autonomous Logistics' ); ?>"
				decoding="async"
			>
		</a>
		<button
			class="lodd-nav-toggle ms-auto lg:hidden border-0 bg-transparent p-2 text-white"
			type="button"
			data-lodd-nav-toggle
			aria-controls="loddMainNav"
			aria-expanded="false"
			aria-label="<?php echo esc_attr( lodd__( 'Toggle navigation' ) ); ?>"
		>
			<span class="lodd-nav-toggle__icon" aria-hidden="true"></span>
		</button>
		<nav id="loddMainNav" class="lodd-main-nav w-full lg:flex lg:w-auto lg:flex-1" aria-label="<?php echo esc_attr( lodd__( 'Primary' ) ); ?>">
			<?php lodd_primary_nav(); ?>
		</nav>
		</div>
	</div>
</header>
<div class="lodd-nav-backdrop" data-lodd-nav-backdrop hidden></div>
