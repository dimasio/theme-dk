<?php
/**
 * Products section (Products with filters).
 *
 * Использует ACF-поле `products` (Repeater или Flexible Content), либо fallback.
 *
 * @package dk-ohrana-truda
 * @since 1.0.0
 */

// === Получаем данные ===
$products = [];
if (function_exists('get_field')) {
    $raw_products = get_field('products') ?: [];
    foreach ($raw_products as $group) {
        $type = $group['type'] ?? 'qualification';
        $items = $group['items'] ?? [];
        $products[$type] = $items;
    }
}

// Fallback — ваши данные из JS
if (empty($products)) {
    $products = [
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
    ];
}
?>

<section class="products fade-in" id="services">
    <div class="container">
        <div class="products__header">
            <h2 class="products__title"><?php esc_html_e('Услуги', 'dk-ohrana-truda'); ?></h2>
            <div class="products__filters">
                <button class="filter-btn active" data-filter="all">
                    <?php esc_html_e('Все услуги', 'dk-ohrana-truda'); ?>
                </button>
                <button class="filter-btn" data-filter="qualification">
                    <?php esc_html_e('Повышение квалификации', 'dk-ohrana-truda'); ?>
                </button>
                <button class="filter-btn" data-filter="retraining">
                    <?php esc_html_e('Профессиональная переподготовка', 'dk-ohrana-truda'); ?>
                </button>
            </div>
        </div>
        <div class="products__carousel">
            <div class="products__grid" style="opacity: 1;">
                <?php
                // SSR: рендерим все продукты (all) для SEO и initial render
                $all_products = array_merge(
                    $products['qualification'] ?? [],
                    $products['retraining'] ?? []
                );

                foreach ($all_products as $product):
                    ?>
                    <div class="product-card">
                        <h3 class="product-card__title"><?php echo esc_html($product['title']); ?></h3>
                        <ul class="product-card__list">
                            <?php foreach ($product['items'] as $item): ?>
                                <li><?php echo esc_html($item); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="product-card__price"><?php echo esc_html($product['price']); ?></div>
                        <button class="btn btn--primary cta-button" style="width: 100%; height: 56px;">
                            <?php esc_html_e('Отправить заявку', 'dk-ohrana-truda'); ?>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php
// Передаём структуру в JS (если нужно динамически менять)
wp_add_inline_script('dk-main-js', '
if (typeof dkThemeData !== "undefined") {
    dkThemeData.products = ' . wp_json_encode($products, JSON_UNESCAPED_UNICODE) . ';
}
');
?>