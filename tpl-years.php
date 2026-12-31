<?php
/**
 * Template Name: 年度图片墙
 *
 * @package Happyet
 */

get_header();

$happyet_years_page_id = get_the_ID();
$happyet_years_posts_raw = get_theme_mod( 'happyet_years_posts', null );
$happyet_years_category  = get_theme_mod( 'happyet_years_category', null );

// 兼容旧版本页面里保存过的年度图片墙设置.
if ( null === $happyet_years_posts_raw ) {
	$happyet_years_posts_raw = (string) get_post_meta( $happyet_years_page_id, '_happyet_years_posts', true );
}
if ( null === $happyet_years_category ) {
	$happyet_years_category = (int) get_post_meta( $happyet_years_page_id, '_happyet_years_category', true );
}

$happyet_years_ids      = array_filter( array_map( 'absint', explode( ',', (string) $happyet_years_posts_raw ) ) );
$happyet_years_category = absint( $happyet_years_category );

$happyet_years_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => -1,
	'orderby'             => 'date',
	'order'               => 'DESC',
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);

if ( $happyet_years_ids ) {
	$happyet_years_args['post__in'] = $happyet_years_ids;
} elseif ( $happyet_years_category ) {
	$happyet_years_args['cat'] = $happyet_years_category;
}

$happyet_years_posts  = get_posts( $happyet_years_args );
$happyet_years_groups = array();

foreach ( $happyet_years_posts as $happyet_years_item ) {
	$happyet_years_year = get_the_date( 'Y', $happyet_years_item );
	if ( ! isset( $happyet_years_groups[ $happyet_years_year ] ) ) {
		$happyet_years_groups[ $happyet_years_year ] = array();
	}
	$happyet_years_groups[ $happyet_years_year ][] = $happyet_years_item;
}
krsort( $happyet_years_groups, SORT_NUMERIC );
?>
<div class="content-layout no-sidebar">
	<div id="content">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'post singlepost years-page' ); ?>>
					<h1 class="title line-title"><?php the_title(); ?></h1>

					<?php if ( trim( get_the_content() ) ) : ?>
						<div class="entry years-intro">
							<?php the_content(); ?>
						</div>
					<?php endif; ?>

					<?php if ( $happyet_years_groups ) : ?>
						<section class="years-wall" aria-label="<?php esc_attr_e( '按年份展示文章图片', 'happyet' ); ?>">
							<div class="years-summary">
								<p>共收录 <strong><?php echo esc_html( number_format_i18n( count( $happyet_years_posts ) ) ); ?></strong> 篇文章</p>
								<p>跨越 <strong><?php echo esc_html( number_format_i18n( count( $happyet_years_groups ) ) ); ?></strong> 个年份</p>
							</div>

							<?php if ( count( $happyet_years_groups ) > 1 ) : ?>
								<nav class="years-nav" aria-label="<?php esc_attr_e( '年份导航', 'happyet' ); ?>">
									<?php foreach ( $happyet_years_groups as $happyet_years_year => $happyet_years_year_posts ) : ?>
										<a href="#year-<?php echo esc_attr( $happyet_years_year ); ?>">
											<?php echo esc_html( $happyet_years_year ); ?>
											<span class="years-nav-count"><?php echo esc_html( number_format_i18n( count( $happyet_years_year_posts ) ) ); ?></span>
										</a>
									<?php endforeach; ?>
								</nav>
							<?php endif; ?>

							<?php foreach ( $happyet_years_groups as $happyet_years_year => $happyet_years_year_posts ) : ?>
								<section class="years-year" id="year-<?php echo esc_attr( $happyet_years_year ); ?>">
									<header class="years-year-head">
										<h2 class="years-year-title"><?php echo esc_html( $happyet_years_year ); ?></h2>
										<span class="years-year-count"><?php echo esc_html( number_format_i18n( count( $happyet_years_year_posts ) ) ); ?> 篇</span>
									</header>

									<div class="years-grid">
										<?php foreach ( $happyet_years_year_posts as $happyet_years_item ) : ?>
											<?php
											$happyet_years_title = get_the_title( $happyet_years_item );
											if ( '' === trim( $happyet_years_title ) ) {
												$happyet_years_title = __( '未命名文章', 'happyet' );
											}
											$happyet_years_images = happyet_get_content_images( $happyet_years_item, 1, true );
											$happyet_years_image  = ! empty( $happyet_years_images ) ? $happyet_years_images[0] : '';
											?>
											<a class="year-card" href="<?php echo esc_url( get_permalink( $happyet_years_item ) ); ?>">
												<div class="year-card-media<?php echo $happyet_years_image ? '' : ' is-placeholder'; ?>">
													<?php if ( $happyet_years_image ) : ?>
														<img src="<?php echo esc_url( $happyet_years_image ); ?>" alt="<?php echo esc_attr( $happyet_years_title ); ?>" loading="lazy" decoding="async">
													<?php else : ?>
														<span class="year-card-placeholder" aria-hidden="true"><?php echo happyet_icon( 'picture' ); ?></span>
													<?php endif; ?>
												</div>
												<div class="year-card-body">
													<h3 class="year-card-title"><?php echo esc_html( $happyet_years_title ); ?></h3>
													<time class="year-card-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $happyet_years_item ) ); ?>"><?php echo esc_html( get_the_date( 'm-d', $happyet_years_item ) ); ?></time>
												</div>
											</a>
										<?php endforeach; ?>
									</div>
								</section>
							<?php endforeach; ?>
						</section>
					<?php else : ?>
						<p class="years-empty"><?php esc_html_e( '还没有符合条件的文章。请在「外观 → 自定义 → 年度图片墙」中选择分类或填写文章 ID。', 'happyet' ); ?></p>
					<?php endif; ?>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
