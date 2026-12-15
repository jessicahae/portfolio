<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

// -> Konfiguration der verschiedenen Module
Container::make('post_meta', 'Module')
    ->where('post_type', '=', 'page')
    ->add_fields([
        Field::make('complex', 'modules', 'Module')
            // -> example
            ->add_fields('example', 'Beispiel', [
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('image', 'image', 'Bild')->set_required(),
            ])
            // hero_front
            ->add_fields('hero_front', 'Hero Startseite', [
                Field::make('complex', 'hero_carousel', 'Carousel Bilder')
                    ->add_fields([
                        Field::make('image', 'carousel_image', 'Bild')->set_required(),
                    ])
                    ->set_layout('tabbed-horizontal'),
                Field::make('image', 'logo', 'Logo')->set_required(),
            ])
            // -> filter_projects
            ->add_fields('filter_projects', 'Filter Projekte', [
                Field::make('association', 'selection', 'Auswahl der Projektkategorien')
                    ->set_types([
                        [
                            'type' => 'term',
                            'taxonomy' => 'project_category',
                        ]
                    ])
                ])
            ->add_fields('about_intro', 'Über mich (Intro)', [
                Field::make('textarea', 'headline', 'Grosse Überschrift')
                    ->set_rows(3),
                Field::make('image', 'image', 'Bild'),
                Field::make('textarea', 'description', 'Kleiner Text (rechts)'),
                Field::make('association', 'contact_page', 'Kontaktseite verlinken (optional)')
                    ->set_types([
                        [
                            'type' => 'post',
                            'post_type' => 'page',
                        ]
                    ])
                    ->set_max(1) // Nur eine Seite auswählbar
            ])    

            ->add_fields('work_grid', 'Work Grid (Projekte)', [
                Field::make('checkbox', 'shuffle_images', 'Bilder bei jedem Laden zufällig mischen')
                    ->set_default_value(true),
            ])

            // -> SETTINGS
            ->set_layout('tabbed-vertical')
    ]);


// -> Funktion, um die Module und die entsprechenden Templates auf der Seite zu laden
function render_modules (): void {
    $modules = carbon_get_the_post_meta('modules');
    if (empty($modules)) {
        return;
    }
    foreach ($modules as $module) {
        // -> Modifiziere die Daten des Moduls, falls nötig, basierend auf dem Modultyp
        switch ($module['_type']) {
            case 'example':
                $module['image'] = get_media_by_id($module['image']);
                break;
            case 'hero_front':
                $module['logo'] = get_media_by_id($module['logo']);

                foreach ($module['hero_carousel'] as $key => $slide) {
                $module['hero_carousel'][$key]['carousel_image'] = get_media_by_id($slide['carousel_image']);
            }
                break;   

            case 'filter_projects':
                if (!empty($module['selection'])) {
                    $formatted_categories = [];
                    foreach ($module['selection'] as $item) {
                        // $item['id'] ist die Term-ID aus dem Association-Feld
                        $category_data = get_project_category_data($item['id']);
                        if ($category_data) {
                            $formatted_categories[] = $category_data;
                        }
                    }
                    // Wir überschreiben das rohe Array mit unseren sauberen, vollständigen Daten
                    $module['selection'] = $formatted_categories;
                }
                break; 
            
                case 'about_intro':
                $module = get_about_intro_data($module);
                break;
        }
        // -> Laden des Templates basierend auf dem Modultyp und weitergeben der Daten
        get_template_part(
            'frontend/views/modules/' . $module['_type'],
            null,
            [
                'data' => $module
            ]
        );
    }
}
