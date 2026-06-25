<?php
/**
 * Team section.
 */

$title = get_field('team_title') ?: 'Наша команда';
$members = get_field('team_members') ?: [
    [
        'name' => 'Василий Митрофанов',
        'position' => 'Генеральный директор',
        'bio' => '15+ лет опыта в области охраны труда и обучения специалистов',
        'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=500&h=500&fit=crop',
    ],
    [
        'name' => 'Елена Волкова',
        'position' => 'Ведущий преподаватель',
        'bio' => 'Провела обучение более 2000 специалистов по охране труда',
        'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=500&h=500&fit=crop',
    ],
    [
        'name' => 'Сергей Петров',
        'position' => 'Технический эксперт',
        'bio' => 'Эксперт по промышленной безопасности и охране труда',
        'photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=500&h=500&fit=crop',
    ],
];
?>

<section class="team fade-in">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html($title); ?></h2>
        <div class="team__grid">
            <?php foreach ($members as $member): ?>
                <div class="team-card">
                    <div class="team-card__photo">
                        <img src="<?php echo esc_url($member['photo']); ?>" alt="<?php echo esc_attr($member['name']); ?>">
                    </div>
                    <div class="team-card__info">
                        <h3 class="team-card__name"><?php echo esc_html($member['name']); ?></h3>
                        <p class="team-card__position"><?php echo esc_html($member['position']); ?></p>
                        <p class="team-card__bio"><?php echo esc_html($member['bio']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>