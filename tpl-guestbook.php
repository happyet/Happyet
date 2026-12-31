<?php
/**
 * Template Name: 留言板
 *
 * @package Happyet
 */

get_header();
?>
<div class="content-layout <?php echo is_active_sidebar( 'sidebar-1' ) ? 'has-sidebar' : 'no-sidebar'; ?>">
	<div id="content">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'post singlepost guestbook-page' ); ?>>
					<h1 class="title line-title"><?php the_title(); ?></h1>
					<?php happyet_post_meta( array( 'show_category' => false ) ); ?>
					<?php if ( trim( get_the_content() ) ) : ?>
						<div class="entry">
							<?php the_content(); ?>
						</div>
					<?php endif; ?>
				</article>
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			<?php endwhile; ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
	<?php get_sidebar(); ?>
</div>
<?php
get_footer();