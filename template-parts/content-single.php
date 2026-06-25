<?php
/**
 * Template part for displaying single post content.
 *
 * @package dk-ohrana-truda
 */

$featured_image = get_the_post_thumbnail_url(get_the_ID(), 'large');
$categories     = get_the_category();
$date           = get_the_date();
$author         = get_the_author();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('prose max-w-none'); ?>>
    <?php if ($featured_image): ?>
        <div class="hero__image-wrapper mb-4xl">
            <img src="<?php echo esc_url($featured_image); ?>" alt="<?php the_title_attribute(); ?>" class="hero__image">
        </div>
    <?php endif; ?>

    <div class="mb-4xl">
        <?php if (!empty($categories)): ?>
            <div class="mb-8">
                <?php foreach ($categories as $cat): ?>
                    <span class="inline-block bg-neutral-100 text-neutral-700 px-3 py-1 rounded-md text-sm font-medium">
                        <?php echo esc_html($cat->name); ?>
                    </span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <header class="mb-12">
            <h1 class="entry-title section__title"><?php the_title(); ?></h1>
            <div class="text-neutral-500 flex items-center gap-6 text-base mt-4">
                <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html($date); ?></time>
                <span>Автор: <?php echo esc_html($author); ?></span>
            </div>
        </header>

        <div class="entry-content mb-5xl">
            <?php the_content(); ?>
        </div>
    </div>

    <?php
    $tags = get_the_tags();
    if ($tags):
        ?>
        <footer class="entry-footer border-t pt-8 mt-8">
            <div class="flex flex-wrap gap-2">
                <?php foreach ($tags as $tag): ?>
                    <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>" class="text-sm bg-primary-50 text-primary-600 px-3 py-1 rounded-md hover:bg-primary-100">
                        <?php echo esc_html($tag->name); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </footer>
    <?php endif; ?>
</article>