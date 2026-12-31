<?php
/**
 * 视频文章列表项
 *
 * @package Happyet
 */

$happyet_format  = 'video';
$happyet_images  = happyet_get_content_images( get_the_ID(), 1 );
$happyet_cover   = $happyet_images ? $happyet_images[0] : '';
$happyet_excerpt = happyet_trim_text( get_post_field( 'post_content', get_the_ID() ), 120 );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post post-card format-' . $happyet_format ); ?>>
	<a class="video-cover" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
		<?php if ( $happyet_cover ) : ?>
			<img src="<?php echo esc_url( $happyet_cover ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy">
			<span class="play-button"><span class="play-button-icon"><?php echo happyet_icon( 'play-filling' ); ?></span></span>
		<?php else : ?>
			<span class="video-placeholder">
				<?php echo happyet_icon( 'film-filling' ); ?>
				<span><?php esc_html_e( '视频', 'happyet' ); ?></span>
			</span>
		<?php endif; ?>
	</a>

	<h2 class="title line-title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>

	<?php if ( $happyet_excerpt ) : ?>
		<div class="excerpt excerpt-compact"><p><?php echo esc_html( $happyet_excerpt ); ?></p></div>
	<?php endif; ?>

	<?php
	happyet_post_meta(
		array(
			'show_sticky' => true,
			'show_format' => true,
			'show_more'   => true,
			'format'      => $happyet_format,
		)
	);
	?>
</article>
