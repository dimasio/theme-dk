<?php
/**
 * Why Choose Us section.
 */

$title        = get_field('why_choose_title') ?: 'Почему выбирают нас';
$description  = get_field('why_choose_description') ?: 'Мы предоставляем качественное обучение по охране труда с выдачей документов установленного образца';
$image_id     = get_field('why_choose_image');
$image_url    = $image_id ? wp_get_attachment_image_url($image_id, 'large') : get_template_directory_uri() . '/assets/img/why.png';

$features = get_field('why_choose_features') ?: [
    [
        'title' => 'Лицензированная образовательная организация',
        'text'  => 'Все необходимые разрешения и аккредитации для ведения образовательной деятельности',
    ],
    [
        'title' => 'Работаем по всей России',
        'text'  => 'Дистанционное и очное обучение в любом регионе страны',
    ],
    [
        'title' => 'Опытные преподаватели',
        'text'  => 'Практикующие специалисты с многолетним опытом работы',
    ],
];
?>

<section class="why-choose fade-in">
    <div class="container">
        <div class="why-choose__grid">
            <div>
                <h2 class="why-choose__title"><?php echo esc_html($title); ?></h2>
                <p class="why-choose__description"><?php echo esc_html($description); ?></p>
                <div class="why-choose__features">
                    <?php foreach ($features as $f): ?>
                        <div class="feature-item">
                            <div class="feature-item__icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                            </div>
                            <div>
                                <div class="feature-item__title"><?php echo esc_html($f['title']); ?></div>
                                <div class="feature-item__text"><?php echo esc_html($f['text']); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="why-choose__image">
                <img src="<?php echo esc_url($image_url); ?>" alt="<?php esc_attr_e('Команда', 'dk-ohrana-truda'); ?>">
            </div>
        </div>
    </div>
</section>