<?php
// File ini untuk menampung semua fungsi PHP yang dapat digunakan kembali.

/**
 * Mengambil konten (title, content, image_url) dari sebuah section.
 *
 * @param PDO $pdo Objek koneksi PDO.
 * @param string $section_name Nama section yang ingin diambil datanya.
 * @return array|false Data section atau false jika tidak ditemukan.
 */
function get_section_content($pdo, $section_name) {
    try {
        $stmt = $pdo->prepare("SELECT title, content, image_url FROM sections WHERE section_name = :section_name AND is_active = 1");
        $stmt->execute(['section_name' => $section_name]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        // Handle error, misalnya dengan logging. Untuk sekarang, return false.
        // error_log("Database query failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Mengambil beberapa gambar dari galeri berdasarkan kategori.
 *
 * @param PDO $pdo Objek koneksi PDO.
 * @param string $category Kategori gambar (e.g., 'Indoor', 'Outdoor').
 * @param int $limit Jumlah maksimum gambar yang ingin diambil.
 * @return array|false Array dari data gambar atau false jika error.
 */
function get_gallery_images($pdo, $category, $limit = 4) {
    try {
        $stmt = $pdo->prepare("SELECT title, alt_text, image_url FROM gallery_images WHERE category = :category AND is_active = 1 ORDER BY id DESC LIMIT :limit");
        $stmt->bindParam(':category', $category, PDO::PARAM_STR);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        // error_log("Database query failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Mengambil item menu yang di-feature dari database.
 *
 * @param PDO $pdo Objek koneksi PDO.
 * @param int $limit Jumlah maksimum item menu yang ingin diambil.
 * @return array|false Array dari data item menu atau false jika error.
 */
function get_featured_menu_items($pdo, $limit = 3) {
    try {
        $stmt = $pdo->prepare("SELECT name, description, price, image_url FROM menu_items WHERE is_featured = 1 AND is_active = 1 ORDER BY id ASC LIMIT :limit");
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        // error_log("Database query failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Mengambil testimoni pelanggan dari database.
 *
 * @param PDO $pdo Objek koneksi PDO.
 * @param int $limit Jumlah maksimum testimoni yang ingin diambil.
 * @return array|false Array dari data testimoni atau false jika error.
 */
function get_testimonials($pdo, $limit = 3) {
    try {
        $stmt = $pdo->prepare("SELECT customer_name, review_text, rating FROM testimonials WHERE is_active = 1 ORDER BY id DESC LIMIT :limit");
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        // error_log("Database query failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Mengambil semua pengaturan situs dari tabel site_settings.
 *
 * @param PDO $pdo Objek koneksi PDO.
 * @return array Array asosiatif dari setting_key => setting_value.
 */
function get_site_settings($pdo) {
    try {
        $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
        $settings = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    } catch (PDOException $e) {
        // error_log("Database query failed: " . $e->getMessage());
        return []; // Kembalikan array kosong jika ada error
    }
}

// Tambahkan fungsi-fungsi lain di bawah sini...
?>
