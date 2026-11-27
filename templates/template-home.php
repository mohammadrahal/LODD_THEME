<?php
/**
 * Template Name: Home Page
 *
 * Homepage built from ACF-driven sections (see inc/home.php and template-parts/home/).
 *
 * @package Lodd
 */

get_header();
?>

<main id="main" class="grow lodd-home-main">
	<?php lodd_render_home_sections(); ?>
</main>

<?php
get_footer();
