<?php
/**
 * Comments template.
 *
 * @package Sports_News_WordPress_Theme
 */

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$sports_news_comment_count = get_comments_number();
			printf(
				/* translators: %s: number of comments. */
				esc_html( _n( '%s Comment', '%s Comments', $sports_news_comment_count, 'sports-news-wordpress-theme' ) ),
				esc_html( number_format_i18n( $sports_news_comment_count ) )
			);
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			array(
				'prev_text' => '&laquo; ' . esc_html__( 'Older Comments', 'sports-news-wordpress-theme' ),
				'next_text' => esc_html__( 'Newer Comments', 'sports-news-wordpress-theme' ) . ' &raquo;',
				'class'     => 'comment-navigation',
			)
		);
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'sports-news-wordpress-theme' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'        => esc_html__( 'Leave a Comment', 'sports-news-wordpress-theme' ),
			'title_reply_before' => '<h2 id="reply-title" class="comment-reply-title">',
			'title_reply_after'  => '</h2>',
		)
	);
	?>
</div>
