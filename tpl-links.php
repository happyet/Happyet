<?php
/**
 * Template Name: 友情链接
 *
 * @package Happyet
 */

get_header();

$happyet_links = get_bookmarks(
	array(
		'orderby' => 'name',
		'order'   => 'ASC',
	)
);
?>
<div class="content-layout <?php echo is_active_sidebar( 'sidebar-1' ) ? 'has-sidebar' : 'no-sidebar'; ?>">
	<div id="content">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'post singlepost' ); ?>>
					<h1 class="title line-title"><?php the_title(); ?></h1>
					<?php happyet_post_meta( array( 'show_category' => false ) ); ?>
					<?php if ( trim( get_the_content() ) ) : ?>
						<div class="entry">
							<?php
							the_content();
							wp_link_pages(
								array(
									'before'      => '<div class="page-links"><span class="page-links-title">' . esc_html__( '分页：', 'happyet' ) . '</span>',
									'after'       => '</div>',
									'link_before' => '<span>',
									'link_after'  => '</span>',
									'pagelink'    => '<span class="screen-reader-text">' . esc_html__( '第', 'happyet' ) . ' </span>%',
									'separator'   => '<span class="screen-reader-text">, </span>',
								)
							);
							?>
						</div>
					<?php endif; ?>

					<?php if ( $happyet_links ) : ?>
						<section class="links-section" aria-label="<?php esc_attr_e( '友情链接', 'happyet' ); ?>">
							<h2 class="links-section-title"><?php esc_html_e( '友情链接', 'happyet' ); ?></h2>
							<ul class="links-grid">
								<?php foreach ( $happyet_links as $happyet_link ) : ?>
									<?php
									$happyet_link_name = trim( wp_strip_all_tags( $happyet_link->link_name ) );
									if ( '' === $happyet_link_name ) {
										continue;
									}
									$happyet_link_initial = mb_substr( $happyet_link_name, 0, 1, 'UTF-8' );
									$happyet_link_host    = wp_parse_url( $happyet_link->link_url, PHP_URL_HOST );
									$happyet_link_host    = $happyet_link_host ? preg_replace( '#^www\.#i', '', $happyet_link_host ) : $happyet_link->link_url;
									$happyet_link_desc    = trim( wp_strip_all_tags( $happyet_link->link_description ) );
									?>
									<li class="links-grid-item">
										<a class="link-card" href="<?php echo esc_url( $happyet_link->link_url ); ?>" target="_blank" rel="noopener noreferrer">
											<span class="link-avatar" aria-hidden="true"><?php echo esc_html( $happyet_link_initial ); ?></span>
											<span class="link-info">
												<strong class="link-name"><?php echo esc_html( $happyet_link_name ); ?></strong>
												<?php if ( $happyet_link_desc ) : ?>
													<span class="link-desc"><?php echo esc_html( $happyet_link_desc ); ?></span>
												<?php endif; ?>
												<span class="link-host"><?php echo esc_html( $happyet_link_host ); ?></span>
											</span>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</section>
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