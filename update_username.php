<?php
session_start();
require 'config.php'; // Koneksi ke database

// Periksa apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Ambil data dari form
$new_username = trim($_POST['new_username']);
$current_username = $_SESSION['username'];

// Cek apakah username baru sudah dipakai
$check_query = $conn->prepare("SELECT * FROM saw_users WHERE username = ?");
$check_query->bind_param("s", $new_username);
$check_query->execute();
$result = $check_query->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('Username sudah digunakan! Silakan pilih yang lain.'); window.location='account.php';</script>";
    exit();
}

// Update username di database
$update_query = $conn->prepare("UPDATE saw_users SET username = ? WHERE username = ?");
$update_query->bind_param("ss", $new_username, $current_username);

if ($update_query->execute()) {
    $_SESSION['username'] = $new_username; // Perbarui session dengan username baru
    echo "<script>alert('Username berhasil diperbarui!'); window.location='account.php';</script>";
} else {
    echo "<script>alert('Gagal memperbarui username. Coba lagi!'); window.location='account.php';</script>";
}

$conn->close();
?>
