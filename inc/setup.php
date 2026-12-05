<?php
/**
 * Theme setup, supports, menus, widget areas, asset enqueueing, and presentational SVG helpers.
 *
 * @package MusicDJ_EPK
 */

defined( 'ABSPATH' ) || exit;

/**
 * Set content width prior to theme setup.
 */
function musicdj_epk_set_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'musicdj_epk_content_width', 820 );
}
add_action( 'after_setup_theme', 'musicdj_epk_set_content_width', 0 );

/**
 * Register theme supports, image sizes, and navigation menus.
 */
function musicdj_epk_setup() {
	load_theme_textdomain( 'musicdj-epk', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'custom-header',
		array(
			'width'       => 1440,
			'height'      => 320,
			'flex-width'  => true,
			'flex-height' => true,
			'header-text' => false,
		)
	);

	add_theme_support(
		'custom-background',
		array(
			'default-color' => '0a0a0c',
		)
	);

	add_editor_style( 'assets/css/editor-style.css' );

	set_post_thumbnail_size( 800, 600, true );
	add_image_size( 'musicdj-epk-card', 640, 480, true );
	add_image_size( 'musicdj-epk-thumb', 160, 160, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'musicdj-epk' ),
			'social'  => __( 'Social Links Menu', 'musicdj-epk' ),
			'footer'  => __( 'Footer Navigation', 'musicdj-epk' ),
		)
	);
}
add_action( 'after_setup_theme', 'musicdj_epk_setup' );

/**
 * Register optional classic sidebar widget area.
 */
function musicdj_epk_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Editorial Sidebar', 'musicdj-epk' ),
			'id'            => 'musicdj-epk-sidebar',
			'description'   => __( 'Displayed on blog and archive pages when Left or Right sidebar is selected in MusicDJ EPK Settings.', 'musicdj-epk' ),
			'before_widget' => '<section id="%1$s" class="mdj-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="mdj-widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'musicdj_epk_widgets_init' );

/**
 * Enqueue front-end stylesheets and zero-jQuery deferred vanilla script.
 */
function musicdj_epk_enqueue_assets() {
	wp_enqueue_style(
		'musicdj-epk-theme',
		get_template_directory_uri() . '/assets/css/theme.css',
		array(),
		MUSICDJ_EPK_VERSION
	);

	wp_add_inline_style( 'musicdj-epk-theme', musicdj_epk_build_dynamic_css() );

	wp_enqueue_script(
		'musicdj-epk-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		MUSICDJ_EPK_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_localize_script(
		'musicdj-epk-main',
		'musicdjEpkL10n',
		array(
			'copied'     => __( 'Email copied to clipboard', 'musicdj-epk' ),
			'copyFailed' => __( 'Copy failed — please copy manually', 'musicdj-epk' ),
			'copyLabel'  => __( 'Copy', 'musicdj-epk' ),
			'copiedBtn'  => __( 'Copied', 'musicdj-epk' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'musicdj_epk_enqueue_assets' );

/**
 * Append layout, preset, and surface classes to <body>.
 *
 * @param array<int, string> $classes Existing body classes.
 * @return array<int, string>
 */
function musicdj_epk_body_classes( $classes ) {
	$opts = musicdj_epk_get_options();

	$classes[] = 'mdj-preset-' . sanitize_html_class( $opts['preset'] );
	$classes[] = 'mdj-sidebar-' . sanitize_html_class( $opts['sidebar_position'] );

	if ( ! empty( $opts['borderless'] ) ) {
		$classes[] = 'mdj-borderless';
	}
	if ( ! empty( $opts['ambient_glow'] ) ) {
		$classes[] = 'mdj-ambient-glow';
	}
	if ( musicdj_epk_is_dark_hex( $opts['bg_color'] ) ) {
		$classes[] = 'mdj-scheme-dark';
	} else {
		$classes[] = 'mdj-scheme-light';
	}

	return $classes;
}
add_filter( 'body_class', 'musicdj_epk_body_classes' );

/**
 * Determine whether sidebar should be rendered on the current view.
 *
 * @return bool
 */
function musicdj_epk_has_sidebar() {
	$opts = musicdj_epk_get_options();
	if ( 'none' === $opts['sidebar_position'] ) {
		return false;
	}
	return is_active_sidebar( 'musicdj-epk-sidebar' );
}

/**
 * Safe post title helper with accessible (Untitled) fallback for Theme Unit Test compliance.
 *
 * @param int|WP_Post|null $post Optional post object or ID.
 * @return string
 */
function musicdj_epk_get_post_title( $post = null ) {
	$raw = get_the_title( $post );
	if ( '' === trim( wp_strip_all_tags( (string) $raw ) ) ) {
		return __( '(Untitled)', 'musicdj-epk' );
	}
	return $raw;
}

/**
 * Return strict wp_kses SVG allowlist for inline icons.
 *
 * @return array<string, array<string, bool>>
 */
function musicdj_epk_allowed_svg_tags() {
	return array(
		'svg'      => array(
			'xmlns'           => true,
			'viewbox'         => true,
			'width'           => true,
			'height'          => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
			'class'           => true,
			'aria-hidden'     => true,
			'focusable'       => true,
			'role'            => true,
		),
		'path'     => array(
			'd'               => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
		),
		'circle'   => array(
			'cx'           => true,
			'cy'           => true,
			'r'            => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'rect'     => array(
			'x'            => true,
			'y'            => true,
			'width'        => true,
			'height'       => true,
			'rx'           => true,
			'ry'           => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'line'     => array(
			'x1'           => true,
			'y1'           => true,
			'x2'           => true,
			'y2'           => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'polyline' => array(
			'points'       => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'polygon'  => array(
			'points'       => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
	);
}

/**
 * Return locally bundled inline SVG icon markup.
 *
 * @param string $name Icon key.
 * @return string
 */
function musicdj_epk_icon_svg( $name ) {
	$icons = array(
		'spotify'    => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10"/><path d="M7.5 10.2c3.2-1 6.8-.8 9.6.8"/><path d="M8.3 13.2c2.5-.8 5.4-.6 7.7.6"/><path d="M9.2 16c1.9-.5 4-.4 5.7.5"/></svg>',
		'apple'      => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M9 18V6l11-2v12"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="17.5" cy="16" r="2.5"/></svg>',
		'soundcloud' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10 17h8.2a3.3 3.3 0 0 0 .3-6.6A4.8 4.8 0 0 0 9.4 9"/><line x1="2.5" y1="14" x2="2.5" y2="17"/><line x1="5" y1="12" x2="5" y2="17"/><line x1="7.5" y1="10.5" x2="7.5" y2="17"/></svg>',
		'youtube'    => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2.5" y="5.5" width="19" height="13" rx="3.5"/><polygon points="10,9.5 15.5,12 10,14.5" fill="currentColor" stroke="none"/></svg>',
		'instagram'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r="1" fill="currentColor" stroke="none"/></svg>',
		'tiktok'     => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M14 4v10.5a3.5 3.5 0 1 1-2.6-3.4"/><path d="M14 4c.9 2.3 2.8 3.8 5.2 4"/></svg>',
		'threads'    => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M15.4 12.2c0 2.1-1.3 3.4-3.3 3.4-1.8 0-3-1.1-3-2.6 0-1.4 1.1-2.4 2.8-2.4 1.4 0 2.5.4 3.5 1.1 0-2.5-1.2-3.9-3.4-3.9-1.5 0-2.6.6-3.2 1.7"/></svg>',
		'whatsapp'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20.5 11.7a8.5 8.5 0 0 1-12.6 7.4L3.5 20.5l1.4-4.2a8.5 8.5 0 1 1 15.6-4.6Z"/><path d="M9.4 9.2c.3-.3.7-.3 1 0l.9 1.1c.2.3.2.7 0 1l-.5.6c.6 1 1.4 1.8 2.4 2.4l.6-.5c.3-.2.7-.2 1 0l1.1.9c.3.3.3.7 0 1-.8.8-2.1 1-3.2.4a10.2 10.2 0 0 1-4.1-4.1c-.6-1.1-.4-2.4.4-3.2Z"/></svg>',
		'mail'       => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><polyline points="3,7 12,13 21,7"/></svg>',
		'copy'       => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>',
		'arrow-ur'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="8,7 17,7 17,16"/></svg>',
		'play'       => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true" focusable="false"><polygon points="6,4 20,12 6,20"/></svg>',
		'search'     => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><line x1="20" y1="20" x2="16.2" y2="16.2"/></svg>',
		'menu'       => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="3" y1="7" x2="21" y2="7"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="17" x2="21" y2="17"/></svg>',
		'close'      => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="6" y1="6" x2="18" y2="18"/><line x1="18" y1="6" x2="6" y2="18"/></svg>',
		'disc'       => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2.5"/></svg>',
		'twitter'    => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 4l16 16"/><path d="M20 4L4 20"/></svg>',
		'facebook'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 3h-3a4 4 0 0 0-4 4v3H5v4h3v7h4v-7h3l1-4h-4V7a1 1 0 0 1 1-1h2V3Z"/></svg>',
		'bandcamp'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polygon points="3,17 9,7 21,7 15,17"/></svg>',
		'mixcloud'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6.5 17h10a3.5 3.5 0 0 0 .4-7A5 5 0 0 0 7.2 8.8 3.6 3.6 0 0 0 6.5 17Z"/><path d="M19.5 10.5c1 .9 1.5 2 1.5 3.2"/></svg>',
		'beatport'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="14" r="6"/><path d="M12 8V4l3-1"/><circle cx="12" cy="14" r="2"/></svg>',
		'link'       => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10 13a5 5 0 0 0 7.1 0l2.8-2.8a5 5 0 0 0-7.1-7.1L11.2 4.7"/><path d="M14 11a5 5 0 0 0-7.1 0L4.1 13.8a5 5 0 0 0 7.1 7.1l1.6-1.6"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['link'];
}

/**
 * Infer SVG icon key from a social/platform URL host, with optional menu label fallback
 * for smartlinks (e.g. linktr.ee).
 *
 * @param string $url   Destination URL.
 * @param string $label Optional display label.
 * @return string
 */
function musicdj_epk_detect_icon_from_url( $url, $label = '' ) {
	$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	$host = preg_replace( '/^www\./', '', $host );

	$map = array(
		'spotify.com'    => 'spotify',
		'apple.com'      => 'apple',
		'soundcloud.com' => 'soundcloud',
		'youtube.com'    => 'youtube',
		'youtu.be'       => 'youtube',
		'instagram.com'  => 'instagram',
		'tiktok.com'     => 'tiktok',
		'threads.net'    => 'threads',
		'wa.me'          => 'whatsapp',
		'whatsapp.com'   => 'whatsapp',
		'twitter.com'    => 'twitter',
		'x.com'          => 'twitter',
		'facebook.com'   => 'facebook',
		'fb.com'         => 'facebook',
		'bandcamp.com'   => 'bandcamp',
		'mixcloud.com'   => 'mixcloud',
		'beatport.com'   => 'beatport',
	);

	foreach ( $map as $domain => $icon ) {
		$suffix = '.' . $domain;
		if ( $host === $domain || substr( $host, -strlen( $suffix ) ) === $suffix ) {
			return $icon;
		}
	}

	if ( '' !== trim( (string) $label ) ) {
		$lbl = strtolower( trim( (string) $label ) );
		if ( 'x' === $lbl ) {
			return 'twitter';
		}
		$label_map = array(
			'spotify'    => 'spotify',
			'apple'      => 'apple',
			'soundcloud' => 'soundcloud',
			'youtube'    => 'youtube',
			'instagram'  => 'instagram',
			'tiktok'     => 'tiktok',
			'threads'    => 'threads',
			'whatsapp'   => 'whatsapp',
			'twitter'    => 'twitter',
			'facebook'   => 'facebook',
			'bandcamp'   => 'bandcamp',
			'mixcloud'   => 'mixcloud',
			'beatport'   => 'beatport',
		);
		foreach ( $label_map as $keyword => $icon ) {
			if ( false !== strpos( $lbl, $keyword ) ) {
				return $icon;
			}
		}
	}

	if ( 'linktr.ee' === $host || substr( $host, -10 ) === '.linktr.ee' ) {
		return 'disc';
	}

	return 'link';
}

/**
 * Retrieve resolved social link items from native WordPress Social Links Menu or EPK settings fallback.
 *
 * @return array<int, array<string, string>>
 */
function musicdj_epk_get_social_items() {
	$locations = get_nav_menu_locations();
	$items     = array();

	if ( isset( $locations['social'] ) && $locations['social'] > 0 ) {
		$menu_items = wp_get_nav_menu_items( $locations['social'] );
		if ( is_array( $menu_items ) ) {
			foreach ( $menu_items as $menu_item ) {
				if ( empty( $menu_item->url ) ) {
					continue;
				}
				$items[] = array(
					'label' => $menu_item->title,
					'url'   => $menu_item->url,
					'icon'  => musicdj_epk_detect_icon_from_url( $menu_item->url, $menu_item->title ),
				);
			}
		}
	}

	if ( empty( $items ) ) {
		$opts     = musicdj_epk_get_options();
		$fallback = array(
			array(
				'label' => 'Instagram',
				'url'   => $opts['instagram_url'],
				'icon'  => 'instagram',
			),
			array(
				'label' => 'TikTok',
				'url'   => $opts['tiktok_url'],
				'icon'  => 'tiktok',
			),
			array(
				'label' => 'Threads',
				'url'   => $opts['threads_url'],
				'icon'  => 'threads',
			),
			array(
				'label' => 'YouTube',
				'url'   => $opts['youtube_url'],
				'icon'  => 'youtube',
			),
			array(
				'label' => 'SoundCloud',
				'url'   => $opts['soundcloud_url'],
				'icon'  => 'soundcloud',
			),
			array(
				'label' => 'Spotify',
				'url'   => $opts['spotify_url'],
				'icon'  => 'spotify',
			),
			array(
				'label' => 'Apple Music',
				'url'   => $opts['apple_music_url'],
				'icon'  => 'apple',
			),
		);
		foreach ( $fallback as $entry ) {
			if ( ! empty( $entry['url'] ) ) {
				$items[] = $entry;
			}
		}
	}

	return $items;
}

/**
 * Render native WordPress Social Links Menu with automatic icon inference, falling back
 * to configured EPK social links when no menu is assigned to the 'social' location.
 *
 * @param string $variant Visual style variant ('pill' or 'icon').
 */
function musicdj_epk_render_social_menu( $variant = 'pill' ) {
	$items = musicdj_epk_get_social_items();
	if ( empty( $items ) ) {
		return;
	}

	$svg_allowed = musicdj_epk_allowed_svg_tags();
	$cls         = 'icon' === $variant ? 'mdj-social-list mdj-social-icons' : 'mdj-social-list mdj-social-pills';
	echo '<ul class="' . esc_attr( $cls ) . '">';
	foreach ( $items as $item ) {
		echo '<li>';
		echo '<a href="' . esc_url( $item['url'] ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $item['label'] ) . '">';
		echo wp_kses( musicdj_epk_icon_svg( $item['icon'] ), $svg_allowed );
		if ( 'pill' === $variant ) {
			echo '<span>' . esc_html( $item['label'] ) . '</span>';
		}
		echo '</a>';
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Fallback Primary Navigation when no WordPress menu is assigned.
 */
function musicdj_epk_fallback_nav() {
	$opts      = musicdj_epk_get_options();
	$home_base = ( is_front_page() && ! is_paged() ) ? '' : home_url( '/' );
	echo '<ul class="mdj-nav-menu">';
	if ( ! empty( $opts['epk_enabled'] ) ) {
		echo '<li><a href="' . esc_url( $home_base . '#top' ) . '">' . esc_html__( 'Home', 'musicdj-epk' ) . '</a></li>';
		echo '<li><a href="' . esc_url( $home_base . '#music' ) . '">' . esc_html__( 'Music', 'musicdj-epk' ) . '</a></li>';
		echo '<li><a href="' . esc_url( $home_base . '#about' ) . '">' . esc_html__( 'About', 'musicdj-epk' ) . '</a></li>';
		echo '<li><a href="' . esc_url( $home_base . '#contact' ) . '">' . esc_html__( 'Contact', 'musicdj-epk' ) . '</a></li>';
	} else {
		echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'musicdj-epk' ) . '</a></li>';
		$pages = get_pages(
			array(
				'number'      => 5,
				'sort_column' => 'menu_order,post_title',
				'post_status' => 'publish',
			)
		);
		if ( is_array( $pages ) ) {
			foreach ( $pages as $mdj_page ) {
				echo '<li><a href="' . esc_url( get_permalink( $mdj_page->ID ) ) . '">' . esc_html( musicdj_epk_get_post_title( $mdj_page ) ) . '</a></li>';
			}
		}
	}
	echo '</ul>';
}

/**
 * Resolve the Hero Portrait URL (custom upload or bundled artist portrait).
 *
 * @return string
 */
function musicdj_epk_get_hero_image_url() {
	$opts = musicdj_epk_get_options();
	if ( ! empty( $opts['hero_image'] ) ) {
		return $opts['hero_image'];
	}
	return get_template_directory_uri() . '/assets/images/artist-portrait.webp';
}
