<?php
/**
 * Theme Settings page, 1-click visual presets, EPK content controls, and dynamic CSS token engine.
 *
 * @package MusicDJ_EPK
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return built-in 1-click visual presets with WCAG AA compliant defaults.
 *
 * @return array<string, array<string, mixed>>
 */
function musicdj_epk_get_presets() {
	return array(
		'obsidian-vinyl'   => array(
			'label'        => __( 'Studio Obsidian', 'musicdj-epk' ),
			'description'  => __( 'Matte studio black, bone editorial typography, crimson focal accent.', 'musicdj-epk' ),
			'borderless'   => 0,
			'ambient_glow' => 1,
			'box_radius'   => 6,
			'glass_opacity'=> 88,
			'glass_blur'   => 12,
			'bg_color'     => '#0a0a0c',
			'surface_color'=> '#141418',
			'accent_color' => '#d91e2a',
			'accent_hover' => '#b91620',
			'heading_color'=> '#f5f3ee',
			'text_color'   => '#c9c6be',
			'muted_color'  => '#9b978f',
		),
		'gallery-white'    => array(
			'label'        => __( 'Gallery White', 'musicdj-epk' ),
			'description'  => __( 'Archival warm paper canvas with ink typography and crimson accents.', 'musicdj-epk' ),
			'borderless'   => 0,
			'ambient_glow' => 0,
			'box_radius'   => 6,
			'glass_opacity'=> 100,
			'glass_blur'   => 0,
			'bg_color'     => '#f6f5f1',
			'surface_color'=> '#ffffff',
			'accent_color' => '#c81924',
			'accent_hover' => '#a5131c',
			'heading_color'=> '#101014',
			'text_color'   => '#32323a',
			'muted_color'  => '#5a5a66',
		),
		'liquid-glass'     => array(
			'label'        => __( 'Liquid Glass', 'musicdj-epk' ),
			'description'  => __( 'Smoked translucent studio glass with borderless surfaces and crimson glow.', 'musicdj-epk' ),
			'borderless'   => 1,
			'ambient_glow' => 1,
			'box_radius'   => 8,
			'glass_opacity'=> 22,
			'glass_blur'   => 18,
			'bg_color'     => '#0c0d12',
			'surface_color'=> '#1b1c24',
			'accent_color' => '#d91e2a',
			'accent_hover' => '#b91620',
			'heading_color'=> '#f8f7f4',
			'text_color'   => '#d1cec6',
			'muted_color'  => '#a09c94',
		),
		'monochrome-press' => array(
			'label'        => __( 'Monochrome Press', 'musicdj-epk' ),
			'description'  => __( 'Sharp 0px Swiss press-kit geometry with high-contrast hairline rules.', 'musicdj-epk' ),
			'borderless'   => 0,
			'ambient_glow' => 0,
			'box_radius'   => 0,
			'glass_opacity'=> 100,
			'glass_blur'   => 0,
			'bg_color'     => '#0b0b0d',
			'surface_color'=> '#131317',
			'accent_color' => '#d91e2a',
			'accent_hover' => '#b91620',
			'heading_color'=> '#f5f3ee',
			'text_color'   => '#c7c5be',
			'muted_color'  => '#99968e',
		),
	);
}

/**
 * Return default newline-delimited releases catalog for the Music & Releases section.
 *
 * Format per line:
 * Title | category(single/remix/set) | Format & Genre | Year | Duration | Platform Label | URL
 *
 * @return string
 */
function musicdj_epk_default_releases_raw() {
	$lines = array(
		'DANGERRR | single | Single · Tech House & Jackin\' House | 2026 | 5:53 | YouTube | https://www.youtube.com/watch?v=JJ9bHUXP-ag',
		'SOLITAIRE | single | Single · Groovy Tech House | 2026 | 4:48 | YouTube | https://www.youtube.com/watch?v=XboxHvXDpBs',
		'FEELIN\' | single | Single · Club Groover | 2026 | 5:12 | YouTube | https://www.youtube.com/watch?v=46LyLKiO9Cg',
		'EP "RESONANCE" | single | EP · Featuring EUPHORIA & LOST MY MIND | 2026 | 12:47 | Stream | https://linktr.ee/jenkopalmer',
		'DJ SET — Groovy Disco & Tech House | set | Live Studio Mix | 2026 | 58:00 | YouTube | https://linktr.ee/jenkopalmer',
		'Dua Lipa — Pretty Please (Jenko Palmer Remix) | remix | Club Rework | 2026 | 4:35 | SoundCloud | https://linktr.ee/jenkopalmer',
		'ZHU — Faded (Jenko Palmer Remix) | remix | SoundCloud Exclusive | 2026 | 5:04 | YouTube | https://www.youtube.com/watch?v=45zeGLDitzc',
		'Monkey Loop | single | Featured Studio Session | 2026 | 5:26 | Stream | https://linktr.ee/jenkopalmer',
	);

	return implode( "\n", $lines );
}

/**
 * Parse newline-delimited releases into sanitized structured rows.
 *
 * @param string $raw Raw multiline catalog string.
 * @return array<int, array<string, string>>
 */
function musicdj_epk_parse_releases( $raw ) {
	$items = array();
	$lines = preg_split( '/\r\n|\r|\n/', (string) $raw );
	if ( ! is_array( $lines ) ) {
		return $items;
	}

	$allowed_cats = array( 'single', 'remix', 'set' );

	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '|', $line ) );
		if ( empty( $parts[0] ) ) {
			continue;
		}
		$cat = isset( $parts[1] ) ? strtolower( $parts[1] ) : 'single';
		if ( ! in_array( $cat, $allowed_cats, true ) ) {
			$cat = 'single';
		}

		$items[] = array(
			'title'    => $parts[0],
			'category' => $cat,
			'format'   => isset( $parts[2] ) && '' !== $parts[2] ? $parts[2] : __( 'Original Release', 'musicdj-epk' ),
			'year'     => isset( $parts[3] ) && '' !== $parts[3] ? $parts[3] : '2026',
			'duration' => isset( $parts[4] ) ? $parts[4] : '',
			'platform' => isset( $parts[5] ) && '' !== $parts[5] ? $parts[5] : __( 'Listen', 'musicdj-epk' ),
			'url'      => isset( $parts[6] ) ? esc_url_raw( $parts[6] ) : '',
		);
	}

	return $items;
}

/**
 * Default theme options.
 *
 * @return array<string, mixed>
 */
function musicdj_epk_default_options() {
	$presets = musicdj_epk_get_presets();
	$base    = $presets['obsidian-vinyl'];

	return array(
		// Visual system.
		'preset'                => 'obsidian-vinyl',
		'sidebar_position'      => 'none',
		'borderless'            => $base['borderless'],
		'ambient_glow'          => $base['ambient_glow'],
		'box_radius'            => $base['box_radius'],
		'glass_opacity'         => $base['glass_opacity'],
		'glass_blur'            => $base['glass_blur'],
		'bg_color'              => $base['bg_color'],
		'surface_color'         => $base['surface_color'],
		'accent_color'          => $base['accent_color'],
		'accent_hover'          => $base['accent_hover'],
		'heading_color'         => $base['heading_color'],
		'text_color'            => $base['text_color'],
		'muted_color'           => $base['muted_color'],

		// EPK Layout Switches.
		'epk_enabled'           => 1,
		'show_journal_on_front' => 1,

		// Hero / Artist Identity.
		'stage_name'            => 'JENKO PALMER',
		'artist_handle'         => '@jenkopalmer',
		'eyebrow_text'          => __( 'Electronic Press Kit — DJ & Music Producer', 'musicdj-epk' ),
		'hero_tagline'          => __( 'Groovy Disco, Tech House & Jackin\' House — crafting club-ready rhythms, weekly originals, and high-voltage live sets.', 'musicdj-epk' ),
		'hero_image'            => '',
		'hero_caption'          => __( 'Press Still 01 — Official Artist Portrait', 'musicdj-epk' ),
		'primary_cta_label'     => __( 'Listen to Releases', 'musicdj-epk' ),
		'primary_cta_url'       => '#music',
		'secondary_cta_label'   => __( 'Booking & Press', 'musicdj-epk' ),
		'secondary_cta_url'     => '#contact',

		// Featured Release & Music Catalog.
		'featured_badge'        => __( 'Latest Spotlight · 2026', 'musicdj-epk' ),
		'featured_title'        => 'SOLITAIRE / EP "RESONANCE"',
		'featured_meta'         => __( 'Tech House · Groovy Disco · Out Now on All Streaming Platforms', 'musicdj-epk' ),
		'featured_desc'         => __( 'Punchy basslines, crisp percussion, and warm disco-inflected hooks built directly for peak-hour club floors and festival sound systems.', 'musicdj-epk' ),
		'featured_url'          => 'https://www.youtube.com/watch?v=XboxHvXDpBs',
		'featured_cta'          => __( 'Play Featured Release', 'musicdj-epk' ),
		'featured_art'          => '',
		'releases_list'         => musicdj_epk_default_releases_raw(),

		// Streaming Platforms.
		'spotify_url'           => 'https://linktr.ee/jenkopalmer',
		'apple_music_url'       => 'https://linktr.ee/jenkopalmer',
		'soundcloud_url'        => 'https://linktr.ee/jenkopalmer',
		'youtube_url'           => 'https://www.youtube.com/@jenkopalmer',
		'linktree_url'          => 'https://linktr.ee/jenkopalmer',

		// About / Biography.
		'about_headline'        => __( 'Built for late-night floors, tactile grooves, and unfiltered dancefloor momentum.', 'musicdj-epk' ),
		'about_bio_1'           => __( 'Jenko Palmer is a DJ and electronic music producer blending the infectious warmth of Groovy Disco with the driving pulse of Tech House and Jackin\' House. Known for tight percussive engineering and playful club hooks, his catalog bridges underground warehouse energy with sleek modern production.', 'musicdj-epk' ),
		'about_bio_2'           => __( 'Committed to an uncompromising studio rhythm—releasing fresh originals, club edits, and exclusive SoundCloud remixes every week—Jenko Palmer brings a curated, kinetic presence to every club room, rooftop session, and festival stage.', 'musicdj-epk' ),
		'spec_genres'           => __( 'Groovy Disco · Tech House · Jackin\' House', 'musicdj-epk' ),
		'spec_releases'         => __( 'Weekly Singles, EPs & Club Remixes', 'musicdj-epk' ),
		'spec_format'           => __( 'Club Sets · Festivals · Studio Commissions', 'musicdj-epk' ),
		'spec_press'            => __( 'Hi-Res Press Stills · Bio · Tech Rider', 'musicdj-epk' ),

		// Contact / Booking & Social Fallback.
		'booking_headline'      => __( 'Bookings, Remixes & Press Inquiries', 'musicdj-epk' ),
		'booking_subtitle'      => __( 'Available for international club nights, festival bookings, remix commissions, and press features. Reach out directly for availability, press stills, and technical rider.', 'musicdj-epk' ),
		'booking_email'         => 'booking@jenkopalmer.com',
		'booking_whatsapp'      => 'https://linktr.ee/jenkopalmer',
		'booking_location'      => __( 'Worldwide Bookings · Direct Management', 'musicdj-epk' ),
		'instagram_url'         => 'https://www.instagram.com/jenkopalmer',
		'tiktok_url'            => 'https://www.tiktok.com/@jenkopalmer',
		'threads_url'           => 'https://www.threads.net/@jenkopalmer',
	);
}

/**
 * Retrieve merged theme options (backed by WordPress core option object cache).
 *
 * @return array<string, mixed>
 */
function musicdj_epk_get_options() {
	$saved = get_option( 'musicdj_epk_options', array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), musicdj_epk_default_options() );
}

/**
 * Sanitize URL or internal fragment (#anchor) safely.
 *
 * @param string $value    Raw URL or anchor.
 * @param string $fallback Default fallback.
 * @return string
 */
function musicdj_epk_sanitize_url_or_anchor( $value, $fallback = '' ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return $fallback;
	}
	if ( '#' === substr( $value, 0, 1 ) ) {
		$clean = preg_replace( '/[^a-zA-Z0-9_-]/', '', substr( $value, 1 ) );
		return '' !== $clean ? '#' . $clean : $fallback;
	}
	$sanitized = esc_url_raw( $value );
	return '' !== $sanitized ? $sanitized : $fallback;
}

/**
 * Sanitize all MusicDJ EPK theme options.
 *
 * @param mixed $input Raw submitted option array.
 * @return array<string, mixed>
 */
function musicdj_epk_sanitize_options( $input ) {
	$defaults = musicdj_epk_default_options();
	$presets  = musicdj_epk_get_presets();
	$input    = is_array( $input ) ? $input : array();
	$out      = array();

	$allowed_presets  = array_keys( $presets );
	$allowed_sidebars = array( 'none', 'right', 'left' );

	$out['preset'] = isset( $input['preset'] ) && in_array( $input['preset'], $allowed_presets, true )
		? $input['preset']
		: $defaults['preset'];

	$out['sidebar_position'] = isset( $input['sidebar_position'] ) && in_array( $input['sidebar_position'], $allowed_sidebars, true )
		? $input['sidebar_position']
		: $defaults['sidebar_position'];

	$out['borderless']            = ! empty( $input['borderless'] ) ? 1 : 0;
	$out['ambient_glow']          = ! empty( $input['ambient_glow'] ) ? 1 : 0;
	$out['epk_enabled']           = ! empty( $input['epk_enabled'] ) ? 1 : 0;
	$out['show_journal_on_front'] = ! empty( $input['show_journal_on_front'] ) ? 1 : 0;

	$out['box_radius']    = isset( $input['box_radius'] ) ? max( 0, min( 24, (int) $input['box_radius'] ) ) : $defaults['box_radius'];
	$out['glass_opacity'] = isset( $input['glass_opacity'] ) ? max( 10, min( 100, (int) $input['glass_opacity'] ) ) : $defaults['glass_opacity'];
	$out['glass_blur']    = isset( $input['glass_blur'] ) ? max( 0, min( 32, (int) $input['glass_blur'] ) ) : $defaults['glass_blur'];

	$color_keys = array(
		'bg_color',
		'surface_color',
		'accent_color',
		'accent_hover',
		'heading_color',
		'text_color',
		'muted_color',
	);
	foreach ( $color_keys as $key ) {
		$raw         = isset( $input[ $key ] ) ? sanitize_hex_color( (string) $input[ $key ] ) : '';
		$out[ $key ] = $raw ? $raw : $defaults[ $key ];
	}

	$text_keys = array(
		'stage_name',
		'artist_handle',
		'eyebrow_text',
		'hero_caption',
		'primary_cta_label',
		'secondary_cta_label',
		'featured_badge',
		'featured_title',
		'featured_meta',
		'featured_cta',
		'about_headline',
		'spec_genres',
		'spec_releases',
		'spec_format',
		'spec_press',
		'booking_headline',
		'booking_location',
	);
	foreach ( $text_keys as $key ) {
		$out[ $key ] = isset( $input[ $key ] ) ? sanitize_text_field( (string) $input[ $key ] ) : $defaults[ $key ];
	}

	$textarea_keys = array(
		'hero_tagline',
		'featured_desc',
		'releases_list',
		'about_bio_1',
		'about_bio_2',
		'booking_subtitle',
	);
	foreach ( $textarea_keys as $key ) {
		$out[ $key ] = isset( $input[ $key ] ) ? sanitize_textarea_field( (string) $input[ $key ] ) : $defaults[ $key ];
	}

	$out['primary_cta_url']   = musicdj_epk_sanitize_url_or_anchor( isset( $input['primary_cta_url'] ) ? $input['primary_cta_url'] : '', $defaults['primary_cta_url'] );
	$out['secondary_cta_url'] = musicdj_epk_sanitize_url_or_anchor( isset( $input['secondary_cta_url'] ) ? $input['secondary_cta_url'] : '', $defaults['secondary_cta_url'] );

	$url_keys = array(
		'hero_image',
		'featured_url',
		'featured_art',
		'spotify_url',
		'apple_music_url',
		'soundcloud_url',
		'youtube_url',
		'linktree_url',
		'booking_whatsapp',
		'instagram_url',
		'tiktok_url',
		'threads_url',
	);
	foreach ( $url_keys as $key ) {
		$out[ $key ] = isset( $input[ $key ] ) ? esc_url_raw( trim( (string) $input[ $key ] ) ) : $defaults[ $key ];
	}

	$email                = isset( $input['booking_email'] ) ? sanitize_email( (string) $input['booking_email'] ) : '';
	$out['booking_email'] = $email ? $email : '';

	return $out;
}

/**
 * Convert a 6-digit hex color to an "R, G, B" string.
 *
 * @param string $hex Hex color value.
 * @return string
 */
function musicdj_epk_hex_to_rgb( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
		return '20, 20, 24';
	}
	return sprintf(
		'%d, %d, %d',
		hexdec( substr( $hex, 0, 2 ) ),
		hexdec( substr( $hex, 2, 2 ) ),
		hexdec( substr( $hex, 4, 2 ) )
	);
}

/**
 * Determine whether a hex color is dark by relative luminance.
 *
 * @param string $hex Hex color value.
 * @return bool
 */
function musicdj_epk_is_dark_hex( $hex ) {
	$rgb = array_map( 'intval', explode( ',', musicdj_epk_hex_to_rgb( $hex ) ) );
	if ( 3 !== count( $rgb ) ) {
		return true;
	}
	$lum = ( 0.2126 * $rgb[0] + 0.7152 * $rgb[1] + 0.0722 * $rgb[2] ) / 255;
	return $lum < 0.5;
}

/**
 * Compute an accessible foreground accent color for links, eyebrows, and hover icons.
 *
 * Uses the curated #ff646e tint for the default crimson on dark backgrounds, and
 * automatically lightens custom dark-mode accent colors so they remain WCAG AA readable.
 *
 * @param string $accent_hex Accent hex color.
 * @param bool   $is_dark    Whether the active canvas is dark.
 * @return string
 */
function musicdj_epk_resolve_accent_text( $accent_hex, $is_dark ) {
	if ( ! $is_dark ) {
		return $accent_hex;
	}
	if ( '#d91e2a' === strtolower( trim( (string) $accent_hex ) ) ) {
		return '#ff646e';
	}

	$rgb = array_map( 'intval', explode( ',', musicdj_epk_hex_to_rgb( $accent_hex ) ) );
	if ( 3 !== count( $rgb ) ) {
		return '#ff646e';
	}

	$lum = ( 0.2126 * $rgb[0] + 0.7152 * $rgb[1] + 0.0722 * $rgb[2] ) / 255;
	if ( $lum >= 0.48 ) {
		return $accent_hex;
	}

	$mix = 0.42;
	$r   = (int) round( $rgb[0] + ( 255 - $rgb[0] ) * $mix );
	$g   = (int) round( $rgb[1] + ( 255 - $rgb[1] ) * $mix );
	$b   = (int) round( $rgb[2] + ( 255 - $rgb[2] ) * $mix );

	return sprintf( '#%02x%02x%02x', min( 255, $r ), min( 255, $g ), min( 255, $b ) );
}

/**
 * Build dynamic inline CSS containing local @font-face declarations and :root tokens.
 *
 * @return string
 */
function musicdj_epk_build_dynamic_css() {
	$opts       = musicdj_epk_get_options();
	$fonts_uri  = get_template_directory_uri() . '/assets/fonts';
	$is_dark    = musicdj_epk_is_dark_hex( $opts['bg_color'] );
	$surf_rgb   = musicdj_epk_hex_to_rgb( $opts['surface_color'] );
	$bg_rgb     = musicdj_epk_hex_to_rgb( $opts['bg_color'] );
	$accent_rgb = musicdj_epk_hex_to_rgb( $opts['accent_color'] );
	$alpha      = round( max( 10, min( 100, (int) $opts['glass_opacity'] ) ) / 100, 2 );
	$blur       = max( 0, min( 32, (int) $opts['glass_blur'] ) );
	$radius     = max( 0, min( 24, (int) $opts['box_radius'] ) );
	$radius_sm  = max( 0, $radius - 2 );
	$radius_lg  = $radius > 0 ? $radius + 4 : 0;

	$accent_text     = musicdj_epk_resolve_accent_text( $opts['accent_color'], $is_dark );
	$hairline        = $is_dark ? 'rgba(245, 243, 238, 0.11)' : 'rgba(16, 16, 20, 0.11)';
	$hairline_strong = $is_dark ? 'rgba(245, 243, 238, 0.22)' : 'rgba(16, 16, 20, 0.24)';
	$input_bg        = $is_dark ? 'rgba(245, 243, 238, 0.05)' : 'rgba(16, 16, 20, 0.04)';
	$hover_bg        = $is_dark ? 'rgba(245, 243, 238, 0.055)' : 'rgba(16, 16, 20, 0.035)';
	$shadow          = $is_dark
		? '0 18px 48px rgba(0, 0, 0, 0.42)'
		: '0 14px 36px rgba(16, 16, 20, 0.07)';
	$header_bg       = sprintf( 'rgba(%s, %.2f)', $bg_rgb, $is_dark ? 0.84 : 0.88 );

	$css  = "@font-face{font-family:'Inter';src:url('" . esc_url( $fonts_uri . '/inter-variable-latin.woff2' ) . "') format('woff2');font-weight:100 900;font-style:normal;font-display:swap;}\n";
	$css .= "@font-face{font-family:'Space Grotesk';src:url('" . esc_url( $fonts_uri . '/space-grotesk-400-latin.woff2' ) . "') format('woff2');font-weight:400;font-style:normal;font-display:swap;}\n";
	$css .= "@font-face{font-family:'Space Grotesk';src:url('" . esc_url( $fonts_uri . '/space-grotesk-500-latin.woff2' ) . "') format('woff2');font-weight:500;font-style:normal;font-display:swap;}\n";
	$css .= "@font-face{font-family:'Space Grotesk';src:url('" . esc_url( $fonts_uri . '/space-grotesk-700-latin.woff2' ) . "') format('woff2');font-weight:700;font-style:normal;font-display:swap;}\n";

	$css .= ':root{';
	$css .= '--mdj-bg:' . esc_attr( $opts['bg_color'] ) . ';';
	$css .= '--mdj-bg-rgb:' . esc_attr( $bg_rgb ) . ';';
	$css .= '--mdj-surface-solid:' . esc_attr( $opts['surface_color'] ) . ';';
	$css .= '--mdj-surface:rgba(' . esc_attr( $surf_rgb ) . ',' . esc_attr( (string) $alpha ) . ');';
	$css .= '--mdj-header-bg:' . esc_attr( $header_bg ) . ';';
	$css .= '--mdj-accent:' . esc_attr( $opts['accent_color'] ) . ';';
	$css .= '--mdj-accent-rgb:' . esc_attr( $accent_rgb ) . ';';
	$css .= '--mdj-accent-hover:' . esc_attr( $opts['accent_hover'] ) . ';';
	$css .= '--mdj-accent-text:' . esc_attr( $accent_text ) . ';';
	$css .= '--mdj-on-accent:#ffffff;';
	$css .= '--mdj-heading:' . esc_attr( $opts['heading_color'] ) . ';';
	$css .= '--mdj-text:' . esc_attr( $opts['text_color'] ) . ';';
	$css .= '--mdj-muted:' . esc_attr( $opts['muted_color'] ) . ';';
	$css .= '--mdj-border:' . esc_attr( $hairline ) . ';';
	$css .= '--mdj-border-strong:' . esc_attr( $hairline_strong ) . ';';
	$css .= '--mdj-input-bg:' . esc_attr( $input_bg ) . ';';
	$css .= '--mdj-hover-bg:' . esc_attr( $hover_bg ) . ';';
	$css .= '--mdj-shadow:' . esc_attr( $shadow ) . ';';
	$css .= '--mdj-blur:' . esc_attr( $blur . 'px' ) . ';';
	$css .= '--mdj-radius:' . esc_attr( $radius . 'px' ) . ';';
	$css .= '--mdj-radius-sm:' . esc_attr( $radius_sm . 'px' ) . ';';
	$css .= '--mdj-radius-lg:' . esc_attr( $radius_lg . 'px' ) . ';';
	$css .= "--mdj-font-display:'Space Grotesk',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;";
	$css .= "--mdj-font-sans:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;";
	$css .= '}';

	return $css;
}

/**
 * Register WordPress Settings API option group.
 */
function musicdj_epk_register_settings() {
	register_setting(
		'musicdj_epk_settings_group',
		'musicdj_epk_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'musicdj_epk_sanitize_options',
			'default'           => musicdj_epk_default_options(),
		)
	);
}
add_action( 'admin_init', 'musicdj_epk_register_settings' );

/**
 * Register settings screen strictly under Appearance -> MusicDJ EPK Settings.
 */
function musicdj_epk_add_settings_page() {
	add_theme_page(
		__( 'MusicDJ EPK Settings', 'musicdj-epk' ),
		__( 'MusicDJ EPK Settings', 'musicdj-epk' ),
		'edit_theme_options',
		'musicdj-epk-settings',
		'musicdj_epk_render_settings_page'
	);
}
add_action( 'admin_menu', 'musicdj_epk_add_settings_page' );

/**
 * Enqueue scoped admin assets on the MusicDJ EPK Settings screen only.
 *
 * @param string $hook_suffix Current admin page hook suffix.
 */
function musicdj_epk_admin_assets( $hook_suffix ) {
	if ( 'appearance_page_musicdj-epk-settings' !== $hook_suffix ) {
		return;
	}

	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_media();

	wp_enqueue_style(
		'musicdj-epk-admin',
		get_template_directory_uri() . '/assets/css/admin.css',
		array( 'wp-color-picker' ),
		MUSICDJ_EPK_VERSION
	);

	wp_enqueue_script(
		'musicdj-epk-admin',
		get_template_directory_uri() . '/assets/js/admin.js',
		array( 'jquery', 'wp-color-picker' ),
		MUSICDJ_EPK_VERSION,
		true
	);

	wp_localize_script(
		'musicdj-epk-admin',
		'musicdjEpkAdmin',
		array(
			'presets'     => musicdj_epk_get_presets(),
			'mediaTitle'  => __( 'Select Artist Artwork', 'musicdj-epk' ),
			'mediaButton' => __( 'Use Artwork', 'musicdj-epk' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'musicdj_epk_admin_assets' );

/**
 * Render the MusicDJ EPK Settings dashboard page.
 */
function musicdj_epk_render_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$opts    = musicdj_epk_get_options();
	$presets = musicdj_epk_get_presets();
	?>
	<div class="wrap mdj-admin-wrap">
		<div class="mdj-admin-header">
			<div>
				<h1><?php esc_html_e( 'MusicDJ EPK Settings', 'musicdj-epk' ); ?></h1>
				<p class="mdj-admin-sub"><?php esc_html_e( 'Configure your artist Electronic Press Kit, music discography, booking details, and 1-click visual theme preset.', 'musicdj-epk' ); ?></p>
			</div>
			<a class="button button-secondary" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e( 'View Live EPK', 'musicdj-epk' ); ?>
			</a>
		</div>

		<?php settings_errors( 'musicdj_epk_options' ); ?>

		<form method="post" action="options.php" class="mdj-admin-form">
			<?php settings_fields( 'musicdj_epk_settings_group' ); ?>

			<!-- 1. Visual Presets & Surface Engine -->
			<section class="mdj-admin-card">
				<h2><?php esc_html_e( '1. Visual Preset & Surface System', 'musicdj-epk' ); ?></h2>
				<div class="mdj-preset-grid" role="radiogroup" aria-label="<?php esc_attr_e( 'Visual Preset', 'musicdj-epk' ); ?>">
					<?php foreach ( $presets as $mdj_preset_key => $mdj_preset ) : ?>
						<label class="mdj-preset-tile <?php echo $opts['preset'] === $mdj_preset_key ? 'is-selected' : ''; ?>">
							<input
								type="radio"
								name="musicdj_epk_options[preset]"
								value="<?php echo esc_attr( $mdj_preset_key ); ?>"
								class="mdj-preset-radio"
								<?php checked( $opts['preset'], $mdj_preset_key ); ?>
							/>
							<span class="mdj-preset-swatches" aria-hidden="true">
								<span style="background:<?php echo esc_attr( $mdj_preset['bg_color'] ); ?>"></span>
								<span style="background:<?php echo esc_attr( $mdj_preset['surface_color'] ); ?>"></span>
								<span style="background:<?php echo esc_attr( $mdj_preset['accent_color'] ); ?>"></span>
							</span>
							<strong class="mdj-preset-title"><?php echo esc_html( $mdj_preset['label'] ); ?></strong>
							<span class="mdj-preset-desc"><?php echo esc_html( $mdj_preset['description'] ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>

				<div class="mdj-admin-grid-3">
					<div class="mdj-field">
						<label for="mdj-sidebar-pos"><?php esc_html_e( 'Blog & Archive Sidebar', 'musicdj-epk' ); ?></label>
						<select id="mdj-sidebar-pos" name="musicdj_epk_options[sidebar_position]">
							<option value="none" <?php selected( $opts['sidebar_position'], 'none' ); ?>><?php esc_html_e( 'No Sidebar (Full Width Editorial)', 'musicdj-epk' ); ?></option>
							<option value="right" <?php selected( $opts['sidebar_position'], 'right' ); ?>><?php esc_html_e( 'Right Sidebar', 'musicdj-epk' ); ?></option>
							<option value="left" <?php selected( $opts['sidebar_position'], 'left' ); ?>><?php esc_html_e( 'Left Sidebar', 'musicdj-epk' ); ?></option>
						</select>
					</div>

					<div class="mdj-field mdj-field-checks">
						<label>
							<input type="checkbox" id="mdj-borderless" name="musicdj_epk_options[borderless]" value="1" <?php checked( $opts['borderless'], 1 ); ?> />
							<?php esc_html_e( 'Borderless Surfaces (Liquid Glass style)', 'musicdj-epk' ); ?>
						</label>
						<label>
							<input type="checkbox" id="mdj-ambient-glow" name="musicdj_epk_options[ambient_glow]" value="1" <?php checked( $opts['ambient_glow'], 1 ); ?> />
							<?php esc_html_e( 'Radial Studio Ambient Glow', 'musicdj-epk' ); ?>
						</label>
					</div>

					<div class="mdj-field mdj-field-checks">
						<label>
							<input type="checkbox" name="musicdj_epk_options[epk_enabled]" value="1" <?php checked( $opts['epk_enabled'], 1 ); ?> />
							<?php esc_html_e( 'Display EPK Sections on Homepage', 'musicdj-epk' ); ?>
						</label>
						<label>
							<input type="checkbox" name="musicdj_epk_options[show_journal_on_front]" value="1" <?php checked( $opts['show_journal_on_front'], 1 ); ?> />
							<?php esc_html_e( 'Show WordPress Posts Section on Homepage', 'musicdj-epk' ); ?>
						</label>
					</div>
				</div>

				<div class="mdj-admin-grid-3">
					<div class="mdj-field">
						<label for="mdj-box-radius">
							<?php esc_html_e( 'Corner Radius', 'musicdj-epk' ); ?>
							<output id="mdj-box-radius-out" for="mdj-box-radius"><?php echo esc_html( (string) $opts['box_radius'] ); ?>px</output>
						</label>
						<input type="range" id="mdj-box-radius" name="musicdj_epk_options[box_radius]" min="0" max="24" value="<?php echo esc_attr( (string) $opts['box_radius'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-glass-opacity">
							<?php esc_html_e( 'Surface Opacity', 'musicdj-epk' ); ?>
							<output id="mdj-glass-opacity-out" for="mdj-glass-opacity"><?php echo esc_html( (string) $opts['glass_opacity'] ); ?>%</output>
						</label>
						<input type="range" id="mdj-glass-opacity" name="musicdj_epk_options[glass_opacity]" min="10" max="100" value="<?php echo esc_attr( (string) $opts['glass_opacity'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-glass-blur">
							<?php esc_html_e( 'Backdrop Blur', 'musicdj-epk' ); ?>
							<output id="mdj-glass-blur-out" for="mdj-glass-blur"><?php echo esc_html( (string) $opts['glass_blur'] ); ?>px</output>
						</label>
						<input type="range" id="mdj-glass-blur" name="musicdj_epk_options[glass_blur]" min="0" max="32" value="<?php echo esc_attr( (string) $opts['glass_blur'] ); ?>" />
					</div>
				</div>

				<div class="mdj-color-grid">
					<?php
					$mdj_colors = array(
						'bg_color'      => __( 'Canvas Background', 'musicdj-epk' ),
						'surface_color' => __( 'Surface / Card Tint', 'musicdj-epk' ),
						'accent_color'  => __( 'Primary Accent', 'musicdj-epk' ),
						'accent_hover'  => __( 'Accent Hover', 'musicdj-epk' ),
						'heading_color' => __( 'Heading Ink', 'musicdj-epk' ),
						'text_color'    => __( 'Body Text', 'musicdj-epk' ),
						'muted_color'   => __( 'Muted Metadata', 'musicdj-epk' ),
					);
					foreach ( $mdj_colors as $mdj_ckey => $mdj_clabel ) :
						?>
						<div class="mdj-color-item">
							<label for="mdj-<?php echo esc_attr( $mdj_ckey ); ?>"><?php echo esc_html( $mdj_clabel ); ?></label>
							<input
								type="text"
								id="mdj-<?php echo esc_attr( $mdj_ckey ); ?>"
								name="musicdj_epk_options[<?php echo esc_attr( $mdj_ckey ); ?>]"
								value="<?php echo esc_attr( $opts[ $mdj_ckey ] ); ?>"
								class="mdj-color-picker"
								data-default-color="<?php echo esc_attr( $opts[ $mdj_ckey ] ); ?>"
							/>
						</div>
					<?php endforeach; ?>
				</div>
			</section>

			<!-- 2. Artist Hero -->
			<section class="mdj-admin-card">
				<h2><?php esc_html_e( '2. Artist Hero & Stage Identity', 'musicdj-epk' ); ?></h2>
				<div class="mdj-admin-grid-3">
					<div class="mdj-field">
						<label for="mdj-stage-name"><?php esc_html_e( 'Stage Name', 'musicdj-epk' ); ?></label>
						<input type="text" id="mdj-stage-name" name="musicdj_epk_options[stage_name]" value="<?php echo esc_attr( $opts['stage_name'] ); ?>" class="regular-text" />
					</div>
					<div class="mdj-field">
						<label for="mdj-artist-handle"><?php esc_html_e( 'Artist Handle', 'musicdj-epk' ); ?></label>
						<input type="text" id="mdj-artist-handle" name="musicdj_epk_options[artist_handle]" value="<?php echo esc_attr( $opts['artist_handle'] ); ?>" class="regular-text" placeholder="@artistname" />
					</div>
					<div class="mdj-field">
						<label for="mdj-eyebrow-text"><?php esc_html_e( 'Role / Eyebrow Subtitle', 'musicdj-epk' ); ?></label>
						<input type="text" id="mdj-eyebrow-text" name="musicdj_epk_options[eyebrow_text]" value="<?php echo esc_attr( $opts['eyebrow_text'] ); ?>" class="regular-text" />
					</div>
				</div>

				<div class="mdj-field">
					<label for="mdj-hero-tagline"><?php esc_html_e( 'Sonic Positioning Statement', 'musicdj-epk' ); ?></label>
					<textarea id="mdj-hero-tagline" name="musicdj_epk_options[hero_tagline]" rows="2" class="large-text"><?php echo esc_textarea( $opts['hero_tagline'] ); ?></textarea>
				</div>

				<div class="mdj-admin-grid-2">
					<div class="mdj-field">
						<label for="mdj-hero-image"><?php esc_html_e( 'Artist Portrait / Hero Artwork URL', 'musicdj-epk' ); ?></label>
						<div class="mdj-media-row">
							<input type="url" id="mdj-hero-image" name="musicdj_epk_options[hero_image]" value="<?php echo esc_attr( $opts['hero_image'] ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Leave blank to use bundled portrait', 'musicdj-epk' ); ?>" />
							<button type="button" class="button mdj-media-upload" data-target="mdj-hero-image"><?php esc_html_e( 'Select Image', 'musicdj-epk' ); ?></button>
						</div>
					</div>
					<div class="mdj-field">
						<label for="mdj-hero-caption"><?php esc_html_e( 'Portrait Caption', 'musicdj-epk' ); ?></label>
						<input type="text" id="mdj-hero-caption" name="musicdj_epk_options[hero_caption]" value="<?php echo esc_attr( $opts['hero_caption'] ); ?>" class="regular-text" />
					</div>
				</div>

				<div class="mdj-admin-grid-4">
					<div class="mdj-field">
						<label for="mdj-cta1-label"><?php esc_html_e( 'Primary CTA Label', 'musicdj-epk' ); ?></label>
						<input type="text" id="mdj-cta1-label" name="musicdj_epk_options[primary_cta_label]" value="<?php echo esc_attr( $opts['primary_cta_label'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-cta1-url"><?php esc_html_e( 'Primary CTA Target', 'musicdj-epk' ); ?></label>
						<input type="text" id="mdj-cta1-url" name="musicdj_epk_options[primary_cta_url]" value="<?php echo esc_attr( $opts['primary_cta_url'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-cta2-label"><?php esc_html_e( 'Secondary CTA Label', 'musicdj-epk' ); ?></label>
						<input type="text" id="mdj-cta2-label" name="musicdj_epk_options[secondary_cta_label]" value="<?php echo esc_attr( $opts['secondary_cta_label'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-cta2-url"><?php esc_html_e( 'Secondary CTA Target', 'musicdj-epk' ); ?></label>
						<input type="text" id="mdj-cta2-url" name="musicdj_epk_options[secondary_cta_url]" value="<?php echo esc_attr( $opts['secondary_cta_url'] ); ?>" />
					</div>
				</div>
			</section>

			<!-- 3. Music / Releases & Streaming Platforms -->
			<section class="mdj-admin-card">
				<h2><?php esc_html_e( '3. Music, Releases & Streaming Platforms', 'musicdj-epk' ); ?></h2>
				<div class="mdj-admin-grid-2">
					<div class="mdj-field">
						<label for="mdj-feat-badge"><?php esc_html_e( 'Spotlight Eyebrow', 'musicdj-epk' ); ?></label>
						<input type="text" id="mdj-feat-badge" name="musicdj_epk_options[featured_badge]" value="<?php echo esc_attr( $opts['featured_badge'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-feat-title"><?php esc_html_e( 'Featured Release Title', 'musicdj-epk' ); ?></label>
						<input type="text" id="mdj-feat-title" name="musicdj_epk_options[featured_title]" value="<?php echo esc_attr( $opts['featured_title'] ); ?>" />
					</div>
				</div>

				<div class="mdj-admin-grid-2">
					<div class="mdj-field">
						<label for="mdj-feat-meta"><?php esc_html_e( 'Featured Release Meta', 'musicdj-epk' ); ?></label>
						<input type="text" id="mdj-feat-meta" name="musicdj_epk_options[featured_meta]" value="<?php echo esc_attr( $opts['featured_meta'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-feat-url"><?php esc_html_e( 'Featured Release URL', 'musicdj-epk' ); ?></label>
						<input type="url" id="mdj-feat-url" name="musicdj_epk_options[featured_url]" value="<?php echo esc_attr( $opts['featured_url'] ); ?>" />
					</div>
				</div>

				<div class="mdj-admin-grid-2">
					<div class="mdj-field">
						<label for="mdj-feat-cta"><?php esc_html_e( 'Featured Release Button Label', 'musicdj-epk' ); ?></label>
						<input type="text" id="mdj-feat-cta" name="musicdj_epk_options[featured_cta]" value="<?php echo esc_attr( $opts['featured_cta'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-feat-art"><?php esc_html_e( 'Featured Release Cover URL', 'musicdj-epk' ); ?></label>
						<div class="mdj-media-row">
							<input type="url" id="mdj-feat-art" name="musicdj_epk_options[featured_art]" value="<?php echo esc_attr( $opts['featured_art'] ); ?>" placeholder="<?php esc_attr_e( 'Optional custom cover image', 'musicdj-epk' ); ?>" />
							<button type="button" class="button mdj-media-upload" data-target="mdj-feat-art"><?php esc_html_e( 'Select Cover', 'musicdj-epk' ); ?></button>
						</div>
					</div>
				</div>

				<div class="mdj-field">
					<label for="mdj-feat-desc"><?php esc_html_e( 'Featured Release Note', 'musicdj-epk' ); ?></label>
					<textarea id="mdj-feat-desc" name="musicdj_epk_options[featured_desc]" rows="2" class="large-text"><?php echo esc_textarea( $opts['featured_desc'] ); ?></textarea>
				</div>

				<div class="mdj-field">
					<label for="mdj-releases-list"><?php esc_html_e( 'Discography Tracklist (one entry per line)', 'musicdj-epk' ); ?></label>
					<textarea id="mdj-releases-list" name="musicdj_epk_options[releases_list]" rows="8" class="large-text code"><?php echo esc_textarea( $opts['releases_list'] ); ?></textarea>
					<p class="description"><?php esc_html_e( 'Format: Title | single/remix/set | Format & Genre | Year | Duration | Platform Label | URL', 'musicdj-epk' ); ?></p>
				</div>

				<div class="mdj-admin-grid-3">
					<div class="mdj-field">
						<label for="mdj-spotify"><?php esc_html_e( 'Spotify URL', 'musicdj-epk' ); ?></label>
						<input type="url" id="mdj-spotify" name="musicdj_epk_options[spotify_url]" value="<?php echo esc_attr( $opts['spotify_url'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-apple"><?php esc_html_e( 'Apple Music URL', 'musicdj-epk' ); ?></label>
						<input type="url" id="mdj-apple" name="musicdj_epk_options[apple_music_url]" value="<?php echo esc_attr( $opts['apple_music_url'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-soundcloud"><?php esc_html_e( 'SoundCloud URL', 'musicdj-epk' ); ?></label>
						<input type="url" id="mdj-soundcloud" name="musicdj_epk_options[soundcloud_url]" value="<?php echo esc_attr( $opts['soundcloud_url'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-youtube"><?php esc_html_e( 'YouTube URL', 'musicdj-epk' ); ?></label>
						<input type="url" id="mdj-youtube" name="musicdj_epk_options[youtube_url]" value="<?php echo esc_attr( $opts['youtube_url'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-linktree"><?php esc_html_e( 'Linktree / Smartlink Hub URL', 'musicdj-epk' ); ?></label>
						<input type="url" id="mdj-linktree" name="musicdj_epk_options[linktree_url]" value="<?php echo esc_attr( $opts['linktree_url'] ); ?>" />
					</div>
				</div>
			</section>

			<!-- 4. About / Artist Biography -->
			<section class="mdj-admin-card">
				<h2><?php esc_html_e( '4. About & Artist Fact Sheet', 'musicdj-epk' ); ?></h2>
				<div class="mdj-field">
					<label for="mdj-about-headline"><?php esc_html_e( 'Artist Statement Headline', 'musicdj-epk' ); ?></label>
					<input type="text" id="mdj-about-headline" name="musicdj_epk_options[about_headline]" value="<?php echo esc_attr( $opts['about_headline'] ); ?>" class="large-text" />
				</div>
				<div class="mdj-admin-grid-2">
					<div class="mdj-field">
						<label for="mdj-bio-1"><?php esc_html_e( 'Biography Paragraph 1', 'musicdj-epk' ); ?></label>
						<textarea id="mdj-bio-1" name="musicdj_epk_options[about_bio_1]" rows="4" class="large-text"><?php echo esc_textarea( $opts['about_bio_1'] ); ?></textarea>
					</div>
					<div class="mdj-field">
						<label for="mdj-bio-2"><?php esc_html_e( 'Biography Paragraph 2', 'musicdj-epk' ); ?></label>
						<textarea id="mdj-bio-2" name="musicdj_epk_options[about_bio_2]" rows="4" class="large-text"><?php echo esc_textarea( $opts['about_bio_2'] ); ?></textarea>
					</div>
				</div>
				<div class="mdj-admin-grid-4">
					<div class="mdj-field">
						<label for="mdj-spec-genres"><?php esc_html_e( 'Sound / Genres', 'musicdj-epk' ); ?></label>
						<input type="text" id="mdj-spec-genres" name="musicdj_epk_options[spec_genres]" value="<?php echo esc_attr( $opts['spec_genres'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-spec-releases"><?php esc_html_e( 'Release Cadence', 'musicdj-epk' ); ?></label>
						<input type="text" id="mdj-spec-releases" name="musicdj_epk_options[spec_releases]" value="<?php echo esc_attr( $opts['spec_releases'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-spec-format"><?php esc_html_e( 'Live Format', 'musicdj-epk' ); ?></label>
						<input type="text" id="mdj-spec-format" name="musicdj_epk_options[spec_format]" value="<?php echo esc_attr( $opts['spec_format'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-spec-press"><?php esc_html_e( 'Press Assets', 'musicdj-epk' ); ?></label>
						<input type="text" id="mdj-spec-press" name="musicdj_epk_options[spec_press]" value="<?php echo esc_attr( $opts['spec_press'] ); ?>" />
					</div>
				</div>
			</section>

			<!-- 5. Contact / Booking & Social Channels -->
			<section class="mdj-admin-card">
				<h2><?php esc_html_e( '5. Contact, Booking & Social Channels', 'musicdj-epk' ); ?></h2>
				<div class="mdj-admin-grid-2">
					<div class="mdj-field">
						<label for="mdj-booking-headline"><?php esc_html_e( 'Booking Heading', 'musicdj-epk' ); ?></label>
						<input type="text" id="mdj-booking-headline" name="musicdj_epk_options[booking_headline]" value="<?php echo esc_attr( $opts['booking_headline'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-booking-location"><?php esc_html_e( 'Availability / Territory', 'musicdj-epk' ); ?></label>
						<input type="text" id="mdj-booking-location" name="musicdj_epk_options[booking_location]" value="<?php echo esc_attr( $opts['booking_location'] ); ?>" />
					</div>
				</div>
				<div class="mdj-field">
					<label for="mdj-booking-sub"><?php esc_html_e( 'Booking Description', 'musicdj-epk' ); ?></label>
					<textarea id="mdj-booking-sub" name="musicdj_epk_options[booking_subtitle]" rows="2" class="large-text"><?php echo esc_textarea( $opts['booking_subtitle'] ); ?></textarea>
				</div>
				<div class="mdj-admin-grid-3">
					<div class="mdj-field">
						<label for="mdj-booking-email"><?php esc_html_e( 'Booking Email', 'musicdj-epk' ); ?></label>
						<input type="email" id="mdj-booking-email" name="musicdj_epk_options[booking_email]" value="<?php echo esc_attr( $opts['booking_email'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-booking-wa"><?php esc_html_e( 'WhatsApp / Direct Booking URL', 'musicdj-epk' ); ?></label>
						<input type="url" id="mdj-booking-wa" name="musicdj_epk_options[booking_whatsapp]" value="<?php echo esc_attr( $opts['booking_whatsapp'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-instagram"><?php esc_html_e( 'Instagram URL', 'musicdj-epk' ); ?></label>
						<input type="url" id="mdj-instagram" name="musicdj_epk_options[instagram_url]" value="<?php echo esc_attr( $opts['instagram_url'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-tiktok"><?php esc_html_e( 'TikTok URL', 'musicdj-epk' ); ?></label>
						<input type="url" id="mdj-tiktok" name="musicdj_epk_options[tiktok_url]" value="<?php echo esc_attr( $opts['tiktok_url'] ); ?>" />
					</div>
					<div class="mdj-field">
						<label for="mdj-threads"><?php esc_html_e( 'Threads URL', 'musicdj-epk' ); ?></label>
						<input type="url" id="mdj-threads" name="musicdj_epk_options[threads_url]" value="<?php echo esc_attr( $opts['threads_url'] ); ?>" />
					</div>
				</div>
				<p class="description">
					<?php
					printf(
						/* translators: %s: Link to Appearance -> Menus */
						esc_html__( 'Tip: You can also assign a native WordPress Social Links Menu in %s to override the social channel strip.', 'musicdj-epk' ),
						'<a href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '">' . esc_html__( 'Appearance -> Menus', 'musicdj-epk' ) . '</a>'
					);
					?>
				</p>
			</section>

			<?php submit_button( __( 'Save MusicDJ EPK Settings', 'musicdj-epk' ) ); ?>
		</form>
	</div>
	<?php
}
