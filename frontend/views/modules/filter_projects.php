<?php
$data = $args['data'];
$categories = $data['selection'] ?? [];
?>

<section data-module="filter_projects">
    <div class="filter-container">
        <?php foreach ($categories as $index => $category) : ?>
            <!-- data-index sagt dem JS, das wievielte Wort das ist -->
            <div class="filter-item" data-index="<?= $index ?>">
                <a href="<?= esc_url($category['link']) ?>" class="filter-link">
                    <?= esc_html($category['name']) ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="filter-image-tracker">
        <div class="filter-image-slider">
            <?php foreach ($categories as $category) : ?>
                <div class="filter-image-slide">
                    <?php if (!empty($category['image'])) : ?>
                        <img src="<?= esc_url($category['image']['src']) ?>" alt="<?= esc_attr($category['name']) ?>">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>   
</section>
