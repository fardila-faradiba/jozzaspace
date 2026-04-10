<?php
$indoor_images = get_gallery_images($pdo, 'Indoor', 4);
$outdoor_images = get_gallery_images($pdo, 'Outdoor', 4);
?>
<section id="spaces" class="section-padding">
    <div class="container">
        <div class="section-title animate-on-scroll">
        <h2>Ruang & Alam</h2>
        <p>Setiap sudut dirancang untuk memberikan ketenangan dan inspirasi, baik di dalam maupun di luar ruangan.</p>
    </div>

    <?php if ($indoor_images): ?>
    <div class="space-category animate-on-scroll">
        <h3>Indoor</h3>
        <div class="gallery-grid">
            <?php foreach ($indoor_images as $image): ?>
            <div class="gallery-item">
                <img src="assets/images/<?= htmlspecialchars($image['image_url']) ?>" alt="<?= htmlspecialchars($image['alt_text']) ?>">
                <div class="gallery-item-caption">
                    <p><?= htmlspecialchars($image['title']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($outdoor_images): ?>
    <div class="space-category animate-on-scroll">
        <h3>Outdoor</h3>
        <div class="gallery-grid">
            <?php foreach ($outdoor_images as $image): ?>
            <div class="gallery-item">
                <img src="assets/images/<?= htmlspecialchars($image['image_url']) ?>" alt="<?= htmlspecialchars($image['alt_text']) ?>">
                <div class="gallery-item-caption">
                    <p><?= htmlspecialchars($image['title']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
            <?php endif; ?>
            
    
        </div>
    </section>
