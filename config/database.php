<?php
$host = 'localhost';
$dbname = 'jozaspace_db';
$user = 'root';
$pass = ''; // Sesuaikan dengan password database Anda

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Di production, jangan tampilkan detail error. Cukup log atau tampilkan pesan generik.
    header('Content-Type: text/plain; charset=utf-8');
    die("Tidak dapat terhubung ke database. Silakan coba lagi nanti.");
}
?>