<?php
/**
 * 搜索结果模板
 *
 * @package Happyet
 */

get_header();
?>
<div class="content-layout <?php echo is_active_sidebar( 'sidebar-1' ) ? 'has-sidebar' : 'no-sidebar'; ?>">
	<div id="content">
		<?php if ( have_posts() ) : ?>
			<header class="archive-header">
				<h1 class="page-title">
					<?php
					printf(
						/* translators: %s: 搜索关键词 */
						esc_html__( '“%s”的搜索结果', 'happyet' ),
						'<strong>' . esc_html( get_search_query() ) . '</strong>'
					);
					?>
				</h1>
			</header>
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content' );
			endwhile;
			?>
			<?php happyet_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
	<?php get_sidebar(); ?>
</div>
<?php
get_footer();