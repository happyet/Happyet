<?php
/**
 * Template Name: 标签
 *
 * @package Happyet
 */

get_header();

$happyet_categories     = get_categories(
	array(
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
	)
);
$happyet_tags           = get_tags(
	array(
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
	)
);
$happyet_featured_limit = 36;
$happyet_featured_tags  = array_slice( $happyet_tags, 0, $happyet_featured_limit );
$happyet_more_tags      = array_slice( $happyet_tags, $happyet_featured_limit );
?>
<div class="content-layout <?php echo is_active_sidebar( 'sidebar-1' ) ? 'has-sidebar' : 'no-sidebar'; ?>">
	<div id="content">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'post singlepost taxonomy-page' ); ?>>
					<h1 class="title line-title"><?php the_title(); ?></h1>

					<?php if ( trim( get_the_content() ) ) : ?>
						<div class="entry">
							<?php the_content(); ?>
						</div>
					<?php endif; ?>

					<section class="taxonomy-section" aria-label="<?php esc_attr_e( '分类', 'happyet' ); ?>">
						<div class="taxonomy-section-head">
							<h2 class="taxonomy-section-title">
								<span><?php esc_html_e( '分类', 'happyet' ); ?></span>
								<span class="taxonomy-section-count"><?php echo esc_html( number_format_i18n( count( $happyet_categories ) ) ); ?></span>
							</h2>
						</div>

						<?php if ( $happyet_categories ) : ?>
							<ul class="category-grid">
								<?php foreach ( $happyet_categories as $happyet_category ) : ?>
									<li class="category-grid-item">
										<a class="category-card" href="<?php echo esc_url( get_category_link( $happyet_category->term_id ) ); ?>">
											<span class="category-card-name"><?php echo esc_html( $happyet_category->name ); ?></span>
											<span class="category-card-count"><?php echo esc_html( number_format_i18n( $happyet_category->count ) ); ?></span>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php else : ?>
							<p class="archive-empty"><?php esc_html_e( '还没有分类。', 'happyet' ); ?></p>
						<?php endif; ?>
					</section>

					<section class="taxonomy-section" aria-label="<?php esc_attr_e( '标签', 'happyet' ); ?>">
						<div class="taxonomy-section-head">
							<h2 class="taxonomy-section-title">
								<span><?php esc_html_e( '标签', 'happyet' ); ?></span>
								<span class="taxonomy-section-count"><?php echo esc_html( number_format_i18n( count( $happyet_tags ) ) ); ?></span>
							</h2>
						</div>

						<?php if ( $happyet_tags ) : ?>
							<div class="tags-page-cloud tags-page-cloud-featured">
								<?php foreach ( $happyet_featured_tags as $happyet_tag ) : ?>
									<a class="tags-page-link<?php echo $happyet_tag->count >= 30 ? ' tag-hot' : ''; ?>" href="<?php echo esc_url( get_tag_link( $happyet_tag ) ); ?>">
										<span class="tags-page-name"><?php echo esc_html( $happyet_tag->name ); ?></span>
										<span class="tags-page-count"><?php echo esc_html( number_format_i18n( $happyet_tag->count ) ); ?></span>
									</a>
								<?php endforeach; ?>
							</div>

							<?php if ( $happyet_more_tags ) : ?>
								<details class="tags-more">
									<summary class="tags-more-toggle">
										<span class="tags-more-label"><?php esc_html_e( '全部标签', 'happyet' ); ?></span>
										<span class="tags-more-note">
											<?php
											/* translators: %s: additional tag count. */
											printf( esc_html__( '展开其余 %s 个', 'happyet' ), esc_html( number_format_i18n( count( $happyet_more_tags ) ) ) );
											?>
										</span>
										<?php echo happyet_icon( 'arrow-right', 'tags-more-arrow' ); ?>
									</summary>
									<div class="tags-page-cloud tags-page-cloud-all">
										<?php foreach ( $happyet_more_tags as $happyet_tag ) : ?>
											<a class="tags-page-link" href="<?php echo esc_url( get_tag_link( $happyet_tag ) ); ?>">
												<span class="tags-page-name"><?php echo esc_html( $happyet_tag->name ); ?></span>
												<span class="tags-page-count"><?php echo esc_html( number_format_i18n( $happyet_tag->count ) ); ?></span>
											</a>
										<?php endforeach; ?>
									</div>
								</details>
							<?php endif; ?>
						<?php else : ?>
							<p class="archive-empty"><?php esc_html_e( '还没有标签。', 'happyet' ); ?></p>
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
