<?php
/**
 * 图片文章列表项
 *
 * @package Happyet
 */

$happyet_format   = 'image';
$happyet_images   = happyet_get_content_images( get_the_ID(), 0, false );
$happyet_total    = count( $happyet_images );
$happyet_cover    = $happyet_total ? $happyet_images[0] : '';
if ( ! $happyet_cover && has_post_thumbnail() ) {
	$happyet_cover = get_the_post_thumbnail_url( get_the_ID(), 'large' );
}
$happyet_excerpt  = happyet_trim_text( get_post_field( 'post_content', get_the_ID() ), 110 );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post post-card format-' . $happyet_format ); ?>>
	<?php if ( $happyet_cover ) : ?>
		<a class="image-cover" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
			<img src="<?php echo esc_url( $happyet_cover ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy">
			<?php if ( $happyet_total > 1 ) : ?>
				<span class="image-count"><?php echo happyet_icon( 'picture' ); ?> <?php echo esc_html( $happyet_total ); ?> 张</span>
			<?php endif; ?>
		</a>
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
