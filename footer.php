<?php
/**
 * Site footer template.
 *
 * @package MusicDJ_EPK
 */

defined( 'ABSPATH' ) || exit;

$musicdj_epk_opts  = musicdj_epk_get_options();
$musicdj_epk_brand = ! empty( $musicdj_epk_opts['stage_name'] ) ? $musicdj_epk_opts['stage_name'] : get_bloginfo( 'name' );
?>
	<footer class="mdj-footer" role="contentinfo">
		<div class="mdj-container mdj-footer-inner">
			<div class="mdj-footer-brand">
				<p class="mdj-footer-name"><?php echo esc_html( $musicdj_epk_brand ); ?></p>
				<p class="mdj-footer-meta">
					<?php
					printf(
						/* translators: 1: Current year, 2: Artist or site name. */
						esc_html__( '&copy; %1$s %2$s. Electronic Press Kit.', 'musicdj-epk' ),
						esc_html( wp_date( 'Y' ) ),
						esc_html( $musicdj_epk_brand )
					);
					?>
				</p>
			</div>

			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav class="mdj-footer-nav" aria-label="<?php esc_attr_e( 'Footer Navigation', 'musicdj-epk' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'mdj-footer-menu',
							'depth'          => 1,
						)
					);
					?>
				</nav>
			<?php endif; ?>

			<div class="mdj-footer-socials">
				<?php musicdj_epk_render_social_menu( 'icon' ); ?>
			</div>
		</div>
	</footer>
</div><!-- /.mdj-site -->

<?php wp_footer(); ?>
</body>
</html>
