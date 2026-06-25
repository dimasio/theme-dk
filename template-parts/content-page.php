<section class="hero fade-in" id="home" style="<?php echo esc_attr($inline_style); ?>">
    <div class="container">
        <div class="page__grid">
            <?php
            while (have_posts()) : the_post();
                // === ЗАГОЛОВОК ===
                echo '<h1 class="hero__title">' . get_the_title() . '</h1>';

                // === ПОДЗАГОЛОВОК ===
                if (has_excerpt()) {
                    echo '<p class="hero__subtitle">' . get_the_excerpt() . '</p>';
                }

                // === ОСНОВНОЙ ТЕКСТ ===
                echo '<div class="hero__description">' . apply_filters('the_content', get_the_content()) . '</div>';
            endwhile;
            ?>
        </div>
    </div>
</section>
