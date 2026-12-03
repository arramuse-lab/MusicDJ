<?php
/**
 * Presentational breadcrumb trail builder.
 *
 * @package MusicDJ_EPK
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build an ordered array of presentational breadcrumb items.
 *
 * @return array<int, array<string, string>>
 */
function musicdj_epk_get_breadcrumbs() {
	if ( is_front_page() || is_404() ) {
		return array();
	}

	$items   = array();
	$items[] = array(
		'label' => __( 'Home', 'musicdj-epk' ),
		'url'   => home_url( '/' ),
	);

	if ( is_home() ) {
		$blog_page_id = (int) get_option( 'page_for_posts' );
		$items[]      = array(
			'label' => $blog_page_id ? get_the_title( $blog_page_id ) : __( 'Journal', 'musicdj-epk' ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_single() ) {
		$post_type = get_post_type();
		if ( 'post' === $post_type ) {
			$cats = get_the_category();
			if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) {
				$primary   = $cats[0];
				$ancestors = array_reverse( get_ancestors( $primary->term_id, 'category' ) );
				foreach ( $ancestors as $ancestor_id ) {
					$term = get_term( $ancestor_id, 'category' );
					if ( $term && ! is_wp_error( $term ) ) {
						$items[] = array(
							'label' => $term->name,
							'url'   => get_term_link( $term ),
						);
					}
				}
				$items[] = array(
					'label' => $primary->name,
					'url'   => get_term_link( $primary ),
				);
			}
		} elseif ( $post_type ) {
			$pto = get_post_type_object( $post_type );
			if ( $pto && ! empty( $pto->has_archive ) ) {
				$items[] = array(
					'label' => $pto->labels->name,
					'url'   => get_post_type_archive_link( $post_type ),
				);
			}
		}

		$items[] = array(
			'label' => musicdj_epk_get_post_title(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_page() ) {
		$ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
		foreach ( $ancestors as $ancestor_id ) {
			$items[] = array(
				'label' => musicdj_epk_get_post_title( $ancestor_id ),
				'url'   => get_permalink( $ancestor_id ),
			);
		}
		$items[] = array(
			'label' => musicdj_epk_get_post_title(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$ancestors = array_reverse( get_ancestors( $term->term_id, $term->taxonomy ) );
			foreach ( $ancestors as $ancestor_id ) {
				$parent = get_term( $ancestor_id, $term->taxonomy );
				if ( $parent && ! is_wp_error( $parent ) ) {
					$items[] = array(
						'label' => $parent->name,
						'url'   => get_term_link( $parent ),
					);
				}
			}
			$items[] = array(
				'label' => $term->name,
				'url'   => '',
			);
		}
		return $items;
	}

	if ( is_author() ) {
		$items[] = array(
			'label' => get_the_author(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_search() ) {
		$items[] = array(
			/* translators: %s: Search query string. */
			'label' => sprintf( __( 'Search: %s', 'musicdj-epk' ), get_search_query() ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_archive() ) {
		$items[] = array(
			'label' => wp_strip_all_tags( get_the_archive_title() ),
			'url'   => '',
		);
		return $items;
	}

	return $items;
}
