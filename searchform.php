<?php
/**
 * Accessible search form template with unique IDs.
 *
 * @package MusicDJ_EPK
 */

defined( 'ABSPATH' ) || exit;

$musicdj_epk_uid = wp_unique_id( 'mdj-search-' );
?>
<form role="search" method="get" class="mdj-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $musicdj_epk_uid ); ?>">
		<?php esc_html_e( 'Search for:', 'musicdj-epk' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $musicdj_epk_uid ); ?>"
		class="mdj-search-input"
		placeholder="<?php esc_attr_e( 'Search releases, press notes...', 'musicdj-epk' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
	/>
	<button type="submit" class="mdj-btn mdj-btn-primary mdj-search-submit">
		<?php esc_html_e( 'Search', 'musicdj-epk' ); ?>
	</button>
</form>
