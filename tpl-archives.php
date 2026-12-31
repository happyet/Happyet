<?php
/**
 * Template Name: 存档
 *
 * @package Happyet
 */

get_header();

$happyet_archive_posts = get_posts(
	array(
		'post_type'   => 'post',
		'post_status' => 'publish',
		'numberposts' => -1,
		'orderby'     => 'date',
		'order'       => 'DESC',
	)
);
$happyet_years         = array();
foreach ( $happyet_archive_posts as $happyet_archive_post ) {
	$happyet_year = get_the_date( 'Y', $happyet_archive_post );
	if ( ! isset( $happyet_years[ $happyet_year ] ) ) {
		$happyet_years[ $happyet_year ] = array();
	}
	$happyet_years[ $happyet_year ][] = $happyet_archive_post;
}
$happyet_current_year = wp_date( 'Y' );
?>
<div class="content-layout <?php echo is_active_sidebar( 'sidebar-1' ) ? 'has-sidebar' : 'no-sidebar'; ?>">
	<div id="content">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'post singlepost archive-page-article' ); ?>>
					<h1 class="title line-title"><?php the_title(); ?></h1>
					<?php happyet_post_meta( array( 'show_category' => false ) ); ?>
					<?php if ( trim( get_the_content() ) ) : ?>
						<div class="entry">
							<?php the_content(); ?>
						</div>
					<?php endif; ?>

					<section class="archive-page" aria-label="<?php esc_attr_e( '文章存档', 'happyet' ); ?>">
						<div class="archive-summary">
							<p class="archive-summary-total">共收录 <strong><?php echo esc_html( number_format_i18n( count( $happyet_archive_posts ) ) ); ?></strong> 篇文章</p>
							<p class="archive-summary-hint">按年份归档，点击年份可展开或收起</p>
						</div>

						<?php if ( $happyet_years ) : ?>
							<div class="archive-timeline">
								<?php foreach ( $happyet_years as $happyet_year => $happyet_year_posts ) : ?>
									<details class="archive-year"<?php echo ( (string) $happyet_year === (string) $happyet_current_year ) ? ' open' : ''; ?>>
										<summary class="archive-year-summary">
											<span class="archive-year-num"><?php echo esc_html( $happyet_year ); ?></span>
											<span class="archive-year-count"><?php echo esc_html( number_format_i18n( count( $happyet_year_posts ) ) ); ?> 篇</span>
											<?php echo happyet_icon( 'arrow-right', 'archive-year-arrow' ); ?>
										</summary>
										<ul class="archive-posts">
											<?php foreach ( $happyet_year_posts as $happyet_archive_post ) : ?>
												<li class="archive-post-item">
													<a class="archive-post-link" href="<?php echo esc_url( get_permalink( $happyet_archive_post ) ); ?>">
														<time class="archive-post-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $happyet_archive_post ) ); ?>"><?php echo esc_html( get_the_date( 'm-d', $happyet_archive_post ) ); ?></time>
														<span class="archive-post-title"><?php echo esc_html( get_the_title( $happyet_archive_post ) ); ?></span>
													</a>
												</li>
											<?php endforeach; ?>
										</ul>
									</details>
								<?php endforeach; ?>
							</div>
						<?php else : ?>
							<p class="archive-empty"><?php esc_html_e( '还没有发布文章。', 'happyet' ); ?></p>
						<?php endif; ?>
					</section>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
	<?php get_sidebar(); ?>
</div>
<?php
get_footer();