<?php
/**
 * 搜索表单
 *
 * @package Happyet
 */
?>
<form role="search" method="get" id="searchform" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="s"><?php esc_html_e( '搜索：', 'happyet' ); ?></label>
	<input class="search-field" type="search" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" id="s" placeholder="<?php esc_attr_e( '输入关键词搜索…', 'happyet' ); ?>">
	<button type="submit" class="search-submit" aria-label="<?php esc_attr_e( '搜索', 'happyet' ); ?>">
		<?php echo happyet_icon( 'search' ); ?>
	</button>
</form>