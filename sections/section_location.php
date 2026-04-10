<?php
$site_settings = get_site_settings($pdo);
$location_images = get_gallery_images($pdo, 'Outdoor', 3); // Ambil 3 gambar outdoor untuk representasi lokasi

if ($site_settings):
?>
<section id="location" class="section-padding">
    <div class="container">
        <div class="section-title animate-on-scroll">
            <h2>Lokasi Kami</h2>
            <p>Temukan Joza Space, ruang tenang Anda di tengah kota.</p>
        </div>

        <div class="location-layout">
            <!-- SINGLE CARD untuk semua info lokasi -->
            <div class="location-info animate-on-scroll">
                <div class="location-info-card">
                    <div class="location-info-grid">
                        <div class="location-info-item">
                            <strong>📍 Alamat</strong>
                            <p><?= htmlspecialchars($site_settings['address'] ?? 'Alamat tidak tersedia') ?></p>
                        </div>
                        <div class="location-info-item">
                            <strong>📞 Telepon</strong>
                            <p><?= htmlspecialchars($site_settings['phone'] ?? 'Telepon tidak tersedia') ?></p>
                        </div>
                        <div class="location-info-item">
                            <strong>✉️ Email</strong>
                            <p><?= htmlspecialchars($site_settings['email'] ?? 'Email tidak tersedia') ?></p>
                        </div>
                        <div class="location-info-item">
                            <strong>🕐 Jam Buka</strong>
                            <p><?= htmlspecialchars($site_settings['opening_hours'] ?? 'Jam buka tidak tersedia') ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (!empty($site_settings['google_maps_url'])): ?>
                <div class="map-embed-container animate-on-scroll">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3958.0770514104084!2d109.6888204749969!3d-7.222718192777174!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e703140a36efbb9%3A0x6b7b1b3a1a3a1a3a!2sJl.%20Raya%20Kenteng%20-%20Madukara%2C%20Dusun%20IV%2C%20Bantarwaru%2C%20Kec.%20Madukara%2C%20Kab.%20Banjarnegara%2C%20Jawa%20Tengah%2053482!5e0!3m2!1sen!2sid!4v1704518400000!5m2!1sen!2sid"
                        width="100%"
                        height="300"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Joza Space Location Map">
                    </iframe>
                </div>
            <?php endif; ?>

            <?php if ($location_images): ?>
            <div class="location-gallery animate-on-scroll">
                <?php foreach ($location_images as $image): ?>
                    <div class="location-image-item">
                        <img src="assets/images/<?= htmlspecialchars($image['image_url']) ?>" alt="<?= htmlspecialchars($image['alt_text']) ?>">
                    </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>