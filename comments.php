<?php
/**
 * 评论模板
 *
 * @package Happyet
 */

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php esc_html_e( '留言', 'happyet' ); ?>
			<span class="comments-count"><?php echo esc_html( number_format_i18n( get_comments_number() ) ); ?></span>
		</h2>
		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 42,
					'walker'      => new Happyet_Walker_Comment(),
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="no-comments"><?php esc_html_e( '评论已关闭。', 'happyet' ); ?></p>
	<?php endif; ?>

	<?php
	$commenter = wp_get_current_commenter();
	$req       = get_option( 'require_name_email' );
	$aria_req  = $req ? " aria-required='true' required" : '';
	$fields    = array(
		'author' => '<p class="comment-form-author"><label class="screen-reader-text" for="author">' . esc_html__( '昵称', 'happyet' ) . '</label><input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '" size="30" maxlength="245"' . $aria_req . ' placeholder="' . esc_attr__( '昵称', 'happyet' ) . ( $req ? ' *' : '' ) . '" /></p>',
		'email'  => '<p class="comment-form-email"><label class="screen-reader-text" for="email">' . esc_html__( '邮箱', 'happyet' ) . '</label><input id="email" name="email" type="email" value="' . esc_attr( $commenter['comment_author_email'] ) . '" size="30" maxlength="100"' . $aria_req . ' placeholder="' . esc_attr__( '邮箱', 'happyet' ) . ( $req ? ' *' : '' ) . '" /></p>',
		'url'    => '<p class="comment-form-url"><label class="screen-reader-text" for="url">' . esc_html__( '网址', 'happyet' ) . '</label><input id="url" name="url" type="url" value="' . esc_attr( $commenter['comment_author_url'] ) . '" size="30" maxlength="200" placeholder="' . esc_attr__( '网址（可选）', 'happyet' ) . '" /></p>',
	);

	comment_form(
		array(
			'class_form'          => 'comment-form',
			'class_submit'        => 'comment-submit',
			'title_reply'         => esc_html__( '发表评论', 'happyet' ),
			'title_reply_to'      => esc_html__( '回复 %s', 'happyet' ),
			'cancel_reply_link'   => esc_html__( '取消回复', 'happyet' ),
			'label_submit'        => esc_html__( '发表评论', 'happyet' ),
			'title_reply_before'  => '<h2 id="reply-title" class="comment-reply-title">',
			'title_reply_after'   => '</h2>',
			'comment_notes_before' => '<p class="comment-notes">' . esc_html__( '邮箱地址不会被公开。必填项已用 * 标注。', 'happyet' ) . '</p>',
			'comment_field'       => '<p class="comment-form-comment"><label class="screen-reader-text" for="comment">' . esc_html__( '评论内容', 'happyet' ) . '</label><textarea id="comment" name="comment" cols="45" rows="5" maxlength="65525" aria-required="true" required placeholder="' . esc_attr__( '写下你的想法…', 'happyet' ) . '"></textarea></p>',
			'fields'              => apply_filters( 'comment_form_default_fields', $fields ),
			'submit_button'       => '<button name="%1$s" type="submit" id="%2$s" class="%3$s">%4$s</button>',
			'submit_field'        => '<p class="form-submit">%1$s %2$s</p>',
		)
	);
	?>
</div>