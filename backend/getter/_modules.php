<?php

function get_project_category_data(int $term_id): ?array {
    $category = get_term($term_id, 'project_category');
    
    if (!$category || is_wp_error($category)) {
        return null;
    }

    $link = get_term_link($category);

    // Das neueste Projekt dieser Kategorie suchen (für das Hover-Bild)
    $latest_project = get_posts([
        'post_type' => 'project',
        'numberposts' => 1,
        'tax_query' => [
            [
                'taxonomy' => 'project_category',
                'field' => 'term_id',
                'terms' => $term_id,
            ]
        ]
    ]);

    // Das Bild aufbereiten (nutzt deine bestehende Hilfsfunktion)
    $image = null;
    if (!empty($latest_project)) {
        $project_id = $latest_project[0]->ID;
        $image_id = carbon_get_post_meta($project_id, 'image');
        if ($image_id) {
            $image = get_media_by_id($image_id);
        }
    }

    return [
        'id' => $term_id,
        'name' => $category->name,
        'link' => is_wp_error($link) ? '#' : $link,
        'image' => $image
    ];

}

function get_about_intro_data(array $module): array {
    // 1. Bild-ID in URL/Alt-Tag umwandeln
    if (!empty($module['image'])) {
        $module['image'] = get_media_by_id($module['image']);
    }
    
    // 2. Seiten-ID in einen echten Link umwandeln
    $module['contact_link'] = '#';
    if (!empty($module['contact_page'])) {
        $page_id = $module['contact_page'][0]['id'];
        $module['contact_link'] = get_permalink($page_id);
    }
    
    return $module;
}

function get_work_grid_data(array $module): array {
    $projects = get_posts([
        'post_type'      => 'project',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);

    $items = [];

    foreach ($projects as $project) {
        $image_id = carbon_get_post_meta($project->ID, 'image');
        if (!$image_id) {
            continue;
        }

        $image = get_media_by_id($image_id);
        if (!$image) {
            continue;
        }

        $terms = get_the_terms($project->ID, 'project_category');
        $categories = (!empty($terms) && !is_wp_error($terms))
            ? implode(', ', wp_list_pluck($terms, 'name'))
            : '';

        $items[] = [
            'title'      => $project->post_title,
            'url'        => get_permalink($project->ID),
            'image'      => $image,
            'categories' => $categories,
        ];
    }

    $module['items'] = $items;

    return $module;
}