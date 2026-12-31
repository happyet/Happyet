<?php
/**
 * 一句话 / 随笔文章列表项
 *
 * @package Happyet
 */

$happyet_format = happyet_get_display_format();
$happyet_text   = happyet_trim_text( get_post_field( 'post_content', get_the_ID() ), 220 );

if ( '' === $happyet_text ) {
    $happyet_text = wp_strip_all_tags( get_the_excerpt() );
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post post-card format-' . $happyet_format ); ?>>
	<div class="status-card">
		<div class="status-avatar" aria-hidden="true">
			<?php echo get_avatar( get_the_author_meta( 'user_email' ), 46 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress 生成的头像 HTML. ?>
		</div>
		<div class="status-body">
			<p class="status-text"><?php echo nl2br( esc_html( $happyet_text ) ); ?></p>
			<div class="status-footer">
				<span class="status-author"><?php the_author(); ?></span>
				<span class="status-dot" aria-hidden="true">&middot;</span>
				<a href="<?php the_permalink(); ?>"><?php echo get_the_title() ? esc_html( get_the_title() ) : esc_html__( '查看留言', 'happyet' ); ?> <?php echo happyet_icon( 'arrow-right' ); ?></a>
			</div>
		</div>
	</div>

	<?php
	happyet_post_meta(
		array(
			'show_sticky' => true,
			'show_format' => true,
			'format'      => $happyet_format,
		)
	);
	?>
</article>
