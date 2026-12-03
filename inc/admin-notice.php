<?php
/**
 * WordPress.org Section 6-compliant dismissible onboarding admin notice.
 *
 * @package MusicDJ_EPK
 */

defined( 'ABSPATH' ) || exit;

/**
 * Reset notice dismissal when switching to this theme so new admins see setup guidance.
 */
function musicdj_epk_reset_admin_notice() {
	$user_id = get_current_user_id();
	if ( $user_id > 0 ) {
		delete_user_meta( $user_id, 'musicdj_epk_notice_dismissed' );
	}
}
add_action( 'after_switch_theme', 'musicdj_epk_reset_admin_notice' );

/**
 * Handle permanent per-user dismissal of the onboarding notice.
 */
function musicdj_epk_handle_notice_dismiss() {
	if ( empty( $_GET['musicdj_epk_dismiss_notice'] ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'musicdj_epk_dismiss_notice' ) ) {
		return;
	}

	update_user_meta( get_current_user_id(), 'musicdj_epk_notice_dismissed', 1 );

	$redirect = remove_query_arg( array( 'musicdj_epk_dismiss_notice', '_wpnonce' ) );
	wp_safe_redirect( $redirect ? $redirect : admin_url() );
	exit;
}
add_action( 'admin_init', 'musicdj_epk_handle_notice_dismiss' );

/**
 * Render dismissible onboarding notice on relevant admin screens only.
 */
function musicdj_epk_render_admin_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	if ( get_user_meta( get_current_user_id(), 'musicdj_epk_notice_dismissed', true ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen ) {
		return;
	}

	$allowed_screens = array( 'dashboard', 'themes', 'appearance_page_musicdj-epk-settings' );
	if ( ! in_array( $screen->id, $allowed_screens, true ) ) {
		return;
	}

	$settings_url = admin_url( 'themes.php?page=musicdj-epk-settings' );
	$menus_url    = admin_url( 'nav-menus.php' );
	$dismiss_url  = wp_nonce_url(
		add_query_arg( 'musicdj_epk_dismiss_notice', '1' ),
		'musicdj_epk_dismiss_notice'
	);
	?>
	<div class="notice notice-info mdj-onboarding-notice">
		<p>
			<strong><?php esc_html_e( 'MusicDJ EPK is active.', 'musicdj-epk' ); ?></strong>
			<?php esc_html_e( 'Customize your stage name, artist portrait, Music & Releases discography, biography, booking email, and 1-click visual preset under Appearance -> MusicDJ EPK Settings.', 'musicdj-epk' ); ?>
		</p>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( $settings_url ); ?>"><?php esc_html_e( 'Open MusicDJ EPK Settings', 'musicdj-epk' ); ?></a>
			<a class="button button-secondary" href="<?php echo esc_url( $menus_url ); ?>"><?php esc_html_e( 'Configure Social & Primary Menus', 'musicdj-epk' ); ?></a>
			<a class="button-link" href="<?php echo esc_url( $dismiss_url ); ?>" style="margin-left:10px;"><?php esc_html_e( 'Dismiss notice', 'musicdj-epk' ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'musicdj_epk_render_admin_notice' );
