	</main>
	<footer id="footer" class="site-footer">
		<div class="footer-inner">
			<div class="footer-brand">
				<?php
				$happyet_footer_desc = get_bloginfo( 'description', 'display' );
				if ( $happyet_footer_desc ) :
					?>
					<p class="footer-tagline"><?php echo esc_html( $happyet_footer_desc ); ?></p>
				<?php endif; ?>
			</div>

			<?php
			$happyet_social_links  = array();
			$happyet_social_fields = array(
				'weibo'    => array(
					'mod'   => 'happyet_social_weibo',
					'label' => __( '微博', 'happyet' ),
				),
				'x'        => array(
					'mod'   => 'happyet_social_x',
					'label' => __( 'X（Twitter）', 'happyet' ),
				),
				'facebook' => array(
					'mod'   => 'happyet_social_facebook',
					'label' => 'Facebook',
				),
				'youtube'  => array(
					'mod'   => 'happyet_social_youtube',
					'label' => 'YouTube',
				),
				'telegram' => array(
					'mod'   => 'happyet_social_telegram',
					'label' => 'Telegram',
				),
				'qq'       => array(
					'mod'   => 'happyet_social_qq',
					'label' => 'QQ',
				),
				'email'    => array(
					'mod'   => 'happyet_social_email',
					'label' => __( '邮箱', 'happyet' ),
				),
			);

			foreach ( $happyet_social_fields as $happyet_social_key => $happyet_social_field ) {
				$happyet_social_url = trim( (string) get_theme_mod( $happyet_social_field['mod'], '' ) );
				if ( ! $happyet_social_url ) {
					continue;
				}
				if ( 'email' === $happyet_social_key ) {
					$happyet_social_url = 'mailto:' . $happyet_social_url;
				}
				$happyet_social_links[ $happyet_social_key ] = array(
					'label' => $happyet_social_field['label'],
					'url'   => $happyet_social_url,
				);
			}

			if ( get_theme_mod( 'happyet_social_rss', true ) ) {
				$happyet_social_links['rss'] = array(
					'label' => __( 'RSS 订阅', 'happyet' ),
					'url'   => get_feed_link(),
				);
			}

			$happyet_social_links = apply_filters( 'happyet_social_links', $happyet_social_links );
			if ( is_array( $happyet_social_links ) && $happyet_social_links ) :
				?>
				<nav class="footer-social" aria-label="<?php esc_attr_e( '社交链接', 'happyet' ); ?>">
					<?php foreach ( $happyet_social_links as $happyet_social_key => $happyet_social ) : ?>
						<?php
						$happyet_social_icon = happyet_icon( $happyet_social_key );
						if ( ! $happyet_social_icon || empty( $happyet_social['url'] ) ) {
							continue;
						}
						$happyet_social_url  = (string) $happyet_social['url'];
						$happyet_social_mail = 0 === strpos( $happyet_social_url, 'mailto:' );
						?>
						<a class="footer-social-link" href="<?php echo esc_url( $happyet_social_url ); ?>"<?php echo $happyet_social_mail ? '' : ' target="_blank" rel="noopener"'; ?> aria-label="<?php echo esc_attr( $happyet_social['label'] ); ?>" title="<?php echo esc_attr( $happyet_social['label'] ); ?>">
							<?php echo $happyet_social_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 主题内联 SVG 图标. ?>
						</a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>

			<div class="footer-bottom">
				<p class="footer-copy">
					&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
				</p>
				<p class="footer-credit">
					Powered by <a href="<?php echo esc_url( __( 'https://wordpress.org/', 'happyet' ) ); ?>" target="_blank" rel="noopener">WordPress</a>
					<span class="footer-sep" aria-hidden="true">/</span>
					Theme by <a href="https://lms.im" target="_blank" rel="noopener">LMS</a>
				</p>
			</div>
		</div>
	</footer>
</div>
<div class="site-rail" id="site-rail" role="group" aria-label="<?php esc_attr_e( '快捷操作', 'happyet' ); ?>">
	<?php happyet_color_mode_toggle( 'rail-color-mode-toggle' ); ?>
	<button type="button" class="header-btn search-toggle rail-search-toggle js-search-toggle" id="rail-search-toggle" aria-controls="header-search" aria-expanded="false" aria-label="<?php esc_attr_e( '打开搜索', 'happyet' ); ?>">
		<?php echo happyet_icon( 'search' ); ?>
	</button>
</div>
<button type="button" class="back-to-top" id="back-to-top" aria-label="<?php esc_attr_e( '返回顶部', 'happyet' ); ?>">
	<?php echo happyet_icon( 'top' ); ?>
</button>
<?php wp_footer(); ?>
</body>
</html>
