<?php
session_start();

// Contoh saat login.php (login sukses)

// Periksa apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Koneksi ke database
include 'config.php';

// Ambil kriteria
define('CRITERIA_QUERY', "SELECT * FROM saw_criterias");
$result_criteria = $conn->query(CRITERIA_QUERY);

$criterias = [];
if ($result_criteria->num_rows > 0) {
    while ($row = $result_criteria->fetch_assoc()) {
        $criterias[] = $row;
    }
}

// Ambil alternatif (ubah dari data_alternatif ke saw_alternatives)
define('ALTERNATIVE_QUERY', "SELECT * FROM saw_alternatives");
$result_alternative = $conn->query(ALTERNATIVE_QUERY);

$alternatives = [];
if ($result_alternative->num_rows > 0) {
    while ($row = $result_alternative->fetch_assoc()) {
        $alternatives[] = $row;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Nilai</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            min-height: 100vh;
            flex-direction: column;
            font-family: Arial, sans-serif;
        }

        .container {
            display: flex;
            flex: 1;
        }
        body {
            margin: 0;
            padding: 0;
            display: flex;
            min-height: 100vh;
            flex-direction: column;
            font-family: Arial, sans-serif;
        }

        .container {
            display: flex;
            flex: 1;
        }

                /* SIDEBAR */
                .sidebar {
            width: 250px;
            height: auto;
            background: linear-gradient(180deg, #4a47a3, #6a1b9a); /* Gradasi biru ke ungu */
            color: #fff;
            padding: 20px;
        }

        .sidebar h2 {
            font-size: 20px;
            margin-bottom: 20px;
            text-align: center;
        }

        .sidebar .menu-item {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar .menu-item li {
            margin-bottom: 15px;
            width: 100%;
        }

        .sidebar .menu-item a {
            text-decoration: none;
            color: #fff;
            display: flex;
            align-items: center;
            padding: 10px;
            border-radius: 5px;
            transition: 0.3s;
            width: 90%;
            background: transparent;
        }

        .sidebar .menu-item a:hover,
        .sidebar .menu-item li.active {
            background: #6a67ce;
            border-radius: 8px;
        }

        .submenu {
            display: none;
            list-style: none;
            padding: 5px;
            background:transparent;
            border-radius: 5px;
        }

        .submenu a {
            display: block;
            padding: 10px 15px;
            color: white;
            background: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 5px;
            transition: background 0.3s ease, color 0.3s ease;
        }

        .submenu a:hover {
            background-color: #dcdcdc;
        }

        .menu-item.active .submenu {
            display: block;
        }

        .main-content {
            flex: 1;
            background: #f6f8ff;
            padding: 20px;
        }

        #dashboard-title {
            font-size: 24px;
            color: #34495e;
            text-align: center;
            margin-bottom: 20px;
        }
/* HEADER CONTAINER */
.header {
    background: linear-gradient(10deg, #4a47a3, #6a1b9a); /* Gradasi biru ke ungu */
    padding: 15px 25px;
    color: #fff;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    position: relative;
}

/* USER INFO */
.user-info {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    position: relative;
}

.username {
    font-weight: bold;
    font-size: 16px;
}

/* DROPDOWN MENU */
.header-submenu {
    list-style: none;
    margin: 0;
    padding: 10px 0;
    position: absolute;
    right: 0;
    top: 100%;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    display: none;
    min-width: 160px;
    z-index: 999;
}

.header-submenu li {
    padding: 10px 20px;
}

.header-submenu li a {
    text-decoration: none;
    color: #333;
    display: block;
    font-size: 14px;
    transition: background 0.3s ease, color 0.3s ease;
}

.header-submenu li:hover {
    background-color: #f0f0f0;
}

.header-submenu li a:hover {
    color: #4a90e2;
}

.header-submenu li a {
    display: flex;
    align-items: center;
    gap: 30px; /* Spasi antara ikon dan teks */
    padding: 10px 20px;
    text-decoration: none;
    color: #333;
    font-size: 14px;
    transition: background 0.3s ease, color 0.3s ease;
}

.header-submenu li a img {
    width: 18px;
    height: 18px;
}

.header-submenu li:hover {
    background-color: #f0f0f0;
}

.header-submenu li a:hover {
    color: #4a90e2;
}

    .main-content {
        flex: 1;
        background: #f6f8ff;
        padding: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .main-content h1 {
        font-size: 30px;
        color: #333;
        margin-bottom: 20px;
    }
    .criteria-table {
        width: 80%;
        border-collapse: collapse;
        background-color: #fff;
        text-align: left;
        box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
        margin: 0 auto; /* Center the table */
    }
    .criteria-table th, .criteria-table td {
        border: 1px solid #ddd;
        padding: 10px;
    }
    .criteria-table th {
        background-color: #4a47a3;
        color: white;
    }
    .criteria-table td input, 
    .criteria-table td select {
        width: 100%;
        padding: 5px;
        border: 1px solid #ccc;
        border-radius: 3px;
        font-size: 14px;
    }
    .criteria-table td select:focus, 
    .criteria-table td input:focus {
        outline: none;
        border-color: #4a47a3;
    }
    
    .submit-btn {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 20px;
        padding: 10px 20px;
        background-color: #4a47a3;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        transition: background-color 0.3s ease;
        margin: 20px auto;
    }
    .submit-btn:hover {
        background-color: #6a67ce;
    }
    /* Pastikan menu utama memiliki lebar penuh */
.sidebar .menu-item li {
    width: 100%;
}

/* Perbaiki styling menu aktif */
.sidebar .menu-item li.active {
    background-color: #6a67ce; /* Warna latar saat aktif */
    border-radius: 8px;
    width: 100%;
}

.sidebar .menu-item li.active a {
    color: white !important; /* Warna teks tetap putih */
    display: block;
    width: 100%;
    padding: 12px 16px;
    background: none; /* Pastikan tidak ada background override */
}

.sidebar .menu-item li.active img {
    filter: brightness(1.5); /* Menyesuaikan ikon saat aktif */
}

</style>

<body>
 
<?php include 'header.php'; ?>

<div class="container">
    <?php include 'sidebar.php'; ?>

        <div class="main-content">
        <h2>Daftar Kriteria</h2>
<table class="criteria-table">
    <thead>
        <tr>
            <th>Nama Kriteria</th>
            <th>Deskripsi</th>
            <th>Atribut</th>
            <th>Bobot</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($criterias as $criteria): ?>
            <tr>
                <td><?= htmlspecialchars($criteria['criteria'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?= htmlspecialchars($criteria['description'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?= ucfirst(htmlspecialchars($criteria['attribute'], ENT_QUOTES, 'UTF-8')); ?></td>
                <td><?= htmlspecialchars($criteria['weight'], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h1>Input Nilai</h1>
<form action="simpan.php" method="post">
    <table class="criteria-table">
        <thead>
            <tr>
                <th>Supplier</th>
                <?php foreach ($criterias as $criteria): ?>
                    <th>
                        <?= htmlspecialchars($criteria['criteria'], ENT_QUOTES, 'UTF-8'); ?> 
                        (<?= ucfirst($criteria['attribute']); ?>, Bobot: <?= $criteria['weight']; ?>)
                    </th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($alternatives as $alternative): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($alternative['name'], ENT_QUOTES, 'UTF-8'); ?>
                        <input type="hidden" name="id_alternative[]" value="<?= $alternative['id_alternative']; ?>">
                    </td>
                    <?php foreach ($criterias as $criteria): ?>
    <td>
        <select name="nilai[<?= $alternative['id_alternative']; ?>][<?= $criteria['id_criteria']; ?>]" required>
            <?php if (strtolower($criteria['attribute']) === 'benefit'): ?>
                <!-- Untuk kriteria benefit, nilai lebih besar lebih baik -->
                <option value="3">Sangat Baik</option>
                <option value="2">Baik</option>
                <option value="1">Kurang Baik</option>
            <?php else: ?>
                <!-- Untuk kriteria cost, nilai lebih kecil lebih baik -->
                <option value="3">Sangat Baik</option>
                <option value="2">Baik</option>
                <option value="1">Kurang Baik</option>
            <?php endif; ?>
        </select>
    </td>
<?php endforeach; ?>

                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="submit-btn-container">
        <button type="submit" class="submit-btn">Simpan Data Nilai</button>
    </div>
</form>

<!-- Tabel untuk menampilkan nilai crisp yang telah disimpan -->
<h2>Nilai yang Telah Disimpan</h2>
<table class="criteria-table">
    <thead>
        <tr>
            <th>Supplier</th>
            <?php foreach ($criterias as $criteria): ?>
                <th><?= htmlspecialchars($criteria['criteria'], ENT_QUOTES, 'UTF-8'); ?></th>
            <?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = "SELECT a.name AS alternative, e.id_criteria, e.value 
                  FROM saw_evaluations e 
                  JOIN saw_alternatives a ON e.id_alternative = a.id_alternative 
                  ORDER BY a.id_alternative, e.id_criteria";
        $result = $conn->query($query);

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[$row['alternative']][$row['id_criteria']] = $row['value'];
        }

        if (!empty($data)):
            foreach ($data as $alternative => $values): ?>
                <tr>
                    <td><?= htmlspecialchars($alternative); ?></td>
                    <?php foreach ($criterias as $criteria): ?>
                        <td><?= $values[$criteria['id_criteria']] ?? '-'; ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach;
        else: ?>
            <tr><td colspan="<?= count($criterias) + 1; ?>" align="center">Tidak ada data tersimpan</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- Tombol Hitung Semua -->
<div class="submit-btn-container">
    <form action="proses.php" method="post">
        <button type="submit" class="submit-btn">Hitung</button>
    </form>
</div>
<!-- Tombol Hapus Semua -->
<!-- Tombol Hapus Semua -->
<div class="submit-btn-container">
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <form action="hapus.php" method="post" onsubmit="return confirm('Yakin ingin menghapus semua data?');">
            <button type="submit" name="hapus_semua" class="submit-btn">Hapus Semua Nilai</button>
        </form>
    <?php else: ?>
        <button class="submit-btn" onclick="alert('Maaf, akses terbatas.'); return false;">Hapus Semua Nilai</button>
    <?php endif; ?>
</div>

        </div>

    </div>
    <script>
document.addEventListener("DOMContentLoaded", function () {
    let dropdowns = document.querySelectorAll(".dropdown > a");

    dropdowns.forEach(function (dropdown) {
        dropdown.addEventListener("click", function (event) {
            event.preventDefault(); // Mencegah link navigasi default

            let submenu = this.nextElementSibling; // Ambil submenu terkait
            let parentLi = this.closest("li"); // Ambil elemen li parent

            // Tutup semua submenu yang lain sebelum membuka yang baru
            document.querySelectorAll(".submenu").forEach(function (menu) {
                if (menu !== submenu) {
                    menu.style.display = "none";
                }
            });

            // Toggle tampilan submenu
            if (submenu.style.display === "block") {
                submenu.style.display = "none";
            } else {
                submenu.style.display = "block";
            }
        });
    });
});
            // Header dropdown
            const userInfo = document.querySelector('.dropdown-header');
            const headerSubmenu = document.querySelector('.header-submenu');

            userInfo.addEventListener('click', function () {
                headerSubmenu.style.display = headerSubmenu.style.display === 'block' ? 'none' : 'block';
            });

            document.addEventListener('click', function (e) {
                if (!userInfo.contains(e.target)) {
                    headerSubmenu.style.display = 'none';
                }
            });
</script>
</body>
</html>


<?php
// Tutup koneksi database
$conn->close();
?>
