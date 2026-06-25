<?php
/**
 * Partners carousel section.
 */

$title = get_field('partners_title') ?: 'Наши партнеры';
$logos = get_field('partner_logos') ?: [
    '/assets/src/img/vtb.png',
    '/assets/src/img/uralsib.png',
    '/assets/src/img/nikoil.png',
    '/assets/src/img/vnukovo.png',
    '/assets/src/img/sherem.png',
    '/assets/src/img/redwings.png',
    '/assets/src/img/gazprom.png',
    '/assets/src/img/tnt.png',
    '/assets/src/img/star.png',
];
?>

<section class="partners fade-in">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html($title); ?></h2>
        <div class="partners-carousel">
            <div class="partners-carousel__track">
                <?php foreach ($logos as $logo): ?>
                    <div class="partner-logo-card">
                        <img src="<?php echo esc_url(get_template_directory_uri() . $logo); ?>" alt="<?php esc_attr_e('Партнеры', 'dk-ohrana-truda'); ?>">
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-arrow carousel-arrow--prev" aria-label="<?php esc_attr_e('Предыдущий', 'dk-ohrana-truda'); ?>">‹</button>
            <button class="carousel-arrow carousel-arrow--next" aria-label="<?php esc_attr_e('Следующий', 'dk-ohrana-truda'); ?>">›</button>
        </div>
    </div>
</section>