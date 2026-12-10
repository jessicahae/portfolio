<?php
$data = $args['data'];
?>

<section data-module="about_intro">
    <div class="about-grid">
        <!-- 1. Grosse Überschrift -->
        <div class="about-headline">
            <h2><?= nl2br(esc_html($data['headline'])) ?></h2>
        </div>
        
        <!-- 2. Bild in der Mitte -->
        <div class="about-image">
            <?php if (!empty($data['image'])) : ?>
                <img src="<?= esc_url($data['image']['src']) ?>" alt="Jessica Haeseli">
            <?php endif; ?>
        </div>
        
        <!-- 3. Text rechts und Link -->
        <div class="about-text-wrap">
            <p class="about-description">
                <?= nl2br(esc_html($data['description'])) ?>
            </p>
            <a href="<?= esc_url($data['contact_link']) ?>" class="about-contact-link">
                Kontakt
            </a>
        </div>
    </div>
</section>