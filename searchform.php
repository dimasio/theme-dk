<?php
/**
 * Template for search form.
 *
 * @package dk-ohrana-truda
 */

$unique_id = wp_unique_id('search-form-');
?>

<form role="search" method="get" class="search-form flex gap-2" action="<?php echo esc_url(home_url('/')); ?>">
    <label for="<?php echo esc_attr($unique_id); ?>" class="sr-only">
        <?php esc_html_e('Поиск:', 'dk-ohrana-truda'); ?>
    </label>
    <input
        type="search"
        id="<?php echo esc_attr($unique_id); ?>"
        class="form-control flex-1"
        placeholder="<?php esc_attr_e('Введите запрос…', 'dk-ohrana-truda'); ?>"
        value="<?php echo get_search_query(); ?>"
        name="s"
        required
    />
    <button type="submit" class="btn btn--primary !px-6 !py-3">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <circle cx="11" cy="11" r="8"></circle>
            <path d="m21 21-4.35-4.35"></path>
        </svg>
        <span class="sr-only"><?php esc_html_e('Искать', 'dk-ohrana-truda'); ?></span>
    </button>
</form>