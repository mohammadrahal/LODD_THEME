<?php
/**
 * Home: hero (autoplaying background video, overlay, headline, play/pause control).
 *
 * @package Lodd
 *
 * @var array $args See lodd_get_home_hero().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="container mx-auto lodd-hero relative text-white overflow-hidden flex items-end">
	<div
		class="lodd-hero__media"
		aria-hidden="true"
		style="<?php echo esc_attr( 'background-image: url(' . esc_url( $args['poster'] ) . ');' ); ?>"
	>
		<video
			id="lodd-hero-video"
			class="lodd-hero__video"
			poster="<?php echo esc_url( $args['poster'] ); ?>"
			autoplay
			muted
			loop
			playsinline
			preload="auto"
			tabindex="-1"
		>
			<source src="<?php echo esc_url( $args['video'] ); ?>" type="video/mp4">
		</video>
		<div class="lodd-hero__overlay"></div>
	</div>

	<div class="container mx-auto relative lodd-hero__container">
		<h1 class="lodd-hero__title text-white mb-0">
			<?php echo esc_html( $args['title'] ); ?>
		</h1>

		<button
			type="button"
			class="lodd-hero__video-toggle"
			data-lodd-hero-toggle
			aria-controls="lodd-hero-video"
			aria-pressed="true"
			aria-label="<?php esc_attr_e( 'Pause background video', 'lodd-theme' ); ?>"
		>
			<span class="lodd-hero__video-toggle-icon" aria-hidden="true">
				<svg class="lodd-hero__toggle-svg" viewBox="0 0 51 51" fill="none" xmlns="http://www.w3.org/2000/svg">
					<circle class="lodd-hero__toggle-ring" cx="25.5" cy="25.5" r="23.5" stroke="currentColor" stroke-width="4" />
					<circle
						class="lodd-hero__toggle-accent"
						cx="25.5"
						cy="25.5"
						r="23.5"
						stroke="var(--color-lodd-green)"
						stroke-width="4"
						pathLength="100"
						stroke-dasharray="25 75"
						stroke-linecap="round"
						transform="rotate(-90 25.5 25.5)"
					/>
					<g class="lodd-hero__toggle-pause">
						<rect x="19" y="18" width="4" height="15" rx="0.5" fill="currentColor" />
						<rect x="28" y="18" width="4" height="15" rx="0.5" fill="currentColor" />
					</g>
					<path class="lodd-hero__toggle-play" d="M21 16.5L34 25.5L21 34.5V16.5Z" fill="currentColor" fill-rule="evenodd" />
				</svg>
			</span>
		</button>
	</div>
</section>
