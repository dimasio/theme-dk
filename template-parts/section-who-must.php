<?php
/**
 * Who Must Train section.
 */

$title = get_field('who_must_title') ?: 'Кто обязан проходить обучение';
$items = get_field('who_must_items') ?: [
    'Специалист по охране труда',
    'Руководители организаций',
    'Руководители подразделений',
    'Работники рабочих профессий',
    'Члены комиссий по проверке знаний',
    'Ответственные за электробезопасность',
    'Ответственные за пожарную безопасность',
    'Работники, выполняющие работы на высоте',
    'Инструкторы по обучению безопасным методам',
];
?>

<section class="who-must fade-in">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html($title); ?></h2>
        <div class="who-must__grid">
            <?php
            $chunks = array_chunk($items, 5);
            foreach ($chunks as $chunk):
                ?>
                <div>
                    <?php foreach ($chunk as $item): ?>
                        <div style="display: flex; align-items: flex-start; gap: 12px; margin-bottom: 16px;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="#183045" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 20px; height: 20px; flex-shrink: 0; margin-top: 2px;">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                            <span style="font-size: 16px; line-height: 1.5;"><?php echo esc_html($item); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>