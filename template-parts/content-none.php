<?php
/**
 * Template part for displaying a message that posts cannot be found.
 *
 * @package dk-ohrana-truda
 */
?>

<section class="no-results not-found py-5xl text-center">
    <h2 class="section__title mb-8"><?php esc_html_e('Ничего не найдено', 'dk-ohrana-truda'); ?></h2>
    <div class="max-w-xl mx-auto">
        <?php if (is_search()): ?>
            <p class="section__subtitle">
                <?php esc_html_e('Извините, по вашему запросу ничего не найдено.', 'dk-ohrana-truda'); ?>
            </p>
            <div class="mt-8">
                <?php get_search_form(); ?>
            </div>
        <?php else: ?>
            <p class="section__subtitle">
                <?php esc_html_e('Запрошенный материал недоступен.', 'dk-ohrana-truda'); ?>
            </p>
            <div class="mt-8">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn--primary">
                    <?php esc_html_e('Вернуться на главную', 'dk-ohrana-truda'); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>