<?php
$conn = new mysqli("localhost", "root", "", "saw");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['nilai'])) {
    $nilai = $_POST['nilai'];

    foreach ($nilai as $id_alternative => $criteria_values) {
        foreach ($criteria_values as $id_criteria => $value) {
            // Periksa apakah data sudah ada
            $query_check = "SELECT * FROM saw_evaluations WHERE id_alternative = ? AND id_criteria = ?";
            $stmt_check = $conn->prepare($query_check);
            $stmt_check->bind_param("ii", $id_alternative, $id_criteria);
            $stmt_check->execute();
            $result_check = $stmt_check->get_result();

            if ($result_check->num_rows > 0) {
                // Update nilai jika sudah ada
                $query_update = "UPDATE saw_evaluations SET value = ? WHERE id_alternative = ? AND id_criteria = ?";
                $stmt_update = $conn->prepare($query_update);
                $stmt_update->bind_param("iii", $value, $id_alternative, $id_criteria);
                $stmt_update->execute();
            } else {
                // Insert jika belum ada
                $query_insert = "INSERT INTO saw_evaluations (id_alternative, id_criteria, value) VALUES (?, ?, ?)";
                $stmt_insert = $conn->prepare($query_insert);
                $stmt_insert->bind_param("iii", $id_alternative, $id_criteria, $value);
                $stmt_insert->execute();
            }
        }
    }

    echo "<script>alert('Data berhasil disimpan!'); window.location.href='index.php';</script>";
} else {
    echo "<script>alert('Gagal menyimpan data!'); window.location.href='index.php';</script>";
}

$conn->close();
?>
