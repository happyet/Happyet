<?php
/**
 * 相册 / 多图文章列表项
 *
 * @package Happyet
 */

$happyet_format        = 'gallery';
$happyet_all_images    = happyet_get_content_images( get_the_ID(), 0, false );
$happyet_total_images  = count( $happyet_all_images );
$happyet_images        = array_slice( $happyet_all_images, 0, 6 );
$happyet_count         = count( $happyet_images );
$happyet_excerpt       = happyet_trim_text( get_post_field( 'post_content', get_the_ID() ), 120 );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post post-card format-' . $happyet_format ); ?>>
	<?php if ( $happyet_count >= 2 ) : ?>
		<div class="gallery-preview gallery-preview--<?php echo esc_attr( $happyet_count ); ?>" aria-label="<?php echo esc_attr( sprintf( __( '共 %d 张图片', 'happyet' ), $happyet_total_images ) ); ?>">
			<?php foreach ( $happyet_images as $happyet_index => $happyet_url ) : ?>
				<a class="gallery-item" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
					<img src="<?php echo esc_url( $happyet_url ); ?>" alt="<?php echo esc_attr( sprintf( __( '%1$s - 图片 %2$d', 'happyet' ), get_the_title(), $happyet_index + 1 ) ); ?>" loading="lazy">
				</a>
			<?php endforeach; ?>
			<span class="gallery-count"><?php echo esc_html( $happyet_total_images ); ?> 张</span>
		</div>
	<?php endif; ?>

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
