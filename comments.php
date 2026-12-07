<?php
/**
 * The template for displaying comments
 *
 * Includes both the comment list and the comment form.
 *
 * @package CoderslyShop
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area bt-comments-area">

	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$comment_count = (int) get_comments_number();

			if ( 1 === $comment_count ) {
				printf(
					/* translators: %1$s: Post title. */
					esc_html__( 'One comment on “%1$s”', 'codersly-shop' ),
					'<span>' . esc_html( get_the_title() ) . '</span>'
				);
			} else {
				printf(
					/* translators: 1: Number of comments, 2: Post title. */
					esc_html(
						_n(
							'%1$s comment on “%2$s”',
							'%1$s comments on “%2$s”',
							$comment_count,
							'codersly-shop'
						)
					),
					number_format_i18n( $comment_count ),
					'<span>' . esc_html( get_the_title() ) . '</span>'
				);
			}
			?>
		</h2><!-- .comments-title -->

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 50,
				)
			);
			?>
		</ol><!-- .comment-list -->

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php
	// If comments are closed and there are comments, show a short note.
	if ( ! comments_open() && $comment_count && post_type_supports( get_post_type(), 'comments' ) ) :
		?>
		<p class="no-comments">
			<?php esc_html_e( 'Comments are closed.', 'codersly-shop' ); ?>
		</p>
	<?php endif; ?>

	<?php
	$commenter     = wp_get_current_commenter();
	$req           = get_option( 'require_name_email' );
	$aria_req      = $req ? " aria-required='true'" : '';
	$html_req      = $req ? " required='required'" : '';
	$author_field  = '<p class="comment-form-author bt-field-wrap">'
		. '<label for="author">' . esc_html__( 'Name', 'codersly-shop' ) . ( $req ? ' <span class="required">*</span>' : '' ) . '</label>'
		. '<input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '" size="30" maxlength="245" class="bt-field"' . $aria_req . $html_req . ' />'
		. '</p>';
	$email_field   = '<p class="comment-form-email bt-field-wrap">'
		. '<label for="email">' . esc_html__( 'Email', 'codersly-shop' ) . ( $req ? ' <span class="required">*</span>' : '' ) . '</label>'
		. '<input id="email" name="email" type="email" value="' . esc_attr( $commenter['comment_author_email'] ) . '" size="30" maxlength="100" class="bt-field"' . $aria_req . $html_req . ' />'
		. '</p>';

	comment_form(
		array(
			'class_form'           => 'bt-comment-form',
			'class_submit'         => 'bt-btn bt-btn--primary bt-comment-submit',
			'label_submit'         => esc_html__( 'Post Comment', 'codersly-shop' ),
			'title_reply_before'   => '<h3 id="reply-title" class="comment-reply-title bt-comment-title">',
			'title_reply_after'    => '</h3>',
			'comment_notes_before' => '<p class="comment-notes bt-comment-notes">' . esc_html__( 'Your email address will not be published.', 'codersly-shop' ) . '</p>',
			'comment_field'        => '<p class="comment-form-comment bt-field-wrap">'
				. '<label for="comment">' . esc_html__( 'Comment', 'codersly-shop' ) . ' <span class="required">*</span></label>'
				. '<textarea id="comment" name="comment" cols="45" rows="3" maxlength="65525" class="bt-field" required="required" aria-required="true"></textarea>'
				. '</p>',
			'fields'               => array(
				'author' => $author_field,
				'email'  => $email_field,
			),
		)
	);
	?>
</div><!-- #comments -->
