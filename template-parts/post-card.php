<?php
/**
 * LCP-aware editorial post card for WordPress Journal, Archive, and Search views.
 *
 * @package MusicDJ_EPK
 */

defined( 'ABSPATH' ) || exit;

$musicdj_epk_is_lcp = ! empty( $args['is_lcp'] );
$musicdj_epk_cats   = get_the_category();
$musicdj_epk_title  = musicdj_epk_get_post_title();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'mdj-surface mdj-post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="mdj-post-card-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php
			the_post_thumbnail(
				'musicdj-epk-card',
				array(
					'class'         => 'mdj-post-card-img',
					'loading'       => $musicdj_epk_is_lcp ? 'eager' : 'lazy',
					'decoding'      => $musicdj_epk_is_lcp ? 'sync' : 'async',
					'fetchpriority' => $musicdj_epk_is_lcp ? 'high' : 'auto',
				)
			);
			?>
		</a>
	<?php endif; ?>

	<div class="mdj-post-card-body">
		<div class="mdj-post-card-meta">
			<?php if ( is_sticky() && is_home() && ! is_paged() ) : ?>
				<span class="mdj-sticky-badge"><?php esc_html_e( 'Featured', 'musicdj-epk' ); ?></span>
			<?php endif; ?>

			<?php if ( ! empty( $musicdj_epk_cats ) && ! is_wp_error( $musicdj_epk_cats ) ) : ?>
				<a class="mdj-post-cat" href="<?php echo esc_url( get_category_link( $musicdj_epk_cats[0]->term_id ) ); ?>">
					<?php echo esc_html( $musicdj_epk_cats[0]->name ); ?>
				</a>
			<?php endif; ?>

			<a class="mdj-post-date" href="<?php the_permalink(); ?>">
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
					<?php echo esc_html( get_the_date( '' ) ); ?>
				</time>
			</a>
		</div>

		<h2 class="mdj-post-card-title">
			<a href="<?php the_permalink(); ?>"><?php echo esc_html( $musicdj_epk_title ); ?></a>
		</h2>

		<div class="mdj-post-card-excerpt">
			<?php the_excerpt(); ?>
		</div>
	</div>
</article>
