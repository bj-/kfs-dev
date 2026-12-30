<?php
require_once __DIR__ . '/kfs-functions.php';

add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style( 'style', get_stylesheet_uri() );
    // Slick и скрипты блоков выполняются сразу после wp_head().
    wp_enqueue_script( 'jquery' );
    wp_enqueue_script( 'kfs-functions', get_theme_file_uri( 'js/kfs_functions.js' ),
        array( 'jquery' ), filemtime( __DIR__ . '/js/kfs_functions.js' ), false );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
} );

// Убираем только служебные ссылки публичного HTML. REST API и сами ленты остаются доступны.
add_action( 'wp', function () {
    remove_action( 'wp_head', 'feed_links', 2 );
    remove_action( 'wp_head', 'feed_links_extra', 3 );
    remove_action( 'wp_head', 'rsd_link' );
    remove_action( 'wp_head', 'wp_generator' );
    remove_action( 'wp_head', 'wp_shortlink_wp_head' );
    remove_action( 'template_redirect', 'wp_shortlink_header', 11 );
    remove_action( 'wp_head', 'rest_output_link_wp_head' );
    remove_action( 'template_redirect', 'rest_output_link_header', 11 );
    remove_action( 'wp_head', 'wp_oembed_add_discovery_links', 4 );
    remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );

    // Для обычных записей, архивов и контента Gutenberg оставляем стили ядра.
    $templates = array(
        'page-home.php', 'page-genplan.php', 'page-politika-cookie.php', 'page-nopage.php',
        'activity/activity.php', 'activity/activity-type.php',
    );
    if ( ! is_page_template( $templates ) || has_blocks( get_queried_object() ) ) {
        return;
    }

    remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
    remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
    remove_action( 'wp_enqueue_scripts', 'wp_enqueue_classic_theme_styles' );
    remove_action( 'enqueue_block_assets', 'wp_enqueue_classic_theme_styles' );
    add_action( 'wp_enqueue_scripts', function () {
        wp_dequeue_style( 'wp-block-library' );
        wp_dequeue_style( 'wp-block-library-theme' );
    }, 100 );
} );
