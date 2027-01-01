<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#ffffff">
	<script>
		(function () {
			var root = document.documentElement;
			var mode = 'system';
			try {
				var saved = localStorage.getItem('happyet-color-mode');
				if (saved === 'light' || saved === 'dark' || saved === 'system') {
					mode = saved;
				}
			} catch (e) {}
			var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
			var isDark = mode === 'dark' || (mode === 'system' && prefersDark);
			root.setAttribute('data-theme-mode', mode);
			root.setAttribute('data-theme', isDark ? 'dark' : 'light');
			var themeColor = document.querySelector('meta[name="theme-color"]');
			if (themeColor) {
				themeColor.setAttribute('content', isDark ? '#1c1a1d' : '#ffffff');
			}
		}());
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( '跳到正文', 'happyet' ); ?></a>
<div class="wrapper">
	<header id="header" class="site-header">
		<div class="header-masthead">
			<div class="site-branding">
				<?php if ( is_front_page() && is_home() ) : ?>
					<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
				<?php else : ?>
					<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
				<?php endif; ?>
				<?php
				$happyet_description = get_bloginfo( 'description', 'display' );
				if ( $happyet_description ) :
					?>
					<p class="site-description"><?php echo esc_html( $happyet_description ); ?></p>
				<?php endif; ?>
			</div>

			<div class="header-actions">
				<?php if ( has_nav_menu( 'topbar' ) ) : ?>
					<button type="button" class="header-btn nav-toggle" id="nav-toggle" aria-controls="site-nav" aria-expanded="false" aria-label="<?php esc_attr_e( '打开导航', 'happyet' ); ?>">
						<?php echo happyet_icon( 'menu' ); ?>
					</button>
				<?php endif; ?>
				<?php happyet_color_mode_toggle( 'head-color-mode-toggle' ); ?>
				<button type="button" class="header-btn search-toggle js-search-toggle" id="search-toggle" aria-controls="header-search" aria-expanded="false" aria-label="<?php esc_attr_e( '打开搜索', 'happyet' ); ?>">
					<?php echo happyet_icon( 'search' ); ?>
				</button>
			</div>
		</div>

		<div class="header-search" id="header-search" hidden>
			<div class="header-search-inner" role="dialog" aria-modal="true" aria-labelledby="header-search-title">
				<div class="header-search-head">
					<h2 id="header-search-title"><?php esc_html_e( '搜索', 'happyet' ); ?></h2>
					<button type="button" class="search-close" id="search-close" aria-label="<?php esc_attr_e( '关闭搜索', 'happyet' ); ?>">
						<?php echo happyet_icon( 'close' ); ?>
					</button>
				</div>
				<form role="search" method="get" id="header-searchform" class="header-search-form search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php echo happyet_icon( 'search', 'search-form-icon' ); ?>
					<label class="screen-reader-text" for="header-s"><?php esc_html_e( '搜索：', 'happyet' ); ?></label>
					<input class="search-field" type="search" name="s" id="header-s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( '输入关键词，按回车搜索…', 'happyet' ); ?>">
					<button type="submit" class="search-submit" aria-label="<?php esc_attr_e( '搜索', 'happyet' ); ?>"><?php esc_html_e( '搜索', 'happyet' ); ?></button>
				</form>
				<?php
				$happyet_tags = wp_tag_cloud(
					array(
						'orderby'  => 'count',
						'order'    => 'DESC',
						'smallest' => 14,
						'largest'  => 14,
						'unit'     => 'px',
						'number'   => 10,
						'echo'     => false,
					)
				);
				if ( $happyet_tags ) :
					?>
					<div class="search-tags-row">
						<span class="search-tags-label"><?php esc_html_e( '热门', 'happyet' ); ?></span>
						<div class="search-tags"><?php echo $happyet_tags; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress 生成的标签云 HTML. ?></div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</header>
	<?php if ( has_nav_menu( 'topbar' ) ) : ?>
		<div class="header-nav-bar">
			<a class="nav-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
			<nav id="site-nav" class="site-nav" aria-label="<?php esc_attr_e( '主菜单', 'happyet' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'topbar',
						'container'      => false,
						'depth'          => 2,
						'fallback_cb'    => false,
						'menu_class'     => 'nav-menu',
					)
				);
				?>
			</nav>
		</div>
	<?php endif; ?>
	<main id="main" class="site-main">