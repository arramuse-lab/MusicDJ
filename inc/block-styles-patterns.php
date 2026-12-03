<?php
/**
 * Custom Block Editor styles and prefixed block patterns for MusicDJ EPK.
 *
 * @package MusicDJ_EPK
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register custom block styles and EPK block patterns.
 */
function musicdj_epk_register_block_styles_and_patterns() {
	if ( function_exists( 'register_block_style' ) ) {
		register_block_style(
			'core/group',
			array(
				'name'  => 'musicdj-epk-studio-panel',
				'label' => __( 'Studio Panel', 'musicdj-epk' ),
			)
		);

		register_block_style(
			'core/quote',
			array(
				'name'  => 'musicdj-epk-press-quote',
				'label' => __( 'Press Pull Quote', 'musicdj-epk' ),
			)
		);

		register_block_style(
			'core/button',
			array(
				'name'  => 'musicdj-epk-minimal-outline',
				'label' => __( 'Minimal Hairline', 'musicdj-epk' ),
			)
		);
	}

	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'musicdj-epk',
			array(
				'label' => __( 'MusicDJ EPK', 'musicdj-epk' ),
			)
		);
	}

	if ( function_exists( 'register_block_pattern' ) ) {
		register_block_pattern(
			'musicdj-epk/press-quote-band',
			array(
				'title'       => __( 'Press & Review Quote Band', 'musicdj-epk' ),
				'description' => __( 'An editorial studio pull-quote highlight for press mentions or artist statements.', 'musicdj-epk' ),
				'categories'  => array( 'musicdj-epk' ),
				'content'     => '<!-- wp:group {"className":"is-style-musicdj-epk-studio-panel","layout":{"type":"constrained"}} -->'
					. '<div class="wp-block-group is-style-musicdj-epk-studio-panel">'
					. '<!-- wp:quote {"className":"is-style-musicdj-epk-press-quote"} -->'
					. '<blockquote class="wp-block-quote is-style-musicdj-epk-press-quote"><p>' . esc_html__( 'Taut basslines, crisp disco percussion, and unmistakable dancefloor command from opening groove to closing track.', 'musicdj-epk' ) . '</p><cite>' . esc_html__( 'Electronic Press Review', 'musicdj-epk' ) . '</cite></blockquote>'
					. '<!-- /wp:quote -->'
					. '</div>'
					. '<!-- /wp:group -->',
			)
		);

		register_block_pattern(
			'musicdj-epk/booking-callout',
			array(
				'title'       => __( 'Booking & Technical Rider Callout', 'musicdj-epk' ),
				'description' => __( 'A concise booking notice with direct contact action button.', 'musicdj-epk' ),
				'categories'  => array( 'musicdj-epk' ),
				'content'     => '<!-- wp:group {"className":"is-style-musicdj-epk-studio-panel","layout":{"type":"constrained"}} -->'
					. '<div class="wp-block-group is-style-musicdj-epk-studio-panel">'
					. '<!-- wp:heading {"level":3} -->'
					. '<h3 class="wp-block-heading">' . esc_html__( 'Bookings & Technical Rider', 'musicdj-epk' ) . '</h3>'
					. '<!-- /wp:heading -->'
					. '<!-- wp:paragraph -->'
					. '<p>' . esc_html__( 'Available for club nights, festival appearances, and remix commissions worldwide. Request high-resolution press stills and stage technical rider directly.', 'musicdj-epk' ) . '</p>'
					. '<!-- /wp:paragraph -->'
					. '<!-- wp:buttons -->'
					. '<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-musicdj-epk-minimal-outline"} --><div class="wp-block-button is-style-musicdj-epk-minimal-outline"><a class="wp-block-button__link wp-element-button" href="#contact">' . esc_html__( 'Inquire for Bookings', 'musicdj-epk' ) . '</a></div><!-- /wp:button --></div>'
					. '<!-- /wp:buttons -->'
					. '</div>'
					. '<!-- /wp:group -->',
			)
		);
	}
}
add_action( 'init', 'musicdj_epk_register_block_styles_and_patterns' );
