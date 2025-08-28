<?php
session_start();

// Periksa apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Koneksi ke database
include 'config.php';

// Ambil data supplier dari database
$query = "SELECT * FROM saw_alternatives";
$result = $conn->query($query);
$suppliers = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $suppliers[] = $row;
    }
}

// Proses penghapusan supplier
if (isset($_GET['delete'])) {
    $id_alternative = intval($_GET['delete']);

    // Mulai transaksi
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("DELETE FROM saw_alternatives WHERE id_alternative = ?");
        $stmt->bind_param("i", $id_alternative);
        $stmt->execute();

        $stmt = $conn->prepare("DELETE FROM saw_alternatives WHERE id_alternative = ?");
        $stmt->bind_param("i", $id_alternative);
        $stmt->execute();

        $conn->commit();
        header("Location: manage_supplier.php");
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        echo "Gagal menghapus data: " . $e->getMessage();
    }
}

// Proses pengeditan atau penambahan supplier
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_alternative = isset($_POST['id_alternative']) ? intval($_POST['id_alternative']) : null;
    $name = trim($_POST['name']);

    if (!empty($name)) {
        if ($id_alternative) {
            $stmt = $conn->prepare("UPDATE saw_alternatives SET name = ? WHERE id_alternative = ?");
            $stmt->bind_param("si", $name, $id_alternative);
        } else {
            $stmt = $conn->prepare("INSERT INTO saw_alternatives (name) VALUES (?)");
            $stmt->bind_param("s", $name);
        }

        if ($stmt->execute()) {
            header("Location: manage_supplier.php");
            exit();
        } else {
            echo "Gagal menyimpan data: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Nama Alternatif tidak boleh kosong.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Alternatif</title>
    <link rel="stylesheet" href="assets/style.css">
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
        }
        .main-content h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        form h2 {
            margin-bottom: 15px;
        }
        form label {
            display: block;
            margin-bottom: 8px;
            color: #333;
        }
        form input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        form button {
            background: #4a47a3;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }
        form button:hover {
            background: #6a67ce;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .table th, .table td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }
        .table thead th {
            background: #4a47a3;
            color: #fff;
        }
        .table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }
        .table tbody tr:hover {
            background: #f1f1f1;
        }
        .table tbody td button {
            background: #ffc107;
            color: #fff;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        .table tbody td button:hover {
            background: #e0a800;
        }
        .table tbody td a {
            color: #fff;
            background: #dc3545;
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
        }
        .table tbody td a:hover {
            background: #c82333;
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
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">
    <?php include 'sidebar.php'; ?>

        <div class="main-content">
            <h1>Kelola Alternatif</h1>

            <form action="" method="post">
                <h2>Tambah/Edit Alternatif</h2>
                <label for="name">Nama Alternatif:</label>
                <input type="text" name="name" id="name" required>

                <input type="hidden" name="id_alternative" id="id_alternative">

                <button type="submit">Simpan</button>
            </form>

            <h2>Daftar Alternatif</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Alternatif</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($suppliers as $index => $supplier): ?>
                        <tr>
                            <td><?= $index + 1; ?></td>
                            <td><?= $supplier['name']; ?></td>
                            <td>
                                <button onclick="editSupplier(<?= $supplier['id_alternative']; ?>, '<?= $supplier['name']; ?>')">Edit</button>
                                <a href="manage_supplier.php?delete=<?= $supplier['id_alternative']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus Alternatif ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function editSupplier(id, name) {
            document.getElementById('id_alternative').value = id;
            document.getElementById('name').value = name;
        }
    </script>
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
