<?php
/**
 * 无内容时的提示模板
 *
 * @package Happyet
 */
?>
<section class="post not-found">
	<h2 class="title line-title"><?php esc_html_e( '没有找到相关内容', 'happyet' ); ?></h2>
	<div class="entry">
		<p><?php esc_html_e( '换个关键词试试，也许会有新的发现。', 'happyet' ); ?></p>
		<?php get_search_form(); ?>
	</div>
</section>