<?php
/**
 * Services cards (simple-cards) section.
 */

$cards = get_field('services_cards') ?: [
    [
        'title' => 'Лицензированная деятельность',
        'text'  => 'Все необходимые разрешения и аккредитации для проведения обучения по охране труда',
    ],
    [
        'title' => 'Документы имеют юридическую силу',
        'text'  => 'Сертификаты и удостоверения принимаются всеми контролирующими органами',
    ],
    [
        'title' => 'Приемлемые цены',
        'text'  => 'Гибкая ценовая политика и возможность экономии до 30% при групповом обучении',
    ],
];
?>

<section class="simple-cards fade-in" style="position: relative; margin-top: -120px; z-index: 10; margin-bottom: -40px;">
    <div class="container">
        <div class="simple-cards__grid">
            <?php foreach ($cards as $card): ?>
                <div class="simple-card">
                    <h3 class="simple-card__title"><?php echo esc_html($card['title']); ?></h3>
                    <p class="simple-card__text"><?php echo esc_html($card['text']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>