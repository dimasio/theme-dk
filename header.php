<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <!-- Abstract Background Elements -->
    <div class="bg-elements">
        <div class="bg-element bg-element-1"></div>
        <div class="bg-element bg-element-2"></div>
        <div class="bg-element bg-element-3"></div>
        <div class="bg-element bg-element-4"></div>
    </div>


    <!-- HEADER -->
    <header class="header-main" id="main-header">
        <div class="container">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="header-main__logo">
                <?php
                $custom_logo_id = get_theme_mod('custom_logo');
                $logo = wp_get_attachment_image_src($custom_logo_id, 'full');
                if ($logo):
                ?>
                    <img src="<?php echo esc_url($logo[0]); ?>" style="height:72px;" alt="<?php bloginfo('name'); ?>">
                <?php else: ?>
                    <span><?php bloginfo('name'); ?></span>
                <?php endif; ?>
            </a>

            <nav class="header-main__nav">
                <?php
                if (has_nav_menu('primary')) {
                    wp_nav_menu([
                        'theme_location' => 'primary',
                        'container'      => false,
                        'items_wrap'     => '%3$s',
                        'depth'          => 3,
                        'walker'         => new DK_Dropdown_Walker(),
                    ]);
                }
                ?>
            </nav>

            <div class="header-main__contact">
                <div class="header-info__left">
                    <a href="mailto:<?php echo esc_attr('info@dklab24.ru'); ?>" class="header-info__contact">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M22 6l-10 7L2 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                        <?php echo esc_html('info@dklab24.ru'); ?>
                    </a>
                    <a href="tel:<?php echo esc_attr('+74952041215'); ?>" class="header-info__contact">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                        <?php echo esc_html('+7 (495) 204-12-15'); ?>
                    </a>
                </div>
            </div>

            <div class="header-main__right">
                <button id="dk-order-btn" class="btn btn--primary">
                    <?php esc_html_e('Оставить заявку', 'dk-ohrana-truda'); ?>
                </button>
                <button class="hamburger" aria-label="<?php esc_attr_e('Меню', 'dk-ohrana-truda'); ?>">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Menu (placeholder; will be populated via JS or server-side if needed) -->
    <div class="mobile-menu">
        <div class="mobile-menu__header">
            <div class="mobile-menu__logo">
                <?php
                $custom_logo_id = get_theme_mod('custom_logo');
                $logo = wp_get_attachment_image_src($custom_logo_id, 'full');
                if ($logo):
                ?>
                    <img src="<?php echo esc_url($logo[0]); ?>" style="height:72px;" alt="<?php bloginfo('name'); ?>">
                <?php else: ?>
                    <span><?php bloginfo('name'); ?></span>
                <?php endif; ?>
            </div>
            <button class="mobile-menu__close">×</button>
        </div>
        <nav class="mobile-menu__nav">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => '',
                    'fallback_cb'    => false,
                    'items_wrap'     => '%3$s',
                    'depth'          => 3,
                ]);
            }
            ?>
        </nav>
        <div class="mobile-menu__contacts">
            <a href="mailto:<?php echo esc_attr('info@dklab24.ru'); ?>">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><path d="M22 6l-10 7L2 6"/></svg>
                <?php echo esc_html('info@dklab24.ru'); ?>
            </a>
            <a href="tel:<?php echo esc_attr('+74952041215'); ?>">
               <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <?php echo esc_html('+7 (495) 204-12-15'); ?>
            </a>
        </div>
    </div>
    <div class="mobile-menu__overlay"></div>

    <main id="main-content">