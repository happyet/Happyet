<?php
/**
 * 侧边栏模板
 *
 * @package Happyet
 */

if ( is_active_sidebar( 'sidebar-1' ) ) :
	$happyet_site_name    = get_bloginfo( 'name' );
	$happyet_site_initial = function_exists( 'mb_substr' ) ? mb_substr( $happyet_site_name, 0, 1, 'UTF-8' ) : substr( $happyet_site_name, 0, 1 );
	$happyet_post_count   = (int) wp_count_posts( 'post' )->publish;
	$happyet_cat_count    = wp_count_terms( array( 'taxonomy' => 'category', 'hide_empty' => true ) );
	$happyet_tag_count    = wp_count_terms( array( 'taxonomy' => 'post_tag', 'hide_empty' => true ) );
	$happyet_cat_count    = is_wp_error( $happyet_cat_count ) ? 0 : (int) $happyet_cat_count;
	$happyet_tag_count    = is_wp_error( $happyet_tag_count ) ? 0 : (int) $happyet_tag_count;
	$happyet_description  = get_bloginfo( 'description', 'display' );
	?>
	<aside id="sidebar" class="sidebar" aria-label="<?php esc_attr_e( '侧边栏', 'happyet' ); ?>">
		<section class="sidebar-about">
			<div class="sidebar-avatar" aria-hidden="true"><?php echo esc_html( $happyet_site_initial ); ?></div>
			<h2 class="sidebar-about-title"><?php echo esc_html( $happyet_site_name ); ?></h2>
			<?php if ( $happyet_description ) : ?>
				<p class="sidebar-about-desc"><?php echo esc_html( $happyet_description ); ?></p>
			<?php endif; ?>
			<div class="sidebar-stats">
				<div class="sidebar-stat">
					<strong><?php echo esc_html( number_format_i18n( $happyet_post_count ) ); ?></strong>
					<span><?php esc_html_e( '文章', 'happyet' ); ?></span>
				</div>
				<div class="sidebar-stat">
					<strong><?php echo esc_html( number_format_i18n( $happyet_cat_count ) ); ?></strong>
					<span><?php esc_html_e( '分类', 'happyet' ); ?></span>
				</div>
				<div class="sidebar-stat">
					<strong><?php echo esc_html( number_format_i18n( $happyet_tag_count ) ); ?></strong>
					<span><?php esc_html_e( '标签', 'happyet' ); ?></span>
				</div>
			</div>
		</section>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	</aside>
<?php endif; ?>