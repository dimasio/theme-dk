<?php
/**
 * Geography / Regions section.
 */

$title    = get_field('geography_title') ?: 'География работы';
$subtitle = get_field('geography_subtitle') ?: 'Проводим обучение по всей России';
$regions  = get_field('regions_list') ?: ['Москва и Московская область', 'Санкт-Петербург и ЛО', 'Все регионы России'];
?>

<section class="geography fade-in" id="geography">
    <div class="container">
        <div class="geography__grid">
            <div>
                <h2 class="geography__title"><?php echo esc_html($title); ?></h2>
                <p class="geography__subtitle"><?php echo esc_html($subtitle); ?></p>
                <ul class="geography__list">
                    <?php foreach ($regions as $region): ?>
                        <li><?php echo esc_html($region); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="geography__map">
                <iframe src="https://yandex.ru/map-widget/v1/?ll=105.3188,61.5240&amp;z=3&amp;source=constructor" width="100%" height="500" frameborder="0"></iframe>
            </div>
        </div>
    </div>
</section>