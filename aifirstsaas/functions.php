<?php
/**
 * AI First SaaS theme — bootstrap.
 *
 * Classic PHP theme that provides the chrome around the AI First SaaS
 * Directory plugin. All content templates live in the plugin; this
 * theme owns the header, drawer, footer and color tokens.
 *
 * @package AIFirstSaaS
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

define( 'AIFIRSTSAAS_THEME_VERSION', '1.4.0' );

if ( ! function_exists( 'aifirstsaas_setup' ) ) {
	/**
	 * Theme supports and nav menu locations.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	function aifirstsaas_setup() {
		load_theme_textdomain( 'aifirstsaas', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support(
			'html5',
			array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
		);
		add_theme_support( 'custom-logo', array(
			'height'      => 32,
			'width'       => 160,
			'flex-width'  => true,
			'flex-height' => true,
		) );
		add_theme_support( 'responsive-embeds' );

		add_image_size( 'aifirst-hero', 1200, 400, true );

		register_nav_menus( array(
			'primary'        => __( 'Primary (header)', 'aifirstsaas' ),
			'mobile'         => __( 'Mobile drawer', 'aifirstsaas' ),
			'footer-explore' => __( 'Footer — Explore', 'aifirstsaas' ),
			'footer-learn'   => __( 'Footer — Learn', 'aifirstsaas' ),
			'footer-about'   => __( 'Footer — About', 'aifirstsaas' ),
			'footer-legal'   => __( 'Footer — Legal', 'aifirstsaas' ),
		) );
	}
}
add_action( 'after_setup_theme', 'aifirstsaas_setup' );

/**
 * Enqueue theme styles and scripts.
 *
 * The plugin owns `aifirst-public` CSS, `aifirst-inter` font, Alpine
 * and `aifirst-public` JS on its own screens. On non-plugin screens
 * (home when the plugin isn't opted in, pages, blog, search, 404) the
 * theme still needs Inter and Alpine for its header/drawer, so it
 * enqueues them under the same handles — WP dedupes by handle.
 *
 * @since 1.0.0
 * @return void
 */
function aifirstsaas_enqueue_assets() {
	// Inter + Space Grotesk (wordmark font from the Stack Logo System).
	wp_enqueue_style(
		'aifirst-inter',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap',
		array(),
		null
	);

	// Theme stylesheet.
	wp_enqueue_style(
		'aifirstsaas-theme',
		get_stylesheet_uri(),
		array( 'aifirst-inter' ),
		AIFIRSTSAAS_THEME_VERSION
	);

	// Alpine — only register if the plugin hasn't already. Same handle.
	if ( ! wp_script_is( 'alpinejs', 'registered' ) && ! wp_script_is( 'alpinejs', 'enqueued' ) ) {
		wp_enqueue_script(
			'alpinejs',
			'https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js',
			array(),
			'3.14.1',
			true
		);
		add_filter( 'script_loader_tag', 'aifirstsaas_defer_alpine', 10, 2 );
	}

	// Theme JS — drawer Alpine factory + newsletter form handler.
	wp_enqueue_script(
		'aifirstsaas-theme',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		AIFIRSTSAAS_THEME_VERSION,
		true
	);
	wp_localize_script(
		'aifirstsaas-theme',
		'AIFirstSaaSTheme',
		array(
			'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
			'subAction' => 'aifirst_subscribe',
			'subNonce'  => wp_create_nonce( 'aifirst_subscribe' ),
			'i18n'      => array(
				'subscribing' => __( 'Subscribing…', 'aifirstsaas' ),
				'subscribe'   => __( 'Subscribe', 'aifirstsaas' ),
				'ok'          => __( '✓ Subscribed — check your inbox.', 'aifirstsaas' ),
				'err'         => __( 'Sorry — that did not work. Try again?', 'aifirstsaas' ),
				'closeMenu'   => __( 'Close menu', 'aifirstsaas' ),
				'openMenu'    => __( 'Open menu', 'aifirstsaas' ),
			),
		)
	);

	if ( is_singular( 'post' ) ) {
		wp_enqueue_script(
			'aifirstsaas-single-post',
			get_template_directory_uri() . '/assets/js/single-post.js',
			array(),
			AIFIRSTSAAS_THEME_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'aifirstsaas_enqueue_assets' );

/**
 * Add `defer` to Alpine when the theme is the one registering it.
 *
 * @since 1.0.0
 * @param string $tag    Script tag.
 * @param string $handle Script handle.
 * @return string
 */
function aifirstsaas_defer_alpine( $tag, $handle ) {
	if ( 'alpinejs' === $handle && false === strpos( $tag, ' defer' ) ) {
		$tag = str_replace( ' src=', ' defer src=', $tag );
	}
	return $tag;
}

/**
 * Mark the body so the plugin's floating theme-toggle pill is hidden.
 *
 * Also exposes a `has-plugin-templates` class on plugin-owned screens.
 *
 * @since 1.0.0
 * @param string[] $classes Body classes.
 * @return string[]
 */
function aifirstsaas_body_classes( $classes ) {
	$classes[] = 'has-theme-header-toggle';

	if ( is_singular( array( 'aifirst_tool', 'aifirst_comparison' ) )
		|| is_post_type_archive( 'aifirst_tool' )
		|| is_tax( array( 'aifirst_category', 'aifirst_feature' ) ) ) {
		$classes[] = 'has-plugin-templates';
	}

	return $classes;
}
add_filter( 'body_class', 'aifirstsaas_body_classes' );

/**
 * Default primary-nav items so the theme is usable before the admin
 * builds a menu in Appearance → Menus. Renders a flat <ul> matching
 * the markup wp_nav_menu would emit, so styling stays consistent.
 *
 * @since 1.0.0
 * @return void
 */
function aifirstsaas_default_primary_nav() {
	$items = array(
		'tools'      => array( 'label' => __( 'Tools', 'aifirstsaas' ),      'url' => home_url( '/tools/' ) ),
		'categories' => array( 'label' => __( 'Categories', 'aifirstsaas' ), 'url' => home_url( '/categories/' ) ),
		'features'   => array( 'label' => __( 'AI Features', 'aifirstsaas' ), 'url' => home_url( '/ai-features/' ) ),
		'compare'    => array( 'label' => __( 'Compare', 'aifirstsaas' ),    'url' => home_url( '/compare/' ) ),
		'radar'      => array( 'label' => __( 'Radar', 'aifirstsaas' ),      'url' => home_url( '/ai-radar/' ) ),
		'blog'       => array( 'label' => __( 'Blog', 'aifirstsaas' ),       'url' => home_url( '/blog/' ) ),
		'submit'     => array( 'label' => __( 'Submit', 'aifirstsaas' ),     'url' => home_url( '/submit/' ) ),
	);
	echo '<ul class="aifirst-nav-list">';
	foreach ( $items as $key => $it ) {
		printf(
			'<li class="menu-item menu-item-%1$s"><a href="%2$s">%3$s</a></li>',
			esc_attr( $key ),
			esc_url( $it['url'] ),
			esc_html( $it['label'] )
		);
	}
	echo '</ul>';
}

/**
 * Social link SVG icons — keyed by slug.
 *
 * @since 1.3.0
 * @return array<string,string>
 */
function aifirstsaas_social_svgs() {
	return array(
		'x'              => '<svg viewBox="0 0 24 24" aria-hidden="true" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231L18.244 2.25Zm-1.161 17.52h1.833L7.084 4.126H5.117L17.083 19.77Z"/></svg>',
		'github'         => '<svg viewBox="0 0 24 24" aria-hidden="true" fill="currentColor"><path d="M12 .5C5.73.5.98 5.24.98 11.52c0 4.86 3.15 8.98 7.52 10.44.55.1.75-.24.75-.53v-1.85c-3.06.67-3.71-1.47-3.71-1.47-.5-1.28-1.23-1.62-1.23-1.62-1.01-.69.08-.68.08-.68 1.12.08 1.71 1.15 1.71 1.15.99 1.7 2.6 1.21 3.24.93.1-.72.39-1.21.71-1.49-2.44-.28-5.01-1.22-5.01-5.45 0-1.21.43-2.19 1.14-2.96-.11-.28-.49-1.41.11-2.94 0 0 .94-.3 3.07 1.13.89-.25 1.85-.37 2.8-.37s1.91.13 2.8.37c2.13-1.43 3.07-1.13 3.07-1.13.6 1.53.22 2.66.11 2.94.71.77 1.14 1.75 1.14 2.96 0 4.24-2.58 5.17-5.03 5.44.4.34.76 1.02.76 2.06v3.05c0 .3.2.65.76.53 4.37-1.46 7.52-5.58 7.52-10.44C23.02 5.24 18.27.5 12 .5Z"/></svg>',
		'rss'            => '<svg viewBox="0 0 24 24" aria-hidden="true" fill="currentColor"><path d="M6.18 15.64a2.18 2.18 0 1 1 0 4.36 2.18 2.18 0 0 1 0-4.36ZM4 4.44A15.56 15.56 0 0 1 19.56 20h-2.83A12.73 12.73 0 0 0 4 7.27V4.44Zm0 5.66A9.9 9.9 0 0 1 13.9 20h-2.83A7.07 7.07 0 0 0 4 12.93V10.1Z"/></svg>',
		'facebook'       => '<svg viewBox="0 0 24 24" aria-hidden="true" fill="currentColor"><path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047v-2.66c0-3.025 1.792-4.697 4.533-4.697 1.312 0 2.686.236 2.686.236v2.971H15.83c-1.491 0-1.956.93-1.956 1.886v2.264h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073Z"/></svg>',
		'facebook-group' => '<svg viewBox="0 0 24 24" aria-hidden="true" fill="currentColor"><path d="M16.5 6a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Zm5 2a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0ZM2.5 8a2.5 2.5 0 1 0 5 0 2.5 2.5 0 0 0-5 0Zm3.496 5.002C6.546 11.839 7.916 11 9.5 11h7c1.584 0 2.954.839 3.504 2.002C20.554 14.166 21 15.541 21 17v1a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1v-1c0-1.459.446-2.834.996-3.998ZM22 13c.364 0 .706.063 1.03.174C23.656 14.21 24 15.472 24 17v1a1 1 0 0 1-1 1h-1.5v-1c0-1.788-.538-3.432-1.337-4.71A3.014 3.014 0 0 1 22 13ZM2 13c.593 0 1.144.106 1.587.29C2.788 14.568 2.25 16.212 2.25 18v1H1a1 1 0 0 1-1-1v-1c0-1.528.344-2.79.97-3.826A3.086 3.086 0 0 1 2 13Z"/></svg>',
		'instagram'      => '<svg viewBox="0 0 24 24" aria-hidden="true" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.17.054 1.97.24 2.428.403a4.088 4.088 0 0 1 1.513.986c.464.464.77.934.986 1.513.163.458.35 1.258.403 2.428.058 1.266.07 1.646.07 4.85s-.012 3.584-.07 4.85c-.054 1.17-.24 1.97-.403 2.428a4.088 4.088 0 0 1-.986 1.513 4.088 4.088 0 0 1-1.513.986c-.458.163-1.258.35-2.428.403-1.266.058-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.17-.054-1.97-.24-2.428-.403a4.088 4.088 0 0 1-1.513-.986 4.088 4.088 0 0 1-.986-1.513c-.163-.458-.35-1.258-.403-2.428C2.175 15.584 2.163 15.204 2.163 12s.012-3.584.07-4.85c.054-1.17.24-1.97.403-2.428a4.088 4.088 0 0 1 .986-1.513A4.088 4.088 0 0 1 5.135 2.223c.458-.163 1.258-.35 2.428-.403C8.829 2.175 9.209 2.163 12 2.163ZM12 0C8.741 0 8.333.014 7.053.072 5.775.13 4.902.333 4.14.63a5.876 5.876 0 0 0-2.126 1.384A5.876 5.876 0 0 0 .63 4.14C.333 4.902.13 5.775.072 7.053.014 8.333 0 8.741 0 12s.014 3.667.072 4.947c.058 1.278.261 2.15.558 2.913a5.876 5.876 0 0 0 1.384 2.126A5.876 5.876 0 0 0 4.14 23.37c.763.297 1.635.5 2.913.558C8.333 23.986 8.741 24 12 24s3.667-.014 4.947-.072c1.278-.058 2.15-.261 2.913-.558a6.129 6.129 0 0 0 3.51-3.51c.297-.763.5-1.635.558-2.913C23.986 15.667 24 15.259 24 12s-.014-3.667-.072-4.947c-.058-1.278-.261-2.15-.558-2.913a5.876 5.876 0 0 0-1.384-2.126A5.876 5.876 0 0 0 19.86.63C19.098.333 18.225.13 16.947.072 15.667.014 15.259 0 12 0Zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324ZM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8Zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881Z"/></svg>',
		'youtube'        => '<svg viewBox="0 0 24 24" aria-hidden="true" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.546 12 3.546 12 3.546s-7.505 0-9.377.504A3.016 3.016 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.504 9.376.504 9.376.504s7.505 0 9.377-.504a3.016 3.016 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814ZM9.545 15.568V8.432L15.818 12l-6.273 3.568Z"/></svg>',
	);
}

/**
 * Social links for the footer bottom row (X, GitHub, RSS).
 *
 * Reads URLs from the Customizer; falls back to hardcoded defaults.
 *
 * @since 1.0.0
 * @since 1.3.0 Reads from Customizer.
 * @return array<int,array{label:string,url:string,svg:string}>
 */
function aifirstsaas_social_links() {
	$svgs = aifirstsaas_social_svgs();

	$links = array(
		array(
			'label' => __( 'AI First SaaS on X', 'aifirstsaas' ),
			'url'   => get_theme_mod( 'aifirstsaas_social_x', 'https://x.com/aifirstsaas' ),
			'svg'   => $svgs['x'],
		),
		array(
			'label' => __( 'AI First SaaS on GitHub', 'aifirstsaas' ),
			'url'   => get_theme_mod( 'aifirstsaas_social_github', 'https://github.com/aifirstsaas' ),
			'svg'   => $svgs['github'],
		),
		array(
			'label' => __( 'RSS Feed', 'aifirstsaas' ),
			'url'   => get_theme_mod( 'aifirstsaas_social_rss', home_url( '/feed/' ) ),
			'svg'   => $svgs['rss'],
		),
	);

	return array_filter( $links, function ( $link ) {
		return ! empty( $link['url'] );
	} );
}

/**
 * "Follow us" social links for the footer social nav block.
 *
 * Returns the four primary social channels with visible labels.
 * Reads URLs from the Customizer; falls back to hardcoded defaults.
 *
 * @since 1.3.0
 * @return array<int,array{key:string,label:string,aria:string,url:string,svg:string}>
 */
function aifirstsaas_follow_links() {
	$svgs = aifirstsaas_social_svgs();

	$links = array(
		array(
			'key'   => 'fb-page',
			'label' => __( 'Page', 'aifirstsaas' ),
			'aria'  => __( 'AI First SaaS on Facebook', 'aifirstsaas' ),
			'url'   => get_theme_mod( 'aifirstsaas_social_facebook', 'https://www.facebook.com/AIFirstSaaS' ),
			'svg'   => $svgs['facebook'],
		),
		array(
			'key'   => 'fb-group',
			'label' => __( 'Community', 'aifirstsaas' ),
			'aria'  => __( 'AI First SaaS Facebook Community', 'aifirstsaas' ),
			'url'   => get_theme_mod( 'aifirstsaas_social_facebook_group', 'https://www.facebook.com/groups/aifirstsaas' ),
			'svg'   => $svgs['facebook-group'],
		),
		array(
			'key'   => 'instagram',
			'label' => __( 'Instagram', 'aifirstsaas' ),
			'aria'  => __( 'AI First SaaS on Instagram', 'aifirstsaas' ),
			'url'   => get_theme_mod( 'aifirstsaas_social_instagram', 'https://www.instagram.com/aifirstsaas/' ),
			'svg'   => $svgs['instagram'],
		),
		array(
			'key'   => 'youtube',
			'label' => __( 'YouTube', 'aifirstsaas' ),
			'aria'  => __( 'AI First SaaS on YouTube', 'aifirstsaas' ),
			'url'   => get_theme_mod( 'aifirstsaas_social_youtube', 'https://www.youtube.com/@AIFirstSaaS' ),
			'svg'   => $svgs['youtube'],
		),
	);

	return array_filter( $links, function ( $link ) {
		return ! empty( $link['url'] );
	} );
}

/**
 * Register Customizer settings for social links.
 *
 * Appearance > Customize > Social Links.
 *
 * @since 1.3.0
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 * @return void
 */
function aifirstsaas_customizer_social( $wp_customize ) {
	$wp_customize->add_section( 'aifirstsaas_social', array(
		'title'    => __( 'Social Links', 'aifirstsaas' ),
		'priority' => 160,
	) );

	$fields = array(
		'aifirstsaas_social_facebook'       => array(
			'label'   => __( 'Facebook Page URL', 'aifirstsaas' ),
			'default' => 'https://www.facebook.com/AIFirstSaaS',
		),
		'aifirstsaas_social_facebook_group' => array(
			'label'   => __( 'Facebook Group URL', 'aifirstsaas' ),
			'default' => 'https://www.facebook.com/groups/aifirstsaas',
		),
		'aifirstsaas_social_instagram'      => array(
			'label'   => __( 'Instagram URL', 'aifirstsaas' ),
			'default' => 'https://www.instagram.com/aifirstsaas/',
		),
		'aifirstsaas_social_youtube'        => array(
			'label'   => __( 'YouTube URL', 'aifirstsaas' ),
			'default' => 'https://www.youtube.com/@AIFirstSaaS',
		),
		'aifirstsaas_social_x'              => array(
			'label'   => __( 'X (Twitter) URL', 'aifirstsaas' ),
			'default' => 'https://x.com/aifirstsaas',
		),
		'aifirstsaas_social_github'         => array(
			'label'   => __( 'GitHub URL', 'aifirstsaas' ),
			'default' => 'https://github.com/aifirstsaas',
		),
		'aifirstsaas_social_rss'            => array(
			'label'   => __( 'RSS Feed URL', 'aifirstsaas' ),
			'default' => home_url( '/feed/' ),
		),
	);

	$priority = 10;
	foreach ( $fields as $id => $field ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $field['default'],
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( $id, array(
			'label'    => $field['label'],
			'section'  => 'aifirstsaas_social',
			'type'     => 'url',
			'priority' => $priority,
		) );
		$priority += 10;
	}
}
add_action( 'customize_register', 'aifirstsaas_customizer_social' );

/**
 * Stacked-cards logo mark (SVG). Uses CSS custom properties for fills
 * so dark-mode inverts automatically via the --logo-* tokens.
 *
 * @since 1.0.1
 * @param int $size Width/height in px (default 28 for the header).
 * @return string Inline SVG markup.
 */
function aifirstsaas_logo_mark( $size = 28 ) {
	return '<svg class="aifirst-logo-mark" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">'
		. '<rect x="8" y="46" width="52" height="26" rx="7" fill="var(--logo-card-bottom)"/>'
		. '<rect x="14" y="32" width="52" height="26" rx="7" fill="var(--logo-card-middle)"/>'
		. '<rect x="20" y="18" width="52" height="26" rx="7" fill="var(--logo-card-top)"/>'
		. '<path d="M60 6 C61.4 18,65 21.6,77 23 C65 24.4,61.4 28,60 40 C58.6 28,55 24.4,43 23 C55 21.6,58.6 18,60 6Z" fill="var(--logo-spark)"/>'
		. '</svg>';
}

/**
 * Styled wordmark "AIFirstSaaS" with the accent span on "First".
 *
 * @since 1.0.1
 * @return string HTML markup.
 */
function aifirstsaas_wordmark() {
	return '<span class="aifirst-wordmark">AI<span class="aifirst-wm-accent">First</span>SaaS</span>';
}

/**
 * Estimated reading time for the current post.
 *
 * @since 1.0.2
 * @return string e.g. "4 min read".
 */
function aifirstsaas_read_time() {
	$words   = str_word_count( wp_strip_all_tags( get_the_content() ) );
	$minutes = max( 1, (int) ceil( $words / 230 ) );
	/* translators: %d: number of minutes */
	return sprintf( _n( '%d min read', '%d min read', $minutes, 'aifirstsaas' ), $minutes );
}

/**
 * Render the nav list for a theme location, with a sensible fallback.
 *
 * @since 1.0.0
 * @param string $location Theme location.
 * @param array  $fallback  Fallback items [label,url].
 * @return void
 */
function aifirstsaas_footer_menu( $location, $fallback ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu( array(
			'theme_location' => $location,
			'container'      => false,
			'depth'          => 1,
			'fallback_cb'    => false,
			'items_wrap'     => '<ul>%3$s</ul>',
		) );
		return;
	}
	echo '<ul>';
	foreach ( $fallback as $it ) {
		printf(
			'<li><a href="%s">%s</a></li>',
			esc_url( $it['url'] ),
			esc_html( $it['label'] )
		);
	}
	echo '</ul>';
}

/**
 * Related posts query — same primary category, excluding current.
 *
 * @since 1.1.0
 * @param int $post_id Current post ID.
 * @param int $count   Number of posts to return.
 * @return WP_Query
 */
function aifirstsaas_related_posts( $post_id, $count = 3 ) {
	$cats = wp_get_post_categories( $post_id, array( 'fields' => 'ids' ) );

	return new WP_Query( array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $count,
		'post__not_in'        => array( $post_id ),
		'category__in'        => $cats,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
}

/**
 * Shortcode: [key_takeaways] … bullet content … [/key_takeaways]
 *
 * @since 1.1.0
 */
function aifirstsaas_key_takeaways_shortcode( $atts, $content = '' ) {
	$atts  = shortcode_atts( array( 'title' => __( 'Key Takeaways', 'aifirstsaas' ) ), $atts, 'key_takeaways' );
	$title = $atts['title'];

	return '<div class="aifirst-sp__takeaways">'
		. '<div class="aifirst-sp__takeaways-title">' . esc_html( $title ) . '</div>'
		. do_shortcode( wpautop( $content ) )
		. '</div>';
}
add_shortcode( 'key_takeaways', 'aifirstsaas_key_takeaways_shortcode' );

/**
 * Shortcode: [callout type="info|warning|note"] … [/callout]
 *
 * @since 1.1.0
 */
function aifirstsaas_callout_shortcode( $atts, $content = '' ) {
	$atts  = shortcode_atts( array( 'type' => 'info' ), $atts, 'callout' );
	$type  = sanitize_key( $atts['type'] );
	$valid = array( 'info', 'warning', 'note' );
	if ( ! in_array( $type, $valid, true ) ) {
		$type = 'info';
	}

	return '<div class="aifirst-sp__callout aifirst-sp__callout--' . $type . '">'
		. do_shortcode( wpautop( $content ) )
		. '</div>';
}
add_shortcode( 'callout', 'aifirstsaas_callout_shortcode' );

/**
 * Shortcode: [methodology] … collapsed content … [/methodology]
 *
 * @since 1.1.0
 */
function aifirstsaas_methodology_shortcode( $atts, $content = '' ) {
	$atts  = shortcode_atts( array( 'title' => __( 'Methodology', 'aifirstsaas' ) ), $atts, 'methodology' );
	$title = $atts['title'];

	return '<details class="aifirst-sp__methodology">'
		. '<summary>' . esc_html( $title ) . '</summary>'
		. '<div class="aifirst-sp__methodology-body">'
		. do_shortcode( wpautop( $content ) )
		. '</div></details>';
}
add_shortcode( 'methodology', 'aifirstsaas_methodology_shortcode' );

/**
 * Related tools in the same primary category, ordered by maturity score.
 *
 * @since 1.2.0
 * @param int          $tool_id     Current tool post ID.
 * @param WP_Term|null $primary_cat Primary aifirst_category term.
 * @param int          $count       Number of tools to return.
 * @return WP_Query|null
 */
function aifirstsaas_related_tools( $tool_id, $primary_cat = null, $count = 5 ) {
	if ( ! $primary_cat || is_wp_error( $primary_cat ) ) {
		return null;
	}

	return new WP_Query( array(
		'post_type'      => 'aifirst_tool',
		'post_status'    => 'publish',
		'posts_per_page' => $count,
		'post__not_in'   => array( $tool_id ),
		'tax_query'      => array( array(
			'taxonomy' => 'aifirst_category',
			'field'    => 'term_id',
			'terms'    => $primary_cat->term_id,
		) ),
		'meta_key'       => '_aifirst_maturity_score',
		'orderby'        => 'meta_value_num',
		'order'          => 'DESC',
		'no_found_rows'  => true,
	) );
}

/**
 * Comparison pages where a given tool appears.
 *
 * Searches aifirst_comparison posts whose meta references this tool.
 * Returns an array of post IDs.
 *
 * @since 1.2.0
 * @param int $tool_id Tool post ID.
 * @return int[]
 */
function aifirstsaas_tool_comparisons( $tool_id ) {
	$query = new WP_Query( array(
		'post_type'      => 'aifirst_comparison',
		'post_status'    => 'publish',
		'posts_per_page' => 20,
		'fields'         => 'ids',
		'meta_query'     => array(
			'relation' => 'OR',
			array(
				'key'   => '_aifirst_compare_tool_a',
				'value' => $tool_id,
			),
			array(
				'key'   => '_aifirst_compare_tool_b',
				'value' => $tool_id,
			),
		),
		'no_found_rows'  => true,
	) );

	return $query->posts;
}

/**
 * Preconnect and dns-prefetch hints for third-party hosts (B8).
 *
 * @since 1.2.0
 * @return void
 */
function aifirstsaas_resource_hints() {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	echo '<link rel="dns-prefetch" href="https://www.googletagmanager.com">' . "\n";
	echo '<link rel="dns-prefetch" href="https://www.google-analytics.com">' . "\n";
}
add_action( 'wp_head', 'aifirstsaas_resource_hints', 2 );

/**
 * Add crossorigin to Google Fonts link tag (B10).
 *
 * The URL already includes display=swap. This adds the crossorigin
 * attribute so the preconnect hint is effective.
 *
 * @since 1.2.0
 * @param string $tag    Link tag.
 * @param string $handle Style handle.
 * @return string
 */
function aifirstsaas_fonts_crossorigin( $tag, $handle ) {
	if ( 'aifirst-inter' === $handle && false === strpos( $tag, 'crossorigin' ) ) {
		$tag = str_replace( "media='all'", "media='all' crossorigin", $tag );
	}
	return $tag;
}
add_filter( 'style_loader_tag', 'aifirstsaas_fonts_crossorigin', 10, 2 );

/**
 * Custom archive titles for SEO (B12).
 *
 * @since 1.2.0
 * @return string
 */
function aifirstsaas_archive_title() {
	if ( is_post_type_archive( 'aifirst_tool' ) ) {
		$count = wp_count_posts( 'aifirst_tool' );
		$total = isset( $count->publish ) ? (int) $count->publish : 0;
		return sprintf(
			/* translators: %d: number of tracked tools */
			__( 'All AI-First SaaS Tools (%d Tracked)', 'aifirstsaas' ),
			$total
		);
	}

	if ( is_post_type_archive( 'aifirst_comparison' ) ) {
		return __( 'Compare AI Features Across SaaS Tools', 'aifirstsaas' );
	}

	return wp_strip_all_tags( get_the_archive_title() );
}

/**
 * Tools that do NOT have a given feature.
 *
 * Returns aifirst_tool posts that are not tagged with the given
 * aifirst_feature term. Capped at 20 results.
 *
 * @since 1.2.0
 * @param int $feature_term_id Feature term ID.
 * @return WP_Query|null
 */
function aifirstsaas_tools_without_feature( $feature_term_id ) {
	$with_ids = get_posts( array(
		'post_type'      => 'aifirst_tool',
		'post_status'    => 'publish',
		'posts_per_page' => 200,
		'fields'         => 'ids',
		'tax_query'      => array( array(
			'taxonomy' => 'aifirst_feature',
			'field'    => 'term_id',
			'terms'    => $feature_term_id,
		) ),
	) );

	if ( empty( $with_ids ) ) {
		$with_ids = array( 0 );
	}

	return new WP_Query( array(
		'post_type'      => 'aifirst_tool',
		'post_status'    => 'publish',
		'posts_per_page' => 20,
		'post__not_in'   => $with_ids,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	) );
}

/* -------------------------------------------------------------------------- *
 * Template override health checks (v1.4.0)
 * -------------------------------------------------------------------------- */

/**
 * List of template overrides that belong in the aifirst/ subfolder.
 *
 * @since 1.4.0
 * @return string[]
 */
function aifirstsaas_expected_overrides() {
	return array(
		'single-aifirst_tool.php',
		'taxonomy-aifirst_category.php',
		'taxonomy-aifirst_feature.php',
		'archive-aifirst_tool.php',
	);
}

/**
 * Admin notice: warn if template overrides sit at theme root instead of aifirst/.
 *
 * @since 1.4.0
 * @return void
 */
function aifirstsaas_validate_template_overrides() {
	$theme_dir = get_template_directory();
	$patterns  = array( 'single-aifirst_*.php', 'taxonomy-aifirst_*.php', 'archive-aifirst_*.php' );
	$misplaced = array();

	foreach ( $patterns as $pattern ) {
		foreach ( glob( $theme_dir . '/' . $pattern ) as $file ) {
			$misplaced[] = basename( $file );
		}
	}

	if ( empty( $misplaced ) ) {
		return;
	}

	printf(
		'<div class="notice notice-error"><p><strong>%s</strong> %s</p><p><code>%s</code></p></div>',
		esc_html__( 'AI First SaaS Theme:', 'aifirstsaas' ),
		esc_html__( 'Template override files found at theme root. The plugin loads overrides from the aifirst/ subfolder. Files at root will NOT be used. Please move these files into the aifirst/ subfolder:', 'aifirstsaas' ),
		esc_html( implode( ', ', $misplaced ) )
	);
}
add_action( 'admin_notices', 'aifirstsaas_validate_template_overrides' );

/**
 * Parse "Compatible with" DocBlock headers from template overrides and
 * check each constraint against the active plugin version.
 *
 * @since 1.4.0
 * @return string[] Warning strings for templates whose constraints fail.
 */
function aifirstsaas_check_template_compat() {
	if ( ! defined( 'AIFIRST_DIRECTORY_VERSION' ) ) {
		return array();
	}

	$plugin_ver = AIFIRST_DIRECTORY_VERSION;
	$theme_dir  = get_template_directory();
	$warnings   = array();

	foreach ( aifirstsaas_expected_overrides() as $file ) {
		$path = $theme_dir . '/aifirst/' . $file;
		if ( ! file_exists( $path ) ) {
			continue;
		}

		$data = get_file_data( $path, array( 'compatible_with' => 'Compatible with' ) );
		if ( empty( $data['compatible_with'] ) ) {
			continue;
		}

		$compat = preg_replace( '/^[a-z0-9_-]+\s+/i', '', $data['compatible_with'] );
		$ok     = true;

		foreach ( array_map( 'trim', explode( ',', $compat ) ) as $constraint ) {
			if ( preg_match( '/^([><=!]+)\s*(.+)$/', $constraint, $m ) ) {
				if ( ! version_compare( $plugin_ver, trim( $m[2] ), $m[1] ) ) {
					$ok = false;
					break;
				}
			}
		}

		if ( ! $ok ) {
			$warnings[] = $file . ' (expects ' . $data['compatible_with'] . ')';
		}
	}

	return $warnings;
}

/**
 * Admin notice: warn when template DocBlock compatibility constraints
 * don't match the active plugin version.
 *
 * @since 1.4.0
 * @return void
 */
function aifirstsaas_check_template_versions() {
	$warnings = aifirstsaas_check_template_compat();
	if ( empty( $warnings ) ) {
		return;
	}

	$plugin_ver = defined( 'AIFIRST_DIRECTORY_VERSION' ) ? AIFIRST_DIRECTORY_VERSION : '?';

	printf(
		'<div class="notice notice-warning"><p><strong>%s</strong> %s (v%s):</p><ul style="list-style:disc;margin-left:20px">%s</ul></div>',
		esc_html__( 'AI First SaaS Theme:', 'aifirstsaas' ),
		esc_html__( 'Template overrides may be incompatible with the active plugin version', 'aifirstsaas' ),
		esc_html( $plugin_ver ),
		implode( '', array_map( function ( $w ) {
			return '<li>' . esc_html( $w ) . '</li>';
		}, $warnings ) )
	);
}
add_action( 'admin_notices', 'aifirstsaas_check_template_versions' );

/**
 * HTML comment identifying which template file rendered the current page.
 *
 * @since 1.4.0
 * @return void
 */
function aifirstsaas_template_indicator() {
	global $template;
	if ( empty( $template ) ) {
		return;
	}
	$theme_dir = get_template_directory();
	$relative  = str_starts_with( $template, $theme_dir )
		? basename( $theme_dir ) . substr( $template, strlen( $theme_dir ) )
		: $template;
	printf( "\n<!-- AIFirst Theme: rendered via %s -->\n", esc_html( $relative ) );
}
add_action( 'wp_footer', 'aifirstsaas_template_indicator', 999 );

/**
 * Custom Customizer control that renders read-only diagnostic HTML.
 *
 * @since 1.4.0
 */
if ( class_exists( 'WP_Customize_Control' ) ) {
	class AIFirstSaaS_Health_Control extends WP_Customize_Control {
		public $type = 'aifirstsaas_health_info';

		public function render_content() {
			if ( ! empty( $this->label ) ) {
				printf( '<span class="customize-control-title">%s</span>', esc_html( $this->label ) );
			}
			if ( ! empty( $this->description ) ) {
				printf( '<div class="description customize-control-description">%s</div>', $this->description );
			}
		}
	}
}

/**
 * Register Customizer section: AI First SaaS — Theme Health.
 *
 * Shows live diagnostics: plugin version, template override status,
 * version compatibility.
 *
 * @since 1.4.0
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 * @return void
 */
function aifirstsaas_customizer_health( $wp_customize ) {
	$wp_customize->add_section( 'aifirstsaas_health', array(
		'title'    => __( 'AI First SaaS: Theme Health', 'aifirstsaas' ),
		'priority' => 200,
	) );

	$theme_dir     = get_template_directory();
	$plugin_active = defined( 'AIFIRST_DIRECTORY_VERSION' );
	$plugin_ver    = $plugin_active ? AIFIRST_DIRECTORY_VERSION : '';

	// --- 1. Companion plugin ------------------------------------------------
	if ( $plugin_active ) {
		$plugin_html = sprintf(
			'<span style="color:#16a34a">&#10003;</span> Active &mdash; v%s',
			esc_html( $plugin_ver )
		);
	} else {
		$plugin_html = '<span style="color:#dc2626">&#10007;</span> '
			. esc_html__( 'Not active. Install and activate the AI First SaaS Directory plugin.', 'aifirstsaas' );
	}

	$wp_customize->add_setting( 'aifirstsaas_health_plugin', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( new AIFirstSaaS_Health_Control(
		$wp_customize,
		'aifirstsaas_health_plugin',
		array(
			'label'       => __( 'Companion Plugin', 'aifirstsaas' ),
			'description' => $plugin_html,
			'section'     => 'aifirstsaas_health',
			'priority'    => 10,
		)
	) );

	// --- 2. Template overrides ----------------------------------------------
	$lines = array();
	foreach ( aifirstsaas_expected_overrides() as $file ) {
		$in_sub  = file_exists( $theme_dir . '/aifirst/' . $file );
		$at_root = file_exists( $theme_dir . '/' . $file );

		if ( $in_sub && ! $at_root ) {
			$lines[] = '<span style="color:#16a34a">&#10003;</span> ' . esc_html( $file );
		} elseif ( $at_root ) {
			$lines[] = '<span style="color:#dc2626">&#10007;</span> ' . esc_html( $file )
				. ' <em>' . esc_html__( '(at root — not loaded!)', 'aifirstsaas' ) . '</em>';
		} else {
			$lines[] = '<span style="color:#a3a3a3">&mdash;</span> ' . esc_html( $file )
				. ' <em>' . esc_html__( '(missing)', 'aifirstsaas' ) . '</em>';
		}
	}

	$wp_customize->add_setting( 'aifirstsaas_health_templates', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( new AIFirstSaaS_Health_Control(
		$wp_customize,
		'aifirstsaas_health_templates',
		array(
			'label'       => __( 'Template Overrides (aifirst/)', 'aifirstsaas' ),
			'description' => '<ul style="margin:4px 0 0;list-style:none;padding:0">'
				. '<li>' . implode( '</li><li>', $lines ) . '</li></ul>',
			'section'     => 'aifirstsaas_health',
			'priority'    => 20,
		)
	) );

	// --- 3. Version compatibility -------------------------------------------
	$compat_warnings = aifirstsaas_check_template_compat();
	if ( ! $plugin_active ) {
		$compat_html = '<span style="color:#a3a3a3">&mdash;</span> '
			. esc_html__( 'Cannot check (plugin not active)', 'aifirstsaas' );
	} elseif ( empty( $compat_warnings ) ) {
		$compat_html = '<span style="color:#16a34a">&#10003;</span> '
			. esc_html__( 'All templates compatible', 'aifirstsaas' );
	} else {
		$compat_html = '<span style="color:#dc2626">&#10007;</span> '
			. esc_html( implode( '; ', $compat_warnings ) );
	}

	$wp_customize->add_setting( 'aifirstsaas_health_compat', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( new AIFirstSaaS_Health_Control(
		$wp_customize,
		'aifirstsaas_health_compat',
		array(
			'label'       => __( 'Version Compatibility', 'aifirstsaas' ),
			'description' => $compat_html,
			'section'     => 'aifirstsaas_health',
			'priority'    => 30,
		)
	) );
}
add_action( 'customize_register', 'aifirstsaas_customizer_health' );
