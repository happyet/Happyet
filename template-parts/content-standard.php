<?php
/**
 * 标准文章列表项
 *
 * @package Happyet
 */

$happyet_format   = 'standard';
$happyet_has_more = (bool) preg_match( '/<!--more.*?-->/s', get_post_field( 'post_content', get_the_ID() ) );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post post-card format-' . $happyet_format ); ?>>
	<h2 class="title line-title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>

	<?php if ( ! $happyet_has_more && has_post_thumbnail() ) : ?>
		<a class="post-cover" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
			<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
		</a>
	<?php endif; ?>

	<div class="excerpt">
		<?php
		if ( $happyet_has_more ) {
			the_content( '', true );
		} else {
			the_excerpt();
		}
		?>
	</div>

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
