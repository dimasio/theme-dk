        </main><!-- #main-content -->
    </div><!-- end mobile-menu__overlay -->
</div><!-- end mobile-menu -->

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="footer__grid">
            <div class="footer__column">
                <h3><?php bloginfo('name'); ?></h3>
                <p><?php esc_html_e('Профессиональное обучение по охране труда', 'dk-ohrana-truda'); ?></p>
                <!-- <p style="margin-top: 20px;"><strong><?php esc_html_e('ООО ДК', 'dk-ohrana-truda'); ?></strong></p> -->
                <p><?php esc_html_e('ИНН: 9715340690', 'dk-ohrana-truda'); ?></p>
                <p><?php esc_html_e('ОГРН: 1197746159270', 'dk-ohrana-truda'); ?></p>
            </div>

            <?php if (has_nav_menu('footer')): ?>
            <div class="footer__column">
                <h4><?php esc_html_e('Услуги', 'dk-ohrana-truda'); ?></h4>
                <?php
                wp_nav_menu([
                    'theme_location' => 'footer',
                    'container'      => false,
                    'menu_class'     => '',
                    'fallback_cb'    => false,
                    'items_wrap'     => '%3$s',
                    'depth'          => 1,
                ]);
                ?>
            </div>
            <?php endif; ?>

            <div class="footer__column">
                <h4><?php esc_html_e('Документы', 'dk-ohrana-truda'); ?></h4>
                <a href="#"><?php esc_html_e('Политика конфиденциальности', 'dk-ohrana-truda'); ?></a>
                <a href="#"><?php esc_html_e('Пользовательское соглашение', 'dk-ohrana-truda'); ?></a>
            </div>

            <div class="footer__column">
                <h4><?php esc_html_e('Контакты', 'dk-ohrana-truda'); ?></h4>
                <p>
                    <?php esc_html_e('117452, Москва,', 'dk-ohrana-truda'); ?><br>
                    <?php esc_html_e('Черноморский б-р, д. 17 к. 1', 'dk-ohrana-truda'); ?>
                </p>
                <p><a href="tel:<?php echo esc_attr('+74952041215'); ?>"><?php esc_html_e('+7 (495) 204-12-15', 'dk-ohrana-truda'); ?></a></p>
                <p><a href="mailto:<?php echo esc_attr('info@dklab24.ru'); ?>"><?php esc_html_e('info@dklab24.ru', 'dk-ohrana-truda'); ?></a></p>
                <p><?php esc_html_e('Пн-Пт: 9:00 - 18:00', 'dk-ohrana-truda'); ?></p>
            </div>
        </div>

        <div class="footer__bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('Все права защищены.', 'dk-ohrana-truda'); ?></p>
            <div class="footer__bottom-socials">
                <a href="https://facebook.com" target="_blank" aria-label="<?php esc_attr_e('Facebook', 'dk-ohrana-truda'); ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                    </svg>
                </a>
                <!-- <a href="https://vk.com" target="_blank" aria-label="<?php esc_attr_e('VK', 'dk-ohrana-truda'); ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M15 8H9v8h2v-3h4v3h2V8h-2z"></path>
                    </svg>
                </a> -->
                <a href="https://instagram.com" target="_blank" aria-label="<?php esc_attr_e('Instagram', 'dk-ohrana-truda'); ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</footer>

<!-- Modal Structure -->
<div id="orderModal" class="modal">
    <div class="modal__overlay"></div>
    <div class="modal__content">
        <button class="modal__close" aria-label="<?php esc_attr_e('Закрыть', 'dk-ohrana-truda'); ?>">&times;</button>
        <h2><?php esc_html_e('Оставить заявку', 'dk-ohrana-truda'); ?></h2>
        <form id="dk-order-form" class="modal-form" novalidate>
            <input type="text" name="name" placeholder="<?php esc_attr_e('Ваше имя *', 'dk-ohrana-truda'); ?>" required>
            <input type="email" name="email" placeholder="<?php esc_attr_e('Email *', 'dk-ohrana-truda'); ?>" required>
            <input type="tel" name="phone" placeholder="<?php esc_attr_e('Телефон *', 'dk-ohrana-truda'); ?>" required>
            <textarea name="message" placeholder="<?php esc_attr_e('Сообщение', 'dk-ohrana-truda'); ?>"></textarea>
            <label class="checkbox-label">
                <input type="checkbox" required>
                <span><?php esc_html_e('Согласен на обработку персональных данных', 'dk-ohrana-truda'); ?></span>
            </label>
            <button type="submit" class="btn btn--primary">
                <?php esc_html_e('Отправить заявку', 'dk-ohrana-truda'); ?>
            </button>
        </form>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>