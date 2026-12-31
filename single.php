<?php
/**
 * 单篇文章模板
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
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'post singlepost' ); ?>>
					<h1 class="title line-title"><?php the_title(); ?></h1>
					<?php happyet_post_meta( array( 'show_format' => true ) ); ?>
					<div class="entry">
						<?php
						the_content();
						wp_link_pages(
							array(
								'before'      => '<div class="page-links">',
								'after'       => '</div>',
								'link_before' => '<span>',
								'link_after'  => '</span>',
								'pagelink'    => '<span class="screen-reader-text">' . esc_html__( '第', 'happyet' ) . ' </span>%',
								'separator'   => '<span class="screen-reader-text">, </span>',
							)
						);
						?>
					</div>
					<div class="post-footer">
						<?php if ( has_tag() ) : ?>
							<div class="post-tags">
								<div class="tag-list">
									<?php foreach ( get_the_tags() as $happyet_tag ) : ?>
										<a href="<?php echo esc_url( get_tag_link( $happyet_tag->term_id ) ); ?>" rel="tag"><span class="tag-hash" aria-hidden="true">#</span><?php echo esc_html( $happyet_tag->name ); ?></a>
									<?php endforeach; ?>
								</div>
							</div>
						<?php endif; ?>
						<?php
						$happyet_author_id     = (int) get_the_author_meta( 'ID' );
						$happyet_author_name   = get_the_author();
						$happyet_author_desc   = get_the_author_meta( 'description' );
						$happyet_author_url    = $happyet_author_id ? get_author_posts_url( $happyet_author_id ) : home_url( '/' );
						$happyet_author_avatar = $happyet_author_id ? get_avatar( $happyet_author_id, 80 ) : get_avatar( get_option( 'admin_email' ), 80 );
						if ( ! $happyet_author_id || '' === trim( (string) $happyet_author_name ) ) {
							$happyet_author_name   = get_bloginfo( 'name' );
							$happyet_author_desc   = get_bloginfo( 'description' );
							$happyet_author_url    = home_url( '/' );
							$happyet_author_avatar = get_avatar( get_option( 'admin_email' ), 80 );
						}
						?>
						<div class="about-author">
							<?php echo $happyet_author_avatar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress 生成的头像 HTML. ?>
							<div class="author-info">
								<a class="author-link" href="<?php echo esc_url( $happyet_author_url ); ?>" rel="author"><strong><?php echo esc_html( $happyet_author_name ); ?></strong></a>
								<?php if ( $happyet_author_desc ) : ?>
									<span class="author-description"><?php echo wp_kses_post( $happyet_author_desc ); ?></span>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</article>
				<?php
				$happyet_prev = get_previous_post();
				$happyet_next = get_next_post();
				if ( $happyet_prev || $happyet_next ) :
					?>
					<nav class="post-navigation" aria-label="<?php esc_attr_e( '文章导航', 'happyet' ); ?>">
						<div class="post-nav-grid">
							<?php if ( $happyet_prev ) : ?>
								<a class="post-nav-item post-nav-prev" href="<?php echo esc_url( get_permalink( $happyet_prev ) ); ?>">
									<span class="post-nav-label">
										<svg class="post-nav-icon" viewBox="0 0 16 16" aria-hidden="true"><path d="M10 3 5 8l5 5"/></svg>
										<?php esc_html_e( '上一篇', 'happyet' ); ?>
									</span>
									<span class="post-nav-title"><?php echo esc_html( get_the_title( $happyet_prev ) ); ?></span>
								</a>
							<?php endif; ?>
							<?php if ( $happyet_next ) : ?>
								<a class="post-nav-item post-nav-next" href="<?php echo esc_url( get_permalink( $happyet_next ) ); ?>">
									<span class="post-nav-label">
										<?php esc_html_e( '下一篇', 'happyet' ); ?>
										<svg class="post-nav-icon" viewBox="0 0 16 16" aria-hidden="true"><path d="m6 3 5 5-5 5"/></svg>
									</span>
									<span class="post-nav-title"><?php echo esc_html( get_the_title( $happyet_next ) ); ?></span>
								</a>
							<?php endif; ?>
						</div>
					</nav>
				<?php endif; ?>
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