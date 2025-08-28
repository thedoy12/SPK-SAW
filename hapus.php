<?php
$conn = new mysqli("localhost", "root", "", "saw");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Hapus berdasarkan Supplier (id_alternative)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['hapus_supplier'])) {
    $id_alternative = $_POST['id_alternative'];

    $query = "DELETE FROM saw_evaluations WHERE id_alternative = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_alternative);

    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil dihapus!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.location.href='index.php';</script>";
    }
    $stmt->close();
}

// Hapus semua data nilai crisp
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['hapus_semua'])) {
    $query = "DELETE FROM saw_evaluations";
    if ($conn->query($query)) {
        echo "<script>alert('Semua data berhasil dihapus!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus semua data!'); window.location.href='index.php';</script>";
    }
}

$conn->close();
?>
