<?php

date_default_timezone_set('Europe/Istanbul');

error_reporting(E_ALL);
ini_set('display_errors', 1);


session_start([
    'cookie_httponly' => 1,
    'cookie_secure'   => 0,
    'cookie_lifetime' => 0,
]);


$host       = "localhost";
$kullanici  = "root";
$sifre      = "umut2004U.";
$veritabani = "form_db";

$baglanti = new mysqli($host, $kullanici, $sifre, $veritabani);

if ($baglanti->connect_error) {
    die("Veritabanı bağlantı hatası: " . $baglanti->connect_error);
}

$baglanti->set_charset("utf8mb4");


function kullaniciKontrol() {
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        header("Location: login.php");
        exit;
    }
}

function adminKontrol() {
    kullaniciKontrol();
    if ($_SESSION['role'] !== 'admin') {
        header("Location: anasayfa.php");
        exit;
    }
}

function tarihFormat($tarih) {
    $simdi = new DateTime();
    $eskiTarih = new DateTime($tarih);
    $fark = $simdi->diff($eskiTarih);
    
    if ($fark->days == 0) {
        if ($fark->h > 0) {
            return $fark->h . " saat önce";
        } elseif ($fark->i > 0) {
            return $fark->i . " dakika önce";
        } else {
            return "Az önce";
        }
    } elseif ($fark->days == 1) {
        return "Dün " . $eskiTarih->format('H:i');
    } elseif ($fark->days < 7) {
        $gunler = ['Pazar', 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi'];
        return $gunler[$eskiTarih->format('w')] . " " . $eskiTarih->format('H:i');
    } else {
        return $eskiTarih->format('d.m.Y H:i');
    }
}

function temizle($veri) {
    return htmlspecialchars($veri, ENT_QUOTES, 'UTF-8');
}
?>