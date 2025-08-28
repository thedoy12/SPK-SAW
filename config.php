<?php

// Konfigurasi database
$host = getenv('DB_HOST') ?: "localhost"; // Ganti dengan host database Anda
$user = getenv('DB_USER') ?: "root"; // Ganti dengan username database Anda
$password = getenv('DB_PASSWORD') ?: ""; // Ganti dengan password database Anda
$database = "saw"; // Ganti dengan nama database Anda

// Membuat koneksi
$conn = mysqli_connect($host, $user, $password, $database);

// Cek koneksi
if (!$conn) {
    error_log("Koneksi database gagal: " . mysqli_connect_error());
    die("Koneksi database gagal.");
}

?>
