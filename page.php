            <?php
/**
 * The template for displaying all pages.
 *
 * @package dk-ohrana-truda
 */

get_header();
?>

<main id="main-content" class="fade-in" style="animation-delay: 0.2s;">
    <!-- 4. ОСНОВНОЙ КОНТЕНТ СТАТЬИ -->
    <?php get_template_part('template-parts/content', 'page'); ?>

    <!-- 5. УСЛУГИ (PRODUCTS) -->
    <?php get_template_part('template-parts/section-products'); ?>

    <!-- 6. CONSULTATION -->
    <?php get_template_part('template-parts/section-consultation'); ?>

    <!-- 7. ОТЗЫВЫ -->
    <?php get_template_part('template-parts/section-testimonials'); ?>

    <!-- 8. FAQ -->
    <?php get_template_part('template-parts/section-faq'); ?>

    <!-- 9. ПАРТНЁРЫ -->
    <?php get_template_part('template-parts/section-partners'); ?>

    <!-- 10. КОНТАКТЫ -->
    <?php get_template_part('template-parts/section-contacts'); ?>
    
    <!-- 11. FOOTER — уже в get_footer() -->
</main>

<?php get_footer(); ?>