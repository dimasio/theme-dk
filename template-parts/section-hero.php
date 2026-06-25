<?php
/**
 * Hero section template.
 *
 * @package dk-ohrana-truda
 * @since 1.0.0
 *
 * ACF Fields:
 * - hero_title (text)
 * - hero_subtitle (text)
 * - hero_description (textarea)
 * - hero_image (image ID)
 */

// Получаем данные через ACF, если доступно; иначе — fallback
$title     = get_field('hero_title') ?: esc_html__('Охрана труда', 'dk-ohrana-truda');
$subtitle  = get_field('hero_subtitle') ?: esc_html__('Обучение по охране труда', 'dk-ohrana-truda');
$desc      = get_field('hero_description') ?: esc_html__('Профессиональное обучение по охране труда для специалистов и руководителей. Актуальные программы в соответствии с новыми правилами. Дистанционное и очное обучение. Работаем по всей России.', 'dk-ohrana-truda');
$image_id  = get_field('hero_image');
$image_url = $image_id
    ? wp_get_attachment_image_url($image_id, 'large')
    : get_template_directory_uri() . '/assets/src/img/hero.png';

// Для инлайнового стиля (как в макете): padding и min-height
$inline_style = 'padding: 140px 0 100px; min-height: 700px;';
?>

<section class="hero fade-in" id="home" style="<?php echo esc_attr($inline_style); ?>">
    <div class="container">
        <div class="hero__grid">
            <div class="hero__content">
                <h1 class="hero__title"><?php echo esc_html($title); ?></h1>
                <p class="hero__subtitle"><?php echo esc_html($subtitle); ?></p>
                <p class="hero__description"><?php echo esc_html($desc); ?></p>
                <button id="dk-order-btn" class="btn btn--primary cta-button" style="
                    padding: 18px 52px;
                    font-size: 17px;
                    height: 64px;
                    font-weight: 600;
                    letter-spacing: 0.5px;
                "><?php esc_html_e('Оставить заявку', 'dk-ohrana-truda'); ?></button>
            </div>
            <div class="hero__image" style="position: relative;">
                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>" style="border-radius: 12px;">
                <div style="
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: linear-gradient(to top, rgba(24, 48, 69, 0.6) 0%, rgba(24, 48, 69, 0.2) 50%, transparent 100%);
                    pointer-events: none;
                    border-radius: 12px;
                    z-index: 1;
                "></div>
            </div>
        </div>
    </div>
</section>