<?php
/**
 * Stats / About numbers section.
 */

$stats = get_field('stats') ?: [
    ['value' => '15+', 'label' => 'лет на рынке', 'icon' => 'ruler'],
    ['value' => '5000+', 'label' => 'обученных специалистов', 'icon' => 'users'],
    ['value' => '50+', 'label' => 'образовательных программ', 'icon' => 'book'],
    ['value' => '99%', 'label' => 'положительных отзывов', 'icon' => 'star'],
];

function dk_get_stat_icon($name) {
    switch ($name) {
        case 'ruler': return '<path d="M12 2v20M2 12h20"/>';
        case 'users': return '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>';
        case 'book': return '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>';
        case 'star': return '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>';
        default: return '';
    }
}
?>

<section class="about fade-in" id="about">
    <div class="container">
        <div class="about__grid">
            <?php foreach ($stats as $stat): ?>
                <div class="stat-block">
                    <div class="stat-block__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <?php echo dk_get_stat_icon($stat['icon']); ?>
                        </svg>
                    </div>
                    <div class="stat-block__value"><?php echo esc_html($stat['value']); ?></div>
                    <div class="stat-block__label"><?php echo esc_html($stat['label']); ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>