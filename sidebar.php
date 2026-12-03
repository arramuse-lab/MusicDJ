<?php
/**
 * Optional sidebar template.
 *
 * @package MusicDJ_EPK
 */

defined( 'ABSPATH' ) || exit;

if ( ! musicdj_epk_has_sidebar() ) {
	return;
}
?>
<aside id="mdj-secondary" class="mdj-sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar', 'musicdj-epk' ); ?>">
	<?php dynamic_sidebar( 'musicdj-epk-sidebar' ); ?>
</aside>
