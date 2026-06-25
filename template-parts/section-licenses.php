<?php
/**
 * Licenses section (placeholder/gallery).
 */

$title = get_field('licenses_title') ?: 'Лицензии';
$items = get_field('licenses') ?: [
    ['title' => 'Лицензия №123456'],
    ['title' => 'Аккредитация №789012'],
    ['title' => 'Свидетельство об образовательной деятельности'],
    ['title' => 'Разрешение Рособрнадзора'],
];
?>

<section class="licenses fade-in">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html($title); ?></h2>
        <div class="licenses__grid">
            <?php foreach ($items as $item): ?>
                <div class="license-card"><?php echo esc_html($item['title']); ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>