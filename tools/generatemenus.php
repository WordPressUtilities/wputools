<?php
/* Bootstrap injected from _bootstrap.php at copy time — see inc/functions.sh */
/* --- WPU_BOOTSTRAP_END --- */

/* ----------------------------------------------------------
  Build lang list
---------------------------------------------------------- */

$langs = array(
    'default' => array(
        'suffix' => ''
    )
);

$args = wp_parse_args($_GET, array(
    'force_add' => 0,
    'depth' => 3,
    'num_items' => 2,
    'menu_id' => 'all',
    'generate_type' => 'default'
));

/* Clean args : flags work without value (--force_add) */
$args['force_add'] = isset($_GET['force_add']) && $_GET['force_add'] !== '0';
$args['empty_only'] = isset($_GET['empty_only']) && $_GET['empty_only'] !== '0';
if ($args['menu_id'] != 'all') {
    $args['menu_id'] = (int) $args['menu_id'];
}

/* Polylang
-------------------------- */

$has_polylang = false;
$polylang_options = array();
if (function_exists('pll_the_languages')) {
    $polylang_options = get_option('polylang');
    if (!is_array($polylang_options)) {
        $polylang_options = array();
    }
    if (!isset($polylang_options['nav_menus']) || !is_array($polylang_options['nav_menus'])) {
        $polylang_options['nav_menus'] = array();
    }
    if (!isset($polylang_options['nav_menus'][get_stylesheet()])) {
        $polylang_options['nav_menus'][get_stylesheet()] = array();
    }
    $langs_pll = pll_the_languages(array(
        'echo' => 0,
        'raw' => 1
    ));
    if (!empty($langs_pll)) {
        $langs = array();
        foreach ($langs_pll as $lang) {
            $langs[$lang['slug']] = array(
                'suffix' => $lang['name']
            );
        }
    }
}

/* ----------------------------------------------------------
  Default item
---------------------------------------------------------- */

/* Random Item
-------------------------- */

function generatemenus_get_random_item_name($type = 'default') {
    if ($type == 'default') {
        return 'Random Item';
    }
    $item_names = array(
        'Random Item',
        'The world needs dreamers and the world needs doers. But above all, the world needs dreamers who do — Sarah Ban Breathnach.',
        'thisisaverylongitemnamethatshouldnotbeusedinproductionthisisaverylongitemnamethatshouldnotbeusedinproductionthisisaverylongitemnamethatshouldnotbeusedinproduction',
        'This <strong>contains</strong> <em>HTML</em> and an 😂'
    );
    return $item_names[rand(0, count($item_names) - 1)];
}

function generatemenus_get_random_item($args = array()) {
    if (!is_array($args)) {
        $args = array();
    }
    $args = wp_parse_args($args, array(
        'force_home' => false
    ));

    $menu_item = array(
        'menu-item-db-id' => 0,
        'menu-item-parent-id' => 0,
        'menu-item-type' => 'custom',
        'menu-item-status' => 'publish'
    );
    if ($args['force_home']) {
        $menu_item['menu-item-title'] = 'Home';
        $menu_item['menu-item-url'] = get_site_url();
    } else {

        $archive = false;
        /* Try to get a random public archive */
        if (rand(0, 4) == 0) {
            $archive = generatemenus_get_random_public_archive();
            if ($archive) {
                $menu_item['menu-item-title'] = $archive->labels->name;
                $menu_item['menu-item-url'] = get_post_type_archive_link($archive->name);
            }
        }

        if (!$archive) {
            $p = get_posts(array(
                'post_type' => 'any',
                'posts_per_page' => 1,
                'orderby' => 'rand'
            ));
            $menu_item['menu-item-title'] = $p ? $p[0]->post_title : generatemenus_get_random_item_name();
            $menu_item['menu-item-url'] = $p ? get_permalink($p[0]->ID) : get_site_url();
        }
    }
    return $menu_item;
}

function generatemenus_get_random_public_archive() {
    $post_types = get_post_types(array(
        'public' => true,
        '_builtin' => false
    ), 'objects');
    $post_types = array_filter($post_types, function ($post_type) {
        return !empty($post_type->has_archive);
    });
    if (empty($post_types)) {
        return false;
    }
    $post_types_keys = array_keys($post_types);
    $random_post_type = $post_types_keys[rand(0, count($post_types_keys) - 1)];
    if (!$post_types[$random_post_type]->has_archive) {
        return false;
    }
    return $post_types[$random_post_type];
}

/* ----------------------------------------------------------
  Generate menus
---------------------------------------------------------- */

$locations = get_theme_mod('nav_menu_locations');
if (!is_array($locations)) {
    $locations = array();
}
$has_modification = false;

$nav_menus = get_registered_nav_menus();
foreach ($nav_menus as $menu_slug => $menu_name) {
    foreach ($langs as $lang_id => $lang_details) {
        $menu_name_lang = $menu_name . ($lang_details['suffix'] ? ' - ' . $lang_details['suffix'] : '');
        $menu_item = wp_get_nav_menu_object($menu_name_lang);

        /* Only fill empty locations */
        if ($args['empty_only']) {
            if (isset($polylang_options['nav_menus'])) {
                $assigned_menu = $polylang_options['nav_menus'][get_stylesheet()][$menu_slug][$lang_id] ?? 0;
            } else {
                $assigned_menu = $locations[$menu_slug] ?? 0;
            }
            if ($assigned_menu) {
                echo "- Location {$menu_name_lang} already filled.\n";
                continue;
            }

            /* Assign existing menu without changing it */
            if ($menu_item) {
                if (isset($polylang_options['nav_menus'])) {
                    $polylang_options['nav_menus'][get_stylesheet()][$menu_slug][$lang_id] = $menu_item->term_id;
                }
                if (empty($locations[$menu_slug])) {
                    $locations[$menu_slug] = $menu_item->term_id;
                }
                $has_modification = true;
                echo "- Assigned {$menu_name_lang}\n";
                continue;
            }
        }

        /* Stop if this menu exists */
        if ($menu_item) {
            $menu_id = $menu_item->term_id;
            echo "- Menu {$menu_name_lang} already exists.\n";
            if (!$args['force_add'] || $args['menu_id'] != 'all' && $args['menu_id'] != $menu_id) {
                continue;
            }

            echo "- Adding random items to menu {$menu_name_lang}.\n";
            // Add random items to the menu
            for ($i = 1; $i <= $args['num_items']; $i++) {
                wputools_generatemenus($menu_id, $args);
            }

            continue;
        }

        /* Create menu */
        $menu_id = wp_create_nav_menu($menu_name_lang);

        /* Generate alternate lang menus */
        $has_lang = false;
        $page_item = generatemenus_get_random_item(array(
            'force_home' => true
        ));
        if (isset($polylang_options['nav_menus'])) {
            $has_lang = true;
            $page_item['menu-item-url'] = pll_home_url($lang_id);
            if (!isset($polylang_options['nav_menus'][get_stylesheet()][$menu_slug])) {
                $polylang_options['nav_menus'][get_stylesheet()][$menu_slug] = array();
            }
            $polylang_options['nav_menus'][get_stylesheet()][$menu_slug][$lang_id] = $menu_id;
        }
        if (!$args['empty_only'] || empty($locations[$menu_slug])) {
            $locations[$menu_slug] = $menu_id;
        }

        if (!$args['force_add']) {
            /* Set up default menu item */
            wp_update_nav_menu_item($menu_id, 0, $page_item);
        } else {
            /* Add random items */
            for ($i = 1; $i <= $args['num_items']; $i++) {
                wputools_generatemenus($menu_id, $args);
            }
        }

        $has_modification = true;
        /* Success message */
        echo "- Created {$menu_name_lang}\n";
    }
}

function wputools_generatemenus($menu_id = 0, $args = array()) {
    if (!is_array($args)) {
        $args = array();
    }
    $args = wp_parse_args($args, array(
        'depth' => 0,
        'num_items' => 1,
        'parent_item_id' => 0
    ));
    $random_item = generatemenus_get_random_item($args);
    $random_item['menu-item-parent-id'] = $args['parent_item_id'];
    $parent_item_id = wp_update_nav_menu_item($menu_id, 0, $random_item);
    if ($args['depth'] > 1) {
        for ($j = 1; $j <= $args['num_items']; $j++) {
            wputools_generatemenus($menu_id, array_merge($args, array(
                'depth' => $args['depth'] - 1,
                'parent_item_id' => $parent_item_id
            )));
        }
    }
}

/* ----------------------------------------------------------
  Save mods
---------------------------------------------------------- */

if ($has_modification) {
    set_theme_mod('nav_menu_locations', $locations);
    if (!empty($polylang_options)) {
        update_option('polylang', $polylang_options);
    }
}
