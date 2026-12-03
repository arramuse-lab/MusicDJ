<?php
/**
 * Main blog index fallback template.
 *
 * @package MusicDJ_EPK
 */

defined( 'ABSPATH' ) || exit;

get_header();

$musicdj_epk_has_sidebar = musicdj_epk_has_sidebar();
$musicdj_epk_blog_id     = (int) get_option( 'page_for_posts' );
$musicdj_epk_heading     = ( ! is_front_page() && $musicdj_epk_blog_id )
	? get_the_title( $musicdj_epk_blog_id )
	: __( 'Journal & Press Notes', 'musicdj-epk' );
?>
<main id="mdj-main" class="mdj-main" role="main" tabindex="-1">
	<div class="mdj-container mdj-page-shell">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<header class="mdj-archive-header">
			<?php if ( is_front_page() && is_home() && ! is_paged() ) : ?>
				<h2 class="mdj-archive-title"><?php echo esc_html( $musicdj_epk_heading ); ?></h2>
			<?php else : ?>
				<h1 class="mdj-archive-title"><?php echo esc_html( $musicdj_epk_heading ); ?></h1>
			<?php endif; ?>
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
						<h2><?php esc_html_e( 'Nothing Published Yet', 'musicdj-epk' ); ?></h2>
						<p><?php esc_html_e( 'Try searching the archive or explore the Electronic Press Kit homepage.', 'musicdj-epk' ); ?></p>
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
