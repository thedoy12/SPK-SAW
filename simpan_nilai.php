<?php
require 'config.php'; // Koneksi ke database

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_alternative = $_POST['id_alternative']; // ID alternatif (supplier)
    $values = $_POST['values']; // Array nilai dari dropdown

    foreach ($values as $id_criteria => $value) {
        // Simpan ke database
        $sql = "INSERT INTO saw_evaluations (id_alternative, id_criteria, value) 
                VALUES ('$id_alternative', '$id_criteria', '$value')
                ON DUPLICATE KEY UPDATE value = '$value'";

        mysqli_query($conn, $sql);
    }

    // Redirect ke halaman hasil atau perhitungan
    header("Location: proses.php");
    exit();
}
?>
