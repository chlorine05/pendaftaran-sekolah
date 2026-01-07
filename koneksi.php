<?php
// 1. Pengaturan Database
$host = "localhost";
$user = "root";      // Default XAMPP
$pass = "";          // Default XAMPP
$db   = "ppdb_selong"; // SESUAI DENGAN NAMA DI PHPMYADMIN KAMU

// 2. Melakukan Koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// 3. Cek Koneksi
if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Pengaturan tambahan
mysqli_set_charset($conn, "utf8");
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>