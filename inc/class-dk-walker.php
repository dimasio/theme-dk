<?php
if (!class_exists('DK_Dropdown_Walker')):

class DK_Dropdown_Walker extends Walker_Nav_Menu {

    public function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        // Обернуть ul в div для шаблона dropdown-menu
        $output .= "\n$indent<div class=\"dropdown-menu\"><ul class=\"sub-menu\">\n";
    }

    public function end_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $output .= "$indent</ul></div>\n";
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $indent = str_repeat("\t", $depth);
        $classes = (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes);

        $li_classes = ['menu-item'];
        if ($has_children) {
            $li_classes[] = 'menu-item-has-children';
            $li_classes[] = 'nav-dropdown';
        }
        if (!empty($item->current) || !empty($item->current_item_ancestor)) {
            $li_classes[] = 'current-menu-item';
        }
        $li_class_names = implode(' ', $li_classes);

        $output .= "$indent<li class=\"$li_class_names\">";

        $atts = [];
        $atts['title']  = !empty($item->attr_title) ? $item->attr_title : '';
        $atts['target'] = !empty($item->target)     ? $item->target : '';
        $atts['rel']    = !empty($item->xfn)        ? $item->xfn    : '';
        $atts['href']   = !empty($item->url)        ? $item->url    : '#';

        if ($has_children) {
            $atts['aria-haspopup'] = 'true';
            $atts['aria-expanded'] = 'false';
            $atts['class'] = 'dropdown-toggle';
        }

        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $value = ($attr === 'href') ? esc_url($value) : esc_attr($value);
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $title = apply_filters('the_title', $item->title, $item->ID);
        $title = apply_filters('nav_menu_item_title', $title, $item, $args, $depth);

        // Добавляем кнопку для раскрытия подменю (на моб и для доступности)
        if ($has_children) {
            $output .= '<a' . $attributes . '>' . esc_html($title) . '</a>';
            $output .= '<button class="dropdown-toggle-btn" aria-label="Toggle submenu" aria-expanded="false"></button>';
        } else {
            $output .= '<a' . $attributes . '>' . esc_html($title) . '</a>';
        }
    }

    public function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= "</li>\n";
    }
}

endif;
?>
