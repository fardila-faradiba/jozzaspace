<?php
$hero_content = get_section_content($pdo, 'hero');

if ($hero_content):
    $hero_image_url = 'assets/images/' . htmlspecialchars($hero_content['image_url']);
?>
<section id="hero" class="hero">
    <div class="hero__container container">
        
        <div class="hero__text-content">
            <h1><?= htmlspecialchars($hero_content['title']) ?></h1>
            <p><?= htmlspecialchars($hero_content['content']) ?></p>
            <a href="#about" class="cta-button">Jelajahi Lebih Lanjut</a>
        </div>

        <div class="hero__image-wrapper">
            <div class="hero__image-card">
                <img src="<?= $hero_image_url ?>" alt="Suasana nyaman di Joza Space">
            </div>
        </div>

    </div>
</section>
<?php endif; ?>