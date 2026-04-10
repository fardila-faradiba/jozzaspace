<?php
$cta_content = get_section_content($pdo, 'cta_closing');

if ($cta_content):
?>
<section id="cta-closing" class="section-padding">
    <div class="container">
        <div class="section-title animate-on-scroll">
        <h2><?= htmlspecialchars($cta_content['title']) ?></h2>
        <p><?= htmlspecialchars($cta_content['content']) ?></p>
        <a href="#hero" class="cta-button">Rasakan Ketenangannya Sekarang</a>
            </div>
        </div>
    </section><?php endif; ?>
