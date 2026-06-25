<?php
/**
 * Contacts section.
 */

$title     = get_field('contacts_title') ?: 'Контакты';
$address   = get_field('contact_address') ?: '117452, Москва, Черноморский б-р, д. 17 к. 1';
$phone     = get_field('contact_phone') ?: '+7 (495) 204-12-15';
$email     = get_field('contact_email') ?: 'info@dklab24.ru';
$hours     = get_field('contact_hours') ?: 'Пн-Пт: 9:00 - 18:00';
?>

<section class="contacts fade-in" id="contacts">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html($title); ?></h2>
        <div class="contacts__grid">
            <div class="contacts__info">
                <div class="contact-item">
                    <div class="contact-item__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                    </div>
                    <div>
                        <div class="contact-item__label"><?php esc_html_e('Адрес', 'dk-ohrana-truda'); ?></div>
                        <div class="contact-item__value"><?php echo esc_html($address); ?></div>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-item__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="contact-item__label"><?php esc_html_e('Телефон', 'dk-ohrana-truda'); ?></div>
                        <div class="contact-item__value">
                            <a href="tel:<?php echo esc_attr(preg_replace('/[^+\d]/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a>
                        </div>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-item__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                    </div>
                    <div>
                        <div class="contact-item__label"><?php esc_html_e('Email', 'dk-ohrana-truda'); ?></div>
                        <div class="contact-item__value">
                            <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                        </div>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-item__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                    <div>
                        <div class="contact-item__label"><?php esc_html_e('Часы работы', 'dk-ohrana-truda'); ?></div>
                        <div class="contact-item__value"><?php echo esc_html($hours); ?></div>
                    </div>
                </div>
            </div>
            <div class="contacts__map">
                <iframe src="https://yandex.ru/map-widget/v1/?ll=37.588067,55.644892&z=16&source=constructor" width="100%" height="500" frameborder="0"></iframe>
            </div>
        </div>
    </div>
</section>