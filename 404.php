<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @package dk-ohrana-truda
 */

get_header();
?>

<main id="main-content" class="container py-6xl text-center">
    <div class="max-w-2xl mx-auto">
        <h1 class="section__title text-5xl mb-8">404</h1>
        <p class="section__subtitle text-2xl mb-12">
            <?php esc_html_e('Страница не найдена.', 'dk-ohrana-truda'); ?>
        </p>
        <p class="text-lg text-neutral-600 mb-12">
            <?php esc_html_e('К сожалению, запрашиваемая вами страница не существует. Возможно, она была перемещена или удалена.', 'dk-ohrana-truda'); ?>
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn--primary">
                <?php esc_html_e('На главную', 'dk-ohrana-truda'); ?>
            </a>
            <a href="<?php echo esc_url(home_url('/contacts')); ?>" class="btn btn--secondary">
                <?php esc_html_e('Связаться с нами', 'dk-ohrana-truda'); ?>
            </a>
        </div>
    </div>
</main>

<?php get_footer(); ?>