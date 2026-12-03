<?php
/**
 * MusicDJ EPK theme bootstrap.
 *
 * @package MusicDJ_EPK
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'MUSICDJ_EPK_VERSION' ) ) {
	define( 'MUSICDJ_EPK_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
}

require_once get_template_directory() . '/inc/settings.php';
require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/breadcrumbs.php';
require_once get_template_directory() . '/inc/performance.php';
require_once get_template_directory() . '/inc/block-styles-patterns.php';
require_once get_template_directory() . '/inc/admin-notice.php';
