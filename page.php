<?php
/**
 * Static page template.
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
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'mdj-surface mdj-singular-card' ); ?>>
						<header class="mdj-entry-header">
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
					</article>

					<?php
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
