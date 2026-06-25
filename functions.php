<?php
/**
 * DK Ohrana Truda Theme Functions
 *
 * @package dk-ohrana-truda
 * @author  DK Team
 */

if (file_exists(get_template_directory() . '/inc/class-dk-walker.php')) {
    require_once get_template_directory() . '/inc/class-dk-walker.php';
}


if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Theme setup.
 */
function dk_theme_setup() {
    // Automatic feed links
    add_theme_support('automatic-feed-links');

    // Title tag
    add_theme_support('title-tag');

    // Post thumbnails
    add_theme_support('post-thumbnails');

    // HTML5
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    // Custom logo
    add_theme_support('custom-logo', [
        'height'      => 72,
        'width'       => 160,
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => ['site-title', 'site-description'],
    ]);

    // Selective refresh widgets
    add_theme_support('customize-selective-refresh-widgets');

    // Navigation menus
    register_nav_menus([
        'primary' => esc_html__('Primary Menu', 'dk-ohrana-truda'),
        'footer'  => esc_html__('Footer Menu', 'dk-ohrana-truda'),
    ]);
}
add_action('after_setup_theme', 'dk_theme_setup');

/**
 * Enqueue scripts and styles.
 */
function dk_theme_enqueue_assets() {
    $ver = wp_get_theme()->get('Version');

    // Main stylesheet: only header (WP requires it)
    wp_enqueue_style('dk-style', get_stylesheet_uri(), [], $ver);

    // Custom CSS: main.css (объединён из ваших pasted файлов)
    wp_enqueue_style(
        'dk-main-css',
        get_template_directory_uri() . '/assets/css/main.css',
        [],
        filemtime(get_template_directory() . '/assets/css/main.css')
    );

    // Подключаем стили блоков
    wp_enqueue_style(
        'dk-blocks-css',
        get_template_directory_uri() . '/assets/css/blocks.css',
        [],
        filemtime(get_template_directory() . '/assets/css/blocks.css')
    );

    // Main JS (адаптирован под WP)
    wp_enqueue_script(
        'dk-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        ['jquery'],
        filemtime(get_template_directory() . '/assets/js/main.js'),
        true
    );

    // Локализация JS: передаём данные из PHP в JS безопасно
    wp_localize_script('dk-main-js', 'dkThemeData', [
        'ajaxUrl'      => admin_url('admin-ajax.php'),
        'nonce'        => wp_create_nonce('dk_nonce'),
        'siteUrl'      => home_url('/'),
        'themeUrl'     => get_template_directory_uri(),
        // Передаём productsData для JS (если не используется ACF)
        'products' => [
            'qualification' => [
                [
                    'title' => 'Охрана труда (40 часов)',
                    'items' => ['Для руководителей и специалистов', 'Дистанционное обучение', 'Удостоверение установленного образца', 'Консультации преподавателей'],
                    'price' => 'от 3 500 ₽'
                ],
                [
                    'title' => 'Пожарная безопасность',
                    'items' => ['Пожарно-технический минимум', 'Для ответственных лиц', 'Практические занятия', 'Сертификат МЧС'],
                    'price' => 'от 2 800 ₽'
                ],
                [
                    'title' => 'Первая помощь',
                    'items' => ['Оказание первой помощи', 'Практические навыки', 'Для всех категорий работников', 'Удостоверение'],
                    'price' => 'от 1 500 ₽'
                ]
            ],
            'retraining' => [
                [
                    'title' => 'Работы на высоте',
                    'items' => ['1, 2, 3 группы безопасности', 'Теория и практика', 'Современное оборудование', 'Удостоверение Ростехнадзора'],
                    'price' => 'от 4 500 ₽'
                ],
                [
                    'title' => 'Электробезопасность',
                    'items' => ['2-5 группа допуска', 'До и выше 1000 В', 'Для электротехнического персонала', 'Удостоверение Ростехнадзора'],
                    'price' => 'от 3 200 ₽'
                ],
                [
                    'title' => 'Экологическая безопасность',
                    'items' => ['Обращение с отходами', 'Для руководителей и специалистов', 'Соответствие законодательству', 'Сертификат Росприроднадзора'],
                    'price' => 'от 5 000 ₽'
                ]
            ]
        ]
    ]);
}
add_action('wp_enqueue_scripts', 'dk_theme_enqueue_assets');

/**
 * Clean up <head>
 */
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

/**
 * Custom excerpt length
 */
function dk_custom_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'dk_custom_excerpt_length', 999);

/**
 * Custom excerpt more
 */
function dk_custom_excerpt_more($more) {
    return '…';
}
add_filter('excerpt_more', 'dk_custom_excerpt_more');

/**
 * Add async/defer to main script
 */
function dk_script_defer($tag, $handle) {
    if ('dk-main-js' === $handle) {
        return str_replace(' src', ' defer src', $tag);
    }
    return $tag;
}
add_filter('script_loader_tag', 'dk_script_defer', 10, 2);

/**
 * Add body classes
 */
function dk_body_classes($classes) {
    $classes[] = 'dk-theme';
    if (wp_is_mobile()) {
        $classes[] = 'is-mobile';
    }
    return $classes;
}
add_filter('body_class', 'dk_body_classes');
