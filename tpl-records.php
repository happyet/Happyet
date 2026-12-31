<?php
/**
 * Template Name: 记录墙
 *
 * @package Happyet
 */

get_header();

$happyet_record_terms = get_terms(
	array(
		'taxonomy'   => 'happyet_record_type',
		'hide_empty' => true,
		'orderby'    => 'term_id',
		'order'      => 'ASC',
	)
);
if ( is_wp_error( $happyet_record_terms ) ) {
	$happyet_record_terms = array();
}

$happyet_type_order = array();
foreach ( $happyet_record_terms as $happyet_term ) {
	$happyet_type_order[ $happyet_term->slug ] = $happyet_term->name;
}

$happyet_records       = get_posts(
	array(
		'post_type'      => 'happyet_record',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);
$happyet_record_groups = array();
$happyet_used_types    = array();

if ( $happyet_records ) {
	usort(
		$happyet_records,
		function ( $record_a, $record_b ) {
			$date_a = get_post_meta( $record_a->ID, '_happyet_record_date', true );
			$date_b = get_post_meta( $record_b->ID, '_happyet_record_date', true );

			if ( ! $date_a || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date_a ) ) {
				$date_a = get_the_date( 'Y-m-d', $record_a );
			}
			if ( ! $date_b || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date_b ) ) {
				$date_b = get_the_date( 'Y-m-d', $record_b );
			}

			$compare = strcmp( $date_b, $date_a );
			return $compare ? $compare : ( $record_b->ID <=> $record_a->ID );
		}
	);

	foreach ( $happyet_records as $happyet_record ) {
		$happyet_date = get_post_meta( $happyet_record->ID, '_happyet_record_date', true );
		if ( ! $happyet_date || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $happyet_date ) ) {
			$happyet_date = get_the_date( 'Y-m-d', $happyet_record );
		}

		$happyet_year  = substr( $happyet_date, 0, 4 );
		$happyet_month = substr( $happyet_date, 5, 2 );
		$happyet_key   = $happyet_year . $happyet_month;

		$happyet_terms = get_the_terms( $happyet_record->ID, 'happyet_record_type' );
		if ( $happyet_terms && ! is_wp_error( $happyet_terms ) ) {
			$happyet_term = reset( $happyet_terms );
			$happyet_type = $happyet_term->slug;
			$happyet_type_name = $happyet_term->name;
			if ( ! isset( $happyet_type_order[ $happyet_type ] ) ) {
				$happyet_type_order[ $happyet_type ] = $happyet_type_name;
			}
		} else {
			$happyet_type      = 'uncategorized';
			$happyet_type_name = __( '未分类', 'happyet' );
			if ( ! isset( $happyet_type_order[ $happyet_type ] ) ) {
				$happyet_type_order[ $happyet_type ] = $happyet_type_name;
			}
		}

		if ( ! isset( $happyet_record_groups[ $happyet_key ] ) ) {
			$happyet_record_groups[ $happyet_key ] = array(
				'year'  => $happyet_year,
				'month' => $happyet_month,
				'items' => array(),
			);
		}

		$happyet_record_groups[ $happyet_key ]['items'][] = array(
			'post'      => $happyet_record,
			'original'  => get_post_meta( $happyet_record->ID, '_happyet_record_original', true ),
			'creator'   => get_post_meta( $happyet_record->ID, '_happyet_record_creator', true ),
			'own'       => get_post_meta( $happyet_record->ID, '_happyet_record_own', true ),
			'note'      => get_post_meta( $happyet_record->ID, '_happyet_record_note', true ),
			'cover'     => get_post_meta( $happyet_record->ID, '_happyet_record_cover', true ),
			'rating'    => (int) get_post_meta( $happyet_record->ID, '_happyet_record_rating', true ),
			'type'      => $happyet_type,
			'type_name' => $happyet_type_name,
		);

		if ( ! isset( $happyet_used_types[ $happyet_type ] ) ) {
			$happyet_used_types[ $happyet_type ] = array(
				'name'  => $happyet_type_name,
				'count' => 0,
			);
		}
		$happyet_used_types[ $happyet_type ]['count']++;
	}

	krsort( $happyet_record_groups );
}
?>
<div class="content-layout <?php echo is_active_sidebar( 'sidebar-1' ) ? 'has-sidebar' : 'no-sidebar'; ?>">
	<div id="content">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'post singlepost records-page' ); ?>>
					<h1 class="title line-title"><?php the_title(); ?></h1>

					<?php if ( trim( get_the_content() ) ) : ?>
						<div class="entry records-intro">
							<?php the_content(); ?>
						</div>
					<?php endif; ?>

					<?php if ( $happyet_records ) : ?>
						<nav class="records-nav" aria-label="<?php esc_attr_e( '记录类型', 'happyet' ); ?>">
							<button type="button" class="records-filter-btn is-active" data-record-filter="all" aria-pressed="true">
								<?php esc_html_e( '全部', 'happyet' ); ?><span class="records-nav-count"><?php echo esc_html( number_format_i18n( count( $happyet_records ) ) ); ?></span>
							</button>
							<?php foreach ( $happyet_type_order as $happyet_type_key => $happyet_type_label ) : ?>
								<?php if ( isset( $happyet_used_types[ $happyet_type_key ] ) ) : ?>
									<button type="button" class="records-filter-btn" data-record-filter="<?php echo esc_attr( $happyet_type_key ); ?>" aria-pressed="false">
										<?php echo esc_html( $happyet_type_label ); ?><span class="records-nav-count"><?php echo esc_html( number_format_i18n( $happyet_used_types[ $happyet_type_key ]['count'] ) ); ?></span>
									</button>
								<?php endif; ?>
							<?php endforeach; ?>
						</nav>

						<div class="records-timeline">
							<?php foreach ( $happyet_record_groups as $happyet_month_key => $happyet_group ) : ?>
								<section class="records-month" data-month="<?php echo esc_attr( $happyet_group['year'] . '-' . $happyet_group['month'] ); ?>">
									<header class="records-month-head">
										<h2 class="records-month-title">
											<span class="records-year"><?php echo esc_html( $happyet_group['year'] ); ?></span>
											<span class="records-slash" aria-hidden="true">/</span>
											<span class="records-month-num"><?php echo esc_html( $happyet_group['month'] ); ?></span>
										</h2>
										<span class="records-month-count"><?php echo esc_html( number_format_i18n( count( $happyet_group['items'] ) ) ); ?> 条</span>
									</header>

									<div class="records-grid">
										<?php foreach ( $happyet_group['items'] as $happyet_item ) : ?>
											<?php
											$happyet_post     = $happyet_item['post'];
											$happyet_title    = get_the_title( $happyet_post );
											$happyet_original = $happyet_item['original'];
											$happyet_note     = $happyet_item['note'];
											$happyet_cover    = $happyet_item['cover'];
											if ( ! $happyet_cover ) {
												$happyet_cover = get_the_post_thumbnail_url( $happyet_post, 'large' );
											}

											if ( '' === $happyet_title ) {
												$happyet_title = $happyet_original ? $happyet_original : __( '未命名记录', 'happyet' );
											}
											$happyet_cover_theme = ( abs( crc32( $happyet_title ) ) % 6 ) + 1;
											?>
											<article class="record-card" data-record-type="<?php echo esc_attr( $happyet_item['type'] ); ?>">
												<div class="record-cover<?php echo $happyet_cover ? ' has-image' : ' is-placeholder record-cover-theme-' . esc_attr( $happyet_cover_theme ); ?>">
													<span class="record-cover-kicker"><?php echo esc_html( $happyet_item['type_name'] ); ?></span>
													<?php if ( $happyet_cover ) : ?>
														<img src="<?php echo esc_url( $happyet_cover ); ?>" alt="<?php echo esc_attr( $happyet_title ); ?>" loading="lazy">
													<?php else : ?>
														<span class="record-cover-title"><?php echo esc_html( $happyet_title ); ?></span>
														<?php if ( $happyet_item['creator'] ) : ?>
															<span class="record-cover-author"><?php echo esc_html( $happyet_item['creator'] ); ?></span>
														<?php endif; ?>
													<?php endif; ?>
												</div>
												<div class="record-meta">
													<?php if ( $happyet_original ) : ?>
														<p class="record-original"><?php echo esc_html( $happyet_original ); ?></p>
													<?php endif; ?>
													<h3 class="record-title">
														<?php if ( $happyet_item['own'] ) : ?>
															<span class="record-own" title="<?php esc_attr_e( '本人翻译作品', 'happyet' ); ?>" aria-label="<?php esc_attr_e( '本人翻译作品', 'happyet' ); ?>">❀</span>
														<?php endif; ?>
														<?php echo esc_html( $happyet_title ); ?>
														<?php if ( $happyet_note ) : ?>
															<span class="record-note"><?php echo esc_html( $happyet_note ); ?></span>
														<?php endif; ?>
													</h3>
													<?php if ( $happyet_item['creator'] ) : ?>
														<?php
														$happyet_creator_label = __( '作者 / 导演', 'happyet' );
														if ( 'screen' === $happyet_item['type'] ) {
															$happyet_creator_label = __( '导演', 'happyet' );
														} elseif ( 'reading' === $happyet_item['type'] ) {
															$happyet_creator_label = __( '作者', 'happyet' );
														}
														?>
														<p class="record-creator">
															<span class="record-creator-label"><?php echo esc_html( $happyet_creator_label ); ?></span>
															<?php echo esc_html( $happyet_item['creator'] ); ?>
														</p>
													<?php endif; ?>
													<?php if ( $happyet_item['rating'] >= 1 && $happyet_item['rating'] <= 5 ) : ?>
														<p class="record-rating" aria-label="<?php echo esc_attr( sprintf( __( '推荐指数 %d 星', 'happyet' ), $happyet_item['rating'] ) ); ?>">
															<span aria-hidden="true"><?php echo esc_html( str_repeat( '★', $happyet_item['rating'] ) . str_repeat( '☆', 5 - $happyet_item['rating'] ) ); ?></span>
														</p>
													<?php endif; ?>
												</div>
											</article>
										<?php endforeach; ?>
									</div>
								</section>
							<?php endforeach; ?>
						</div>
					<?php else : ?>
						<p class="archive-empty"><?php esc_html_e( '还没有记录，请先到后台「记录墙」中添加。', 'happyet' ); ?></p>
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
