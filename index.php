<?php
/**
 * Index template
 */
get_header();
?>

    <?php if (have_posts()) : ?>
        <?php
        while (have_posts()) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <h1 class="entry-title">
                        <a href="<?php the_permalink(); ?>" rel="bookmark">
                            <?php the_title(); ?>
                        </a>
                    </h1>
                </header>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

                <?php if (is_single()) : ?>
                    <footer class="entry-footer">
                        <?php
                        the_tags('<span class="tags-links">', ', ', '</span>');
                        ?>
                    </footer>
                <?php endif; ?>
            </article>
        <?php endwhile; ?>

        <nav class="navigation pagination">
            <h2 class="screen-reader-text"><?php esc_html_e('Posts navigation', 'dk-ohrana-truda'); ?></h2>
            <div class="nav-links">
                <?php
                echo paginate_links([
                    'prev_text' => '&laquo; ' . esc_html__('Previous', 'dk-ohrana-truda'),
                    'next_text' => esc_html__('Next', 'dk-ohrana-truda') . ' &raquo;',
                ]);
                ?>
            </div>
        </nav>

    <?php else : ?>

        <section class="no-results not-found">
            <header class="page-header">
                <h1 class="page-title"><?php esc_html_e('Nothing Found', 'dk-ohrana-truda'); ?></h1>
            </header>
            <div class="page-content">
                <p><?php esc_html_e('Sorry, but nothing matched your search terms.', 'dk-ohrana-truda'); ?></p>
            </div>
        </section>

    <?php endif; ?>

<?php
get_footer();