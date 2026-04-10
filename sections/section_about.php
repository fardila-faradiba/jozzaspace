<?php
$about_content = get_section_content($pdo, 'about');
// Ambil 3 gambar untuk section about (bisa dari kategori 'About' atau 'Indoor')
$about_images = get_gallery_images($pdo, 'Indoor', 3);

if ($about_content):
?>
<section id="about" class="section-padding">
    <div class="container">
        <div class="about-layout">
            <!-- Gallery 3 Foto -->
            <div class="about-images-grid animate-on-scroll">
                <?php if ($about_images && count($about_images) >= 3): ?>
                    <?php foreach ($about_images as $index => $image): ?>
                        <div class="about-image-item about-image-<?= $index + 1 ?>">
                            <img src="assets/images/<?= htmlspecialchars($image['image_url']) ?>" 
                                 alt="<?= htmlspecialchars($image['alt_text']) ?>">
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback jika tidak ada 3 gambar -->
                    <div class="about-image-item about-image-1">
                        <img src="assets/images/<?= htmlspecialchars($about_content['image_url']) ?>" 
                             alt="Tentang Joza Space">
                    </div>
                    <div class="about-image-item about-image-2">
                        <img src="assets/images/btk.png" alt="Joza Space Interior">
                    </div>
                    <div class="about-image-item about-image-3">
                        <img src="assets/images/baca.png" alt="Joza Space Ambience">
                    </div>
                <?php endif; ?>
            </div>

            <!-- Text Content -->
            <div class="about-text animate-on-scroll">
                <div class="section-title" style="text-align: left;">
                    <h2><?= htmlspecialchars($about_content['title']) ?></h2>
                </div>
                <p><?= nl2br(htmlspecialchars($about_content['content'])) ?></p>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>