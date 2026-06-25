<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <header class="mb-4">
        <h2 class="text-2xl font-bold">
            <a href="<?php the_permalink(); ?>" class="hover:text-primary-600">
                <?php the_title(); ?>
            </a>
        </h2>
        <div class="text-neutral-500 text-sm mb-2">
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                <?php echo esc_html(get_the_date()); ?>
            </time>
            <?php if ($cat = get_the_category_list(', ', '', get_the_ID())): ?>
                • <?php echo $cat; ?>
            <?php endif; ?>
        </div>
    </header>
    <div class="entry-summary text-base text-neutral-700 mb-4">
        <?php the_excerpt(); ?>
    </div>
    <a href="<?php the_permalink(); ?>" class="inline-block text-primary-600 font-medium hover:text-primary-700">
        Подробнее →
    </a>
</article>