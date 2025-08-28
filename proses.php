<?php
session_start();
ob_start();
include 'config.php';

// Pastikan $_POST memiliki data
if (!empty($_POST['id_alternative'])) {
    foreach ($_POST['id_alternative'] as $index => $id_alternative) {
        // Ambil nilai dari form
        $harga = floatval($_POST['Harga'][$index] ?? 0);
        $kualitas = floatval($_POST['Kualitas'][$index] ?? 0);
        $waktu_pengiriman = floatval($_POST['Waktu_Pengiriman'][$index] ?? 0);
        $konsistensi_pasokan = floatval($_POST['Konsistensi_Pasokan'][$index] ?? 0);

        // Mapping ID Kriteria
        $criterias_map = [
            1 => $harga,
            2 => $kualitas,
            3 => $waktu_pengiriman,
            4 => $konsistensi_pasokan
        ];

        // Simpan atau update nilai ke saw_evaluations
        $stmt = $conn->prepare("INSERT INTO saw_evaluations (id_alternative, id_criteria, value) 
                                VALUES (?, ?, ?) 
                                ON DUPLICATE KEY UPDATE value = VALUES(value)");

        foreach ($criterias_map as $id_criteria => $value) {
            $stmt->bind_param("iid", $id_alternative, $id_criteria, $value);
            $stmt->execute();
        }
        $stmt->close();
    }
}

// Ambil data kriteria dan alternatif dari database
$criterias = $conn->query("SELECT * FROM saw_criterias")->fetch_all(MYSQLI_ASSOC);
$alternatives = $conn->query("SELECT * FROM saw_alternatives")->fetch_all(MYSQLI_ASSOC);

if (empty($criterias) || empty($alternatives)) {
    die("Data kriteria atau alternatif tidak ditemukan!");
}

// Normalisasi nilai kriteria
$normalized = [];

// Looping setiap kriteria untuk normalisasi
foreach ($criterias as $criteria) {
    $id_criteria = $criteria['id_criteria'];
    $attribute = strtolower($criteria['attribute']);

    // Ambil nilai evaluasi dari database
    $values_query = $conn->query("SELECT id_alternative, value FROM saw_evaluations WHERE id_criteria = $id_criteria");
    $values_array = [];

    while ($row = $values_query->fetch_assoc()) {
        $values_array[$row['id_alternative']] = floatval($row['value']);
    }

    if (!empty($values_array)) {
        $max_value = max($values_array);
        $min_value = min($values_array);
    } else {
        echo "⚠️ Kriteria ID $id_criteria tidak memiliki nilai evaluasi!<br>";
        continue;
    }

    // Normalisasi
    foreach ($values_array as $id_alternative => $value) {
        if ($attribute === 'benefit') {
            $normalized[$id_alternative][$id_criteria] = ($max_value != 0) ? ($value / $max_value) : 0;
        } else
        if ($attribute === 'cost') {
            $normalized[$id_alternative][$id_criteria] = ($value > 0) ? ($min_value / $value) : 0;
        }        
    }
}

// Hitung skor akhir setiap alternatif
$final_scores = [];

foreach ($alternatives as $alternative) {
    $id_alternative = $alternative['id_alternative'];
    $total_score = 0.0;

    foreach ($criterias as $criteria) {
        $id_criteria = $criteria['id_criteria'];
        $weight = floatval($criteria['weight']);

        if (isset($normalized[$id_alternative][$id_criteria])) {
            $total_score += $normalized[$id_alternative][$id_criteria] * $weight;
        }
    }

    // Format total score tanpa pembulatan eksplisit
    $total_score = round((float)$total_score, 6);


    $final_scores[$id_alternative] = $total_score;

    // Simpan hasil ke database (saw_results)
    $stmt = $conn->prepare("INSERT INTO saw_results (id_alternative, total_score) VALUES (?, ?) 
                            ON DUPLICATE KEY UPDATE total_score = ?");
    $stmt->bind_param("idd", $id_alternative, $total_score, $total_score);
    $stmt->execute();
    $stmt->close();

    // Simpan hasil ke laporan
    $stmt = $conn->prepare("INSERT INTO laporan (nama, total_nilai) VALUES (?, ?) 
                            ON DUPLICATE KEY UPDATE total_nilai = ?");
    $stmt->bind_param("sdd", $alternative['name'], $total_score, $total_score);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
header("Location: laporan.php");
exit();
?>
