<?php
/**
 * How We Work section (4 steps).
 */

$steps = get_field('how_work_steps') ?: [
    ['title' => 'Заявка', 'text' => 'Оставляете заявку на сайте или звоните нам', 'icon' => 'phone'],
    ['title' => 'Консультация', 'text' => 'Подбираем оптимальную программу обучения', 'icon' => 'file'],
    ['title' => 'Обучение', 'text' => 'Проводим обучение дистанционно или очно', 'icon' => 'book-open'],
    ['title' => 'Документы', 'text' => 'Выдаем удостоверения установленного образца', 'icon' => 'file-text'],
];

function dk_get_step_icon($name) {
    switch ($name) {
        case 'phone':
            return '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>';
        case 'file':
            return '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>';
        case 'book-open':
            return '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>';
        case 'file-text':
            return '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>';
        default:
            return '';
    }
}
?>

<section class="how-work fade-in">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e('Как мы работаем', 'dk-ohrana-truda'); ?></h2>
        <div class="how-work__grid">
            <?php foreach ($steps as $index => $step): ?>
                <div class="work-step">
                    <div class="work-step__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <?php echo dk_get_step_icon($step['icon']); ?>
                        </svg>
                    </div>
                    <h3 class="work-step__title"><?php echo esc_html($step['title']); ?></h3>
                    <p class="work-step__text"><?php echo esc_html($step['text']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>