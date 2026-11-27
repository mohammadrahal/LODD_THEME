<?php
/**
 * ACF field groups and helpers for the Lodd theme.
 *
 * Fields appear on pages using the Home Page template when ACF is active.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read a text/textarea ACF value with fallback.
 *
 * @param string $selector Field name or key.
 * @param string $default  Fallback when empty or ACF inactive.
 * @param int|false $post_id Optional post ID.
 * @return string
 */
function lodd_acf_text( $selector, $default = '', $post_id = false ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $default;
	}

	$value = get_field( $selector, $post_id );
	if ( null === $value || false === $value || '' === $value ) {
		return $default;
	}

	return is_string( $value ) ? $value : $default;
}

/**
 * Read a WYSIWYG ACF value with fallback HTML.
 *
 * @param string $selector Field name or key.
 * @param string $default  Fallback HTML.
 * @param int|false $post_id Optional post ID.
 * @return string
 */
function lodd_acf_html( $selector, $default = '', $post_id = false ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $default;
	}

	$value = get_field( $selector, $post_id );
	if ( null === $value || false === $value || '' === $value ) {
		return $default;
	}

	return is_string( $value ) ? $value : $default;
}

/**
 * Resolve an ACF image field to a URL.
 *
 * @param string $selector Field name or key.
 * @param string $fallback_file Basename under assets/images/home/.
 * @param int|false $post_id Optional post ID.
 * @return string
 */
function lodd_acf_image_url( $selector, $fallback_file = '', $post_id = false ) {
	if ( function_exists( 'get_field' ) ) {
		$image = get_field( $selector, $post_id );

		if ( is_array( $image ) && ! empty( $image['url'] ) ) {
			return $image['url'];
		}

		if ( is_numeric( $image ) ) {
			$url = wp_get_attachment_image_url( (int) $image, 'full' );
			if ( $url ) {
				return $url;
			}
		}

		if ( is_string( $image ) && '' !== $image ) {
			return $image;
		}
	}

	return $fallback_file ? lodd_get_home_image_url( $fallback_file ) : '';
}

/**
 * Read an ACF image field as {id, url} (see lodd_acf_image_data()).
 *
 * @param string    $selector      Field name or key.
 * @param string    $fallback_file Basename under assets/images/home/.
 * @param int|false $post_id       Optional post ID.
 * @return array{id:int, url:string}
 */
function lodd_acf_image( $selector, $fallback_file = '', $post_id = false ) {
	$value = function_exists( 'get_field' ) ? get_field( $selector, $post_id ) : null;
	return lodd_acf_image_data( $value, $fallback_file );
}

/**
 * Normalise an ACF image value (array / ID / URL) into {id, url}.
 *
 * With an attachment ID, templates can print a responsive <img> (srcset/sizes)
 * via lodd_image(); otherwise the theme fallback file URL is used.
 *
 * @param mixed  $image         ACF image value.
 * @param string $fallback_file Basename under assets/images/home/.
 * @return array{id:int, url:string}
 */
function lodd_acf_image_data( $image, $fallback_file = '' ) {
	$id = 0;
	if ( is_array( $image ) && ! empty( $image['ID'] ) ) {
		$id = (int) $image['ID'];
	} elseif ( is_numeric( $image ) ) {
		$id = (int) $image;
	}

	if ( $id && wp_attachment_is_image( $id ) ) {
		return array(
			'id'  => $id,
			'url' => (string) wp_get_attachment_image_url( $id, 'full' ),
		);
	}

	return array(
		'id'  => 0,
		'url' => lodd_acf_resolve_image( $image, $fallback_file ),
	);
}

/**
 * Resolve an ACF file field to a URL.
 *
 * @param string $selector Field name or key.
 * @param string $default  Fallback URL.
 * @param int|false $post_id Optional post ID.
 * @return string
 */
function lodd_acf_file_url( $selector, $default = '', $post_id = false ) {
	if ( function_exists( 'get_field' ) ) {
		$file = get_field( $selector, $post_id );

		if ( is_array( $file ) && ! empty( $file['url'] ) ) {
			return $file['url'];
		}

		if ( is_numeric( $file ) ) {
			$url = wp_get_attachment_url( (int) $file );
			if ( $url ) {
				return $url;
			}
		}

		if ( is_string( $file ) && '' !== $file ) {
			return $file;
		}
	}

	return $default;
}

/**
 * Resolve a button group (sub-fields: text + url).
 *
 * @param string $selector      Group field name (e.g. home_who_button).
 * @param string $default_url   Default URL.
 * @param string $default_title Default label.
 * @param int|false $post_id Optional post ID.
 * @return array{url:string,title:string,target:string}
 */
function lodd_acf_button( $selector, $default_url = '', $default_title = '', $post_id = false ) {
	$group = array();
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $selector, $post_id );
		if ( is_array( $value ) ) {
			$group = $value;
		}
	}

	// Legacy flat fields (pre-group).
	if ( empty( $group['text'] ) && empty( $group['url'] ) ) {
		$text = lodd_acf_text( $selector . '_text', '', $post_id );
		$url  = lodd_acf_text( $selector . '_url', '', $post_id );
		if ( '' !== $text || '' !== $url ) {
			$group = array(
				'text' => $text,
				'url'  => $url,
			);
		}
	}

	return lodd_acf_normalize_button( $group, $default_title, $default_url );
}

/**
 * Normalize a button array from ACF group / defaults.
 *
 * @param mixed  $value         Group value or null.
 * @param string $default_title Default label.
 * @param string $default_url   Default URL.
 * @return array{url:string,title:string,target:string}
 */
function lodd_acf_normalize_button( $value, $default_title = '', $default_url = '' ) {
	$text = $default_title;
	$url  = $default_url;

	if ( is_array( $value ) ) {
		if ( ! empty( $value['text'] ) ) {
			$text = $value['text'];
		} elseif ( ! empty( $value['title'] ) ) {
			$text = $value['title'];
		}
		if ( ! empty( $value['url'] ) ) {
			$url = $value['url'];
		}
		if ( ! empty( $value['button_text'] ) ) {
			$text = $value['button_text'];
		}
		if ( ! empty( $value['button_url'] ) ) {
			$url = $value['button_url'];
		}
	}

	return array(
		'title'  => $text,
		'url'    => $url,
		'target' => '',
	);
}

/**
 * ACF accordion section header.
 *
 * @param string $key   Field key.
 * @param string $label Section label.
 * @param int    $open  1 = open by default.
 * @return array
 */
function lodd_acf_accordion( $key, $label, $open = 0 ) {
	return array(
		'key'          => $key,
		'label'        => $label,
		'name'         => '',
		'type'         => 'accordion',
		'open'         => $open,
		'multi_expand' => 0,
		'endpoint'     => 0,
	);
}

/**
 * Compact Button group: Text | Link side by side.
 *
 * @param string $key           Field key.
 * @param string $name          Field name.
 * @param string $default_text  Default button label.
 * @param string $label         Group label.
 * @return array
 */
function lodd_acf_button_group_field( $key, $name, $default_text = '', $label = 'Button' ) {
	return array(
		'key'        => $key,
		'label'      => $label,
		'name'       => $name,
		'type'       => 'group',
		'layout'     => 'block',
		'sub_fields' => array(
			array(
				'key'           => $key . '_text',
				'label'         => 'Text',
				'name'          => 'text',
				'type'          => 'text',
				'default_value' => $default_text,
				'wrapper'       => array(
					'width' => '40',
				),
			),
			array(
				'key'     => $key . '_url',
				'label'   => 'Link',
				'name'    => 'url',
				'type'    => 'url',
				'wrapper' => array(
					'width' => '60',
				),
			),
		),
	);
}

/**
 * Merge an ACF group with defaults (empty ACF values keep defaults).
 *
 * @param string $selector Field name or key.
 * @param array  $defaults Default sub-field values.
 * @param int|false $post_id Optional post ID.
 * @return array
 */
function lodd_acf_group( $selector, $defaults = array(), $post_id = false ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $defaults;
	}

	$group = get_field( $selector, $post_id );
	if ( ! is_array( $group ) ) {
		return $defaults;
	}

	$out = $defaults;
	foreach ( $defaults as $key => $default ) {
		if ( ! array_key_exists( $key, $group ) ) {
			continue;
		}

		$value = $group[ $key ];
		if ( null === $value || false === $value || '' === $value ) {
			continue;
		}

		$out[ $key ] = $value;
	}

	return $out;
}

/**
 * Image URL from a group sub-field value (array / ID / URL) with file fallback.
 *
 * @param mixed  $image         ACF image value.
 * @param string $fallback_file Basename under assets/images/home/.
 * @return string
 */
function lodd_acf_resolve_image( $image, $fallback_file = '' ) {
	if ( is_array( $image ) && ! empty( $image['url'] ) ) {
		return $image['url'];
	}

	if ( is_numeric( $image ) ) {
		$url = wp_get_attachment_image_url( (int) $image, 'full' );
		if ( $url ) {
			return $url;
		}
	}

	if ( is_string( $image ) && '' !== $image && false === strpos( $image, '/' ) ) {
		// A bare basename (e.g. "icon-last-mile.svg") is a file in assets/images/home/.
		return lodd_get_home_image_url( $image );
	}

	if ( is_string( $image ) && '' !== $image ) {
		return $image;
	}

	return $fallback_file ? lodd_get_home_image_url( $fallback_file ) : '';
}

/**
 * Split textarea into non-empty paragraphs (blank-line separated, else one block).
 *
 * @param string $text Raw text.
 * @return string[]
 */
function lodd_acf_paragraphs( $text ) {
	$text = trim( (string) $text );
	if ( '' === $text ) {
		return array();
	}

	$parts = preg_split( "/\n\s*\n/", $text );
	$parts = array_values(
		array_filter(
			array_map( 'trim', (array) $parts ),
			static function ( $part ) {
				return '' !== $part;
			}
		)
	);

	return $parts ? $parts : array( $text );
}

/**
 * Register Home Page field group (ACF Free–compatible: tabs + groups, no repeater).
 */
function lodd_register_acf_home_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'                   => 'group_lodd_home',
			'title'                 => 'Home Page Sections',
			'fields'                => lodd_get_acf_home_field_defs(),
			'location'              => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => LODD_HOME_TEMPLATE,
					),
				),
			),
			'menu_order'            => 0,
			'position'              => 'normal',
			'style'                 => 'seamless',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => true,
			'show_in_rest'          => 0,
		)
	);
}
add_action( 'acf/init', 'lodd_register_acf_home_fields' );

/**
 * Home Page ACF field definitions (accordion sections).
 *
 * @return array
 */
function lodd_get_acf_home_field_defs() {
	$fields = array(
		lodd_acf_accordion( 'field_lodd_home_acc_hero', '1. Hero', 1 ),
		array(
			'key'           => 'field_lodd_home_hero_title',
			'label'         => 'Headline',
			'name'          => 'home_hero_title',
			'type'          => 'text',
			'default_value' => 'Defining the future of logistics',
		),
		array(
			'key'           => 'field_lodd_home_hero_video',
			'label'         => 'Background video',
			'name'          => 'home_hero_video',
			'type'          => 'file',
			'return_format' => 'array',
			'mime_types'    => 'mp4,webm',
			'wrapper'       => array( 'width' => '50' ),
		),
		array(
			'key'           => 'field_lodd_home_hero_poster',
			'label'         => 'Poster image',
			'name'          => 'home_hero_poster',
			'type'          => 'image',
			'return_format' => 'array',
			'preview_size'  => 'medium',
			'wrapper'       => array( 'width' => '50' ),
		),

		lodd_acf_accordion( 'field_lodd_home_acc_intro', '2. Intro' ),
		array(
			'key'           => 'field_lodd_home_intro_title',
			'label'         => 'Title',
			'name'          => 'home_intro_title',
			'type'          => 'text',
			'default_value' => 'LODD is changing the way we think about logistics',
		),
		array(
			'key'           => 'field_lodd_home_intro_lead',
			'label'         => 'Lead',
			'name'          => 'home_intro_lead',
			'type'          => 'textarea',
			'rows'          => 3,
			'default_value' => 'In our fast-evolving world, the logistics paradigm must be reimagined. Customers are expecting greater flexibility and faster delivery. Road congestion is increasing, complicating and slowing all types of deliveries.',
		),
		array(
			'key'           => 'field_lodd_home_intro_body',
			'label'         => 'Body',
			'name'          => 'home_intro_body',
			'type'          => 'wysiwyg',
			'tabs'          => 'visual',
			'toolbar'       => 'basic',
			'media_upload'  => 0,
			'default_value' => '<p>By bringing together the latest developments in civilian unmanned aerial vehicles (UAVs) technology, over-the-horizon traffic management, and AI-powered software, we are providing customers with a seamless logistics solution that improves the customer experience with faster more flexible delivery options for all types of cargo and destinations.</p><p>Ground delivery fleets continue to grow, producing ever-more emissions in cities already struggling to improve air quality and reduce urban CO2 levels, while also increasing demand on public and private road infrastructure, increasing costs for everyone.</p><p>Our fleet of all-electric and hybrid-propulsion UAVs helps achieve significant emission reductions, reduced road traffic, enhanced quality of life, and improved business environment.</p>',
		),

		lodd_acf_accordion( 'field_lodd_home_acc_who', '3. Who we are' ),
		array(
			'key'           => 'field_lodd_home_who_eyebrow',
			'label'         => 'Eyebrow',
			'name'          => 'home_who_eyebrow',
			'type'          => 'text',
			'default_value' => 'About LODD',
			'wrapper'       => array( 'width' => '40' ),
		),
		array(
			'key'           => 'field_lodd_home_who_title',
			'label'         => 'Title',
			'name'          => 'home_who_title',
			'type'          => 'text',
			'default_value' => 'Who we are',
			'wrapper'       => array( 'width' => '60' ),
		),
		array(
			'key'           => 'field_lodd_home_who_text',
			'label'         => 'Text',
			'name'          => 'home_who_text',
			'type'          => 'textarea',
			'rows'          => 4,
			'default_value' => 'Abu Dhabi-based LODD is transforming the civilian logistics experience by leveraging automation, autonomous aerial vehicles, and AI-enabled software to help customers simplify operations, reduce costs, improve sustainability, and speed delivery.',
		),
		array(
			'key'           => 'field_lodd_home_who_image',
			'label'         => 'Background image',
			'name'          => 'home_who_image',
			'type'          => 'image',
			'return_format' => 'array',
			'preview_size'  => 'medium',
		),
		lodd_acf_button_group_field( 'field_lodd_home_who_button', 'home_who_button', 'Explore our solutions' ),

		lodd_acf_accordion( 'field_lodd_home_acc_solutions', '4. Solutions' ),
		array(
			'key'           => 'field_lodd_home_solutions_title',
			'label'         => 'Title',
			'name'          => 'home_solutions_title',
			'type'          => 'text',
			'default_value' => 'Solutions',
		),
		array(
			'key'           => 'field_lodd_home_solutions_intro',
			'label'         => 'Intro',
			'name'          => 'home_solutions_intro',
			'type'          => 'textarea',
			'rows'          => 3,
			'default_value' => 'Operating a fleet of UAVs with diverse range and payload capacities, we provide complete logistics solutions for last-mile and middle-mile delivery.',
		),
		array(
			'key'        => 'field_lodd_home_solutions_card_1',
			'label'      => 'Card — Middle mile',
			'name'       => 'home_solutions_card_1',
			'type'       => 'group',
			'layout'     => 'block',
			'sub_fields' => lodd_acf_solution_card_subfields( '1', 'Middle mile', 'E-commerce, courier, freight forwarders or others looking to efficiently move a pallet of goods from one city to another or across town. Industrial customers, including oil & gas, who require delivery of heavier spare parts or equipment. These shipments can include cargo weighing up to 250 kg.' ),
		),
		array(
			'key'        => 'field_lodd_home_solutions_card_2',
			'label'      => 'Card — Last mile',
			'name'       => 'home_solutions_card_2',
			'type'       => 'group',
			'layout'     => 'block',
			'sub_fields' => lodd_acf_solution_card_subfields( '2', 'Last mile', 'E-commerce solutions for delivery of products with weights of 3-5kg to consumers, critical delivery of essential medicines to hospitals and clinics, or urgent delivery of parts or replacements to factories.' ),
		),

		lodd_acf_accordion( 'field_lodd_home_acc_safety', '5. Safety & Privacy' ),
		array(
			'key'           => 'field_lodd_home_safety_title',
			'label'         => 'Title',
			'name'          => 'home_safety_title',
			'type'          => 'text',
			'default_value' => 'Safety & Privacy',
		),
		array(
			'key'           => 'field_lodd_home_safety_body',
			'label'         => 'Body',
			'name'          => 'home_safety_body',
			'type'          => 'wysiwyg',
			'tabs'          => 'visual',
			'toolbar'       => 'basic',
			'media_upload'  => 0,
			'default_value' => '<p>All of our UAVs, our flight protocols and our maintenance operations comply with local and international civilian airspace standards, including those of the UAE General Civil Aviation Authority, the US Federal Aviation Authority and the European Union Aviation Safety Agency.</p><p>While relying on black and white visual images for navigation, the UAVs do not capture, record or transmit images of the terrain they overfly, ensuring privacy for homes and businesses beneath their flight paths.</p>',
		),

		lodd_acf_accordion( 'field_lodd_home_acc_tech', '6. Technologies' ),
		array(
			'key'           => 'field_lodd_home_tech_title',
			'label'         => 'Title',
			'name'          => 'home_tech_title',
			'type'          => 'text',
			'default_value' => 'Our Technologies',
		),
		array(
			'key'           => 'field_lodd_home_tech_intro',
			'label'         => 'Intro',
			'name'          => 'home_tech_intro',
			'type'          => 'textarea',
			'rows'          => 5,
			'instructions'  => 'Separate paragraphs with a blank line.',
			'default_value' => "We are developing and integrating the world’s leading technologies in the civilian logistic sector to create solutions that meet customer experience expectations and the logistics industry’s demanding requirements.\n\nWe procure the best vertical takeoff and landing (VTOL) platforms available domestically and internationally. When we can’t find the vehicle we require, we have the capabilities to develop our own drone platforms in conjunction with partners.",
		),
		array(
			'key'           => 'field_lodd_home_tech_image',
			'label'         => 'Panel image',
			'name'          => 'home_tech_image',
			'type'          => 'image',
			'return_format' => 'array',
			'preview_size'  => 'medium',
		),
		array(
			'key'        => 'field_lodd_home_tech_tab_1',
			'label'      => 'Item — Command & Control',
			'name'       => 'home_tech_tab_1',
			'type'       => 'group',
			'layout'     => 'block',
			'sub_fields' => lodd_acf_tech_tab_subfields( '1', 'Command & Control', 'We deploy one of the world’s most advanced unmanned air traffic management (UTM) systems. Continually updated and enhanced, our UTM ensures our UAVs operate safety in civilian airspace both day and night, and in all types of weather conditions.' ),
		),
		array(
			'key'        => 'field_lodd_home_tech_tab_2',
			'label'      => 'Item — Traffic Management',
			'name'       => 'home_tech_tab_2',
			'type'       => 'group',
			'layout'     => 'block',
			'sub_fields' => lodd_acf_tech_tab_subfields( '2', 'Traffic Management', 'We ensure safety, optimise flight paths and automate deconfliction by deploying advanced unmanned air traffic management across civilian airspace.' ),
		),
		array(
			'key'        => 'field_lodd_home_tech_tab_3',
			'label'      => 'Item — Ground handling',
			'name'       => 'home_tech_tab_3',
			'type'       => 'group',
			'layout'     => 'block',
			'sub_fields' => lodd_acf_tech_tab_subfields( '3', 'Ground handling', 'Automated ground handling and unmanned aircraft traffic management with minimal operator guidance support reliable cargo delivery.' ),
		),
		array(
			'key'        => 'field_lodd_home_tech_tab_4',
			'label'      => 'Item — Logistics Management',
			'name'       => 'home_tech_tab_4',
			'type'       => 'group',
			'layout'     => 'block',
			'sub_fields' => lodd_acf_tech_tab_subfields( '4', 'Logistics Management', 'End-to-end logistics management including scheduling, asset serviceability, real-time tracking, delivery notification, and billing and data management.' ),
		),

		lodd_acf_accordion( 'field_lodd_home_acc_sectors', '7. Sectors' ),
		array(
			'key'           => 'field_lodd_home_sectors_title',
			'label'         => 'Title',
			'name'          => 'home_sectors_title',
			'type'          => 'text',
			'default_value' => 'Sectors',
		),
		array(
			'key'           => 'field_lodd_home_sectors_intro',
			'label'         => 'Intro',
			'name'          => 'home_sectors_intro',
			'type'          => 'textarea',
			'rows'          => 3,
			'default_value' => 'LODD’s end-to-end logistics solutions meet the demanding needs of diverse industries, where speed and quality are equally important.',
		),
		array(
			'key'        => 'field_lodd_home_sectors_card_1',
			'label'      => 'Card — e-Commerce',
			'name'       => 'home_sectors_card_1',
			'type'       => 'group',
			'layout'     => 'block',
			'sub_fields' => lodd_acf_sector_card_subfields( '1', 'e-Commerce', 'It is increasingly important for e-commerce platforms to meet rising consumer expectations when it comes to delivery flexibility and speed.' ),
		),
		array(
			'key'        => 'field_lodd_home_sectors_card_2',
			'label'      => 'Card — Freight forwarders',
			'name'       => 'home_sectors_card_2',
			'type'       => 'group',
			'layout'     => 'block',
			'sub_fields' => lodd_acf_sector_card_subfields( '2', 'Freight forwarders', 'Rising road congestion that is slowing and adding uncertainty to cargo delivery and transfers, alongside customer efforts to reduce supply-chain emissions, creates an opportunity for airborne cargo transfers.' ),
		),
		array(
			'key'        => 'field_lodd_home_sectors_card_3',
			'label'      => 'Card — Healthcare',
			'name'       => 'home_sectors_card_3',
			'type'       => 'group',
			'layout'     => 'block',
			'sub_fields' => lodd_acf_sector_card_subfields( '3', 'Healthcare', 'The timely delivery of medical resources can make the difference for a critically ill patient. Our healthcare solutions provide hospitals and clinics with some of the fastest around-the-clock delivery options available.' ),
		),
		array(
			'key'        => 'field_lodd_home_sectors_card_4',
			'label'      => 'Card — Oil & gas',
			'name'       => 'home_sectors_card_4',
			'type'       => 'group',
			'layout'     => 'block',
			'sub_fields' => lodd_acf_sector_card_subfields( '4', 'Oil & gas', 'Keeping assets operating is essential for the oil and gas sector at any stage of the production process.' ),
		),
		lodd_acf_button_group_field( 'field_lodd_home_sectors_button', 'home_sectors_button', 'Explore Sector', 'Explore button' ),

		lodd_acf_accordion( 'field_lodd_home_acc_news', '8. News CTA' ),
		array(
			'key'           => 'field_lodd_home_news_title',
			'label'         => 'Title',
			'name'          => 'home_news_title',
			'type'          => 'text',
			'default_value' => 'Want to see more LODD latest news?',
		),
		lodd_acf_button_group_field( 'field_lodd_home_news_button', 'home_news_button', 'News' ),

		lodd_acf_accordion( 'field_lodd_home_acc_careers', '9. Careers' ),
		array(
			'key'           => 'field_lodd_home_careers_title',
			'label'         => 'Title',
			'name'          => 'home_careers_title',
			'type'          => 'text',
			'default_value' => 'Careers',
		),
		array(
			'key'           => 'field_lodd_home_careers_body',
			'label'         => 'Body',
			'name'          => 'home_careers_body',
			'type'          => 'wysiwyg',
			'tabs'          => 'visual',
			'toolbar'       => 'basic',
			'media_upload'  => 0,
			'default_value' => '<p>At LODD, we are transforming the way logistics is implemented.</p><p>We are a diverse team of passionate engineers, technologists and logistics experts working to redefine the way the world moves cargo. If you are as excited about the future of logistics as we are and want to join a young company operating with speed and purpose, contact us <a href="/contact/">here</a>.</p>',
		),
		array(
			'key'           => 'field_lodd_home_careers_image',
			'label'         => 'Image',
			'name'          => 'home_careers_image',
			'type'          => 'image',
			'return_format' => 'array',
			'preview_size'  => 'medium',
		),
		lodd_acf_button_group_field( 'field_lodd_home_careers_button', 'home_careers_button', 'Apply Now' ),

		// Close last accordion.
		array(
			'key'      => 'field_lodd_home_acc_end',
			'label'    => '',
			'name'     => '',
			'type'     => 'accordion',
			'endpoint' => 1,
		),
	);

	return $fields;
}

/**
 * Sub-fields for a solutions card group.
 *
 * @param string $suffix Unique key suffix.
 * @param string $title  Default title.
 * @param string $text   Default body text.
 * @return array
 */
function lodd_acf_solution_card_subfields( $suffix, $title, $text ) {
	return array(
		array(
			'key'           => 'field_lodd_home_sol' . $suffix . '_title',
			'label'         => 'Title',
			'name'          => 'title',
			'type'          => 'text',
			'default_value' => $title,
			'wrapper'       => array( 'width' => '70' ),
		),
		array(
			'key'           => 'field_lodd_home_sol' . $suffix . '_icon',
			'label'         => 'Icon',
			'name'          => 'icon',
			'type'          => 'image',
			'return_format' => 'array',
			'preview_size'  => 'thumbnail',
			'wrapper'       => array( 'width' => '30' ),
		),
		array(
			'key'           => 'field_lodd_home_sol' . $suffix . '_text',
			'label'         => 'Text',
			'name'          => 'text',
			'type'          => 'textarea',
			'rows'          => 3,
			'default_value' => $text,
		),
		lodd_acf_button_group_field( 'field_lodd_home_sol' . $suffix . '_button', 'button', 'Explore' ),
	);
}

/**
 * Sub-fields for a technology tab group.
 *
 * @param string $suffix Unique key suffix.
 * @param string $label  Default label.
 * @param string $text   Default body text.
 * @return array
 */
function lodd_acf_tech_tab_subfields( $suffix, $label, $text ) {
	return array(
		array(
			'key'           => 'field_lodd_home_tech' . $suffix . '_label',
			'label'         => 'Label',
			'name'          => 'label',
			'type'          => 'text',
			'default_value' => $label,
			'wrapper'       => array( 'width' => '70' ),
		),
		array(
			'key'           => 'field_lodd_home_tech' . $suffix . '_icon',
			'label'         => 'Icon',
			'name'          => 'icon',
			'type'          => 'image',
			'return_format' => 'array',
			'preview_size'  => 'thumbnail',
			'wrapper'       => array( 'width' => '30' ),
		),
		array(
			'key'           => 'field_lodd_home_tech' . $suffix . '_text',
			'label'         => 'Text',
			'name'          => 'text',
			'type'          => 'textarea',
			'rows'          => 3,
			'default_value' => $text,
		),
	);
}

/**
 * Sub-fields for a sector card group.
 *
 * @param string $suffix Unique key suffix.
 * @param string $title  Default title.
 * @param string $text   Default body text.
 * @return array
 */
function lodd_acf_sector_card_subfields( $suffix, $title, $text ) {
	return array(
		array(
			'key'           => 'field_lodd_home_sec' . $suffix . '_title',
			'label'         => 'Title',
			'name'          => 'title',
			'type'          => 'text',
			'default_value' => $title,
			'wrapper'       => array( 'width' => '50' ),
		),
		array(
			'key'           => 'field_lodd_home_sec' . $suffix . '_url',
			'label'         => 'Card link',
			'name'          => 'url',
			'type'          => 'url',
			'wrapper'       => array( 'width' => '50' ),
		),
		array(
			'key'           => 'field_lodd_home_sec' . $suffix . '_text',
			'label'         => 'Text',
			'name'          => 'text',
			'type'          => 'textarea',
			'rows'          => 3,
			'default_value' => $text,
		),
		array(
			'key'           => 'field_lodd_home_sec' . $suffix . '_image',
			'label'         => 'Image',
			'name'          => 'image',
			'type'          => 'image',
			'return_format' => 'array',
			'preview_size'  => 'medium',
		),
	);
}
