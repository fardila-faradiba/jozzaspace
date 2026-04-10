<?php
$testimonials = get_testimonials($pdo, 3); // Ambil 3 testimoni terbaru

if ($testimonials):
?>
<section id="reviews" class="section-padding">
    <div class="container">
        <div class="section-title animate-on-scroll">
        <h2>Kata Mereka Tentang Kami</h2>
        <p>Pengalaman yang tulus dari para pengunjung setia Joza Space.</p>
    </div>
    <div class="reviews-grid">
        <?php foreach ($testimonials as $testimonial): ?>
            <div class="review-card animate-on-scroll">
                <p class="review-text">"<?= htmlspecialchars($testimonial['review_text']) ?>"</p>
                <h4 class="customer-name">- <?= htmlspecialchars($testimonial['customer_name']) ?></h4>
                <?php if (isset($testimonial['rating'])): ?>
                    <div class="star-rating">
                        <?php for ($i = 0; $i < $testimonial['rating']; $i++): ?>
                            &#9733; <!-- Unicode for a star -->
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
            </div>
        </div>
    </section><?php endif; ?>
