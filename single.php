<?php
/**
 * The template for displaying single posts (news, articles).
 *
 * @package dk-ohrana-truda
 */

get_header();
?>

<main id="main-content" class="container py-5xl">
    <?php
    while (have_posts()) :
        the_post();
        get_template_part('template-parts/content', 'single');
        comments_template();
    endwhile;
    ?>
</main>

<?php get_footer(); ?>