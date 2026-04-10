<?php
// error_reporting(0);
// ini_set('display_errors', 0);

// 1. Load semua file yang dibutuhkan
require_once 'config/database.php';
require_once 'includes/functions.php';

// 2. Load Header
require_once 'includes/header.php';

require_once 'sections/section_opening.php';
// 3. Load semua section secara berurutan
require_once 'sections/section_hero.php';
require_once 'sections/section_about.php';
require_once 'sections/section_spaces.php';
require_once 'sections/section_menu.php';
require_once 'sections/section_reviews.php';
require_once 'sections/section_location.php';
require_once 'sections/section_cta.php';

// 4. Load Footer
require_once 'includes/footer.php';

?>
