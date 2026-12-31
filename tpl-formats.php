<?php
/**
 * Template Name: 文章模式预览
 *
 * @package Happyet
 */

get_header();

$happyet_demo = get_template_directory_uri() . '/static/img/demo/';
$happyet_meta = '<li class="meta-date">' . happyet_icon( 'calendar' ) . ' <time datetime="2026-12-29">2026-12-29</time></li><li class="meta-category">随笔</li><li class="meta-views">' . happyet_icon( 'browse' ) . ' 128</li><li class="meta-comments">' . happyet_icon( 'chat' ) . ' 6</li>';
?>
<div class="content-layout no-sidebar">
	<div id="content">
		<div class="formats-preview">
			<header class="formats-intro">
				<span class="formats-kicker">Happyet Post Formats</span>
				<h1 class="formats-title">文章模式预览</h1>
				<p class="formats-desc">以下为示例数据，用于预览主题对个人博客常见内容形式的列表呈现方式。发布文章时可在编辑页选择「文章形式」，主题也会根据正文内容自动识别图片、多图、引用等类型。</p>
				<nav class="formats-index" aria-label="文章模式目录">
					<a href="#demo-standard">标准文章</a>
					<a href="#demo-quote">引用</a>
					<a href="#demo-gallery">相册</a>
					<a href="#demo-image">图片</a>
					<a href="#demo-status">一句话</a>
					<a href="#demo-aside">随笔</a>
					<a href="#demo-link">链接</a>
					<a href="#demo-video">视频</a>
					<a href="#demo-audio">音频</a>
					<a href="#demo-chat">对话</a>
				</nav>
				<?php
				$happyet_typo_post = get_page_by_path( 'typography-demo', OBJECT, 'post' );
				if ( $happyet_typo_post && 'publish' === get_post_status( $happyet_typo_post ) ) :
					?>
					<p class="formats-related"><a href="<?php echo esc_url( get_permalink( $happyet_typo_post ) ); ?>">查看文章内排版预设示例 <?php echo happyet_icon( 'arrow-right' ); ?></a></p>
				<?php endif; ?>
			</header>

			<section class="demo-section" id="demo-standard">
				<div class="demo-label"><span>01</span> 标准文章 <em>Standard</em></div>
				<article class="post post-card format-standard">
					<h2 class="title line-title"><a href="#demo-standard">这几天在车上花的钱</a></h2>
					<a class="post-cover" href="#demo-standard" aria-hidden="true" tabindex="-1">
						<img src="<?php echo esc_url( $happyet_demo . 'qishan-3.webp' ); ?>" alt="示例封面图" loading="lazy">
					</a>
					<div class="excerpt">
						<p>从年初开始记每一笔和车有关的开销，加油、停车、保养、过路费，零零碎碎加起来比想象中多不少。把账单摊开来看，有些钱花得挺值，有些则完全可以省下来。</p>
					</div>
					<ul class="post-meta">
						<li class="meta-format"><span class="format-badge">文章</span></li>
						<?php echo $happyet_meta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 示例静态标记. ?>
						<li class="meta-more"><a href="#demo-standard">阅读全文 <?php echo happyet_icon( 'arrow-right' ); ?></a></li>
					</ul>
				</article>
			</section>

			<section class="demo-section" id="demo-quote">
				<div class="demo-label"><span>02</span> 引用 <em>Quote</em></div>
				<article class="post post-card format-quote">
					<div class="quote-card">
						<span class="quote-mark" aria-hidden="true">&ldquo;</span>
						<blockquote class="quote-text">生活不是我们活过的日子，而是我们记住的日子，我们为了讲述而在记忆中重现的日子。</blockquote>
						<cite class="quote-cite">&mdash;&mdash; 加西亚·马尔克斯</cite>
						<a class="quote-title" href="#demo-quote">关于记忆的注脚 <?php echo happyet_icon( 'arrow-right' ); ?></a>
					</div>
					<ul class="post-meta">
						<li class="meta-format"><span class="format-badge">引用</span></li>
						<?php echo $happyet_meta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 示例静态标记. ?>
					</ul>
				</article>
			</section>

			<section class="demo-section" id="demo-gallery">
				<div class="demo-label"><span>03</span> 相册 / 多图 <em>Gallery</em></div>
				<article class="post post-card format-gallery">
					<div class="gallery-preview gallery-preview--6" aria-label="共 6 张图片">
						<?php for ( $happyet_i = 1; $happyet_i <= 6; $happyet_i++ ) : ?>
							<a class="gallery-item" href="#demo-gallery" tabindex="-1" aria-hidden="true">
								<img src="<?php echo esc_url( $happyet_demo . 'qishan-' . $happyet_i . '.webp' ); ?>" alt="旗山公园示例图片 <?php echo esc_attr( $happyet_i ); ?>" loading="lazy">
							</a>
						<?php endfor; ?>
						<span class="gallery-count">6 张</span>
					</div>
					<h2 class="title line-title"><a href="#demo-gallery">旗山公园散步</a></h2>
					<div class="excerpt excerpt-compact">
						<p>午后的光落在树梢，沿着山路慢慢走，随手拍下一些片段。风从山谷里吹过来，整座城市在身后慢慢变小。</p>
					</div>
					<ul class="post-meta">
						<li class="meta-format"><span class="format-badge">相册</span></li>
						<?php echo $happyet_meta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 示例静态标记. ?>
						<li class="meta-more"><a href="#demo-gallery">阅读全文 <?php echo happyet_icon( 'arrow-right' ); ?></a></li>
					</ul>
				</article>
			</section>

			<section class="demo-section" id="demo-image">
				<div class="demo-label"><span>04</span> 图片 <em>Image</em></div>
				<article class="post post-card format-image">
					<a class="image-cover" href="#demo-image" aria-hidden="true" tabindex="-1">
						<img src="<?php echo esc_url( $happyet_demo . 'moon-1.jpg' ); ?>" alt="今晚的月亮示例图片" loading="lazy">
						<span class="image-count"><?php echo happyet_icon( 'picture' ); ?> 2 张</span>
					</a>
					<h2 class="title line-title"><a href="#demo-image">今晚的月亮</a></h2>
					<div class="excerpt excerpt-compact">
						<p>今夜月明人尽望，不知秋思落谁家。抬头看见又圆又亮的月亮，忍不住停下来拍了两张。</p>
					</div>
					<ul class="post-meta">
						<li class="meta-format"><span class="format-badge">图片</span></li>
						<?php echo $happyet_meta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 示例静态标记. ?>
						<li class="meta-more"><a href="#demo-image">阅读全文 <?php echo happyet_icon( 'arrow-right' ); ?></a></li>
					</ul>
				</article>
			</section>

			<section class="demo-section" id="demo-status">
				<div class="demo-label"><span>05</span> 一句话 <em>Status</em></div>
				<article class="post post-card format-status">
					<div class="status-card">
						<div class="status-avatar" aria-hidden="true"><span class="avatar-fallback">林</span></div>
						<div class="status-body">
							<p class="status-text">把复杂的事情做简单，把简单的事情做认真。今天也要早点睡。</p>
							<div class="status-footer">
								<span class="status-author">林海草原</span>
								<span class="status-dot" aria-hidden="true">&middot;</span>
								<a href="#demo-status">查看留言 <?php echo happyet_icon( 'arrow-right' ); ?></a>
							</div>
						</div>
					</div>
					<ul class="post-meta">
						<li class="meta-format"><span class="format-badge">一句话</span></li>
						<?php echo $happyet_meta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 示例静态标记. ?>
					</ul>
				</article>
			</section>

			<section class="demo-section" id="demo-aside">
				<div class="demo-label"><span>06</span> 随笔 <em>Aside</em></div>
				<article class="post post-card format-aside">
					<div class="status-card">
						<div class="status-avatar" aria-hidden="true"><span class="avatar-fallback">林</span></div>
						<div class="status-body">
							<p class="status-text">夜里翻到几年前的旧照片，忽然觉得时间过得很快。记录本身就是一种挽留，哪怕只是三言两语。</p>
							<div class="status-footer">
								<span class="status-author">林海草原</span>
								<span class="status-dot" aria-hidden="true">&middot;</span>
								<a href="#demo-aside">查看留言 <?php echo happyet_icon( 'arrow-right' ); ?></a>
							</div>
						</div>
					</div>
					<ul class="post-meta">
						<li class="meta-format"><span class="format-badge">随笔</span></li>
						<?php echo $happyet_meta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 示例静态标记. ?>
					</ul>
				</article>
			</section>

			<section class="demo-section" id="demo-link">
				<div class="demo-label"><span>07</span> 链接 <em>Link</em></div>
				<article class="post post-card format-link">
					<h2 class="title line-title"><a href="#demo-link">一个值得收藏的链接</a></h2>
					<div class="link-card">
						<span class="link-icon" aria-hidden="true"><?php echo happyet_icon( 'link' ); ?></span>
						<div class="link-info">
							<span class="link-host">github.com</span>
							<a class="link-url" href="#demo-link">https://github.com/happyet/Happyet</a>
						</div>
						<?php echo happyet_icon( 'direction-right', 'link-arrow' ); ?>
					</div>
					<div class="excerpt excerpt-compact">
						<p>Happyet 主题的开源仓库，记录了这个博客主题的完整代码与更新日志。</p>
					</div>
					<ul class="post-meta">
						<li class="meta-format"><span class="format-badge">链接</span></li>
						<?php echo $happyet_meta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 示例静态标记. ?>
					</ul>
				</article>
			</section>

			<section class="demo-section" id="demo-video">
				<div class="demo-label"><span>08</span> 视频 <em>Video</em></div>
				<article class="post post-card format-video">
					<a class="video-cover" href="#demo-video" aria-hidden="true" tabindex="-1">
						<img src="<?php echo esc_url( $happyet_demo . 'qishan-2.webp' ); ?>" alt="示例视频封面" loading="lazy">
						<span class="play-button"><span class="play-button-icon"><?php echo happyet_icon( 'play-filling' ); ?></span></span>
					</a>
					<h2 class="title line-title"><a href="#demo-video">山间的风（示例视频）</a></h2>
					<div class="excerpt excerpt-compact">
						<p>一段沿途随手拍的短片。没有脚本，也没有旁白，只留下风声和脚步声。</p>
					</div>
					<ul class="post-meta">
						<li class="meta-format"><span class="format-badge">视频</span></li>
						<?php echo $happyet_meta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 示例静态标记. ?>
						<li class="meta-more"><a href="#demo-video">阅读全文 <?php echo happyet_icon( 'arrow-right' ); ?></a></li>
					</ul>
				</article>
			</section>

			<section class="demo-section" id="demo-audio">
				<div class="demo-label"><span>09</span> 音频 <em>Audio</em></div>
				<article class="post post-card format-audio">
					<div class="audio-card">
						<div class="audio-disc" aria-hidden="true"><?php echo happyet_icon( 'bofang' ); ?></div>
						<div class="audio-info">
							<span class="audio-label">音频 · LISTEN</span>
							<h2 class="title"><a href="#demo-audio">雪中情</a></h2>
							<p class="audio-desc">寒江雪 映出孤独的离别，这一夜 风冷冰寒，雪花飘上了我的窗台。</p>
							<a class="audio-link" href="#demo-audio">收听全文 <?php echo happyet_icon( 'arrow-right-bold' ); ?></a>
						</div>
					</div>
					<ul class="post-meta">
						<li class="meta-format"><span class="format-badge">音频</span></li>
						<?php echo $happyet_meta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 示例静态标记. ?>
					</ul>
				</article>
			</section>

			<section class="demo-section" id="demo-chat">
				<div class="demo-label"><span>10</span> 对话 <em>Chat</em></div>
				<article class="post post-card format-chat">
					<h2 class="title line-title"><a href="#demo-chat">周末对话</a></h2>
					<div class="chat-card">
						<div class="chat-line chat-left">
							<span class="chat-speaker">我</span>
							<p class="chat-text">周末去爬山吗？</p>
						</div>
						<div class="chat-line chat-right">
							<span class="chat-speaker">小雨</span>
							<p class="chat-text">好啊，听说旗山的日落很好看。</p>
						</div>
						<div class="chat-line chat-left">
							<span class="chat-speaker">我</span>
							<p class="chat-text">那就下午三点出发。</p>
						</div>
						<div class="chat-line chat-right">
							<span class="chat-speaker">小雨</span>
							<p class="chat-text">带上相机！</p>
						</div>
					</div>
					<ul class="post-meta">
						<li class="meta-format"><span class="format-badge">对话</span></li>
						<?php echo $happyet_meta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 示例静态标记. ?>
						<li class="meta-more"><a href="#demo-chat">阅读全文 <?php echo happyet_icon( 'arrow-right' ); ?></a></li>
					</ul>
				</article>
			</section>
		</div>
	</div>
</div>
<?php
get_footer();
