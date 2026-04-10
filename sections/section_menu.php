<?php
$menu_items = get_featured_menu_items($pdo, 3);

if ($menu_items):
?>
<section id="menu" class="section-padding">
    <div class="container">
        <div class="section-title animate-on-scroll">
        <h2>Menu Andalan</h2>
        <p>Racikan terbaik yang kami siapkan khusus untuk menemani momen tenang Anda.</p>
    </div>
    <div class="menu-grid">
        <?php foreach ($menu_items as $item): ?>
            <div class="menu-card animate-on-scroll">
                <div class="menu-card-image">
                    <img src="assets/images/<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                </div>
                <div class="menu-card-content">
                    <h3><?= htmlspecialchars($item['name']) ?></h3>
                    <p><?= htmlspecialchars($item['description']) ?></p>
                    <span class="price">Rp <?= number_format($item['price'], 0, ',', '.') ?></span>
                </div>
            </div>
        <?php endforeach; ?>
            </div>
        </div>
    </section><?php endif; ?>
