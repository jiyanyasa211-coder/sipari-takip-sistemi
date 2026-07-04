<?php
// config.php
session_start();

// Hata Raporlama (Geliştirme aşamasında açık, prod'da kapalı olmalı)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Temel Ayarlar
define('BASE_URL', ''); // Local PHP sunucusunda boş bırakılır; XAMPP için '/satis_takip' kullanılabilir.
define('APP_NAME', 'Sipariş Takip Sistemi');

// Veritabanı Ayarları
define('DB_HOST', 'localhost');
define('DB_NAME', 'satis_takip'); // Burası az önce oluşturduğun veritabanı ismiyle aynı olmalı.
define('DB_USER', 'root');
define('DB_PASS', ''); // Eğer XAMPP şifresini değiştirmediysen burası boş kalmalı.// XAMPP varsayılan şifresiz

// Yardımcı Fonksiyonlar
function redirect($url)
{
    header("Location: " . BASE_URL . $url);
    exit;
}

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function isAdmin()
{
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}
