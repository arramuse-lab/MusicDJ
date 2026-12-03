<?php
/**
 * Site header template.
 *
 * @package MusicDJ_EPK
 */

defined( 'ABSPATH' ) || exit;

$musicdj_epk_opts          = musicdj_epk_get_options();
$musicdj_epk_svg           = musicdj_epk_allowed_svg_tags();
$musicdj_epk_is_epk_home   = is_front_page() && ! is_paged() && ! empty( $musicdj_epk_opts['epk_enabled'] );
$musicdj_epk_brand_is_h1   = is_front_page() && is_home() && ! is_paged() && empty( $musicdj_epk_opts['epk_enabled'] );
$musicdj_epk_brand_display = ! empty( $musicdj_epk_opts['stage_name'] ) ? $musicdj_epk_opts['stage_name'] : get_bloginfo( 'name' );
$musicdj_epk_contact_href  = $musicdj_epk_is_epk_home ? '#contact' : home_url( '/#contact' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="mdj-skip-link screen-reader-text" href="#mdj-main">
	<?php esc_html_e( 'Skip to content', 'musicdj-epk' ); ?>
</a>

<div id="top" class="mdj-site">
	<header class="mdj-header" role="banner">
		<div class="mdj-container mdj-header-inner">
			<div class="mdj-brand">
				<?php if ( has_custom_logo() ) : ?>
					<div class="mdj-brand-logo"><?php the_custom_logo(); ?></div>
				<?php endif; ?>

				<?php if ( $musicdj_epk_brand_is_h1 ) : ?>
					<h1 class="mdj-brand-title">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
							<?php echo esc_html( $musicdj_epk_brand_display ); ?>
						</a>
					</h1>
				<?php else : ?>
					<p class="mdj-brand-title">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
							<?php echo esc_html( $musicdj_epk_brand_display ); ?>
						</a>
					</p>
				<?php endif; ?>
			</div>

			<nav id="mdj-primary-nav" class="mdj-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'musicdj-epk' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'mdj-nav-menu',
						'depth'          => 3,
						'fallback_cb'    => 'musicdj_epk_fallback_nav',
					)
				);
				?>
			</nav>

			<div class="mdj-header-actions">
				<button
					type="button"
					id="mdj-search-toggle"
					class="mdj-icon-btn"
					aria-expanded="false"
					aria-controls="mdj-search-popover"
					aria-label="<?php esc_attr_e( 'Open search', 'musicdj-epk' ); ?>"
				>
					<?php echo wp_kses( musicdj_epk_icon_svg( 'search' ), $musicdj_epk_svg ); ?>
				</button>

				<a class="mdj-btn mdj-btn-sm mdj-btn-header" href="<?php echo esc_url( $musicdj_epk_contact_href ); ?>">
					<?php esc_html_e( 'Booking', 'musicdj-epk' ); ?>
				</a>

				<button
					type="button"
					id="mdj-menu-toggle"
					class="mdj-icon-btn mdj-menu-toggle"
					aria-expanded="false"
					aria-controls="mdj-primary-nav"
					aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'musicdj-epk' ); ?>"
				>
					<span class="mdj-icon-open"><?php echo wp_kses( musicdj_epk_icon_svg( 'menu' ), $musicdj_epk_svg ); ?></span>
					<span class="mdj-icon-close"><?php echo wp_kses( musicdj_epk_icon_svg( 'close' ), $musicdj_epk_svg ); ?></span>
				</button>
			</div>
		</div>

		<div id="mdj-search-popover" class="mdj-search-popover" hidden>
			<div class="mdj-container mdj-search-popover-inner">
				<?php get_search_form(); ?>
			</div>
		</div>
	</header>

	<?php if ( has_header_image() ) : ?>
		<div class="mdj-custom-header-banner">
			<?php the_header_image_tag( array( 'class' => 'mdj-custom-header-img' ) ); ?>
		</div>
	<?php endif; ?>
