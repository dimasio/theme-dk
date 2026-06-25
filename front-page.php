<?php
/**
 * The front page template file.
 *
 * @package dk-ohrana-truda
 */

get_header();

// Получаем ID статической главной страницы
$homepage_id = get_option('page_on_front');

// Попытка получить секции через ACF Flexible Content (рекомендуется)
$sections = $homepage_id ? get_field('sections', $homepage_id) : null;

// Если ACF не настроен — fallback: рендер всех секций по порядку (как в макете)
if (!$sections) {
    $sections = [
        ['acf_fc_layout' => 'hero'],
        ['acf_fc_layout' => 'services_cards'],
        ['acf_fc_layout' => 'geography'],
        ['acf_fc_layout' => 'products'],
        ['acf_fc_layout' => 'why_choose'],
        ['acf_fc_layout' => 'who_must'],
        ['acf_fc_layout' => 'what_learn'],
        ['acf_fc_layout' => 'consultation'],
        ['acf_fc_layout' => 'how_work'],
        ['acf_fc_layout' => 'team'],
        ['acf_fc_layout' => 'about'],
        ['acf_fc_layout' => 'licenses'],
        ['acf_fc_layout' => 'testimonials'],
        ['acf_fc_layout' => 'faq'],
        ['acf_fc_layout' => 'partners'],
        ['acf_fc_layout' => 'contacts'],
    ];
}

// Кэшируем mapping layout → template для быстрого поиска
$section_map = [
    'hero'             => 'section-hero',
    'services_cards'   => 'section-services-cards',
    'geography'        => 'section-geography',
    'products'         => 'section-products',
    'why_choose'       => 'section-why-choose',
    'who_must'         => 'section-who-must',
    'what_learn'       => 'section-what-learn',
    'consultation'     => 'section-consultation',
    'how_work'         => 'section-how-work',
    'team'             => 'section-team',
    'about'            => 'section-stats', // в макете это .about → stat-blocks
    'licenses'         => 'section-licenses',
    'testimonials'     => 'section-testimonials',
    'faq'              => 'section-faq',
    'partners'         => 'section-partners',
    'contacts'         => 'section-contacts',
];

// Основной контент: рендер секций
foreach ($sections as $section) {
    $layout = $section['acf_fc_layout'] ?? null;
    $template = $layout && isset($section_map[$layout]) ? $section_map[$layout] : null;

    if ($template) {
        get_template_part('template-parts/' . $template, null, $section);
    }
}

get_footer();