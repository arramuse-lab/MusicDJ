<?php
/**
 * 404 Not Found template.
 *
 * @package MusicDJ_EPK
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="mdj-main" class="mdj-main" role="main" tabindex="-1">
	<div class="mdj-container mdj-page-shell">
		<section class="mdj-surface mdj-not-found">
			<p class="mdj-section-index">404</p>
			<h1 class="mdj-archive-title"><?php esc_html_e( 'Track Not Found', 'musicdj-epk' ); ?></h1>
			<p class="mdj-not-found-desc"><?php esc_html_e( 'The page you requested could not be found. Return to the Electronic Press Kit or search the site below.', 'musicdj-epk' ); ?></p>
			<div class="mdj-not-found-search">
				<?php get_search_form(); ?>
			</div>
			<p class="mdj-not-found-home">
				<a class="mdj-btn mdj-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Back to Homepage', 'musicdj-epk' ); ?>
				</a>
			</p>
		</section>
	</div>
</main>
<?php
get_footer();
