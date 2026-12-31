<?php
/**
 * 404 模板
 *
 * @package Happyet
 */

get_header();
?>
<div class="content-layout no-sidebar">
	<div id="content">
		<section class="post error-404 not-found">
			<h1 class="title line-title">404 - 页面不存在或已删除</h1>
			<div class="entry">
				<p>您查看的页面不存在或已经被博主删除，可试试用关键词搜索。</p>
				<?php get_search_form(); ?>
			</div>
		</section>
	</div>
</div>
<?php
get_footer();