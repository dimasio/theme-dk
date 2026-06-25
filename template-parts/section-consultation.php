<?php
/**
 * Consultation CTA section.
 */

$title       = get_field('consultation_title') ?: 'Бесплатно проконсультируем по новым правилам обучения охране труда';
$desc        = get_field('consultation_description') ?: 'Ответим на все вопросы и поможем выбрать оптимальную программу обучения для ваших сотрудников';
$features    = get_field('consultation_features') ?: ['Бесплатная консультация', 'Расчет стоимости за 1 час', 'Индивидуальный подход'];
$form_id     = 'consultation-form';
?>

<section class="consultation fade-in">
    <div class="container">
        <div class="consultation__wrapper">
            <div class="consultation__grid">
                <div>
                    <h2 class="consultation__title"><?php echo esc_html($title); ?></h2>
                    <p class="consultation__text"><?php echo esc_html($desc); ?></p>
                    <ul class="consultation__features">
                        <?php foreach ($features as $f): ?>
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                                <?php echo esc_html($f); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="consultation__form">
                    <form id="<?php echo esc_attr($form_id); ?>" class="modal-form consultation-form-js">
                        <input type="text" name="name" placeholder="<?php esc_attr_e('Ваше имя *', 'dk-ohrana-truda'); ?>" required>
                        <input type="email" name="email" placeholder="<?php esc_attr_e('Email *', 'dk-ohrana-truda'); ?>" required>
                        <input type="tel" name="phone" placeholder="<?php esc_attr_e('Телефон *', 'dk-ohrana-truda'); ?>" required>
                        <label class="checkbox-label">
                            <input type="checkbox" required>
                            <span><?php esc_html_e('Согласен на обработку персональных данных', 'dk-ohrana-truda'); ?></span>
                        </label>
                        <button type="submit" class="btn btn--primary"><?php esc_html_e('Получить консультацию', 'dk-ohrana-truda'); ?></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>