<?php
/**
 * Presentational Core Web Vitals resource preloads (local WOFF2 fonts & LCP hero/card image).
 *
 * Strictly presentational: performs zero core WordPress head hook removals or core CSS dequeueing.
 *
 * @package MusicDJ_EPK
 */

defined( 'ABSPATH' ) || exit;

/**
 * Emit preload hints for locally bundled WOFF2 fonts and the primary above-the-fold LCP image.
 */
function musicdj_epk_preload_lcp_resources() {
	$fonts_uri = get_template_directory_uri() . '/assets/fonts';

	echo '<link rel="preload" href="' . esc_url( $fonts_uri . '/inter-variable-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<link rel="preload" href="' . esc_url( $fonts_uri . '/space-grotesk-700-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";

	if ( is_404() ) {
		return;
	}

	$opts = musicdj_epk_get_options();

	if ( is_front_page() && ! is_paged() && ! empty( $opts['epk_enabled'] ) ) {
		$hero_url = musicdj_epk_get_hero_image_url();
		if ( $hero_url ) {
			echo '<link rel="preload" as="image" href="' . esc_url( $hero_url ) . '" fetchpriority="high">' . "\n";
		}
		return;
	}

	$thumb_id = 0;
	$size     = 'large';

	if ( is_singular() ) {
		$thumb_id = (int) get_post_thumbnail_id();
		$size     = 'large';
	} elseif ( is_home() || is_archive() || is_search() ) {
		global $wp_query;
		if ( ! empty( $wp_query->posts[0] ) ) {
			$thumb_id = (int) get_post_thumbnail_id( $wp_query->posts[0]->ID );
			$size     = 'musicdj-epk-card';
		}
	}

	if ( $thumb_id > 0 ) {
		$src    = wp_get_attachment_image_url( $thumb_id, $size );
		$srcset = wp_get_attachment_image_srcset( $thumb_id, $size );
		$sizes  = wp_get_attachment_image_sizes( $thumb_id, $size );
		if ( $src ) {
			echo '<link rel="preload" as="image" href="' . esc_url( $src ) . '" fetchpriority="high"';
			if ( $srcset ) {
				echo ' imagesrcset="' . esc_attr( $srcset ) . '"';
			}
			if ( $sizes ) {
				echo ' imagesizes="' . esc_attr( $sizes ) . '"';
			}
			echo '>' . "\n";
		}
	}
}
add_action( 'wp_head', 'musicdj_epk_preload_lcp_resources', 1 );
