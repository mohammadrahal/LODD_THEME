<?php
/**
 * Home page: template detection and section data.
 *
 * Each lodd_get_home_*() function reads ACF values (falling back to translatable
 * theme defaults) and returns a plain array. Markup lives in template-parts/home/.
 *
 * @package Lodd
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Page template file used for the home page (relative to the theme root).
 */
const LODD_HOME_TEMPLATE = 'templates/template-home.php';

/**
 * Whether the current request uses the Home Page template.
 *
 * @return bool
 */
function lodd_is_home_page() {
	return is_page_template( LODD_HOME_TEMPLATE );
}

/**
 * Body classes for the home template.
 *
 * @param string[] $classes Existing classes.
 * @return string[]
 */
function lodd_home_body_class( $classes ) {
	if ( lodd_is_home_page() ) {
		$classes[] = 'lodd-home';
	}
	return $classes;
}
add_filter( 'body_class', 'lodd_home_body_class' );

/**
 * Ordered list of home sections below the hero (slug => data callback).
 *
 * Each slug maps to template-parts/home/{slug}.php.
 *
 * @return array<string, callable>
 */
function lodd_get_home_sections() {
	return array(
		'hero'         => 'lodd_get_home_hero',
		'intro'        => 'lodd_get_home_intro',
		'who-we-are'   => 'lodd_get_home_who_we_are',
		'solutions'    => 'lodd_get_home_solutions',
		'safety'       => 'lodd_get_home_safety',
		'technologies' => 'lodd_get_home_technologies',
		'sectors'      => 'lodd_get_home_sectors',
		'news-cta'     => 'lodd_get_home_news_cta',
		'careers'      => 'lodd_get_home_careers',
	);
}

/**
 * Render every home section in order.
 */
function lodd_render_home_sections() {
	foreach ( lodd_get_home_sections() as $slug => $callback ) {
		get_template_part( 'template-parts/home/' . $slug, null, call_user_func( $callback ) );
	}
}

/**
 * Hero: background video, poster and headline.
 *
 * @return array
 */
function lodd_get_home_hero() {
	return array(
		'video'  => lodd_acf_file_url( 'home_hero_video', lodd_get_hero_video_url() ),
		'poster' => lodd_acf_image_url( 'home_hero_poster', 'hero-sky.png' ),
		'title'  => lodd_acf_text( 'home_hero_title', __( 'Defining the future of logistics', 'lodd-theme' ) ),
	);
}

/**
 * Intro: headline + lead (start column), body copy (end column).
 *
 * @return array
 */
function lodd_get_home_intro() {
	return array(
		'title' => lodd_acf_text( 'home_intro_title', __( 'LODD is changing the way we think about logistics', 'lodd-theme' ) ),
		'lead'  => lodd_acf_text(
			'home_intro_lead',
			__( 'In our fast-evolving world, the logistics paradigm must be reimagined. Customers are expecting greater flexibility and faster delivery. Road congestion is increasing, complicating and slowing all types of deliveries.', 'lodd-theme' )
		),
		'body'  => lodd_acf_html(
			'home_intro_body',
			lodd_paragraphs_html(
				array(
					__( 'By bringing together the latest developments in civilian unmanned aerial vehicles (UAVs) technology, over-the-horizon traffic management, and AI-powered software, we are providing customers with a seamless logistics solution that improves the customer experience with faster more flexible delivery options for all types of cargo and destinations.', 'lodd-theme' ),
					__( 'Ground delivery fleets continue to grow, producing ever-more emissions in cities already struggling to improve air quality and reduce urban CO2 levels, while also increasing demand on public and private road infrastructure, increasing costs for everyone.', 'lodd-theme' ),
					__( 'Our fleet of all-electric and hybrid-propulsion UAVs helps achieve significant emission reductions, reduced road traffic, enhanced quality of life, and improved business environment.', 'lodd-theme' ),
				)
			)
		),
	);
}

/**
 * Who we are: full-bleed image with green card.
 *
 * @return array
 */
function lodd_get_home_who_we_are() {
	return array(
		'image'   => lodd_acf_image_url( 'home_who_image', 'who-we-are-drone.png' ),
		'eyebrow' => lodd_acf_text( 'home_who_eyebrow', __( 'About LODD', 'lodd-theme' ) ),
		'title'   => lodd_acf_text( 'home_who_title', __( 'Who we are', 'lodd-theme' ) ),
		'text'    => lodd_acf_text(
			'home_who_text',
			__( 'Abu Dhabi-based LODD is transforming the civilian logistics experience by leveraging automation, autonomous aerial vehicles, and AI-enabled software to help customers simplify operations, reduce costs, improve sustainability, and speed delivery.', 'lodd-theme' )
		),
		'button'  => lodd_acf_button( 'home_who_button', lodd_pll_page_url( 'solutions' ), __( 'Explore our solutions', 'lodd-theme' ) ),
	);
}

/**
 * Solutions: section head + two cards.
 *
 * @return array
 */
function lodd_get_home_solutions() {
	$solutions_url = lodd_pll_page_url( 'solutions' );
	$defaults      = array(
		array(
			'title' => __( 'Middle mile', 'lodd-theme' ),
			'text'  => __( 'E-commerce, courier, freight forwarders or others looking to efficiently move a pallet of goods from one city to another or across town. Industrial customers, including oil & gas, who require delivery of heavier spare parts or equipment. These shipments can include cargo weighing up to 250 kg.', 'lodd-theme' ),
			'icon'  => 'icon-middle-mile.svg',
			'url'   => $solutions_url . '#middle-mile',
		),
		array(
			'title' => __( 'Last mile', 'lodd-theme' ),
			'text'  => __( 'E-commerce solutions for delivery of products with weights of 3-5kg to consumers, critical delivery of essential medicines to hospitals and clinics, or urgent delivery of parts or replacements to factories.', 'lodd-theme' ),
			'icon'  => 'icon-last-mile.svg',
			'url'   => $solutions_url . '#last-mile',
		),
	);

	$cards = array();
	foreach ( $defaults as $index => $default ) {
		$card    = lodd_acf_group(
			'home_solutions_card_' . ( $index + 1 ),
			array(
				'title'  => $default['title'],
				'text'   => $default['text'],
				'icon'   => null,
				'button' => null,
			)
		);
		$cards[] = array(
			'title'  => $card['title'],
			'text'   => $card['text'],
			'icon'   => lodd_acf_resolve_image( $card['icon'], $default['icon'] ),
			'button' => lodd_acf_normalize_button( $card['button'], __( 'Explore', 'lodd-theme' ), $default['url'] ),
		);
	}

	return array(
		'title' => lodd_acf_text( 'home_solutions_title', __( 'Solutions', 'lodd-theme' ) ),
		'intro' => lodd_acf_text(
			'home_solutions_intro',
			__( 'Operating a fleet of UAVs with diverse range and payload capacities, we provide complete logistics solutions for last-mile and middle-mile delivery.', 'lodd-theme' )
		),
		'cards' => $cards,
	);
}

/**
 * Safety & Privacy: green band.
 *
 * @return array
 */
function lodd_get_home_safety() {
	return array(
		'title' => lodd_acf_text( 'home_safety_title', __( 'Safety & Privacy', 'lodd-theme' ) ),
		'body'  => lodd_acf_html(
			'home_safety_body',
			lodd_paragraphs_html(
				array(
					__( 'All of our UAVs, our flight protocols and our maintenance operations comply with local and international civilian airspace standards, including those of the UAE General Civil Aviation Authority, the US Federal Aviation Authority and the European Union Aviation Safety Agency.', 'lodd-theme' ),
					__( 'While relying on black and white visual images for navigation, the UAVs do not capture, record or transmit images of the terrain they overfly, ensuring privacy for homes and businesses beneath their flight paths.', 'lodd-theme' ),
				)
			)
		),
	);
}

/**
 * Our technologies: section head + four accordion panels.
 *
 * @return array
 */
function lodd_get_home_technologies() {
	$defaults = array(
		array(
			'id'    => 'command',
			'label' => __( 'Command & Control', 'lodd-theme' ),
			'text'  => __( 'We deploy one of the world’s most advanced unmanned air traffic management (UTM) systems. Continually updated and enhanced, our UTM ensures our UAVs operate safety in civilian airspace both day and night, and in all types of weather conditions.', 'lodd-theme' ),
			'icon'  => 'icon-tech-antenna.svg',
		),
		array(
			'id'    => 'traffic',
			'label' => __( 'Traffic Management', 'lodd-theme' ),
			'text'  => __( 'We ensure safety, optimise flight paths and automate deconfliction by deploying advanced unmanned air traffic management across civilian airspace.', 'lodd-theme' ),
			'icon'  => 'icon-tech-directions.svg',
		),
		array(
			'id'    => 'ground',
			'label' => __( 'Ground handling', 'lodd-theme' ),
			'text'  => __( 'Automated ground handling and unmanned aircraft traffic management with minimal operator guidance support reliable cargo delivery.', 'lodd-theme' ),
			'icon'  => 'icon-tech-beenhere.svg',
		),
		array(
			'id'    => 'logistics',
			'label' => __( 'Logistics Management', 'lodd-theme' ),
			'text'  => __( 'End-to-end logistics management including scheduling, asset serviceability, real-time tracking, delivery notification, and billing and data management.', 'lodd-theme' ),
			'icon'  => 'icon-tech-conveyor.svg',
		),
	);

	$panels = array();
	foreach ( $defaults as $index => $default ) {
		$panel    = lodd_acf_group(
			'home_tech_tab_' . ( $index + 1 ),
			array(
				'label' => $default['label'],
				'text'  => $default['text'],
				'icon'  => null,
			)
		);
		$panels[] = array(
			'id'    => $default['id'],
			'label' => $panel['label'],
			'text'  => $panel['text'],
			'icon'  => lodd_acf_resolve_image( $panel['icon'], $default['icon'] ),
		);
	}

	return array(
		'title'  => lodd_acf_text( 'home_tech_title', __( 'Our Technologies', 'lodd-theme' ) ),
		'intro'  => lodd_acf_paragraphs(
			lodd_acf_text(
				'home_tech_intro',
				__( 'We are developing and integrating the world’s leading technologies in the civilian logistic sector to create solutions that meet customer experience expectations and the logistics industry’s demanding requirements.', 'lodd-theme' )
				. "\n\n"
				. __( 'We procure the best vertical takeoff and landing (VTOL) platforms available domestically and internationally. When we can’t find the vehicle we require, we have the capabilities to develop our own drone platforms in conjunction with partners.', 'lodd-theme' )
			)
		),
		'image'  => lodd_acf_image_url( 'home_tech_image', 'technologies-command.png' ),
		'panels' => $panels,
	);
}

/**
 * Sectors: section head + card slider + CTA.
 *
 * @return array
 */
function lodd_get_home_sectors() {
	$sectors_url = lodd_pll_page_url( 'sectors' );
	$defaults    = array(
		array(
			'title' => __( 'e-Commerce', 'lodd-theme' ),
			'text'  => __( 'It is increasingly important for e-commerce platforms to meet rising consumer expectations when it comes to delivery flexibility and speed.', 'lodd-theme' ),
			'url'   => $sectors_url . '#e-commerce',
			'image' => 'sector-ecommerce.png',
		),
		array(
			'title' => __( 'Freight forwarders', 'lodd-theme' ),
			'text'  => __( 'Rising road congestion that is slowing and adding uncertainty to cargo delivery and transfers, alongside customer efforts to reduce supply-chain emissions, creates an opportunity for airborne cargo transfers.', 'lodd-theme' ),
			'url'   => $sectors_url . '#freight-forwarders',
			'image' => 'sector-freight.png',
		),
		array(
			'title' => __( 'Healthcare', 'lodd-theme' ),
			'text'  => __( 'The timely delivery of medical resources can make the difference for a critically ill patient. Our healthcare solutions provide hospitals and clinics with some of the fastest around-the-clock delivery options available.', 'lodd-theme' ),
			'url'   => $sectors_url . '#healthcare',
			'image' => 'sector-healthcare.png',
		),
		array(
			'title' => __( 'Oil & gas', 'lodd-theme' ),
			'text'  => __( 'Keeping assets operating is essential for the oil and gas sector at any stage of the production process.', 'lodd-theme' ),
			'url'   => $sectors_url . '#oil-gas',
			'image' => 'sector-oil-gas.png',
		),
	);

	$cards = array();
	foreach ( $defaults as $index => $default ) {
		$card    = lodd_acf_group(
			'home_sectors_card_' . ( $index + 1 ),
			array(
				'title' => $default['title'],
				'text'  => $default['text'],
				'url'   => $default['url'],
				'image' => null,
			)
		);
		$cards[] = array(
			'title' => $card['title'],
			'text'  => $card['text'],
			'url'   => $card['url'],
			'image' => lodd_acf_resolve_image( $card['image'], $default['image'] ),
		);
	}

	return array(
		'title'  => lodd_acf_text( 'home_sectors_title', __( 'Sectors', 'lodd-theme' ) ),
		'intro'  => lodd_acf_text(
			'home_sectors_intro',
			__( 'LODD’s end-to-end logistics solutions meet the demanding needs of diverse industries, where speed and quality are equally important.', 'lodd-theme' )
		),
		'cards'  => $cards,
		'button' => lodd_acf_button( 'home_sectors_button', $sectors_url, __( 'Explore Sector', 'lodd-theme' ) ),
	);
}

/**
 * News CTA strip.
 *
 * @return array
 */
function lodd_get_home_news_cta() {
	return array(
		'title'  => lodd_acf_text( 'home_news_title', __( 'Want to see more LODD latest news?', 'lodd-theme' ) ),
		'button' => lodd_acf_button( 'home_news_button', lodd_pll_page_url( 'news' ), __( 'News', 'lodd-theme' ) ),
	);
}

/**
 * Careers: photo with frosted card.
 *
 * @return array
 */
function lodd_get_home_careers() {
	$contact_link = sprintf(
		'<a href="%1$s">%2$s</a>',
		esc_url( lodd_pll_page_url( 'contact' ) ),
		esc_html__( 'here', 'lodd-theme' )
	);

	return array(
		'image'  => lodd_acf_image_url( 'home_careers_image', 'careers-lab.jpg' ),
		'title'  => lodd_acf_text( 'home_careers_title', __( 'Careers', 'lodd-theme' ) ),
		'body'   => lodd_acf_html(
			'home_careers_body',
			'<p>' . esc_html__( 'At LODD, we are transforming the way logistics is implemented.', 'lodd-theme' ) . '</p><p>'
			. sprintf(
				/* translators: %s: "here" link to the contact page. */
				esc_html__( 'We are a diverse team of passionate engineers, technologists and logistics experts working to redefine the way the world moves cargo. If you are as excited about the future of logistics as we are and want to join a young company operating with speed and purpose, contact us %s.', 'lodd-theme' ),
				$contact_link
			)
			. '</p>'
		),
		'button' => lodd_acf_button( 'home_careers_button', lodd_pll_page_url( 'careers' ), __( 'Apply Now', 'lodd-theme' ) ),
	);
}

/**
 * Wrap plain-text paragraphs in escaped <p> tags.
 *
 * @param string[] $paragraphs Paragraph strings.
 * @return string
 */
function lodd_paragraphs_html( array $paragraphs ) {
	$html = '';
	foreach ( $paragraphs as $paragraph ) {
		$html .= '<p>' . esc_html( $paragraph ) . '</p>';
	}
	return $html;
}
