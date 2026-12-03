<?php
/**
 * Single post template.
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

		<div class="mdj-layout <?php echo $musicdj_epk_has_sidebar ? 'mdj-layout-with-sidebar' : 'mdj-layout-full'; ?>">
			<div class="mdj-primary">
				<?php
				while ( have_posts() ) :
					the_post();
					$musicdj_epk_cats = get_the_category();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'mdj-surface mdj-singular-card' ); ?>>
						<header class="mdj-entry-header">
							<div class="mdj-entry-meta">
								<?php if ( ! empty( $musicdj_epk_cats ) && ! is_wp_error( $musicdj_epk_cats ) ) : ?>
									<a class="mdj-post-cat" href="<?php echo esc_url( get_category_link( $musicdj_epk_cats[0]->term_id ) ); ?>">
										<?php echo esc_html( $musicdj_epk_cats[0]->name ); ?>
									</a>
								<?php endif; ?>
								<time class="mdj-post-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
									<?php echo esc_html( get_the_date( '' ) ); ?>
								</time>
								<span class="mdj-post-author">
									<?php
									printf(
										/* translators: %s: Post author display name. */
										esc_html__( 'By %s', 'musicdj-epk' ),
										esc_html( get_the_author() )
									);
									?>
								</span>
							</div>

							<h1 class="mdj-entry-title"><?php echo esc_html( musicdj_epk_get_post_title() ); ?></h1>
						</header>

						<?php if ( has_post_thumbnail() ) : ?>
							<figure class="mdj-entry-media">
								<?php
								the_post_thumbnail(
									'large',
									array(
										'class'         => 'mdj-entry-hero-img',
										'loading'       => 'eager',
										'decoding'      => 'sync',
										'fetchpriority' => 'high',
									)
								);
								?>
							</figure>
						<?php endif; ?>

						<div class="entry-content mdj-entry-content">
							<?php
							the_content();

							wp_link_pages(
								array(
									'before' => '<nav class="mdj-page-links" aria-label="' . esc_attr__( 'Page navigation', 'musicdj-epk' ) . '"><span>' . esc_html__( 'Pages:', 'musicdj-epk' ) . '</span>',
									'after'  => '</nav>',
								)
							);
							?>
						</div>

						<?php if ( has_tag() ) : ?>
							<footer class="mdj-entry-footer">
								<div class="mdj-entry-tags">
									<?php the_tags( '<span class="mdj-micro-label">' . esc_html__( 'Tags', 'musicdj-epk' ) . '</span> ', ' ', '' ); ?>
								</div>
							</footer>
						<?php endif; ?>
					</article>

					<?php
					the_post_navigation(
						array(
							'prev_text' => '<span class="mdj-nav-dir">' . esc_html__( 'Previous', 'musicdj-epk' ) . '</span><span class="mdj-nav-title">%title</span>',
							'next_text' => '<span class="mdj-nav-dir">' . esc_html__( 'Next', 'musicdj-epk' ) . '</span><span class="mdj-nav-title">%title</span>',
						)
					);

					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
				endwhile;
				?>
			</div>

			<?php if ( $musicdj_epk_has_sidebar ) : ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>
		</div>
	</div>
</main>
<?php
get_footer();
