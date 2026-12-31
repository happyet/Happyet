<?php
/**
 * 对话文章列表项
 *
 * @package Happyet
 */

$happyet_format = 'chat';
$happyet_raw    = trim( wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', get_the_ID() ) ) ) );
$happyet_lines  = array_values( array_filter( array_map( 'trim', preg_split( '/\r?\n+/', $happyet_raw ) ) ) );
$happyet_lines  = array_slice( $happyet_lines, 0, 8 );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post post-card format-' . $happyet_format ); ?>>
	<h2 class="title line-title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>

	<div class="chat-card">
		<?php foreach ( $happyet_lines as $happyet_index => $happyet_line ) : ?>
			<?php
			$happyet_speaker = '';
			$happyet_message = $happyet_line;

			if ( preg_match( '/^([^：:]{1,12})[：:]\s*(.+)$/u', $happyet_line, $happyet_match ) ) {
				$happyet_speaker = trim( $happyet_match[1] );
				$happyet_message = trim( $happyet_match[2] );
			}

			$happyet_side = ( 0 === $happyet_index % 2 ) ? 'left' : 'right';
			?>
			<div class="chat-line chat-<?php echo esc_attr( $happyet_side ); ?>">
				<?php if ( $happyet_speaker ) : ?>
					<span class="chat-speaker"><?php echo esc_html( $happyet_speaker ); ?></span>
				<?php endif; ?>
				<p class="chat-text"><?php echo esc_html( $happyet_message ); ?></p>
			</div>
		<?php endforeach; ?>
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
