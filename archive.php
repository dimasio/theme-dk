<?php
/**
 * The template for displaying archive pages (category, tag, author, date).
 *
 * @package dk-ohrana-truda
 */

get_header();
$title = get_the_archive_title();
$desc  = get_the_archive_description();
?>

<main id="main-content" class="container py-5xl">
    <header class="mb-5xl text-center">
        <h1 class="section__title"><?php echo wp_kses_post($title); ?></h1>
        <?php if ($desc): ?>
            <div class="section__subtitle"><?php echo wp_kses_post(wpautop($desc)); ?></div>
        <?php endif; ?>
    </header>

    <?php if (have_posts()): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4xl">
            <?php
            while (have_posts()) :
                the_post();
                ?>
                <article class="card">
                    <a href="<?php the_permalink(); ?>" class="block mb-6">
                        <?php if (has_post_thumbnail()): ?>
                            <div class="hero__image-wrapper mb-6">
                                <?php the_post_thumbnail('medium', ['class' => 'hero__image']); ?>
                            </div>
                        <?php endif; ?>
                    </a>
                    <header>
                        <h2 class="text-2xl font-bold mb-4">
                            <a href="<?php the_permalink(); ?>" class="hover:text-primary-600">
                                <?php the_title(); ?>
                            </a>
                        </h2>
                    </header>
                    <div class="text-neutral-600 mb-6">
                        <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                            <?php echo esc_html(get_the_date()); ?>
                        </time>
                    </div>
                    <div class="entry-excerpt text-base">
                        <?php the_excerpt(); ?>
                    </div>
                    <a href="<?php the_permalink(); ?>" class="mt-4 inline-block text-primary-600 font-medium hover:text-primary-700">
                        Читать далее →
                    </a>
                </article>
            <?php endwhile; ?>
        </div>

        <nav class="mt-5xl">
            <?php
            the_posts_pagination([
                'mid_size'  => 2,
                'prev_text' => '&laquo; Назад',
                'next_text' => 'Вперёд &raquo;',
                'screen_reader_text' => 'Постраничная навигация',
            ]);
            ?>
        </nav>

    <?php else: ?>
        <?php get_template_part('template-parts/content', 'none'); ?>
    <?php endif; ?>
</main>

<?php get_footer(); ?>