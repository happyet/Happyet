<?php
/**
 * 音频文章列表项
 *
 * @package Happyet
 */

$happyet_format  = 'audio';
$happyet_excerpt = happyet_trim_text( get_post_field( 'post_content', get_the_ID() ), 140 );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post post-card format-' . $happyet_format ); ?>>
	<div class="audio-card">
		<div class="audio-disc" aria-hidden="true"><?php echo happyet_icon( 'bofang' ); ?></div>
		<div class="audio-info">
			<span class="audio-label"><?php esc_html_e( '音频 · LISTEN', 'happyet' ); ?></span>
			<h2 class="title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>
			<?php if ( $happyet_excerpt ) : ?>
				<p class="audio-desc"><?php echo esc_html( $happyet_excerpt ); ?></p>
			<?php endif; ?>
			<a class="audio-link" href="<?php the_permalink(); ?>"><?php esc_html_e( '收听全文', 'happyet' ); ?> <?php echo happyet_icon( 'arrow-right-bold' ); ?></a>
		</div>
	</div>

	<?php
	happyet_post_meta(
		array(
			'show_format' => true,
			'format'      => $happyet_format,
		)
	);
	?>
</article>
