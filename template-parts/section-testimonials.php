<?php
/**
 * Testimonials section.
 */

$title = get_field('testimonials_title') ?: 'Отзывы';
$testimonials = get_field('testimonials') ?: [
    [
        'name' => 'Иван Петров',
        'company' => 'ООО "Промстрой"',
        'text' => 'Отличное обучение! Все наши специалисты прошли курсы по охране труда. Документы получили вовремя, все организовано на высшем уровне.',
        'initials' => 'ИП',
    ],
    [
        'name' => 'Мария Соколова',
        'company' => 'АО "Техносервис"',
        'text' => 'Профессиональный подход! Преподаватели знают свое дело, программа обучения актуальная. Рекомендую!',
        'initials' => 'МС',
    ],
    [
        'name' => 'Александр Козлов',
        'company' => 'ЗАО "СтройГрупп"',
        'text' => 'Сотрудничаем уже несколько лет. Всегда качественное обучение, удобный график, никаких проблем с документами.',
        'initials' => 'АК',
    ],
];
?>

<section class="testimonials fade-in">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html($title); ?></h2>
        <div class="testimonials__grid">
            <?php foreach ($testimonials as $t): ?>
                <div class="testimonial-card">
                    <div class="testimonial-card__header">
                        <div class="testimonial-card__avatar"><?php echo esc_html($t['initials']); ?></div>
                        <div>
                            <h4 class="testimonial-card__name"><?php echo esc_html($t['name']); ?></h4>
                            <p class="testimonial-card__company"><?php echo esc_html($t['company']); ?></p>
                        </div>
                    </div>
                    <p class="testimonial-card__text"><?php echo esc_html($t['text']); ?></p>
                    <div class="testimonial-card__stars">
                        <?php for ($i = 0; $i < 5; $i++): ?>
                            <svg viewBox="0 0 24 24">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                            </svg>
                        <?php endfor; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>