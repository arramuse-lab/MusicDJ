<?php
/**
 * Front page template: renders the minimalist Electronic Press Kit (EPK)
 * and optionally displays WordPress dispatches/posts for Theme Unit Test compatibility.
 *
 * @package MusicDJ_EPK
 */

defined( 'ABSPATH' ) || exit;

get_header();

$musicdj_epk_opts         = musicdj_epk_get_options();
$musicdj_epk_show_epk     = ! is_paged() && ! empty( $musicdj_epk_opts['epk_enabled'] );
$musicdj_epk_has_sidebar  = musicdj_epk_has_sidebar();
$musicdj_epk_show_journal = is_home() && ( ! $musicdj_epk_show_epk || ! empty( $musicdj_epk_opts['show_journal_on_front'] ) );
?>
<main id="mdj-main" class="mdj-main" role="main" tabindex="-1">
	<?php
	if ( $musicdj_epk_show_epk ) {
		get_template_part( 'template-parts/epk-sections' );
	}
	?>

	<?php if ( ! is_home() && have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			$musicdj_epk_page_content = trim( get_the_content() );
			if ( '' !== $musicdj_epk_page_content || ! $musicdj_epk_show_epk ) :
				?>
				<section class="mdj-section mdj-front-page-content">
					<div class="mdj-container">
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'mdj-surface mdj-singular-card' ); ?>>
							<?php if ( ! $musicdj_epk_show_epk ) : ?>
								<header class="mdj-entry-header">
									<h1 class="mdj-entry-title"><?php echo esc_html( musicdj_epk_get_post_title() ); ?></h1>
								</header>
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
					</div>
				</section>
				<?php
			endif;
		endwhile;
		?>
	<?php elseif ( $musicdj_epk_show_journal ) : ?>
		<section id="journal" class="mdj-section mdj-section-journal" aria-labelledby="mdj-journal-heading">
			<div class="mdj-container">
				<div class="mdj-section-head">
					<div>
						<?php if ( $musicdj_epk_show_epk ) : ?>
							<p class="mdj-section-index"><?php esc_html_e( '04 / Journal & Dispatches', 'musicdj-epk' ); ?></p>
							<h2 id="mdj-journal-heading" class="mdj-section-title"><?php esc_html_e( 'Latest Press Notes & Updates', 'musicdj-epk' ); ?></h2>
						<?php elseif ( is_paged() ) : ?>
							<h1 id="mdj-journal-heading" class="mdj-section-title"><?php esc_html_e( 'Latest Press Notes & Updates', 'musicdj-epk' ); ?></h1>
						<?php else : ?>
							<h2 id="mdj-journal-heading" class="mdj-section-title"><?php esc_html_e( 'Latest Press Notes & Updates', 'musicdj-epk' ); ?></h2>
						<?php endif; ?>
					</div>
				</div>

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
										array(
											'is_lcp' => ( ! $musicdj_epk_show_epk && 0 === $musicdj_epk_idx ),
										)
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
								<p><?php esc_html_e( 'No press notes published yet.', 'musicdj-epk' ); ?></p>
							</div>
						<?php endif; ?>
					</div>

					<?php if ( $musicdj_epk_has_sidebar ) : ?>
						<?php get_sidebar(); ?>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>
<?php
get_footer();
