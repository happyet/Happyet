<?php
/**
 * Happyet 主题函数
 *
 * @package Happyet
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 主题基础设置
 */
function happyet_setup() {
    load_theme_textdomain( 'happyet', get_template_directory() . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );
    add_theme_support(
        'post-formats',
        array( 'aside', 'gallery', 'link', 'image', 'quote', 'status', 'video', 'audio', 'chat' )
    );
    add_theme_support(
        'html5',
        array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
    );

    register_nav_menus(
        array(
            'topbar' => __( '顶部导航', 'happyet' ),
        )
    );
}
add_action( 'after_setup_theme', 'happyet_setup' );

/**
 * 注册区块样式（区块编辑器右侧「样式」面板可选）
 */
function happyet_register_block_styles() {
    if ( ! function_exists( 'register_block_style' ) ) {
        return;
    }

    register_block_style(
        'core/paragraph',
        array(
            'name'  => 'happyet-lead',
            'label' => __( '导语段落', 'happyet' ),
        )
    );

    register_block_style(
        'core/paragraph',
        array(
            'name'  => 'happyet-muted',
            'label' => __( '次要说明', 'happyet' ),
        )
    );

    register_block_style(
        'core/list',
        array(
            'name'  => 'happyet-check',
            'label' => __( '勾选清单', 'happyet' ),
        )
    );
}
add_action( 'init', 'happyet_register_block_styles' );

/**
 * 输出主题内联 SVG 图标精灵
 */
function happyet_icon_sprite_markup() {
    static $printed = false;
    if ( $printed ) {
        return;
    }
    $printed = true;
    ?>
    <svg xmlns="http://www.w3.org/2000/svg" class="happyet-icon-sprite" aria-hidden="true" focusable="false" style="position:absolute;width:0;height:0;overflow:hidden">
        <symbol id="happyet-icon-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
        <symbol id="happyet-icon-search" viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.3" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M15.5 15.5 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
        <symbol id="happyet-icon-close" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
        <symbol id="happyet-icon-calendar" viewBox="0 0 24 24"><rect x="3.8" y="5.2" width="16.4" height="14.8" rx="2.2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M8 3.2v3.6M16 3.2v3.6M3.8 9.8h16.4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
        <symbol id="happyet-icon-browse" viewBox="0 0 24 24"><path d="M2.8 12s3.3-5.8 9.2-5.8S21.2 12 21.2 12s-3.3 5.8-9.2 5.8S2.8 12 2.8 12Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><circle cx="12" cy="12" r="2.7" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
        <symbol id="happyet-icon-chat" viewBox="0 0 24 24"><path d="M20 11.4c0 3.9-3.6 7-8 7-1 0-2-.2-2.9-.5L4.5 19.8l1.2-3.4C4.6 15.2 4 13.4 4 11.4 4 7.5 7.6 4.5 12 4.5s8 3 8 6.9Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
        <symbol id="happyet-icon-arrow-right" viewBox="0 0 24 24"><path d="M4.5 12h15M13.5 6.5 19 12l-5.5 5.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
        <symbol id="happyet-icon-arrow-left-bold" viewBox="0 0 24 24"><path d="M19.5 12h-15M10.5 6.5 5 12l5.5 5.5" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/></symbol>
        <symbol id="happyet-icon-arrow-right-bold" viewBox="0 0 24 24"><path d="M4.5 12h15M13.5 6.5 19 12l-5.5 5.5" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/></symbol>
        <symbol id="happyet-icon-direction-right" viewBox="0 0 24 24"><path d="M9 5.5 15.5 12 9 18.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
        <symbol id="happyet-icon-top" viewBox="0 0 24 24"><path d="M12 19V5M6.5 10.5 12 5l5.5 5.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
        <symbol id="happyet-icon-picture" viewBox="0 0 24 24"><rect x="3.5" y="4.5" width="17" height="15" rx="2.2" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="8.4" cy="9.4" r="1.3" fill="currentColor"/><path d="m4.5 17 4.6-4.3 3.2 3 2.7-2.4 4.5 4.2" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
        <symbol id="happyet-icon-play-filling" viewBox="0 0 24 24"><path d="M8 5.2 19.5 12 8 18.8Z" fill="currentColor" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/></symbol>
        <symbol id="happyet-icon-bofang" viewBox="0 0 24 24"><path d="M9 6.2 18 12l-9 5.8Z" fill="currentColor" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/></symbol>
        <symbol id="happyet-icon-film-filling" viewBox="0 0 24 24"><rect x="3.8" y="4.8" width="16.4" height="14.4" rx="1.8" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M8 4.8v14.4M16 4.8v14.4M3.8 9.5H8M3.8 14.5H8M16 9.5h4.2M16 14.5h4.2" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
        <symbol id="happyet-icon-link" viewBox="0 0 24 24"><path d="M10.2 13.8a4.2 4.2 0 0 0 5.9 0l2.3-2.3a4.2 4.2 0 0 0-5.9-5.9l-1.3 1.3" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><path d="M13.8 10.2a4.2 4.2 0 0 0-5.9 0l-2.3 2.3a4.2 4.2 0 0 0 5.9 5.9l1.3-1.3" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
        <symbol id="happyet-icon-zoom-in" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M15 15 19.8 19.8M10.5 7.8v5.4M7.8 10.5h5.4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
        <symbol id="happyet-icon-weibo" viewBox="0 0 24 24"><path d="M6.8 18.6c-3 0-5.2-1.4-5.2-3.8 0-2.7 2.9-6 6.1-7.1 2.6-.9 5.1.2 5.1 2.4 0 .8-.2 1.6-.7 2.6 1.4-.4 3.2-.2 3.2 1.3 0 2.2-4 4.6-8.5 4.6Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M6.7 15.1c0-1.4 1.4-2.8 3-3 1.4-.2 2.5.4 2.5 1.7 0 1.5-1.6 2.8-3.3 2.8-1.3 0-2.2-.6-2.2-1.5Z" fill="none" stroke="currentColor" stroke-width="1.5"/><path d="M14.9 4.4c2.2.4 3.8 2.1 4 4.3M15.1 7.2c1 .2 1.8 1 1.9 2.1" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></symbol>
        <symbol id="happyet-icon-qq" viewBox="0 0 24 24"><path d="M12 3.3c-2.7 0-4.7 2.1-4.7 5v1.3c-1.1 1.4-1.8 3.1-1.8 4.4 0 1.1.7 1.5 1.4.8.4.8 1.1 1.4 2 1.7v1c0 .8.6 1.4 1.4 1.4h3.4c.8 0 1.4-.6 1.4-1.4v-1c.9-.3 1.6-.9 2-1.7.7.7 1.4.3 1.4-.8 0-1.3-.7-3-1.8-4.4V8.3c0-2.9-2-5-4.7-5Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><circle cx="10" cy="10" r=".9" fill="currentColor"/><circle cx="14" cy="10" r=".9" fill="currentColor"/><path d="M11.2 12.1h1.6l-.8 1.1Z" fill="currentColor"/><path d="M9.5 20.2h1.4M13.1 20.2h1.4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></symbol>
        <symbol id="happyet-icon-x" viewBox="0 0 24 24"><g transform="translate(2.16 2.16) scale(.82)"><path d="M18.24 2.25h3.31l-7.23 8.26 8.5 11.24h-6.66l-5.21-6.82-5.97 6.82H1.68l7.73-8.84L1.25 2.25h6.83l4.71 6.23 5.45-6.23Zm-1.16 17.52h1.83L7.08 4.13H5.12l11.96 15.64Z" fill="currentColor"/></g></symbol>
        <symbol id="happyet-icon-facebook" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="4.5" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M13.2 18.2v-6.1h2l.3-2.3h-2.3V8.3c0-.67.19-1.12 1.15-1.12h1.22V5.13c-.21-.03-.93-.09-1.77-.09-1.75 0-2.95 1.07-2.95 3.03v1.73h-2v2.3h2v6.1h2.35Z" fill="currentColor"/></symbol>
        <symbol id="happyet-icon-youtube" viewBox="0 0 24 24"><rect x="2.8" y="5.5" width="18.4" height="13" rx="3.2" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M10.2 9.2 15.2 12l-5 2.8Z" fill="currentColor"/></symbol>
        <symbol id="happyet-icon-telegram" viewBox="0 0 24 24"><path d="M21.5 4.2 3 11.1l5.2 1.8 1.8 5.3 2.7-2.9 4.7 3.5 4.1-14.6Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="m8.2 12.9 9.2-5.8-6.6 6.5-.3 3.1" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></symbol>
        <symbol id="happyet-icon-email" viewBox="0 0 24 24"><rect x="3.5" y="5.5" width="17" height="13" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m4.2 7.2 7.8 5.9 7.8-5.9" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
        <symbol id="happyet-icon-rss" viewBox="0 0 24 24"><circle cx="5.8" cy="18.2" r="1.6" fill="currentColor"/><path d="M4.8 11.8a7.4 7.4 0 0 1 7.4 7.4M4.8 5.4A13.8 13.8 0 0 1 18.6 19.2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
        <symbol id="happyet-icon-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M12 2.8v2.1M12 19.1v2.1M2.8 12h2.1M19.1 12h2.1M5.4 5.4l1.5 1.5M17.1 17.1l1.5 1.5M18.6 5.4l-1.5 1.5M6.9 17.1l-1.5 1.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
        <symbol id="happyet-icon-moon" viewBox="0 0 24 24"><path d="M20.3 15.1A8.7 8.7 0 0 1 8.9 3.7 8.8 8.8 0 1 0 20.3 15.1Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
        <symbol id="happyet-icon-system" viewBox="0 0 24 24"><rect x="3.2" y="4.3" width="17.6" height="12" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M8.5 20h7M12 16.3V20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
    </svg>
    <?php
}
add_action( 'wp_body_open', 'happyet_icon_sprite_markup', 1 );

/**
 * 输出内联 SVG 图标
 *
 * @param string $name        图标名称，对应精灵中的 symbol.
 * @param string $extra_class 附加 class.
 * @return string
 */
function happyet_icon( $name, $extra_class = '' ) {
    $name = preg_replace( '/[^a-z0-9-]/', '', (string) $name );
    if ( ! $name ) {
        return '';
    }

    $classes = 'icon icon-' . $name;
    if ( $extra_class ) {
        $extra_class = preg_replace( '/[^a-z0-9 _-]/i', '', (string) $extra_class );
        if ( $extra_class ) {
            $classes .= ' ' . $extra_class;
        }
    }

    return '<svg class="' . esc_attr( $classes ) . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#happyet-icon-' . esc_attr( $name ) . '"></use></svg>';
}

/**
 * 输出亮色 / 暗色 / 跟随系统颜色模式切换按钮
 *
 * @param string $extra_class 附加 class.
 */
function happyet_color_mode_toggle( $extra_class = '' ) {
    $classes = 'header-btn color-mode-toggle';
    if ( $extra_class ) {
        $classes .= ' ' . sanitize_html_class( $extra_class );
    }
    ?>
    <button type="button" class="<?php echo esc_attr( $classes ); ?>" data-color-mode-toggle aria-label="<?php esc_attr_e( '切换颜色模式', 'happyet' ); ?>" title="<?php esc_attr_e( '切换颜色模式', 'happyet' ); ?>">
        <span class="color-mode-icon color-mode-icon-light"><?php echo happyet_icon( 'sun' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 主题内联 SVG 图标. ?></span>
        <span class="color-mode-icon color-mode-icon-dark"><?php echo happyet_icon( 'moon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 主题内联 SVG 图标. ?></span>
        <span class="color-mode-icon color-mode-icon-system"><?php echo happyet_icon( 'system' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 主题内联 SVG 图标. ?></span>
    </button>
    <?php
}

/**
 * 设置内容宽度
 */
function happyet_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'happyet_content_width', 760 );
}
add_action( 'after_setup_theme', 'happyet_content_width', 0 );

/**
 * 注册侧边栏小工具区域
 */
function happyet_widgets_init() {
    register_sidebar(
        array(
            'name'          => __( '侧边栏', 'happyet' ),
            'id'            => 'sidebar-1',
            'description'   => __( '显示在文章列表和正文右侧的小工具区域。', 'happyet' ),
            'before_widget' => '<section id="%1$s" class="side-box %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        )
    );
}
add_action( 'widgets_init', 'happyet_widgets_init' );

/**
 * 加载样式与脚本
 */
function happyet_scripts() {
    $theme_version = wp_get_theme()->get( 'Version' );

    wp_enqueue_style(
        'happyet',
        get_stylesheet_uri(),
        array(),
        $theme_version
    );

    wp_enqueue_script(
        'happyet-theme',
        get_template_directory_uri() . '/static/js/theme.js',
        array(),
        $theme_version,
        true
    );
    wp_script_add_data( 'happyet-theme', 'strategy', 'defer' );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'happyet_scripts' );

/**
 * 页脚社交链接设置（外观 → 自定义 → 社交链接）
 *
 * @param WP_Customize_Manager $wp_customize 自定义器对象.
 */
function happyet_customize_register( $wp_customize ) {
    $wp_customize->add_section(
        'happyet_sidebar',
        array(
            'title'       => __( '侧边栏头像', 'happyet' ),
            'description' => __( '设置侧边栏个人简介卡片的头像；留空时保持站点名称首字。', 'happyet' ),
            'priority'    => 115,
        )
    );
    $wp_customize->add_setting(
        'happyet_sidebar_avatar',
        array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        )
    );
    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'happyet_sidebar_avatar',
            array(
                'label'       => __( '自定义头像图片', 'happyet' ),
                'description' => __( '上传或从媒体库选择图片；设置后优先显示。', 'happyet' ),
                'section'     => 'happyet_sidebar',
            )
        )
    );
    $wp_customize->add_setting(
        'happyet_sidebar_avatar_gravatar',
        array(
            'default'           => false,
            'sanitize_callback' => 'happyet_sanitize_checkbox',
            'transport'         => 'refresh',
        )
    );
    $wp_customize->add_control(
        'happyet_sidebar_avatar_gravatar',
        array(
            'label'       => __( '使用管理员头像', 'happyet' ),
            'description' => __( '未设置自定义图片时，使用「设置 → 常规」管理员邮箱对应的 WordPress 头像；关闭或无法获取时显示站点名称首字。', 'happyet' ),
            'section'     => 'happyet_sidebar',
            'type'        => 'checkbox',
        )
    );

    $wp_customize->add_section(
        'happyet_years',
        array(
            'title'       => __( '年度图片墙', 'happyet' ),
            'description' => __( '设置「年度图片墙」页面模板展示的内容来源；仅在使用该页面模板时生效。', 'happyet' ),
            'priority'    => 118,
        )
    );
    $happyet_years_categories = get_categories(
        array(
            'hide_empty' => false,
            'orderby'    => 'name',
            'order'      => 'ASC',
        )
    );
    $happyet_years_map        = array();
    foreach ( $happyet_years_categories as $happyet_years_cat ) {
        $happyet_years_map[ $happyet_years_cat->term_id ] = $happyet_years_cat;
    }
    $happyet_years_choices = array(
        0 => __( '全部文章（不限制分类）', 'happyet' ),
    );
    foreach ( $happyet_years_categories as $happyet_years_cat ) {
        $happyet_years_depth  = 0;
        $happyet_years_parent = $happyet_years_cat->parent;
        while ( $happyet_years_parent && isset( $happyet_years_map[ $happyet_years_parent ] ) && $happyet_years_depth < 10 ) {
            $happyet_years_depth++;
            $happyet_years_parent = $happyet_years_map[ $happyet_years_parent ]->parent;
        }
        $happyet_years_choices[ $happyet_years_cat->term_id ] = str_repeat( '— ', $happyet_years_depth ) . $happyet_years_cat->name . ' (' . number_format_i18n( $happyet_years_cat->count ) . ')';
    }
    $wp_customize->add_setting(
        'happyet_years_category',
        array(
            'default'           => 0,
            'sanitize_callback' => 'absint',
            'transport'         => 'refresh',
        )
    );
    $wp_customize->add_control(
        'happyet_years_category',
        array(
            'label'       => __( '展示分类', 'happyet' ),
            'description' => __( '选择后展示该分类下的文章（包含子分类）。', 'happyet' ),
            'section'     => 'happyet_years',
            'type'        => 'select',
            'choices'     => $happyet_years_choices,
        )
    );
    $wp_customize->add_setting(
        'happyet_years_posts',
        array(
            'default'           => '',
            'sanitize_callback' => 'happyet_sanitize_years_posts',
            'transport'         => 'refresh',
        )
    );
    $wp_customize->add_control(
        'happyet_years_posts',
        array(
            'label'       => __( '指定文章 ID', 'happyet' ),
            'description' => __( '多个 ID 用英文逗号分隔；填写后优先于分类设置，留空则按上面的分类查询。', 'happyet' ),
            'section'     => 'happyet_years',
            'type'        => 'text',
            'input_attrs' => array(
                'placeholder' => '例如 123,456',
            ),
        )
    );

    $wp_customize->add_section(
        'happyet_social',
        array(
            'title'       => __( '社交链接', 'happyet' ),
            'description' => __( '填写后会在页脚副标题下方显示对应图标；留空则不显示。', 'happyet' ),
            'priority'    => 120,
        )
    );

    $fields = array(
        'happyet_social_weibo'    => __( '微博链接', 'happyet' ),
        'happyet_social_x'        => __( 'X（Twitter）链接', 'happyet' ),
        'happyet_social_facebook' => __( 'Facebook 链接', 'happyet' ),
        'happyet_social_youtube'  => __( 'YouTube 链接', 'happyet' ),
        'happyet_social_telegram' => __( 'Telegram 链接', 'happyet' ),
        'happyet_social_qq'       => __( 'QQ 链接', 'happyet' ),
        'happyet_social_email'    => __( '邮箱地址', 'happyet' ),
    );

    foreach ( $fields as $field_id => $field_label ) {
        $wp_customize->add_setting(
            $field_id,
            array(
                'default'           => '',
                'sanitize_callback' => 'happyet_sanitize_social_field',
                'transport'         => 'refresh',
            )
        );
        $wp_customize->add_control(
            $field_id,
            array(
                'label'   => $field_label,
                'section' => 'happyet_social',
                'type'    => 'text',
            )
        );
    }

    $wp_customize->add_setting(
        'happyet_social_rss',
        array(
            'default'           => true,
            'sanitize_callback' => 'happyet_sanitize_checkbox',
            'transport'         => 'refresh',
        )
    );
    $wp_customize->add_control(
        'happyet_social_rss',
        array(
            'label'   => __( '显示 RSS 订阅图标', 'happyet' ),
            'section' => 'happyet_social',
            'type'    => 'checkbox',
        )
    );

    $wp_customize->add_section(
        'happyet_third_party',
        array(
            'title'       => __( '第三方代码', 'happyet' ),
            'description' => __( '用于插入 Google AdSense、网站统计或站点验证等第三方代码；留空则不输出。', 'happyet' ),
            'priority'    => 130,
        )
    );
    $wp_customize->add_setting(
        'happyet_third_party_code',
        array(
            'default'           => '',
            'sanitize_callback' => 'happyet_sanitize_third_party_code',
            'transport'         => 'refresh',
        )
    );
    $wp_customize->add_control(
        'happyet_third_party_code',
        array(
            'label'       => __( '页头第三方代码', 'happyet' ),
            'description' => __( '代码会原样输出到前台页面头部（head）中，适合 Google AdSense 加载脚本、统计代码、站点验证代码等。请只粘贴可信来源的代码。', 'happyet' ),
            'section'     => 'happyet_third_party',
            'type'        => 'textarea',
            'input_attrs' => array(
                'rows' => 8,
            ),
        )
    );

    $wp_customize->add_section(
        'happyet_comments',
        array(
            'title'       => __( '评论提醒', 'happyet' ),
            'description' => __( '有新评论时通过 WordPress 自带 wp_mail() 发送主题配色 HTML 提醒邮件；有人回复评论时，无论被回复者是访客、注册用户还是管理员，都会收到回复通知（管理员收件人由新评论提醒统一通知，不重复发送）。评论者本人发表的评论不会提醒。启用后会接管 WordPress 默认的新评论/审核邮件，避免重复发送。', 'happyet' ),
            'priority'    => 125,
        )
    );
    $wp_customize->add_setting(
        'happyet_comment_notify',
        array(
            'default'           => true,
            'sanitize_callback' => 'happyet_sanitize_checkbox',
            'transport'         => 'refresh',
        )
    );
    $wp_customize->add_control(
        'happyet_comment_notify',
        array(
            'label'   => __( '开启新评论邮件提醒', 'happyet' ),
            'section' => 'happyet_comments',
            'type'    => 'checkbox',
        )
    );
    $wp_customize->add_setting(
        'happyet_comment_notify_email',
        array(
            'default'           => '',
            'sanitize_callback' => 'happyet_sanitize_email_list',
            'transport'         => 'refresh',
        )
    );
    $wp_customize->add_control(
        'happyet_comment_notify_email',
        array(
            'label'       => __( '接收提醒的邮箱', 'happyet' ),
            'description' => __( '留空则发送到「设置 → 常规」中的管理员邮箱；可填写多个邮箱，用英文逗号分隔。', 'happyet' ),
            'section'     => 'happyet_comments',
            'type'        => 'text',
        )
    );
}
add_action( 'customize_register', 'happyet_customize_register' );

/**
 * 校验多个邮箱地址（逗号分隔）
 *
 * @param string $value 输入值.
 * @return string
 */
function happyet_sanitize_email_list( $value ) {
    $clean = array();
    foreach ( preg_split( '/[\s,;]+/', (string) $value ) as $email ) {
        $email = sanitize_email( trim( $email ) );
        if ( $email && is_email( $email ) ) {
            $clean[] = $email;
        }
    }

    return implode( ', ', array_unique( $clean ) );
}

/**
 * 校验社交链接字段
 *
 * @param string               $value   输入值.
 * @param WP_Customize_Setting $setting 设置对象.
 * @return string
 */
function happyet_sanitize_social_field( $value, $setting ) {
    $value = trim( (string) $value );
    if ( false !== strpos( $setting->id, 'email' ) ) {
        return sanitize_email( $value );
    }

    return esc_url_raw( $value, array( 'http', 'https' ) );
}

/**
 * 校验复选框
 *
 * @param mixed $checked 输入值.
 * @return bool
 */
function happyet_sanitize_checkbox( $checked ) {
    return (bool) $checked;
}

/**
 * 校验第三方代码（仅允许拥有 unfiltered_html 权限的用户原样保存脚本）
 *
 * @param string $value 输入值.
 * @return string
 */
function happyet_sanitize_third_party_code( $value ) {
    $value = trim( (string) $value );
    if ( '' === $value ) {
        return '';
    }
    if ( current_user_can( 'unfiltered_html' ) ) {
        return $value;
    }

    return wp_kses_post( $value );
}

/**
 * 校验年度图片墙指定文章 ID（只保留正整数，英文逗号分隔）
 *
 * @param string $value 输入值.
 * @return string
 */
function happyet_sanitize_years_posts( $value ) {
    $ids = array_filter( array_map( 'absint', preg_split( '/[\s,，]+/', (string) $value ) ) );

    return implode( ',', array_unique( $ids ) );
}

/**
 * 输出后台设置的第三方代码到前台 head
 */
function happyet_output_third_party_code() {
    if ( is_admin() || is_feed() ) {
        return;
    }
    $code = get_theme_mod( 'happyet_third_party_code', '' );
    if ( '' === trim( (string) $code ) ) {
        return;
    }
    echo "\n<!-- Happyet: 第三方代码 -->\n" . $code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 管理员在「外观 → 自定义 → 第三方代码」中填写的脚本/验证代码，需原样输出.
}
add_action( 'wp_head', 'happyet_output_third_party_code', 99 );

/**
 * 旧 Hermit 音频短代码兜底（插件停用后仍可显示网易云播放器）
 *
 * @param array  $atts    短代码属性.
 * @param string $content 短代码内容.
 * @return string
 */
function happyet_hermit_shortcode_fallback( $atts = array(), $content = '' ) {
    if ( preg_match( '/netease_songs#:(\d+)/', (string) $content, $match ) ) {
        $song_id = absint( $match[1] );
        return '<div class="entry-audio-embed"><iframe frameborder="no" border="0" marginwidth="0" marginheight="0" width="100%" height="86" loading="lazy" title="' . esc_attr__( '网易云音乐播放器', 'happyet' ) . '" src="https://music.163.com/outchain/player?type=2&id=' . $song_id . '&auto=0&height=66"></iframe></div>';
    }

    return '';
}

if ( ! shortcode_exists( 'hermit' ) ) {
    add_shortcode( 'hermit', 'happyet_hermit_shortcode_fallback' );
}

/* --------------------------------------------------------------------------
 * 文章形式与内容解析
 * -------------------------------------------------------------------------- */

/**
 * 文章形式名称
 *
 * @return array
 */
function happyet_format_labels() {
    return array(
        'standard' => __( '文章', 'happyet' ),
        'aside'    => __( '随笔', 'happyet' ),
        'gallery'  => __( '相册', 'happyet' ),
        'image'    => __( '图片', 'happyet' ),
        'quote'    => __( '引用', 'happyet' ),
        'status'   => __( '一句话', 'happyet' ),
        'link'     => __( '链接', 'happyet' ),
        'video'    => __( '视频', 'happyet' ),
        'audio'    => __( '音频', 'happyet' ),
        'chat'     => __( '对话', 'happyet' ),
    );
}

/**
 * 将内容转为纯文本并截断
 *
 * @param string $content 内容.
 * @param int    $length  截断长度.
 * @return string
 */
function happyet_trim_text( $content, $length = 120 ) {
    $content = strip_shortcodes( (string) $content );
    $content = wp_strip_all_tags( $content );
    $content = html_entity_decode( $content, ENT_QUOTES, 'UTF-8' );
    $content = trim( preg_replace( '/\s+/u', ' ', $content ) );

    if ( mb_strlen( $content, 'UTF-8' ) > $length ) {
        $content = mb_substr( $content, 0, $length, 'UTF-8' ) . '…';
    }

    return $content;
}

/**
 * 提取文章中的图片地址（内容图片、相册短代码、可选特色图）
 *
 * @param int|WP_Post|null $post             文章.
 * @param int              $limit            最多数量；0 或负数表示不限制.
 * @param bool             $include_featured 是否包含特色图.
 * @return array
 */
function happyet_get_content_images( $post = null, $limit = 9, $include_featured = true ) {
    $post = get_post( $post );

    if ( ! $post ) {
        return array();
    }

    $images = array();

    if ( $include_featured && has_post_thumbnail( $post ) ) {
        $featured = get_the_post_thumbnail_url( $post, 'large' );
        if ( $featured ) {
            $images[] = $featured;
        }
    }

    $content = (string) $post->post_content;

    if ( preg_match_all( '/\[gallery[^\]]*ids=["\']([^"\']+)["\']/i', $content, $matches ) ) {
        foreach ( $matches[1] as $ids ) {
            foreach ( preg_split( '/[\s,]+/', $ids ) as $id ) {
                $id = absint( $id );
                if ( $id ) {
                    $url = wp_get_attachment_image_url( $id, 'large' );
                    if ( $url ) {
                        $images[] = $url;
                    }
                }
            }
        }
    }

    if ( preg_match_all( '/<img\b[^>]*>/i', $content, $tags ) ) {
        foreach ( $tags[0] as $tag ) {
            if ( false !== strpos( $tag, 'emoji' ) ) {
                continue;
            }

            // 优先读取懒加载真实地址，避免把占位 data URI 当作图片地址.
            $url = '';
            if ( preg_match( '/\bdata-src\s*=\s*["\']([^"\']+)["\']/i', $tag, $match ) ) {
                $url = trim( $match[1] );
            } elseif ( preg_match( '/\bsrc\s*=\s*["\']([^"\']+)["\']/i', $tag, $match ) ) {
                $url = trim( $match[1] );
            }

            if ( $url && 0 !== stripos( $url, 'data:image' ) ) {
                $images[] = $url;
            }
        }
    }

    $images = array_values( array_unique( $images ) );
    $limit  = (int) $limit;

    if ( $limit > 0 ) {
        return array_slice( $images, 0, $limit );
    }

    return $images;
}

/**
 * 提取引用内容
 *
 * @param int|WP_Post|null $post 文章.
 * @return array
 */
function happyet_get_quote_data( $post = null ) {
    $post = get_post( $post );

    if ( ! $post ) {
        return array( 'text' => '', 'cite' => '' );
    }

    $text = '';
    $cite = '';

    if ( preg_match( '/<blockquote[^>]*>(.*?)<\/blockquote>/is', $post->post_content, $match ) ) {
        $inner = $match[1];

        if ( preg_match( '/<cite[^>]*>(.*?)<\/cite>/is', $inner, $cite_match ) ) {
            $cite = happyet_trim_text( $cite_match[1], 40 );
            $inner = str_replace( $cite_match[0], '', $inner );
        }

        $text = happyet_trim_text( $inner, 220 );
    }

    if ( '' === $text ) {
        $text = happyet_trim_text( $post->post_content, 180 );
    }

    return array( 'text' => $text, 'cite' => $cite );
}

/**
 * 提取链接内容
 *
 * @param int|WP_Post|null $post 文章.
 * @return array
 */
function happyet_get_link_data( $post = null ) {
    $post = get_post( $post );

    if ( ! $post ) {
        return array( 'url' => '', 'host' => '', 'text' => '' );
    }

    $url  = '';
    $text = '';

    if ( preg_match( '/<a\b[^>]*href=["\']([^"\']+)["\'][^>]*>(.*?)<\/a>/is', $post->post_content, $match ) ) {
        $url  = $match[1];
        $text = happyet_trim_text( $match[2], 60 );
    } elseif ( preg_match( '~https?://[^\s<>"\']+~i', $post->post_content, $match ) ) {
        $url = $match[0];
    }

    $host = $url ? preg_replace( '/^www\./i', '', (string) wp_parse_url( $url, PHP_URL_HOST ) ) : '';

    return array( 'url' => $url, 'host' => $host, 'text' => $text );
}

/**
 * 获取列表展示使用的文章形式：优先文章显式格式，否则根据内容自动识别
 *
 * @param int|WP_Post|null $post 文章.
 * @return string
 */
function happyet_get_display_format( $post = null ) {
    $post = get_post( $post );

    if ( ! $post ) {
        return 'standard';
    }

    $format = get_post_format( $post );
    if ( $format ) {
        return $format;
    }

    $content = (string) $post->post_content;
    $plain   = html_entity_decode( wp_strip_all_tags( strip_shortcodes( $content ) ), ENT_QUOTES, 'UTF-8' );
    $plain   = trim( preg_replace( '/\s+/u', ' ', $plain ) );
    $length  = mb_strlen( $plain, 'UTF-8' );
    $images  = happyet_get_content_images( $post, 10, false );
    $count   = count( $images );

    if ( preg_match( '/<blockquote/i', $content ) && $length <= 260 ) {
        return 'quote';
    }

    if ( $count >= 3 ) {
        return 'gallery';
    }

    if ( 1 === $count && $length <= 160 ) {
        return 'image';
    }

    if ( preg_match( '~^\s*https?://\S+\s*$~i', trim( wp_strip_all_tags( $content ) ) ) ) {
        return 'link';
    }

    if ( 0 === $count && $length > 0 && $length <= 90 ) {
        return 'status';
    }

    return 'standard';
}

/**
 * 输出文章列表/正文的元信息
 *
 * @param array $args 选项.
 */
function happyet_post_meta( $args = array() ) {
    $args = wp_parse_args(
        $args,
        array(
            'show_sticky'   => false,
            'show_format'   => false,
            'show_category' => true,
            'show_more'     => false,
            'format'        => '',
        )
    );

    $format = $args['format'] ? $args['format'] : happyet_get_display_format();
    $labels = happyet_format_labels();

    echo '<ul class="post-meta">';

    if ( $args['show_sticky'] && is_sticky() ) {
        echo '<li class="meta-sticky"><span class="sticky">' . happyet_icon( 'top' ) . ' ' . esc_html__( '推荐', 'happyet' ) . '</span></li>';
    }

    if ( $args['show_format'] && isset( $labels[ $format ] ) && 'standard' !== $format ) {
        echo '<li class="meta-format"><span class="format-badge">' . esc_html( $labels[ $format ] ) . '</span></li>';
    }

    echo '<li class="meta-date">' . happyet_icon( 'calendar' ) . ' <time datetime="' . esc_attr( get_the_date( DATE_W3C ) ) . '">' . esc_html( get_the_date( 'Y-m-d' ) ) . '</time></li>';

    if ( $args['show_category'] ) {
        $categories = get_the_category_list( ', ' );
        if ( $categories ) {
            echo '<li class="meta-category">' . $categories . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress 生成的分类链接.
        }
    }

    echo '<li class="meta-views">' . happyet_icon( 'browse' ) . ' ';
    happyet_theme_views();
    echo '</li>';

    echo '<li class="meta-comments">';
    happyet_comments_link();
    echo '</li>';

    if ( $args['show_more'] ) {
        echo '<li class="meta-more"><a href="' . esc_url( get_permalink() ) . '">' . esc_html__( '阅读全文', 'happyet' ) . ' ' . happyet_icon( 'arrow-right' ) . '</a></li>';
    }

    echo '</ul>';
}

/* --------------------------------------------------------------------------
 * 统计、评论与摘要
 * -------------------------------------------------------------------------- */

/**
 * 文章浏览计数（无插件实现）
 */
function happyet_record_views() {
    if ( ! is_singular() || is_user_logged_in() || is_preview() || is_customize_preview() ) {
        return;
    }

    global $post;

    if ( ! $post instanceof WP_Post ) {
        return;
    }

    if ( ! empty( $_COOKIE[ USER_COOKIE ] ) ) {
        return;
    }

    $views = (int) get_post_meta( $post->ID, 'views', true );
    update_post_meta( $post->ID, 'views', $views + 1 );
}
add_action( 'wp_head', 'happyet_record_views' );

/**
 * 输出文章浏览量：有统计插件时优先用插件，否则使用主题自带计数
 */
function happyet_theme_views() {
    if ( function_exists( 'the_views' ) ) {
        the_views( false );
        return;
    }

    global $post;

    if ( ! $post instanceof WP_Post ) {
        return;
    }

    $views = (int) get_post_meta( $post->ID, 'views', true );
    echo esc_html( number_format_i18n( $views ) );
}

/**
 * 输出评论数链接（带图标）
 */
function happyet_comments_link() {
    comments_popup_link(
        happyet_icon( 'chat' ) . ' 0',
        happyet_icon( 'chat' ) . ' 1',
        happyet_icon( 'chat' ) . ' %',
        '',
        happyet_icon( 'chat' ) . ' 评论已关闭'
    );
}

/**
 * 是否开启主题评论邮件提醒
 *
 * @return bool
 */
function happyet_comment_notify_enabled() {
    return (bool) get_theme_mod( 'happyet_comment_notify', true );
}

/**
 * 获取评论提醒接收邮箱
 *
 * 优先使用「外观 → 自定义 → 评论提醒」中设置的邮箱，留空时回退到站点管理员邮箱。
 *
 * @return array
 */
function happyet_get_comment_notify_recipients() {
    $raw = get_theme_mod( 'happyet_comment_notify_email', '' );
    if ( '' === trim( (string) $raw ) ) {
        $raw = get_option( 'admin_email' );
    }

    $emails = array();
    foreach ( preg_split( '/[\s,;]+/', (string) $raw ) as $email ) {
        $email = sanitize_email( trim( $email ) );
        if ( $email && is_email( $email ) ) {
            $emails[] = $email;
        }
    }

    $emails = array_values( array_unique( $emails ) );

    /**
     * 过滤评论提醒接收邮箱。
     *
     * @param array $emails 邮箱列表.
     */
    return array_values( array_filter( (array) apply_filters( 'happyet_comment_notify_recipients', $emails ) ) );
}

/**
 * 生成新评论提醒邮件的 HTML 模板
 *
 * 使用表格式布局与全部内联样式，适配常见邮箱客户端（Gmail、Apple Mail、Outlook 等）；
 * 配色沿用主题主色与浅灰卡片风格，包含站点名称、站点副标题、文章、评论者、时间、评论内容与操作按钮。
 *
 * @param array $args 模板数据.
 * @return string
 */
function happyet_get_comment_notify_html( $args ) {
    $is_zh        = ! empty( $args['is_zh'] );
    $pending      = ! empty( $args['pending'] );
    $type         = isset( $args['type'] ) ? (string) $args['type'] : 'admin';
    $is_reply     = ( 'reply' === $type );
    $site_name    = (string) $args['site_name'];
    $tagline      = isset( $args['tagline'] ) ? (string) $args['tagline'] : '';
    $title        = (string) $args['title'];
    $author       = (string) $args['author'];
    $author_email = (string) $args['author_email'];
    $time_line    = (string) $args['time'];
    $content      = (string) $args['content'];
    $post_link    = (string) $args['post_link'];
    $edit_url     = (string) $args['edit_url'];
    $approve_url  = isset( $args['approve_url'] ) ? (string) $args['approve_url'] : '';
    $comment_link = isset( $args['comment_link'] ) ? (string) $args['comment_link'] : $post_link;
    $parent_content = isset( $args['parent_content'] ) ? (string) $args['parent_content'] : '';
    $has_email    = ( ! $is_reply && '' !== $author_email && is_email( $author_email ) );

    $font = "-apple-system, BlinkMacSystemFont, 'Segoe UI', 'PingFang SC', 'Hiragino Sans GB', 'Microsoft YaHei', Arial, sans-serif";

    if ( $is_reply ) {
        if ( $is_zh ) {
            $eyebrow        = '回复提醒';
            $heading        = '《' . $title . '》';
            $author_label   = '回复者';
            $time_label     = '时间';
            $approve_label  = '';
            $view_label     = '查看并回复';
            $post_label     = '查看文章';
            $parent_label   = '你的原评论';
            $reply_label    = '回复内容';
            $footer_text    = sprintf( '此邮件由「%s」自动发送，因为你的评论收到了新回复。请到文章页面继续交流。', $site_name );
            $preheader_text = sprintf( '%s 回复了你在 %s 的评论：%s', $author, $heading, $content );
        } else {
            $eyebrow        = 'Reply notification';
            $heading        = '“' . $title . '”';
            $author_label   = 'Reply by';
            $time_label     = 'Date';
            $approve_label  = '';
            $view_label     = 'View and reply';
            $post_label     = 'View post';
            $parent_label   = 'Your comment';
            $reply_label    = 'Reply';
            $footer_text    = sprintf( 'This email was sent automatically by "%s" because your comment received a reply. Visit the post to continue the conversation.', $site_name );
            $preheader_text = sprintf( '%1$s replied to your comment on %2$s: %3$s', $author, $heading, $content );
        }
    } elseif ( $is_zh ) {
        $eyebrow        = $pending ? '新评论 · 待审核' : '新评论';
        $heading        = '《' . $title . '》';
        $author_label   = '作者';
        $time_label     = '时间';
        $approve_label  = '审核通过';
        $view_label     = '查看评论';
        $post_label     = '查看文章';
        $parent_label   = '';
        $reply_label    = '';
        $footer_text    = $has_email
            ? sprintf( '此邮件由「%s」自动发送。直接回复此邮件将发送给评论者 %s。', $site_name, $author )
            : sprintf( '此邮件由「%s」自动发送，请勿直接回复。', $site_name );
        $preheader_text = sprintf( '%s 评论了 %s：%s', $author, $heading, $content );
    } else {
        $eyebrow        = $pending ? 'New comment · Pending' : 'New comment';
        $heading        = '“' . $title . '”';
        $author_label   = 'Author';
        $time_label     = 'Date';
        $approve_label  = 'Approve';
        $view_label     = 'View comment';
        $post_label     = 'View post';
        $parent_label   = '';
        $reply_label    = '';
        $footer_text    = $has_email
            ? sprintf( 'This email was sent automatically by "%s". Replies go directly to the commenter, %s.', $site_name, $author )
            : sprintf( 'This email was sent automatically by "%s". Please do not reply.', $site_name );
        $preheader_text = sprintf( '%1$s commented on %2$s: %3$s', $author, $heading, $content );
    }

    $preheader_text = preg_replace( '/\s+/u', ' ', $preheader_text );
    if ( function_exists( 'mb_substr' ) && mb_strlen( $preheader_text, 'UTF-8' ) > 100 ) {
        $preheader_text = mb_substr( $preheader_text, 0, 100, 'UTF-8' ) . '…';
    }

    if ( $is_reply ) {
        $primary_url     = $comment_link ? $comment_link : $post_link;
        $primary_label   = $view_label;
        $secondary_url   = $post_link;
        $secondary_label = $post_label;
    } else {
        $primary_url   = ( $pending && $approve_url ) ? $approve_url : $edit_url;
        $primary_label = ( $pending && $approve_url ) ? $approve_label : $view_label;
        if ( $pending && $approve_url ) {
            $secondary_url   = $edit_url;
            $secondary_label = $view_label;
        } else {
            $secondary_url   = $post_link;
            $secondary_label = $post_label;
        }
    }

    ob_start();
    ?>
<!DOCTYPE html>
<html lang="<?php echo $is_zh ? 'zh-CN' : 'en'; ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="x-apple-disable-message-reformatting">
<title><?php echo esc_html( $heading ); ?></title>
</head>
<body style="margin:0;padding:0;background-color:#f7f5f3;-webkit-text-size-adjust:100%;">
<div style="display:none;font-size:1px;line-height:1px;max-height:0;max-width:0;opacity:0;overflow:hidden;color:#f7f5f3;"><?php echo esc_html( $preheader_text ); ?></div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f7f5f3" style="width:100%;background-color:#f7f5f3;border-collapse:collapse;">
    <tr>
        <td align="center" style="padding:32px 14px;">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="width:100%;max-width:600px;background-color:#ffffff;border:1px solid #ece8e5;border-radius:16px;border-collapse:separate;">
                <tr>
                    <td style="padding:26px 34px 22px 34px;border-bottom:1px solid #f1eeec;">
                        <div style="font-family:<?php echo esc_attr( $font ); ?>;font-size:18px;line-height:1.4;font-weight:700;color:#1a1a1a;letter-spacing:.2px;">
                            <span style="display:inline-block;width:7px;height:18px;margin-right:9px;background-color:#ff5745;border-radius:4px;vertical-align:-2px;"></span><?php echo esc_html( $site_name ); ?>
                        </div>
                        <?php if ( '' !== trim( $tagline ) ) : ?>
                            <div style="margin:6px 0 0 16px;font-family:<?php echo esc_attr( $font ); ?>;font-size:12px;line-height:1.6;color:#999999;"><?php echo esc_html( $tagline ); ?></div>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td style="padding:28px 34px 30px 34px;">
                        <div style="font-family:<?php echo esc_attr( $font ); ?>;margin:0 0 14px 0;">
                            <span style="display:inline-block;padding:4px 11px;font-size:12px;line-height:1.5;font-weight:600;color:#d94836;background-color:#fff1ef;border-radius:999px;letter-spacing:.3px;"><?php echo esc_html( $eyebrow ); ?></span>
                        </div>
                        <h1 style="margin:0 0 20px 0;font-family:<?php echo esc_attr( $font ); ?>;font-size:21px;line-height:1.55;font-weight:600;color:#1a1a1a;word-break:break-word;">
                            <a href="<?php echo esc_url( $post_link ); ?>" style="color:#1a1a1a;text-decoration:none;"><?php echo esc_html( $heading ); ?></a>
                        </h1>
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%;border-collapse:collapse;">
                            <tr>
                                <td width="60" valign="top" style="width:60px;padding:0 0 9px 0;font-family:<?php echo esc_attr( $font ); ?>;font-size:13px;line-height:1.7;color:#999999;white-space:nowrap;"><?php echo esc_html( $author_label ); ?></td>
                                <td valign="top" style="padding:0 0 9px 0;font-family:<?php echo esc_attr( $font ); ?>;font-size:14px;line-height:1.7;color:#3d3737;word-break:break-word;">
                                    <?php echo esc_html( $author ); ?>
                                    <?php if ( $has_email ) : ?>
                                        <a href="mailto:<?php echo esc_attr( $author_email ); ?>" style="color:#e84635;text-decoration:none;">&lt;<?php echo esc_html( $author_email ); ?>&gt;</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td width="60" valign="top" style="width:60px;padding:0;font-family:<?php echo esc_attr( $font ); ?>;font-size:13px;line-height:1.7;color:#999999;white-space:nowrap;"><?php echo esc_html( $time_label ); ?></td>
                                <td valign="top" style="padding:0;font-family:<?php echo esc_attr( $font ); ?>;font-size:14px;line-height:1.7;color:#3d3737;"><?php echo esc_html( $time_line ); ?></td>
                            </tr>
                        </table>
                        <?php if ( $is_reply && '' !== trim( $parent_content ) ) : ?>
                            <div style="margin:18px 0 8px 0;font-family:<?php echo esc_attr( $font ); ?>;font-size:12px;line-height:1.5;font-weight:600;color:#999999;letter-spacing:.3px;"><?php echo esc_html( $parent_label ); ?></div>
                            <div style="margin:0;padding:14px 16px;background-color:#f7f6f5;border-left:3px solid #d9d4d0;border-radius:10px;font-family:<?php echo esc_attr( $font ); ?>;font-size:14px;line-height:1.8;color:#6b6462;word-break:break-word;">
                                <?php echo nl2br( esc_html( $parent_content ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_html 后仅追加换行. ?>
                            </div>
                            <div style="margin:18px 0 8px 0;font-family:<?php echo esc_attr( $font ); ?>;font-size:12px;line-height:1.5;font-weight:600;color:#999999;letter-spacing:.3px;"><?php echo esc_html( $reply_label ); ?></div>
                            <div style="margin:0;padding:16px 18px;background-color:#faf8f7;border-left:3px solid #ff5745;border-radius:10px;font-family:<?php echo esc_attr( $font ); ?>;font-size:15px;line-height:1.85;color:#3d3737;word-break:break-word;">
                                <?php echo nl2br( esc_html( $content ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_html 后仅追加换行. ?>
                            </div>
                        <?php else : ?>
                            <div style="margin:16px 0 0 0;padding:16px 18px;background-color:#faf8f7;border-left:3px solid #ff5745;border-radius:10px;font-family:<?php echo esc_attr( $font ); ?>;font-size:15px;line-height:1.85;color:#3d3737;word-break:break-word;">
                                <?php echo nl2br( esc_html( $content ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_html 后仅追加换行. ?>
                            </div>
                        <?php endif; ?>
                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:24px 0 0 0;border-collapse:separate;">
                            <tr>
                                <td style="padding:0 10px 8px 0;">
                                    <a href="<?php echo esc_url( $primary_url ); ?>" style="display:inline-block;padding:10px 21px;font-family:<?php echo esc_attr( $font ); ?>;font-size:14px;line-height:1.5;font-weight:600;color:#ffffff;background-color:#ff5745;border:1px solid #ff5745;border-radius:8px;text-decoration:none;"><?php echo esc_html( $primary_label ); ?></a>
                                </td>
                                <td style="padding:0 0 8px 0;">
                                    <a href="<?php echo esc_url( $secondary_url ); ?>" style="display:inline-block;padding:10px 21px;font-family:<?php echo esc_attr( $font ); ?>;font-size:14px;line-height:1.5;font-weight:500;color:#3d3737;background-color:#ffffff;border:1px solid #e6e1de;border-radius:8px;text-decoration:none;"><?php echo esc_html( $secondary_label ); ?></a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding:18px 34px 24px 34px;border-top:1px solid #f1eeec;font-family:<?php echo esc_attr( $font ); ?>;font-size:12px;line-height:1.8;color:#999999;">
                        <?php echo esc_html( $footer_text ); ?>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
    <?php
    return trim( (string) ob_get_clean() );
}

/**
 * 新评论邮件提醒（通过 WordPress 自带 wp_mail() 发送）
 *
 * 仅提醒普通评论，跳过 pingback / trackback / 垃圾评论以及评论者本人；
 * 待审核评论会附带直接审核链接；邮件采用主题配色 HTML 模板。
 *
 * @param int        $comment_id       评论 ID.
 * @param int|string $comment_approved 评论状态（保留参数以兼容 comment_post 钩子）.
 * @return bool wp_mail() 返回值；未发送时返回 false.
 */
function happyet_notify_new_comment( $comment_id, $comment_approved = null ) {
    if ( ! happyet_comment_notify_enabled() ) {
        return false;
    }

    $comment = get_comment( $comment_id );
    if ( ! $comment instanceof WP_Comment || 'comment' !== $comment->comment_type ) {
        return false;
    }

    $approved = (string) $comment->comment_approved;
    if ( ! in_array( $approved, array( '0', '1' ), true ) ) {
        return false;
    }

    $recipients = happyet_get_comment_notify_recipients();
    if ( empty( $recipients ) ) {
        return false;
    }

    $comment_email = trim( (string) $comment->comment_author_email );
    if ( '' !== $comment_email ) {
        $recipients = array_values(
            array_filter(
                $recipients,
                function ( $email ) use ( $comment_email ) {
                    return strtolower( trim( (string) $email ) ) !== strtolower( $comment_email );
                }
            )
        );
    }
    if ( empty( $recipients ) ) {
        return false;
    }

    $post = get_post( $comment->comment_post_ID );
    if ( ! $post ) {
        return false;
    }

    $locale    = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
    $is_zh     = ( 0 === strpos( $locale, 'zh' ) );
    $site_name = wp_specialchars_decode( get_option( 'blogname' ), ENT_QUOTES );
    $tagline   = wp_specialchars_decode( get_bloginfo( 'description' ), ENT_QUOTES );
    $title     = trim( wp_strip_all_tags( get_the_title( $post ) ) );
    if ( '' === $title ) {
        $title = $is_zh ? '（无标题）' : 'Untitled';
    }

    $author = trim( wp_strip_all_tags( (string) $comment->comment_author ) );
    if ( '' === $author ) {
        $author = $is_zh ? '匿名' : 'Anonymous';
    }

    $content = trim( html_entity_decode( wp_strip_all_tags( (string) $comment->comment_content ), ENT_QUOTES, 'UTF-8' ) );
    if ( '' === $content ) {
        $content = $is_zh ? '（无内容）' : '(empty)';
    }

    $pending     = ( '0' === $approved );
    $post_link   = esc_url_raw( get_permalink( $post ) );
    $edit_url    = esc_url_raw( admin_url( 'comment.php?action=editcomment&c=' . (int) $comment->comment_ID ) );
    $approve_url = '';

    if ( $pending ) {
        $approve_url = esc_url_raw(
            add_query_arg(
                array(
                    'action'   => 'approvecomment',
                    'c'        => (int) $comment->comment_ID,
                    '_wpnonce' => wp_create_nonce( 'approve-comment_' . (int) $comment->comment_ID ),
                ),
                admin_url( 'comment.php' )
            )
        );
    }

    $time_line = happyet_comment_datetime( $comment );

    if ( $is_zh ) {
        $subject = sprintf(
            '[%1$s] %2$s：%3$s 评论了《%4$s》',
            $site_name,
            $pending ? '新评论（待审核）' : '新评论',
            $author,
            $title
        );
    } else {
        $subject = sprintf(
            '[%1$s] %2$s: %3$s on "%4$s"',
            $site_name,
            $pending ? 'New comment (pending)' : 'New comment',
            $author,
            $title
        );
    }

    $subject = str_replace( array( "\r", "\n" ), ' ', $subject );
    $subject = apply_filters( 'happyet_comment_notify_subject', $subject, $comment, $pending );

    $template_args = array(
        'is_zh'        => $is_zh,
        'pending'      => $pending,
        'site_name'    => $site_name,
        'tagline'      => $tagline,
        'title'        => $title,
        'author'       => $author,
        'author_email' => $comment_email,
        'time'         => $time_line,
        'content'      => $content,
        'post_link'    => $post_link,
        'edit_url'     => $edit_url,
        'approve_url'  => $approve_url,
    );

    $message = happyet_get_comment_notify_html( $template_args );
    $message = apply_filters( 'happyet_comment_notify_html', $message, $template_args, $comment );

    $headers = array( 'Content-Type: text/html; charset=UTF-8' );
    if ( is_email( $comment_email ) ) {
        $reply_name = str_replace( array( '\\', '"', "\r", "\n" ), '', $author );
        $headers[]  = 'Reply-To: ' . ( $reply_name ? $reply_name . ' <' . $comment_email . '>' : $comment_email );
    }
    $headers = apply_filters( 'happyet_comment_notify_headers', $headers, $comment, $pending );

    return wp_mail( $recipients, $subject, $message, $headers );
}
add_action( 'comment_post', 'happyet_notify_new_comment', 20, 2 );

/**
 * 评论被回复时通知被回复的评论者（不区分普通访客、注册用户、博客作者或管理员）
 *
 * - 只对已通过审核的回复发送；待审核回复会在审核通过时触发；
 * - 若被回复者邮箱本身就在管理员提醒接收列表中，则由新评论提醒统一通知，避免重复发送；
 * - 不向回复者自己发送，也不向没有有效邮箱的评论发送；
 * - 邮件模板不暴露回复者邮箱。
 *
 * @param int $comment_id 回复评论 ID.
 * @return bool wp_mail() 返回值；未发送时返回 false.
 */
function happyet_notify_comment_reply( $comment_id ) {
    if ( ! happyet_comment_notify_enabled() ) {
        return false;
    }

    $comment = get_comment( $comment_id );
    if ( ! $comment instanceof WP_Comment || 'comment' !== $comment->comment_type ) {
        return false;
    }
    if ( '1' !== (string) $comment->comment_approved || empty( $comment->comment_parent ) ) {
        return false;
    }
    if ( get_comment_meta( $comment_id, '_happyet_reply_notified', true ) ) {
        return false;
    }

    $parent = get_comment( $comment->comment_parent );
    if ( ! $parent instanceof WP_Comment || 'comment' !== $parent->comment_type || '1' !== (string) $parent->comment_approved ) {
        return false;
    }

    $parent_email = trim( (string) $parent->comment_author_email );
    if ( '' === $parent_email && (int) $parent->user_id ) {
        $parent_user = get_userdata( (int) $parent->user_id );
        if ( $parent_user ) {
            $parent_email = trim( (string) $parent_user->user_email );
        }
    }
    if ( '' === $parent_email || ! is_email( $parent_email ) ) {
        return false;
    }

    $reply_email = trim( (string) $comment->comment_author_email );
    if ( '' === $reply_email && (int) $comment->user_id ) {
        $reply_user = get_userdata( (int) $comment->user_id );
        if ( $reply_user ) {
            $reply_email = trim( (string) $reply_user->user_email );
        }
    }
    if ( '' !== $reply_email && strtolower( $reply_email ) === strtolower( $parent_email ) ) {
        return false;
    }

    // 被回复者本身是管理员提醒收件人时，新评论提醒已通知，避免重复发送.
    foreach ( happyet_get_comment_notify_recipients() as $admin_email ) {
        if ( strtolower( trim( (string) $admin_email ) ) === strtolower( $parent_email ) ) {
            return false;
        }
    }

    $post = get_post( $comment->comment_post_ID );
    if ( ! $post ) {
        return false;
    }

    $locale    = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
    $is_zh     = ( 0 === strpos( $locale, 'zh' ) );
    $site_name = wp_specialchars_decode( get_option( 'blogname' ), ENT_QUOTES );
    $tagline   = wp_specialchars_decode( get_bloginfo( 'description' ), ENT_QUOTES );
    $title     = trim( wp_strip_all_tags( get_the_title( $post ) ) );
    if ( '' === $title ) {
        $title = $is_zh ? '（无标题）' : 'Untitled';
    }

    $author = trim( wp_strip_all_tags( (string) $comment->comment_author ) );
    if ( '' === $author ) {
        $author = $is_zh ? '匿名' : 'Anonymous';
    }

    $content = trim( html_entity_decode( wp_strip_all_tags( (string) $comment->comment_content ), ENT_QUOTES, 'UTF-8' ) );
    if ( '' === $content ) {
        $content = $is_zh ? '（无内容）' : '(empty)';
    }

    $parent_content = trim( html_entity_decode( wp_strip_all_tags( (string) $parent->comment_content ), ENT_QUOTES, 'UTF-8' ) );
    if ( '' === $parent_content ) {
        $parent_content = $is_zh ? '（原评论无文字内容）' : '(original comment has no text)';
    }

    $post_link    = esc_url_raw( get_permalink( $post ) );
    $comment_link = esc_url_raw( get_comment_link( $comment ) );
    if ( '' === $comment_link ) {
        $comment_link = $post_link;
    }

    if ( $is_zh ) {
        $subject = sprintf( '[%1$s] 回复提醒：%2$s 回复了你在《%3$s》的评论', $site_name, $author, $title );
    } else {
        $subject = sprintf( '[%1$s] Reply notification: %2$s replied to your comment on "%3$s"', $site_name, $author, $title );
    }
    $subject = str_replace( array( "\r", "\n" ), ' ', $subject );

    $template_args = array(
        'type'         => 'reply',
        'is_zh'        => $is_zh,
        'pending'      => false,
        'site_name'    => $site_name,
        'tagline'      => $tagline,
        'title'        => $title,
        'author'       => $author,
        'author_email' => '',
        'time'         => happyet_comment_datetime( $comment ),
        'content'        => $content,
        'parent_content' => $parent_content,
        'post_link'      => $post_link,
        'edit_url'       => $comment_link,
        'approve_url'    => '',
        'comment_link'   => $comment_link,
    );

    $message = happyet_get_comment_notify_html( $template_args );
    $headers = array( 'Content-Type: text/html; charset=UTF-8' );

    $sent = wp_mail( $parent_email, $subject, $message, $headers );
    if ( true === $sent ) {
        update_comment_meta( $comment_id, '_happyet_reply_notified', 1 );
    }

    return $sent;
}
add_action( 'comment_post', 'happyet_notify_comment_reply', 25, 2 );

/**
 * 待审核回复通过审核后发送回复提醒
 *
 * @param string     $new_status 新状态.
 * @param string     $old_status 旧状态.
 * @param WP_Comment $comment    评论对象.
 */
function happyet_notify_comment_reply_on_approve( $new_status, $old_status, $comment ) {
    if ( 'approved' === $new_status && 'approved' !== $old_status && $comment instanceof WP_Comment ) {
        happyet_notify_comment_reply( $comment->comment_ID );
    }
}
add_action( 'transition_comment_status', 'happyet_notify_comment_reply_on_approve', 20, 3 );

/**
 * 开启主题评论提醒时停用 WordPress 默认普通评论通知，避免重复发送
 *
 * @param bool $maybe_notify 是否发送.
 * @param int  $comment_id   评论 ID.
 * @return bool
 */
function happyet_filter_core_comment_notify( $maybe_notify, $comment_id ) {
    if ( ! happyet_comment_notify_enabled() ) {
        return $maybe_notify;
    }

    $comment = get_comment( $comment_id );
    if ( $comment instanceof WP_Comment && 'comment' === $comment->comment_type ) {
        return false;
    }

    return $maybe_notify;
}
add_filter( 'notify_moderator', 'happyet_filter_core_comment_notify', 10, 2 );
add_filter( 'notify_post_author', 'happyet_filter_core_comment_notify', 10, 2 );

/**
 * 格式化评论日期时间：中文站点统一中文样式，其他语言统一英文通用格式
 *
 * 中文：2024年12月16日 22:13
 * 英文：December 16, 2024 at 10:13 PM
 *
 * @param WP_Comment $comment 评论对象.
 * @return string
 */
function happyet_comment_datetime( $comment ) {
    $timestamp = (int) get_comment_time( 'U', true, false, $comment );
    if ( ! $timestamp ) {
        $timestamp = (int) strtotime( $comment->comment_date_gmt . ' UTC' );
    }
    $date = ( new DateTimeImmutable( '@' . $timestamp ) )->setTimezone( wp_timezone() );
    $locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();

    if ( 0 === strpos( $locale, 'zh' ) ) {
        $format = 'Y年n月j日 H:i';
    } else {
        $format = 'F j, Y \a\t g:i A';
    }

    /**
     * 过滤评论日期时间格式（PHP date 格式）。
     *
     * @param string $format PHP 日期格式.
     * @param string $locale 当前语言代码.
     */
    $format = apply_filters( 'happyet_comment_datetime_format', $format, $locale );

    return $date->format( $format );
}

/**
 * 评论列表 Walker：沿用 WordPress 默认 HTML5 结构，仅替换评论日期时间输出
 */
class Happyet_Walker_Comment extends Walker_Comment {
    /**
     * 输出单条评论（HTML5 结构）
     *
     * @param WP_Comment $comment 评论对象.
     * @param int        $depth   评论层级.
     * @param array      $args    参数.
     */
    protected function html5_comment( $comment, $depth, $args ) {
        $tag = ( 'div' === $args['style'] ) ? 'div' : 'li';

        $commenter          = wp_get_current_commenter();
        $show_pending_links = ! empty( $commenter['comment_author'] );

        if ( $commenter['comment_author_email'] ) {
            $moderation_note = __( 'Your comment is awaiting moderation.' );
        } else {
            $moderation_note = __( 'Your comment is awaiting moderation. This is a preview; your comment will be visible after it has been approved.' );
        }
        ?>
        <<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 仅 li / div 两个固定标签. ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( $this->has_children ? 'parent' : '', $comment ); ?>>
            <article id="div-comment-<?php comment_ID(); ?>" class="comment-body">
                <footer class="comment-meta">
                    <div class="comment-author vcard">
                        <?php
                        if ( 0 !== $args['avatar_size'] ) {
                            echo get_avatar( $comment, $args['avatar_size'] );
                        }
                        ?>
                        <?php
                        $comment_author = get_comment_author_link( $comment );
                        if ( '0' === $comment->comment_approved && ! $show_pending_links ) {
                            $comment_author = get_comment_author( $comment );
                        }
                        printf(
                            /* translators: %s: Comment author link. */
                            __( '%s <span class="says">says:</span>' ),
                            sprintf( '<b class="fn">%s</b>', $comment_author )
                        );
                        ?>
                    </div><!-- .comment-author -->

                    <div class="comment-metadata">
                        <a href="<?php echo esc_url( get_comment_link( $comment, $args ) ); ?>">
                            <time datetime="<?php echo esc_attr( get_comment_time( 'c', false, false, $comment ) ); ?>"><?php echo esc_html( happyet_comment_datetime( $comment ) ); ?></time>
                        </a>
                        <?php edit_comment_link( __( 'Edit' ), ' <span class="edit-link">', '</span>' ); ?>
                    </div><!-- .comment-metadata -->

                    <?php if ( '0' === $comment->comment_approved ) : ?>
                    <em class="comment-awaiting-moderation"><?php echo esc_html( $moderation_note ); ?></em>
                    <?php endif; ?>
                </footer><!-- .comment-meta -->

                <div class="comment-content">
                    <?php comment_text( $comment ); ?>
                </div><!-- .comment-content -->

                <?php
                if ( '1' === $comment->comment_approved || $show_pending_links ) {
                    comment_reply_link(
                        array_merge(
                            $args,
                            array(
                                'add_below' => 'div-comment',
                                'depth'     => $depth,
                                'max_depth' => $args['max_depth'],
                                'before'    => '<div class="reply">',
                                'after'     => '</div>',
                            )
                        )
                    );
                }
                ?>
            </article><!-- .comment-body -->
        <?php
    }
}

/**
 * 文章密码保护表单
 *
 * @param string  $output 默认表单 HTML.
 * @param WP_Post $post   当前文章.
 * @return string
 */
function happyet_password_form( $output, $post = null ) {
    $post = get_post( $post );
    if ( ! $post ) {
        return $output;
    }

    $field_id = 'pwbox-' . ( empty( $post->ID ) ? wp_rand() : $post->ID );

    $form  = '<form action="' . esc_url( site_url( 'wp-login.php?action=postpass', 'login_post' ) ) . '" class="post-password-form" method="post">';
    $form .= '<div class="post-password-head">';
    $form .= '<span class="post-password-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="10.5" width="14" height="9.5" rx="2.2"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5"/><circle cx="12" cy="15.2" r="1.1" fill="currentColor" stroke="none"/></svg></span>';
    $form .= '<div class="post-password-copy">';
    $form .= '<p class="post-password-title">' . esc_html__( '此内容受密码保护', 'happyet' ) . '</p>';
    $form .= '<p class="post-password-desc">' . esc_html__( '请输入访问密码后继续阅读。', 'happyet' ) . '</p>';
    $form .= '</div></div>';
    $form .= '<div class="post-password-row">';
    $form .= '<label class="screen-reader-text" for="' . esc_attr( $field_id ) . '">' . esc_html__( '密码', 'happyet' ) . '</label>';
    $form .= '<input name="post_password" id="' . esc_attr( $field_id ) . '" type="password" spellcheck="false" size="20" placeholder="' . esc_attr__( '请输入访问密码', 'happyet' ) . '" required />';
    $form .= '<input type="submit" name="Submit" class="post-password-submit" value="' . esc_attr__( '解锁文章', 'happyet' ) . '" />';
    $form .= '</div>';
    $form .= '<input type="hidden" name="redirect_to" value="' . esc_url( get_permalink( $post ) ) . '" />';
    $form .= '</form>';

    return $form;
}
add_filter( 'the_password_form', 'happyet_password_form', 10, 2 );

/**
 * 文章摘要长度
 *
 * @param int $length 默认长度.
 * @return int
 */
function happyet_excerpt_length( $length ) {
    return 120;
}
add_filter( 'excerpt_length', 'happyet_excerpt_length', 999 );

/**
 * 摘要省略号
 *
 * @return string
 */
function happyet_excerpt_more() {
    return ' &hellip;';
}
add_filter( 'excerpt_more', 'happyet_excerpt_more' );

/**
 * 分页导航
 */
function happyet_pagination() {
    $links = paginate_links(
        array(
            'mid_size'  => 2,
            'end_size'  => 1,
            'prev_text' => happyet_icon( 'arrow-left-bold' ) . '<span class="screen-reader-text">' . esc_html__( '上一页', 'happyet' ) . '</span>',
            'next_text' => happyet_icon( 'arrow-right-bold' ) . '<span class="screen-reader-text">' . esc_html__( '下一页', 'happyet' ) . '</span>',
            'type'      => 'array',
        )
    );

    if ( empty( $links ) ) {
        return;
    }

    echo '<nav class="pagination-nav" aria-label="' . esc_attr__( '文章分页', 'happyet' ) . '"><div class="pagination">';
    foreach ( $links as $link ) {
        echo $link; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress 生成的分页 HTML.
    }
    echo '</div></nav>';
}

/**
 * Gravatar 替换为国内可访问的 Cravatar
 *
 * @param string $avatar 头像 HTML.
 * @return string
 */
function happyet_cn_avatar( $avatar ) {
    return str_replace(
        array(
            'www.gravatar.com',
            '0.gravatar.com',
            '1.gravatar.com',
            '2.gravatar.com',
            'secure.gravatar.com',
        ),
        'cravatar.cn',
        $avatar
    );
}
add_filter( 'get_avatar', 'happyet_cn_avatar' );

/**
 * 侧栏最新评论排除博主（配合下面的 widget_comments_args 使用）
 *
 * @param array            $clauses       SQL 子句.
 * @param WP_Comment_Query $comment_query 评论查询对象.
 * @return array
 */
function happyet_comments_clauses( $clauses, $comment_query ) {
    if ( empty( $comment_query->query_vars['not_in__user'] ) ) {
        return $clauses;
    }

    $user_ids = array_filter( array_map( 'absint', (array) $comment_query->query_vars['not_in__user'] ) );

    if ( $user_ids ) {
        $clauses['where'] .= ' AND user_id NOT IN (' . implode( ',', $user_ids ) . ')';
    }

    return $clauses;
}
add_filter( 'comments_clauses', 'happyet_comments_clauses', 10, 2 );

/**
 * 最新评论小工具排除指定用户（默认排除 ID 为 1 的博主）
 *
 * @param array $args 查询参数.
 * @return array
 */
function happyet_widget_comments_args( $args ) {
    $args['not_in__user'] = array( 1 );
    return $args;
}
add_filter( 'widget_comments_args', 'happyet_widget_comments_args' );

/* --------------------------------------------------------------------------
 * 主题内置内容类型：记录墙 / 作品集
 * -------------------------------------------------------------------------- */

/**
 * 注册记录与作品内容类型及自定义分类
 */
function happyet_register_content_types() {
    register_post_type(
        'happyet_record',
        array(
            'labels'              => array(
                'name'          => __( '记录', 'happyet' ),
                'singular_name' => __( '记录', 'happyet' ),
                'add_new'       => __( '添加记录', 'happyet' ),
                'add_new_item'  => __( '添加记录', 'happyet' ),
                'edit_item'     => __( '编辑记录', 'happyet' ),
                'new_item'      => __( '新记录', 'happyet' ),
                'view_item'     => __( '查看记录', 'happyet' ),
                'search_items'  => __( '搜索记录', 'happyet' ),
                'not_found'     => __( '还没有记录。', 'happyet' ),
                'menu_name'     => __( '记录墙', 'happyet' ),
            ),
            'public'              => false,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'show_in_rest'        => false,
            'exclude_from_search' => true,
            'menu_position'       => 21,
            'menu_icon'           => 'dashicons-format-video',
            'supports'            => array( 'title', 'thumbnail' ),
            'has_archive'         => false,
            'rewrite'             => false,
        )
    );

    register_post_type(
        'happyet_work',
        array(
            'labels'              => array(
                'name'          => __( '作品', 'happyet' ),
                'singular_name' => __( '作品', 'happyet' ),
                'add_new'       => __( '添加作品', 'happyet' ),
                'add_new_item'  => __( '添加作品', 'happyet' ),
                'edit_item'     => __( '编辑作品', 'happyet' ),
                'new_item'      => __( '新作品', 'happyet' ),
                'view_item'     => __( '查看作品', 'happyet' ),
                'search_items'  => __( '搜索作品', 'happyet' ),
                'not_found'     => __( '还没有作品。', 'happyet' ),
                'menu_name'     => __( '作品集', 'happyet' ),
            ),
            'public'              => false,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'show_in_rest'        => false,
            'exclude_from_search' => true,
            'menu_position'       => 22,
            'menu_icon'           => 'dashicons-food',
            'supports'            => array( 'title', 'thumbnail' ),
            'has_archive'         => false,
            'rewrite'             => false,
        )
    );

    register_taxonomy(
        'happyet_record_type',
        array( 'happyet_record' ),
        array(
            'labels'            => array(
                'name'              => __( '记录类型', 'happyet' ),
                'singular_name'     => __( '记录类型', 'happyet' ),
                'search_items'      => __( '搜索记录类型', 'happyet' ),
                'all_items'         => __( '全部记录类型', 'happyet' ),
                'parent_item'       => __( '父级记录类型', 'happyet' ),
                'parent_item_colon' => __( '父级记录类型：', 'happyet' ),
                'edit_item'         => __( '编辑记录类型', 'happyet' ),
                'update_item'       => __( '更新记录类型', 'happyet' ),
                'add_new_item'      => __( '添加记录类型', 'happyet' ),
                'new_item_name'     => __( '新记录类型名称', 'happyet' ),
                'menu_name'         => __( '记录类型', 'happyet' ),
            ),
            'hierarchical'      => true,
            'public'            => false,
            'show_ui'           => true,
            'show_admin_column' => false,
            'show_in_rest'      => false,
            'meta_box_cb'       => false,
            'query_var'         => false,
            'rewrite'           => false,
        )
    );

    register_taxonomy(
        'happyet_work_type',
        array( 'happyet_work' ),
        array(
            'labels'            => array(
                'name'              => __( '作品类型', 'happyet' ),
                'singular_name'     => __( '作品类型', 'happyet' ),
                'search_items'      => __( '搜索作品类型', 'happyet' ),
                'all_items'         => __( '全部作品类型', 'happyet' ),
                'parent_item'       => __( '父级作品类型', 'happyet' ),
                'parent_item_colon' => __( '父级作品类型：', 'happyet' ),
                'edit_item'         => __( '编辑作品类型', 'happyet' ),
                'update_item'       => __( '更新作品类型', 'happyet' ),
                'add_new_item'      => __( '添加作品类型', 'happyet' ),
                'new_item_name'     => __( '新作品类型名称', 'happyet' ),
                'menu_name'         => __( '作品类型', 'happyet' ),
            ),
            'hierarchical'      => true,
            'public'            => false,
            'show_ui'           => true,
            'show_admin_column' => false,
            'show_in_rest'      => false,
            'meta_box_cb'       => false,
            'query_var'         => false,
            'rewrite'           => false,
        )
    );
}
add_action( 'init', 'happyet_register_content_types' );

/**
 * 创建默认记录类型与作品类型
 */
function happyet_ensure_default_taxonomy_terms() {
    $record_types = array(
        'screen'  => __( '影视', 'happyet' ),
        'reading' => __( '阅读', 'happyet' ),
        'other'   => __( '其他', 'happyet' ),
    );
    foreach ( $record_types as $slug => $name ) {
        if ( ! term_exists( $slug, 'happyet_record_type' ) ) {
            wp_insert_term( $name, 'happyet_record_type', array( 'slug' => $slug ) );
        }
    }

    $work_types = array(
        'bread'    => array( __( '面包', 'happyet' ), 'BREAD' ),
        'pastries' => array( __( '西点', 'happyet' ), 'PASTRIES' ),
        'cakes'    => array( __( '蛋糕', 'happyet' ), 'CAKES' ),
        'special'  => array( __( '特典', 'happyet' ), 'SPECIAL EVENTS' ),
        'sugar'    => array( __( '艺术糖', 'happyet' ), 'SUGAR SHOWPIECE' ),
    );
    foreach ( $work_types as $slug => $data ) {
        $existing = term_exists( $slug, 'happyet_work_type' );
        if ( ! $existing ) {
            wp_insert_term(
                $data[0],
                'happyet_work_type',
                array(
                    'slug'        => $slug,
                    'description' => $data[1],
                )
            );
        } elseif ( is_array( $existing ) && ! empty( $existing['term_id'] ) ) {
            $term = get_term( (int) $existing['term_id'], 'happyet_work_type' );
            if ( $term instanceof WP_Term && '' === trim( $term->description ) ) {
                wp_update_term( $term->term_id, 'happyet_work_type', array( 'description' => $data[1] ) );
            }
        }
    }
}

/**
 * 将旧版本固定类型的记录/作品迁移到自定义分类
 */
function happyet_maybe_migrate_content_terms() {
    if ( get_option( 'happyet_taxonomy_version' ) === '1' ) {
        return;
    }

    happyet_ensure_default_taxonomy_terms();

    $record_ids = get_posts(
        array(
            'post_type'      => 'happyet_record',
            'post_status'    => 'any',
            'posts_per_page' => -1,
            'fields'         => 'ids',
        )
    );
    foreach ( $record_ids as $record_id ) {
        $old_type = get_post_meta( $record_id, '_happyet_record_type', true );
        if ( $old_type && term_exists( $old_type, 'happyet_record_type' ) ) {
            wp_set_object_terms( $record_id, $old_type, 'happyet_record_type', false );
        }
        delete_post_meta( $record_id, '_happyet_record_type' );
    }

    $work_ids = get_posts(
        array(
            'post_type'      => 'happyet_work',
            'post_status'    => 'any',
            'posts_per_page' => -1,
            'fields'         => 'ids',
        )
    );
    foreach ( $work_ids as $work_id ) {
        $old_category = get_post_meta( $work_id, '_happyet_work_category', true );
        if ( $old_category && term_exists( $old_category, 'happyet_work_type' ) ) {
            wp_set_object_terms( $work_id, $old_category, 'happyet_work_type', false );
        }
        delete_post_meta( $work_id, '_happyet_work_category' );
    }

    update_option( 'happyet_taxonomy_version', '1' );
}
add_action( 'init', 'happyet_maybe_migrate_content_terms', 20 );

/**
 * 注册内容类型字段面板
 */
function happyet_register_meta_boxes() {
    add_meta_box(
        'happyet-record-details',
        __( '记录信息', 'happyet' ),
        'happyet_record_meta_box',
        'happyet_record',
        'normal',
        'high'
    );

    add_meta_box(
        'happyet-work-details',
        __( '作品信息', 'happyet' ),
        'happyet_work_meta_box',
        'happyet_work',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'happyet_register_meta_boxes' );

/**
 * 记录字段面板
 *
 * @param WP_Post $post 当前记录.
 */
function happyet_record_meta_box( $post ) {
    wp_nonce_field( 'happyet_record_meta', 'happyet_record_meta_nonce' );

    $date     = get_post_meta( $post->ID, '_happyet_record_date', true );
    $original = get_post_meta( $post->ID, '_happyet_record_original', true );
    $creator  = get_post_meta( $post->ID, '_happyet_record_creator', true );
    $own      = get_post_meta( $post->ID, '_happyet_record_own', true );
    $note     = get_post_meta( $post->ID, '_happyet_record_note', true );
    $cover    = get_post_meta( $post->ID, '_happyet_record_cover', true );
    $rating   = (int) get_post_meta( $post->ID, '_happyet_record_rating', true );

    $type_terms = get_terms(
        array(
            'taxonomy'   => 'happyet_record_type',
            'hide_empty' => false,
            'orderby'    => 'term_id',
            'order'      => 'ASC',
        )
    );
    if ( is_wp_error( $type_terms ) ) {
        $type_terms = array();
    }
    $record_types = wp_get_object_terms( $post->ID, 'happyet_record_type', array( 'fields' => 'slugs' ) );
    $type         = ( $record_types && ! is_wp_error( $record_types ) ) ? reset( $record_types ) : '';
    if ( '' === $type && $type_terms ) {
        $type = $type_terms[0]->slug;
    }

    if ( ! $date ) {
        $date = get_the_date( 'Y-m-d', $post );
    }
    ?>
    <p class="description"><?php esc_html_e( '标题填写中文名（译名）；封面可粘贴外链图片地址，或使用右侧「特色图片」上传。', 'happyet' ); ?></p>
    <table class="form-table">
        <tr>
            <th><label for="happyet_record_date"><?php esc_html_e( '日期', 'happyet' ); ?></label></th>
            <td>
                <input type="date" id="happyet_record_date" name="happyet_record_date" value="<?php echo esc_attr( $date ); ?>" class="regular-text">
                <p class="description"><?php esc_html_e( '用于按年月归档，留空则使用文章发布日期。', 'happyet' ); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="happyet_record_original"><?php esc_html_e( '原名', 'happyet' ); ?></label></th>
            <td><input type="text" id="happyet_record_original" name="happyet_record_original" value="<?php echo esc_attr( $original ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="happyet_record_creator"><?php esc_html_e( '作者 / 导演', 'happyet' ); ?></label></th>
            <td>
                <input type="text" id="happyet_record_creator" name="happyet_record_creator" value="<?php echo esc_attr( $creator ); ?>" class="regular-text">
                <p class="description"><?php esc_html_e( '影视记录显示为「导演」，阅读记录显示为「作者」。', 'happyet' ); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="happyet_record_type"><?php esc_html_e( '类型', 'happyet' ); ?></label></th>
            <td>
                <select id="happyet_record_type" name="happyet_record_type">
                    <?php foreach ( $type_terms as $type_term ) : ?>
                        <option value="<?php echo esc_attr( $type_term->slug ); ?>" <?php selected( $type, $type_term->slug ); ?>><?php echo esc_html( $type_term->name ); ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="description">
                    <a href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=happyet_record_type&post_type=happyet_record' ) ); ?>"><?php esc_html_e( '管理 / 添加记录类型', 'happyet' ); ?></a>
                </p>
            </td>
        </tr>
        <tr>
            <th><?php esc_html_e( '作品标记', 'happyet' ); ?></th>
            <td>
                <label for="happyet_record_own">
                    <input type="checkbox" id="happyet_record_own" name="happyet_record_own" value="1" <?php checked( $own, '1' ); ?>>
                    <?php esc_html_e( '本人翻译作品（显示 ❀ 标记）', 'happyet' ); ?>
                </label>
            </td>
        </tr>
        <tr>
            <th><label for="happyet_record_cover"><?php esc_html_e( '封面图链接', 'happyet' ); ?></label></th>
            <td>
                <input type="url" id="happyet_record_cover" name="happyet_record_cover" value="<?php echo esc_attr( $cover ); ?>" class="large-text" placeholder="https://example.com/cover.jpg">
                <p class="description"><?php esc_html_e( '填写外链图片地址即可作为记录封面；留空则使用右侧「特色图片」，都没有时显示带书名的占位封面。', 'happyet' ); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="happyet_record_rating"><?php esc_html_e( '推荐指数', 'happyet' ); ?></label></th>
            <td>
                <select id="happyet_record_rating" name="happyet_record_rating">
                    <option value="" <?php selected( $rating, 0 ); ?>><?php esc_html_e( '不设置', 'happyet' ); ?></option>
                    <?php for ( $stars = 5; $stars >= 1; $stars-- ) : ?>
                        <option value="<?php echo esc_attr( $stars ); ?>" <?php selected( $rating, $stars ); ?>>
                            <?php echo esc_html( str_repeat( '★', $stars ) . str_repeat( '☆', 5 - $stars ) ); ?>
                        </option>
                    <?php endfor; ?>
                </select>
                <p class="description"><?php esc_html_e( '显示在记录卡片上；不设置则不显示。', 'happyet' ); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="happyet_record_note"><?php esc_html_e( '备注', 'happyet' ); ?></label></th>
            <td>
                <input type="text" id="happyet_record_note" name="happyet_record_note" value="<?php echo esc_attr( $note ); ?>" class="regular-text">
                <p class="description"><?php esc_html_e( '显示在名称后，例如 * 或“个人翻译”。', 'happyet' ); ?></p>
            </td>
        </tr>
    </table>
    <?php
}

/**
 * 作品字段面板
 *
 * @param WP_Post $post 当前作品.
 */
function happyet_work_meta_box( $post ) {
    wp_nonce_field( 'happyet_work_meta', 'happyet_work_meta_nonce' );

    $en      = get_post_meta( $post->ID, '_happyet_work_en', true );
    $own     = get_post_meta( $post->ID, '_happyet_work_own', true );
    $desc    = get_post_meta( $post->ID, '_happyet_work_desc', true );
    $cover   = get_post_meta( $post->ID, '_happyet_work_cover', true );

    $type_terms = get_terms(
        array(
            'taxonomy'   => 'happyet_work_type',
            'hide_empty' => false,
            'orderby'    => 'term_id',
            'order'      => 'ASC',
        )
    );
    if ( is_wp_error( $type_terms ) ) {
        $type_terms = array();
    }
    $work_types = wp_get_object_terms( $post->ID, 'happyet_work_type', array( 'fields' => 'slugs' ) );
    $category   = ( $work_types && ! is_wp_error( $work_types ) ) ? reset( $work_types ) : '';
    if ( '' === $category && $type_terms ) {
        $category = $type_terms[0]->slug;
    }
    ?>
    <p class="description"><?php esc_html_e( '标题填写作品中文名；封面可粘贴外链图片地址，或使用右侧「特色图片」上传。', 'happyet' ); ?></p>
    <table class="form-table">
        <tr>
            <th><label for="happyet_work_category"><?php esc_html_e( '作品分类', 'happyet' ); ?></label></th>
            <td>
                <select id="happyet_work_category" name="happyet_work_category">
                    <?php foreach ( $type_terms as $type_term ) : ?>
                        <?php $type_en = trim( wp_strip_all_tags( $type_term->description ) ); ?>
                        <option value="<?php echo esc_attr( $type_term->slug ); ?>" <?php selected( $category, $type_term->slug ); ?>>
                            <?php echo esc_html( $type_en ? $type_term->name . ' / ' . $type_en : $type_term->name ); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="description">
                    <a href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=happyet_work_type&post_type=happyet_work' ) ); ?>"><?php esc_html_e( '管理 / 添加作品类型', 'happyet' ); ?></a>
                    <?php esc_html_e( '（作品类型的「描述」会作为英文副标题显示）', 'happyet' ); ?>
                </p>
            </td>
        </tr>
        <tr>
            <th><label for="happyet_work_en"><?php esc_html_e( '英文名', 'happyet' ); ?></label></th>
            <td><input type="text" id="happyet_work_en" name="happyet_work_en" value="<?php echo esc_attr( $en ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="happyet_work_cover"><?php esc_html_e( '封面图链接', 'happyet' ); ?></label></th>
            <td>
                <input type="url" id="happyet_work_cover" name="happyet_work_cover" value="<?php echo esc_attr( $cover ); ?>" class="large-text" placeholder="https://example.com/cover.jpg">
                <p class="description"><?php esc_html_e( '填写外链图片地址即可作为作品封面；留空则使用右侧「特色图片」。', 'happyet' ); ?></p>
            </td>
        </tr>
        <tr>
            <th><?php esc_html_e( '作品标记', 'happyet' ); ?></th>
            <td>
                <label for="happyet_work_own">
                    <input type="checkbox" id="happyet_work_own" name="happyet_work_own" value="1" <?php checked( $own, '1' ); ?>>
                    <?php esc_html_e( '本人独立完成（显示 ❀ 标记）', 'happyet' ); ?>
                </label>
            </td>
        </tr>
        <tr>
            <th><label for="happyet_work_desc"><?php esc_html_e( '说明', 'happyet' ); ?></label></th>
            <td><textarea id="happyet_work_desc" name="happyet_work_desc" rows="3" class="large-text"><?php echo esc_textarea( $desc ); ?></textarea></td>
        </tr>
    </table>
    <?php
}

/**
 * 保存记录字段
 *
 * @param int $post_id 记录 ID.
 */
function happyet_save_record_meta( $post_id ) {
    if ( ! isset( $_POST['happyet_record_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['happyet_record_meta_nonce'] ) ), 'happyet_record_meta' ) ) {
        return;
    }
    if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $type = isset( $_POST['happyet_record_type'] ) ? sanitize_title( wp_unslash( $_POST['happyet_record_type'] ) ) : '';
    if ( $type && term_exists( $type, 'happyet_record_type' ) ) {
        wp_set_object_terms( $post_id, $type, 'happyet_record_type', false );
    }

    $date = isset( $_POST['happyet_record_date'] ) ? sanitize_text_field( wp_unslash( $_POST['happyet_record_date'] ) ) : '';
    if ( $date && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
        update_post_meta( $post_id, '_happyet_record_date', $date );
    } else {
        delete_post_meta( $post_id, '_happyet_record_date' );
    }

    $original = isset( $_POST['happyet_record_original'] ) ? sanitize_text_field( wp_unslash( $_POST['happyet_record_original'] ) ) : '';
    if ( '' !== $original ) {
        update_post_meta( $post_id, '_happyet_record_original', $original );
    } else {
        delete_post_meta( $post_id, '_happyet_record_original' );
    }

    $creator = isset( $_POST['happyet_record_creator'] ) ? sanitize_text_field( wp_unslash( $_POST['happyet_record_creator'] ) ) : '';
    if ( '' !== $creator ) {
        update_post_meta( $post_id, '_happyet_record_creator', $creator );
    } else {
        delete_post_meta( $post_id, '_happyet_record_creator' );
    }

    $own = isset( $_POST['happyet_record_own'] ) ? '1' : '';
    if ( $own ) {
        update_post_meta( $post_id, '_happyet_record_own', '1' );
    } else {
        delete_post_meta( $post_id, '_happyet_record_own' );
    }

    $note = isset( $_POST['happyet_record_note'] ) ? sanitize_text_field( wp_unslash( $_POST['happyet_record_note'] ) ) : '';
    if ( '' !== $note ) {
        update_post_meta( $post_id, '_happyet_record_note', $note );
    } else {
        delete_post_meta( $post_id, '_happyet_record_note' );
    }

    $cover = isset( $_POST['happyet_record_cover'] ) ? esc_url_raw( trim( wp_unslash( $_POST['happyet_record_cover'] ) ), array( 'http', 'https' ) ) : '';
    if ( '' !== $cover ) {
        update_post_meta( $post_id, '_happyet_record_cover', $cover );
    } else {
        delete_post_meta( $post_id, '_happyet_record_cover' );
    }

    $rating = isset( $_POST['happyet_record_rating'] ) ? (int) $_POST['happyet_record_rating'] : 0;
    if ( $rating >= 1 && $rating <= 5 ) {
        update_post_meta( $post_id, '_happyet_record_rating', $rating );
    } else {
        delete_post_meta( $post_id, '_happyet_record_rating' );
    }
}
add_action( 'save_post_happyet_record', 'happyet_save_record_meta' );

/**
 * 保存作品字段
 *
 * @param int $post_id 作品 ID.
 */
function happyet_save_work_meta( $post_id ) {
    if ( ! isset( $_POST['happyet_work_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['happyet_work_meta_nonce'] ) ), 'happyet_work_meta' ) ) {
        return;
    }
    if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $category = isset( $_POST['happyet_work_category'] ) ? sanitize_title( wp_unslash( $_POST['happyet_work_category'] ) ) : '';
    if ( $category && term_exists( $category, 'happyet_work_type' ) ) {
        wp_set_object_terms( $post_id, $category, 'happyet_work_type', false );
    }

    $en = isset( $_POST['happyet_work_en'] ) ? sanitize_text_field( wp_unslash( $_POST['happyet_work_en'] ) ) : '';
    if ( '' !== $en ) {
        update_post_meta( $post_id, '_happyet_work_en', $en );
    } else {
        delete_post_meta( $post_id, '_happyet_work_en' );
    }

    $own = isset( $_POST['happyet_work_own'] ) ? '1' : '';
    if ( $own ) {
        update_post_meta( $post_id, '_happyet_work_own', '1' );
    } else {
        delete_post_meta( $post_id, '_happyet_work_own' );
    }

    $desc = isset( $_POST['happyet_work_desc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['happyet_work_desc'] ) ) : '';
    if ( '' !== $desc ) {
        update_post_meta( $post_id, '_happyet_work_desc', $desc );
    } else {
        delete_post_meta( $post_id, '_happyet_work_desc' );
    }

    $cover = isset( $_POST['happyet_work_cover'] ) ? esc_url_raw( trim( wp_unslash( $_POST['happyet_work_cover'] ) ), array( 'http', 'https' ) ) : '';
    if ( '' !== $cover ) {
        update_post_meta( $post_id, '_happyet_work_cover', $cover );
    } else {
        delete_post_meta( $post_id, '_happyet_work_cover' );
    }
}
add_action( 'save_post_happyet_work', 'happyet_save_work_meta' );

/**
 * 记录列表管理列
 *
 * @param array $columns 列.
 * @return array
 */
function happyet_record_admin_columns( $columns ) {
    $new = array();
    foreach ( $columns as $key => $label ) {
        $new[ $key ] = $label;
        if ( 'title' === $key ) {
            $new['happyet_record_date']     = __( '日期', 'happyet' );
            $new['happyet_record_type']     = __( '类型', 'happyet' );
            $new['happyet_record_original'] = __( '原名', 'happyet' );
            $new['happyet_record_creator']  = __( '作者/导演', 'happyet' );
            $new['happyet_record_own']      = __( '本人翻译', 'happyet' );
        }
    }
    return $new;
}
add_filter( 'manage_happyet_record_posts_columns', 'happyet_record_admin_columns' );

/**
 * 记录列表管理列内容
 *
 * @param string $column  列名.
 * @param int    $post_id 记录 ID.
 */
function happyet_record_admin_column_content( $column, $post_id ) {
    if ( 'happyet_record_date' === $column ) {
        $date = get_post_meta( $post_id, '_happyet_record_date', true );
        echo esc_html( $date ? $date : get_the_date( 'Y-m-d', $post_id ) );
    } elseif ( 'happyet_record_type' === $column ) {
        $terms = get_the_terms( $post_id, 'happyet_record_type' );
        if ( $terms && ! is_wp_error( $terms ) ) {
            echo esc_html( implode( '、', wp_list_pluck( $terms, 'name' ) ) );
        } else {
            echo '—';
        }
    } elseif ( 'happyet_record_original' === $column ) {
        echo esc_html( get_post_meta( $post_id, '_happyet_record_original', true ) );
    } elseif ( 'happyet_record_creator' === $column ) {
        echo esc_html( get_post_meta( $post_id, '_happyet_record_creator', true ) );
    } elseif ( 'happyet_record_own' === $column ) {
        echo get_post_meta( $post_id, '_happyet_record_own', true ) ? '❀' : '—';
    }
}
add_action( 'manage_happyet_record_posts_custom_column', 'happyet_record_admin_column_content', 10, 2 );

/**
 * 作品列表管理列
 *
 * @param array $columns 列.
 * @return array
 */
function happyet_work_admin_columns( $columns ) {
    $new = array();
    foreach ( $columns as $key => $label ) {
        $new[ $key ] = $label;
        if ( 'title' === $key ) {
            $new['happyet_work_category'] = __( '分类', 'happyet' );
            $new['happyet_work_en']       = __( '英文名', 'happyet' );
            $new['happyet_work_own']      = __( '本人作品', 'happyet' );
        }
    }
    return $new;
}
add_filter( 'manage_happyet_work_posts_columns', 'happyet_work_admin_columns' );

/**
 * 作品列表管理列内容
 *
 * @param string $column  列名.
 * @param int    $post_id 作品 ID.
 */
function happyet_work_admin_column_content( $column, $post_id ) {
    if ( 'happyet_work_category' === $column ) {
        $terms = get_the_terms( $post_id, 'happyet_work_type' );
        if ( $terms && ! is_wp_error( $terms ) ) {
            echo esc_html( implode( '、', wp_list_pluck( $terms, 'name' ) ) );
        } else {
            echo '—';
        }
    } elseif ( 'happyet_work_en' === $column ) {
        echo esc_html( get_post_meta( $post_id, '_happyet_work_en', true ) );
    } elseif ( 'happyet_work_own' === $column ) {
        echo get_post_meta( $post_id, '_happyet_work_own', true ) ? '❀' : '—';
    }
}
add_action( 'manage_happyet_work_posts_custom_column', 'happyet_work_admin_column_content', 10, 2 );

/**
 * 通过 GitHub Releases 检查主题更新
 */
function happyet_github_latest_release() {
    $cache_key = 'happyet_github_latest_release';
    $cached    = get_transient( $cache_key );

    if ( false !== $cached ) {
        return ( is_array( $cached ) && ! empty( $cached['version'] ) && ! empty( $cached['package'] ) ) ? $cached : false;
    }

    $response = wp_remote_get(
        'https://api.github.com/repos/happyet/Happyet/releases/latest',
        array(
            'timeout' => 10,
            'headers' => array(
                'Accept'     => 'application/vnd.github+json',
                'User-Agent' => 'Happyet-Theme-Updater/1.0',
            ),
        )
    );

    if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
        set_transient( $cache_key, array(), 30 * MINUTE_IN_SECONDS );
        return false;
    }

    $data = json_decode( wp_remote_retrieve_body( $response ), true );
    if ( ! is_array( $data ) || empty( $data['tag_name'] ) || empty( $data['assets'] ) || ! is_array( $data['assets'] ) ) {
        set_transient( $cache_key, array(), 30 * MINUTE_IN_SECONDS );
        return false;
    }

    $version = ltrim( (string) $data['tag_name'], 'vV' );
    if ( ! preg_match( '/^[0-9]+(?:\.[0-9]+)*(?:[-.+][0-9A-Za-z.-]+)?$/', $version ) ) {
        set_transient( $cache_key, array(), 30 * MINUTE_IN_SECONDS );
        return false;
    }

    $package  = '';
    $fallback = '';
    foreach ( $data['assets'] as $asset ) {
        if ( empty( $asset['name'] ) || empty( $asset['browser_download_url'] ) ) {
            continue;
        }
        $name = (string) $asset['name'];
        if ( '.zip' !== strtolower( substr( $name, -4 ) ) || 0 !== strpos( $name, 'Happyet-' ) ) {
            continue;
        }
        if ( 'Happyet-' . $version . '.zip' === $name ) {
            $package = (string) $asset['browser_download_url'];
            break;
        }
        if ( '' === $fallback ) {
            $fallback = (string) $asset['browser_download_url'];
        }
    }
    if ( '' === $package ) {
        $package = $fallback;
    }

    $package = '' !== $package ? esc_url_raw( $package, array( 'https' ) ) : '';
    if ( '' === $package ) {
        set_transient( $cache_key, array(), 30 * MINUTE_IN_SECONDS );
        return false;
    }

    $info = array(
        'version' => $version,
        'package' => $package,
        'url'     => ! empty( $data['html_url'] ) ? esc_url_raw( (string) $data['html_url'], array( 'https' ) ) : 'https://github.com/happyet/Happyet/releases',
        'updated' => ! empty( $data['published_at'] ) ? (string) $data['published_at'] : '',
    );

    set_transient( $cache_key, $info, HOUR_IN_SECONDS );
    return $info;
}

/**
 * 把 GitHub 最新 Release 注入 WordPress 主题更新提示
 *
 * @param object $transient update_themes 临时数据。
 * @return object
 */
function happyet_github_theme_update( $transient ) {
    if ( ! is_object( $transient ) || empty( $transient->checked ) || ! is_array( $transient->checked ) ) {
        return $transient;
    }

    $slug  = get_template();
    $theme = wp_get_theme( $slug );
    $current_version = $theme->get( 'Version' );
    if ( empty( $slug ) || empty( $current_version ) ) {
        return $transient;
    }

    $release = happyet_github_latest_release();
    if ( ! $release ) {
        return $transient;
    }

    if ( ! isset( $transient->response ) || ! is_array( $transient->response ) ) {
        $transient->response = array();
    }
    if ( ! isset( $transient->no_update ) || ! is_array( $transient->no_update ) ) {
        $transient->no_update = array();
    }

    if ( version_compare( $release['version'], $current_version, '>' ) ) {
        $transient->response[ $slug ] = array(
            'theme'        => $slug,
            'new_version'  => $release['version'],
            'url'          => $release['url'],
            'package'      => $release['package'],
            'requires'     => $theme->get( 'RequiresWP' ),
            'requires_php' => $theme->get( 'RequiresPHP' ),
            'last_updated' => ! empty( $release['updated'] ) ? gmdate( 'Y-m-d H:i:s', strtotime( $release['updated'] ) ) : '',
        );
        unset( $transient->no_update[ $slug ] );
    } else {
        unset( $transient->response[ $slug ] );
        $transient->no_update[ $slug ] = array(
            'theme'       => $slug,
            'new_version' => $current_version,
            'url'         => $theme->get( 'ThemeURI' ),
            'package'     => '',
        );
    }

    return $transient;
}
add_filter( 'pre_set_site_transient_update_themes', 'happyet_github_theme_update', 20 );

/**
 * 进入后台更新/主题页面时清除 Release 缓存，确保「检查更新」能拿到最新 Release
 */
function happyet_github_clear_release_cache_on_update_page() {
    delete_transient( 'happyet_github_latest_release' );
}
add_action( 'load-update-core.php', 'happyet_github_clear_release_cache_on_update_page', 1 );
add_action( 'load-themes.php', 'happyet_github_clear_release_cache_on_update_page', 1 );

/**
 * 主题升级完成后清理 Release 缓存
 */
function happyet_github_clear_release_cache( $upgrader, $options ) {
    if ( empty( $options['type'] ) || 'theme' !== $options['type'] ) {
        return;
    }
    delete_transient( 'happyet_github_latest_release' );
}
add_action( 'upgrader_process_complete', 'happyet_github_clear_release_cache', 10, 2 );

