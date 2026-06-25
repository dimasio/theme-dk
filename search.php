<?php
/**
 * The template for displaying search results.
 *
 * @package dk-ohrana-truda
 */

get_header();
?>

<main id="main-content" class="container py-5xl">
    <header class="mb-5xl text-center">
        <h1 class="section__title">
            <?php
            printf(
                esc_html__('Результаты поиска: %s', 'dk-ohrana-truda'),
                '<span class="font-normal">' . esc_html(get_search_query()) . '</span>'
            );
            ?>
        </h1>
        <?php
        $count = $wp_query->found_posts;
        if ($count > 0) {
            printf('<p class="section__subtitle">' . esc_html(_n('%s результат', '%s результатов', $count, 'dk-ohrana-truda')) . '</p>', number_format_i18n($count));
        }
        ?>
    </header>

    <?php if (have_posts()): ?>
        <div class="grid grid-cols-1 gap-4xl">
            <?php
            while (have_posts()) :
                the_post();
                get_template_part('template-parts/content', 'search');
            endwhile;
            ?>
        </div>

        <nav class="mt-5xl">
            <?php the_posts_pagination(); ?>
        </nav>

    <?php else: ?>
        <?php get_template_part('template-parts/content', 'none'); ?>
    <?php endif; ?>
</main>

<?php get_footer(); ?>