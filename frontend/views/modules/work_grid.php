<?php
$current_module = (isset($module) && is_array($module)) ? $module : [];
$data = get_work_grid_data($current_module);
$items = $data['items'] ?? [];
?>

<section data-module="work_grid">
    <div class="work-grid-container">
        <?php foreach ($items as $item) : ?>
            <a href="<?= esc_url($item['url']); ?>" class="work-grid-item">
                <img 
                    src="<?= esc_url($item['image']['src']); ?>" 
                    alt="<?= esc_attr($item['image']['alt'] ?: $item['title']); ?>" 
                    loading="lazy"
                >
                <div class="work-grid-overlay">
                    <span class="work-grid-category">
                        <?= esc_html($item['categories'] ?: $item['title']); ?>
                    </span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>