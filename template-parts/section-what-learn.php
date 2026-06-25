<?php
/**
 * What Will Learn section.
 */

$title   = get_field('what_learn_title') ?: 'Чему научитесь';
$image_id = get_field('what_learn_image');
$image_url = $image_id ? wp_get_attachment_image_url($image_id, 'large') : get_template_directory_uri() . '/assets/src/img/study.png';

$items = get_field('what_learn_items') ?: [
    'Анализировать состояние безопасности в сфере охраны труда',
    'Проводить оценку профессиональных рисков на предприятии',
    'Разрабатывать программы обучения по охране труда',
    'Организовывать медицинские осмотры сотрудников',
    'Проводить обязательные инструктажи по безопасности',
    'Вести документацию по охране труда',
    'Работать с органами надзора и контроля',
    'Применять современные методы защиты',
];
?>

<section class="what-learn fade-in">
    <div class="container">
        <div class="what-learn__grid">
            <div class="what-learn__image">
                <img src="<?php echo esc_url($image_url); ?>" alt="<?php esc_attr_e('Обучение', 'dk-ohrana-truda'); ?>">
            </div>
            <div>
                <h2 class="what-learn__title"><?php echo esc_html($title); ?></h2>
                <ul class="what-learn__list">
                    <?php foreach ($items as $item): ?>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                            <span><?php echo esc_html($item); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>