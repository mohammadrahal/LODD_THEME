<?php
/**
 * Polylang helpers — language switcher (EN left, AR right).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Home URL for the current (or given) language — uses Polylang when active.
 *
 * @param string|null $lang_slug Optional language slug (e.g. en, ar).
 */
function lodd_pll_home_url( $lang_slug = null ) {
	if ( function_exists( 'pll_home_url' ) ) {
		if ( null !== $lang_slug && '' !== $lang_slug ) {
			return pll_home_url( $lang_slug );
		}
		return pll_home_url();
	}

	if ( null !== $lang_slug && '' !== $lang_slug && function_exists( 'pll_default_language' ) && $lang_slug !== pll_default_language() ) {
		return home_url( '/' . $lang_slug . '/' );
	}

	return home_url( '/' );
}

/**
 * URL for a page slug in the current (or given) language.
 *
 * Prefers the Polylang-translated page when it exists; otherwise falls back to home_url.
 *
 * @param string      $slug      Page slug (e.g. about, news).
 * @param string|null $lang_slug Optional language slug.
 * @return string
 */
function lodd_pll_page_url( $slug, $lang_slug = null ) {
	$slug = trim( (string) $slug, '/' );
	if ( '' === $slug ) {
		return lodd_pll_home_url( $lang_slug );
	}

	$page_id = lodd_pll_page_id( $slug, $lang_slug, array( 'publish' ) );
	$url     = $page_id ? get_permalink( $page_id ) : '';

	return $url ? $url : home_url( '/' . $slug . '/' );
}

/**
 * Resolve a page slug (in the default language) to its translation's ID. Cached per request.
 *
 * @param string      $slug      Page slug in the default language.
 * @param string|null $lang_slug Target language (current language when null).
 * @param string[]    $statuses  Allowed post statuses.
 * @return int Page ID, or 0 when not found.
 */
function lodd_pll_page_id( $slug, $lang_slug = null, $statuses = array( 'publish' ) ) {
	static $cache = array();

	$default_lang = function_exists( 'pll_default_language' ) ? pll_default_language() : '';
	$target_lang  = $lang_slug;
	if ( ! $target_lang && function_exists( 'pll_current_language' ) ) {
		$target_lang = pll_current_language( 'slug' );
	}
	if ( ! $target_lang ) {
		$target_lang = $default_lang;
	}

	$key = $slug . '|' . $target_lang . '|' . implode( ',', $statuses );
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}

	$query = array(
		'name'           => $slug,
		'post_type'      => 'page',
		'post_status'    => $statuses,
		'posts_per_page' => 1,
		'fields'         => 'ids',
	);
	if ( $default_lang ) {
		$query['lang'] = $default_lang;
	}

	$source = get_posts( $query );
	if ( empty( $source ) ) {
		$source = get_posts( array_merge( $query, array( 'suppress_filters' => true ) ) );
	}

	$page_id = 0;
	if ( ! empty( $source ) ) {
		$page_id = (int) $source[0];
		if ( function_exists( 'pll_get_post' ) && $target_lang ) {
			$translated = (int) pll_get_post( $page_id, $target_lang );
			if ( $translated > 0 ) {
				$page_id = $translated;
			}
		}
	}

	$cache[ $key ] = $page_id;
	return $page_id;
}

/**
 * Built-in Arabic UI strings (used when Polylang string translation is empty).
 *
 * @return array<string, string>
 */
function lodd_arabic_strings() {
	return array(
		'Home'                => 'الرئيسية',
		'About'               => 'من نحن',
		'Solutions'           => 'الحلول',
		'Sectors'             => 'القطاعات',
		'Solutions & Sectors' => 'الحلول والقطاعات',
		'News'                => 'الأخبار',
		'Careers'             => 'الوظائف',
		'Contact'             => 'تواصل معنا',
		'Quick Links'         => 'روابط سريعة',
		'Follow us'           => 'تابعنا',
		'Contact us'          => 'اتصل بنا',
		'LinkedIn'            => 'لينكدإن',
		'Footer'              => 'تذييل الموقع',
		'All rights reserved.' => 'جميع الحقوق محفوظة.',
		'Terms of use'        => 'شروط الاستخدام',
		'Privacy Policy'      => 'سياسة الخصوصية',
		'Languages'           => 'اللغات',
		'Primary'             => 'القائمة الرئيسية',
		'Toggle navigation'   => 'فتح القائمة',
		'Skip to content'     => 'تخطَّ إلى المحتوى',
	);
}

/**
 * Translate a theme UI string for the current language (EN/AR).
 *
 * Prefers Polylang string translations when set; otherwise uses built-in Arabic map.
 *
 * @param string $string English source string.
 * @return string
 */
function lodd__( $string ) {
	if ( function_exists( 'pll__' ) ) {
		$translated = pll__( $string );
		if ( is_string( $translated ) && $translated !== $string ) {
			return $translated;
		}
	}

	$lang = function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : '';
	if ( 'ar' === $lang ) {
		$map = lodd_arabic_strings();
		if ( isset( $map[ $string ] ) ) {
			return $map[ $string ];
		}
	}

	return $string;
}

/**
 * Echo a translated theme UI string.
 *
 * @param string $string English source string.
 */
function lodd_e( $string ) {
	echo esc_html( lodd__( $string ) );
}

/**
 * Register theme strings with Polylang (Languages → Translations).
 */
function lodd_register_polylang_strings() {
	if ( ! function_exists( 'pll_register_string' ) ) {
		return;
	}

	foreach ( array_keys( lodd_arabic_strings() ) as $string ) {
		pll_register_string( $string, $string, 'Lodd Theme', false );
	}
}
add_action( 'init', 'lodd_register_polylang_strings' );

/**
 * Seed Arabic Polylang string translations once.
 */
function lodd_seed_polylang_arabic_strings() {
	if ( ! function_exists( 'PLL' ) || ! class_exists( 'PLL_MO' ) ) {
		return;
	}

	// Re-run only when the built-in string list changes.
	$hash = md5( wp_json_encode( lodd_arabic_strings() ) );
	if ( get_option( 'lodd_pll_strings_seeded' ) === $hash ) {
		return;
	}

	$lang = PLL()->model->get_language( 'ar' );
	if ( ! $lang ) {
		return;
	}

	$mo = new PLL_MO();
	$mo->import_from_db( $lang );

	// Add missing translations only — never overwrite strings edited in Languages → Translations.
	foreach ( lodd_arabic_strings() as $en => $ar ) {
		if ( '' === (string) $mo->translate( $en ) || $mo->translate( $en ) === $en ) {
			$mo->add_entry( $mo->make_entry( $en, $ar ) );
		}
	}

	$mo->export_to_db( $lang );
	update_option( 'lodd_pll_strings_seeded', $hash, false );
}
add_action( 'init', 'lodd_seed_polylang_arabic_strings', 20 );

/**
 * Label for a nav page slug (translated page title, else theme UI string).
 *
 * @param string      $slug      Page slug.
 * @param string      $fallback  English fallback label.
 * @param string|null $lang_slug Optional language slug.
 * @return string
 */
function lodd_pll_page_label( $slug, $fallback, $lang_slug = null ) {
	$page_id = lodd_pll_page_id( $slug, $lang_slug, array( 'publish', 'draft' ) );
	$title   = $page_id ? get_the_title( $page_id ) : '';

	return $title ? $title : lodd__( $fallback );
}

/**
 * Language switcher slugs in display order (left → right).
 *
 * @return string[]
 */
function lodd_language_switcher_order() {
	return array( 'en', 'ar' );
}

/**
 * Ordered Polylang languages for the header switcher.
 *
 * @return array<int, array<string, mixed>>
 */
function lodd_get_languages_for_switcher() {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return array();
	}

	$languages = pll_the_languages(
		array(
			'raw'               => 1,
			'hide_if_empty'     => 0,
			'hide_if_no_translation' => 0,
		)
	);

	if ( empty( $languages ) || ! is_array( $languages ) ) {
		return array();
	}

	$order = array_flip( lodd_language_switcher_order() );

	usort(
		$languages,
		static function ( $a, $b ) use ( $order ) {
			$slug_a = isset( $a['slug'] ) ? $a['slug'] : '';
			$slug_b = isset( $b['slug'] ) ? $b['slug'] : '';
			$pos_a  = isset( $order[ $slug_a ] ) ? $order[ $slug_a ] : PHP_INT_MAX;
			$pos_b  = isset( $order[ $slug_b ] ) ? $order[ $slug_b ] : PHP_INT_MAX;

			if ( $pos_a !== $pos_b ) {
				return $pos_a - $pos_b;
			}

			return strcmp( $slug_a, $slug_b );
		}
	);

	return $languages;
}

/**
 * Header language switcher: English on the left, Arabic on the right (always LTR).
 */
function lodd_render_language_switcher() {
	$languages = lodd_get_languages_for_switcher();

	if ( count( $languages ) < 2 ) {
		return;
	}
	?>
	<nav class="lodd-lang-switcher" aria-label="<?php echo esc_attr( lodd__( 'Languages' ) ); ?>">
		<ul class="lodd-lang-switcher__list list-none m-0 p-0 mb-0">
			<?php foreach ( $languages as $lang ) : ?>
				<?php
				$slug   = isset( $lang['slug'] ) ? $lang['slug'] : '';
				$label  = 'en' === $slug ? 'EN' : ( 'ar' === $slug ? 'AR' : strtoupper( $slug ) );
				$locale = isset( $lang['locale'] ) ? $lang['locale'] : $slug;
				?>
				<li class="lodd-lang-switcher__item">
					<?php if ( ! empty( $lang['current_lang'] ) ) : ?>
						<span class="lodd-lang-switcher__current" lang="<?php echo esc_attr( $locale ); ?>" aria-current="true"><?php echo esc_html( $label ); ?></span>
					<?php else : ?>
						<a
							class="lodd-lang-switcher__link"
							href="<?php echo esc_url( $lang['url'] ); ?>"
							lang="<?php echo esc_attr( $locale ); ?>"
							hreflang="<?php echo esc_attr( $slug ); ?>"
						>
							<?php echo esc_html( $label ); ?>
						</a>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<?php
}

/**
 * Remind admins when Polylang default is not English (theme expects EN primary, AR translations).
 */
function lodd_polylang_default_language_admin_notice() {
	if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( ! function_exists( 'pll_default_language' ) ) {
		return;
	}

	if ( 'en' === pll_default_language() ) {
		return;
	}

	$languages_url = admin_url( 'admin.php?page=mlang' );
	?>
	<div class="notice notice-warning">
		<p>
			<strong><?php esc_html_e( 'LODD theme:', 'lodd-theme' ); ?></strong>
			<?php
			echo esc_html__(
				'Polylang’s default language should be English. Existing content is the English version; add Arabic as translations.',
				'lodd-theme'
			);
			?>
			<a href="<?php echo esc_url( $languages_url ); ?>"><?php esc_html_e( 'Open Languages', 'lodd-theme' ); ?></a>
			<?php esc_html_e( 'and use “Set default” on English. Also set Settings → General → Site Language to English.', 'lodd-theme' ); ?>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'lodd_polylang_default_language_admin_notice' );

/**
 * Remind admins when Polylang is not using directory URLs (/ and /ar/).
 */
function lodd_polylang_home_url_admin_notice() {
	if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( ! function_exists( 'PLL' ) ) {
		return;
	}

	$options = PLL()->options;
	$force   = isset( $options['force_lang'] ) ? (int) $options['force_lang'] : 0;
	$hide    = ! empty( $options['hide_default'] );

	// Expected: language code in URL path + hide default language (EN=/ AR=/ar/).
	if ( 1 === $force && $hide ) {
		return;
	}

	$url_settings = admin_url( 'admin.php?page=mlang&tab=urls' );
	?>
	<div class="notice notice-info">
		<p>
			<strong><?php esc_html_e( 'LODD theme:', 'lodd-theme' ); ?></strong>
			<?php
			echo esc_html__(
				'For English at / and Arabic at /ar/, set Polylang → Settings → URL modifications to “The language is set from the directory name in pretty permalinks”, and enable “Hide URL language information for default language”.',
				'lodd-theme'
			);
			?>
			<a href="<?php echo esc_url( $url_settings ); ?>"><?php esc_html_e( 'Open URL settings', 'lodd-theme' ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'lodd_polylang_home_url_admin_notice' );