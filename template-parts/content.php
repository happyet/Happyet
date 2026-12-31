<?php
/**
 * 文章列表项：根据文章形式路由到对应预览模板
 *
 * @package Happyet
 */

$happyet_format = happyet_get_display_format();
$happyet_part   = $happyet_format;

if ( in_array( $happyet_part, array( 'status', 'aside' ), true ) ) {
    $happyet_part = 'status';
}

if ( ! file_exists( get_theme_file_path( 'template-parts/content-' . $happyet_part . '.php' ) ) ) {
    $happyet_part = 'standard';
}

get_template_part( 'template-parts/content', $happyet_part );
