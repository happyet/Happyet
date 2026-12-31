<?php
/**
 * Template Name: 作品集
 *
 * @package Happyet
 */

get_header();

$happyet_work_terms = get_terms(
	array(
		'taxonomy'   => 'happyet_work_type',
		'hide_empty' => true,
		'orderby'    => 'term_id',
		'order'      => 'ASC',
	)
);
if ( is_wp_error( $happyet_work_terms ) ) {
	$happyet_work_terms = array();
}

$happyet_works       = get_posts(
	array(
		'post_type'      => 'happyet_work',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);
$happyet_work_groups = array();

foreach ( $happyet_works as $happyet_work ) {
	$happyet_terms = get_the_terms( $happyet_work->ID, 'happyet_work_type' );
	if ( $happyet_terms && ! is_wp_error( $happyet_terms ) ) {
		$happyet_term = reset( $happyet_terms );
		$happyet_slug = $happyet_term->slug;
		$happyet_name = $happyet_term->name;
		$happyet_en   = trim( wp_strip_all_tags( $happyet_term->description ) );
	} else {
		$happyet_slug = 'uncategorized';
		$happyet_name = __( '未分类', 'happyet' );
		$happyet_en   = 'UNCATEGORIZED';
	}

	if ( ! isset( $happyet_work_groups[ $happyet_slug ] ) ) {
		$happyet_work_groups[ $happyet_slug ] = array(
			'slug'  => $happyet_slug,
			'name'  => $happyet_name,
			'en'    => $happyet_en,
			'items' => array(),
		);
	}
	$happyet_work_groups[ $happyet_slug ]['items'][] = $happyet_work;
}

// 保持作品类型管理页中的先后顺序。
$happyet_ordered_groups = array();
foreach ( $happyet_work_terms as $happyet_term ) {
	if ( isset( $happyet_work_groups[ $happyet_term->slug ] ) ) {
		$happyet_work_groups[ $happyet_term->slug ]['name'] = $happyet_term->name;
		$happyet_work_groups[ $happyet_term->slug ]['en']   = trim( wp_strip_all_tags( $happyet_term->description ) );
		$happyet_ordered_groups[ $happyet_term->slug ]      = $happyet_work_groups[ $happyet_term->slug ];
		unset( $happyet_work_groups[ $happyet_term->slug ] );
	}
}
foreach ( $happyet_work_groups as $happyet_slug => $happyet_group ) {
	$happyet_ordered_groups[ $happyet_slug ] = $happyet_group;
}
$happyet_work_groups = $happyet_ordered_groups;
?>
<div class="content-layout <?php echo is_active_sidebar( 'sidebar-1' ) ? 'has-sidebar' : 'no-sidebar'; ?>">
	<div id="content">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'post singlepost works-page' ); ?>>
					<h1 class="title line-title"><?php the_title(); ?></h1>

					<?php if ( trim( get_the_content() ) ) : ?>
						<div class="entry works-intro">
							<?php the_content(); ?>
						</div>
					<?php endif; ?>

					<?php if ( $happyet_works ) : ?>
						<nav class="works-nav" aria-label="<?php esc_attr_e( '作品类型导航', 'happyet' ); ?>">
							<a class="is-active" href="#works-all"><?php esc_html_e( '全部', 'happyet' ); ?><span class="works-nav-count"><?php echo esc_html( number_format_i18n( count( $happyet_works ) ) ); ?></span></a>
							<?php foreach ( $happyet_work_groups as $happyet_group ) : ?>
								<a href="#works-<?php echo esc_attr( $happyet_group['slug'] ); ?>">
									<?php echo esc_html( $happyet_group['name'] ); ?>
									<span class="works-nav-count"><?php echo esc_html( number_format_i18n( count( $happyet_group['items'] ) ) ); ?></span>
								</a>
							<?php endforeach; ?>
						</nav>

						<div class="works-sections" id="works-all">
							<?php foreach ( $happyet_work_groups as $happyet_group ) : ?>
								<section class="works-section" id="works-<?php echo esc_attr( $happyet_group['slug'] ); ?>">
									<header class="works-section-head">
										<div class="works-section-title-wrap">
											<h2 class="works-section-title"><?php echo esc_html( $happyet_group['name'] ); ?></h2>
											<?php if ( $happyet_group['en'] ) : ?>
												<span class="works-section-en"><?php echo esc_html( $happyet_group['en'] ); ?></span>
											<?php endif; ?>
										</div>
										<span class="works-section-count"><?php echo esc_html( number_format_i18n( count( $happyet_group['items'] ) ) ); ?></span>
									</header>

									<div class="works-grid">
										<?php foreach ( $happyet_group['items'] as $happyet_work ) : ?>
											<?php
											$happyet_work_title = get_the_title( $happyet_work );
											$happyet_work_en    = get_post_meta( $happyet_work->ID, '_happyet_work_en', true );
											$happyet_work_own   = get_post_meta( $happyet_work->ID, '_happyet_work_own', true );
											$happyet_work_desc  = get_post_meta( $happyet_work->ID, '_happyet_work_desc', true );
											$happyet_work_cover = get_post_meta( $happyet_work->ID, '_happyet_work_cover', true );
											if ( ! $happyet_work_cover ) {
												$happyet_work_cover = get_the_post_thumbnail_url( $happyet_work, 'large' );
											}

											if ( '' === trim( $happyet_work_title ) ) {
												$happyet_work_title = __( '未命名作品', 'happyet' );
											}
											?>
											<article class="work-card">
												<?php if ( $happyet_work_cover ) : ?>
													<button
														type="button"
														class="work-cover-button"
														data-lightbox-src="<?php echo esc_url( $happyet_work_cover ); ?>"
														data-lightbox-title="<?php echo esc_attr( $happyet_work_title ); ?>"
														data-lightbox-sub="<?php echo esc_attr( $happyet_work_en ); ?>"
														aria-label="<?php echo esc_attr( sprintf( __( '查看大图：%s', 'happyet' ), $happyet_work_title ) ); ?>"
													>
														<img src="<?php echo esc_url( $happyet_work_cover ); ?>" alt="<?php echo esc_attr( $happyet_work_title ); ?>" loading="lazy">
														<span class="work-zoom" aria-hidden="true"><?php echo happyet_icon( 'zoom-in' ); ?></span>
													</button>
												<?php else : ?>
													<div class="work-cover-button is-placeholder">
														<span class="work-cover-placeholder" aria-hidden="true"><?php echo happyet_icon( 'picture' ); ?></span>
													</div>
												<?php endif; ?>

												<div class="work-info">
													<h3 class="work-title">
														<?php if ( $happyet_work_own ) : ?>
															<span class="work-own" aria-label="<?php esc_attr_e( '本人作品', 'happyet' ); ?>">❀</span>
														<?php endif; ?>
														<?php echo esc_html( $happyet_work_title ); ?>
													</h3>
													<?php if ( $happyet_work_en ) : ?>
														<p class="work-en"><?php echo esc_html( $happyet_work_en ); ?></p>
													<?php endif; ?>
													<?php if ( $happyet_work_desc ) : ?>
														<p class="work-desc"><?php echo esc_html( $happyet_work_desc ); ?></p>
													<?php endif; ?>
												</div>
											</article>
										<?php endforeach; ?>
									</div>
								</section>
							<?php endforeach; ?>
						</div>

						<div class="work-lightbox" id="work-lightbox" hidden role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( '作品大图预览', 'happyet' ); ?>">
							<button type="button" class="work-lightbox-close" aria-label="<?php esc_attr_e( '关闭大图', 'happyet' ); ?>">
								<?php echo happyet_icon( 'close' ); ?>
							</button>
							<figure class="work-lightbox-figure">
								<img class="work-lightbox-image" alt="">
								<figcaption class="work-lightbox-caption">
									<strong class="work-lightbox-title"></strong>
									<span class="work-lightbox-sub"></span>
								</figcaption>
							</figure>
						</div>
					<?php else : ?>
						<p class="archive-empty"><?php esc_html_e( '还没有作品，请先到后台「作品集」中添加。', 'happyet' ); ?></p>
					<?php endif; ?>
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
