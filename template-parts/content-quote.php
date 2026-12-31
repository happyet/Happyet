<?php
/**
 * 引用文章列表项
 *
 * @package Happyet
 */

$happyet_format = 'quote';
$happyet_quote  = happyet_get_quote_data( get_the_ID() );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post post-card format-' . $happyet_format ); ?>>
	<div class="quote-card">
		<span class="quote-mark" aria-hidden="true">&ldquo;</span>
		<blockquote class="quote-text"><?php echo nl2br( esc_html( $happyet_quote['text'] ) ); ?></blockquote>
		<?php if ( $happyet_quote['cite'] ) : ?>
			<cite class="quote-cite">&mdash;&mdash; <?php echo esc_html( $happyet_quote['cite'] ); ?></cite>
		<?php endif; ?>
		<?php if ( get_the_title() ) : ?>
			<a class="quote-title" href="<?php the_permalink(); ?>"><?php the_title(); ?> <?php echo happyet_icon( 'arrow-right' ); ?></a>
		<?php endif; ?>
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
