<?php
/**
 * 链接文章列表项
 *
 * @package Happyet
 */

$happyet_format  = 'link';
$happyet_link    = happyet_get_link_data( get_the_ID() );
$happyet_url     = $happyet_link['url'] ? $happyet_link['url'] : get_permalink();
$happyet_excerpt = happyet_trim_text( get_post_field( 'post_content', get_the_ID() ), 120 );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post post-card format-' . $happyet_format ); ?>>
	<h2 class="title line-title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>

	<div class="link-card">
		<span class="link-icon" aria-hidden="true"><?php echo happyet_icon( 'link' ); ?></span>
		<div class="link-info">
			<span class="link-host"><?php echo esc_html( $happyet_link['host'] ? $happyet_link['host'] : __( '外部链接', 'happyet' ) ); ?></span>
			<a class="link-url" href="<?php echo esc_url( $happyet_url ); ?>" target="_blank" rel="noopener nofollow">
				<?php echo esc_html( $happyet_link['text'] ? $happyet_link['text'] : $happyet_url ); ?>
			</a>
		</div>
		<?php echo happyet_icon( 'direction-right', 'link-arrow' ); ?>
	</div>

	<?php if ( $happyet_excerpt ) : ?>
		<div class="excerpt excerpt-compact"><p><?php echo esc_html( $happyet_excerpt ); ?></p></div>
	<?php endif; ?>

	<?php
	happyet_post_meta(
		array(
			'show_format' => true,
			'format'      => $happyet_format,
		)
	);
	?>
</article>
