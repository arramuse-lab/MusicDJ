<?php
/**
 * Search results template.
 *
 * @package MusicDJ_EPK
 */

defined( 'ABSPATH' ) || exit;

get_header();

$musicdj_epk_has_sidebar = musicdj_epk_has_sidebar();
?>
<main id="mdj-main" class="mdj-main" role="main" tabindex="-1">
	<div class="mdj-container mdj-page-shell">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<header class="mdj-archive-header">
			<h1 class="mdj-archive-title">
				<?php
				printf(
					/* translators: %s: Search query string. */
					esc_html__( 'Search Results for: %s', 'musicdj-epk' ),
					'<span>' . esc_html( get_search_query() ) . '</span>'
				);
				?>
			</h1>
		</header>

		<div class="mdj-layout <?php echo $musicdj_epk_has_sidebar ? 'mdj-layout-with-sidebar' : 'mdj-layout-full'; ?>">
			<div class="mdj-primary">
				<?php if ( have_posts() ) : ?>
					<div class="mdj-post-grid">
						<?php
						$musicdj_epk_idx = 0;
						while ( have_posts() ) :
							the_post();
							get_template_part(
								'template-parts/post-card',
								null,
								array( 'is_lcp' => ( 0 === $musicdj_epk_idx ) )
							);
							++$musicdj_epk_idx;
						endwhile;
						?>
					</div>

					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 2,
							'prev_text' => esc_html__( 'Previous', 'musicdj-epk' ),
							'next_text' => esc_html__( 'Next', 'musicdj-epk' ),
						)
					);
					?>
				<?php else : ?>
					<div class="mdj-surface mdj-empty-state">
						<h2><?php esc_html_e( 'Nothing Found', 'musicdj-epk' ); ?></h2>
						<p><?php esc_html_e( 'No entries matched your search query. Try another keyword below.', 'musicdj-epk' ); ?></p>
						<?php get_search_form(); ?>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $musicdj_epk_has_sidebar ) : ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>
		</div>
	</div>
</main>
<?php
get_footer();
