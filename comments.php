<?php
/**
 * Comments template with password protection guard and threaded comments support.
 *
 * @package MusicDJ_EPK
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="mdj-surface mdj-comments-area" aria-label="<?php esc_attr_e( 'Comments', 'musicdj-epk' ); ?>">
	<?php if ( have_comments() ) : ?>
		<h2 class="mdj-comments-title">
			<?php
			$musicdj_epk_count = (int) get_comments_number();
			printf(
				/* translators: 1: Comment count, 2: Post title. */
				esc_html(
					_n(
						'%1$s Comment on &ldquo;%2$s&rdquo;',
						'%1$s Comments on &ldquo;%2$s&rdquo;',
						$musicdj_epk_count,
						'musicdj-epk'
					)
				),
				esc_html( number_format_i18n( $musicdj_epk_count ) ),
				esc_html( musicdj_epk_get_post_title() )
			);
			?>
		</h2>

		<ol class="mdj-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 40,
				)
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			array(
				'prev_text' => esc_html__( 'Older Comments', 'musicdj-epk' ),
				'next_text' => esc_html__( 'Newer Comments', 'musicdj-epk' ),
			)
		);
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="mdj-no-comments"><?php esc_html_e( 'Comments are closed.', 'musicdj-epk' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply_before' => '<h3 id="reply-title" class="mdj-comment-reply-title">',
			'title_reply_after'  => '</h3>',
		)
	);
	?>
</section>
