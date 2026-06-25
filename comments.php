<?php
/**
 * The template for displaying comments.
 *
 * @package dk-ohrana-truda
 */

if (post_password_required()) {
    return;
}
?>

<div id="comments" class="mt-6xl">
    <?php if (have_comments()): ?>
        <h2 class="section__title mb-8">
            <?php
            $count = get_comments_number();
            printf(
                _nx('1 комментарий', '%s комментария', $count, '%s комментариев', 'dk-ohrana-truda'),
                number_format_i18n($count)
            );
            ?>
        </h2>

        <ol class="space-y-8 mb-8">
            <?php
            wp_list_comments([
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 60,
                'callback'    => 'dk_comment_callback',
            ]);
            ?>
        </ol>

        <?php the_comments_pagination(); ?>

    <?php endif; ?>

    <?php
    if (comments_open()) {
        comment_form([
            'title_reply'          => esc_html__('Оставить комментарий', 'dk-ohrana-truda'),
            'title_reply_before'   => '<h3 id="reply-title" class="section__title mb-8">',
            'title_reply_after'    => '</h3>',
            'class_form'           => 'space-y-6',
            'class_submit'         => 'btn btn--primary',
            'label_submit'         => esc_html__('Отправить', 'dk-ohrana-truda'),
            'comment_notes_after'  => '',
            'comment_field'        => '<textarea id="comment" name="comment" rows="5" required class="form-control" placeholder="' . esc_attr__('Ваш комментарий...', 'dk-ohrana-truda') . '"></textarea>',
            'fields' => [
                'author' => '<div class="grid grid-cols-1 md:grid-cols-2 gap-4">'
                    . '<input id="author" name="author" type="text" value="' . esc_attr(wp_get_current_commenter()['comment_author']) . '" size="30" maxlength="245" required class="form-control" placeholder="' . esc_attr__('Имя *', 'dk-ohrana-truda') . '">'
                    . '<input id="email" name="email" type="email" value="' . esc_attr(wp_get_current_commenter()['comment_author_email']) . '" size="30" maxlength="100" required class="form-control" placeholder="' . esc_attr__('Email *', 'dk-ohrana-truda') . '">',
                'cookies' => '<label class="flex items-start gap-2"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes" class="mt-1">' .
                    '<span class="text-neutral-600 text-sm">' . esc_html__('Сохранить имя, email в этом браузере для последующих комментариев.', 'dk-ohrana-truda') . '</span></label>',
            ],
        ]);
    } else {
        echo '<p class="text-neutral-500">' . esc_html__('Комментарии закрыты.', 'dk-ohrana-truda') . '</p>';
    }
    ?>
</div>

<?php
function dk_comment_callback($comment, $args, $depth) {
    $is_by_post_author = $comment->user_id === get_post_field('post_author', $comment->comment_post_ID);
    ?>
    <li id="comment-<?php comment_ID(); ?>" <?php comment_class('flex gap-6', $comment); ?>>
        <div class="flex-shrink-0">
            <?php echo get_avatar($comment, 60, '', '', ['class' => 'rounded-full']); ?>
        </div>
        <div class="flex-1">
            <div class="flex items-center gap-3">
                <strong class="font-bold"><?php comment_author(); ?></strong>
                <?php if ($is_by_post_author): ?>
                    <span class="bg-primary-100 text-primary-700 px-2 py-0.5 rounded text-xs">Автор</span>
                <?php endif; ?>
                <time datetime="<?php comment_time('c'); ?>" class="text-neutral-500 text-sm">
                    <?php comment_date(); ?>
                </time>
            </div>
            <div class="mt-2 text-neutral-800"><?php comment_text(); ?></div>
            <div class="mt-3">
                <?php
                comment_reply_link([
                    'depth'     => $depth,
                    'max_depth' => $args['max_depth'],
                    'before'    => '',
                    'after'     => '',
                    'reply_text' => esc_html__('Ответить', 'dk-ohrana-truda'),
                    'class'     => 'text-primary-600 hover:text-primary-700 text-sm font-medium',
                ]);
                ?>
            </div>
        </div>
    </li>
    <?php
}