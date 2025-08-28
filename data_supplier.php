<?php
session_start();

// Periksa apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Supplier Biji Kopi</title>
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
            font-size: 24px;
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 16px;
            font-family: Arial, sans-serif;
            text-align: left;
            background-color: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .table th, .table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
        }
        .table thead th {
            background-color: #4a47a3;
            color: #fff;
            font-weight: bold;
        }
        .table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .table tbody tr:hover {
            background-color: #f1f1f1;
            cursor: pointer;
        }
        .table tbody td {
            color: #333;
        }
        .button {
            background-color: #4a47a3;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .button:hover {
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
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">
    <?php include 'sidebar.php'; ?>

        <div class="main-content">
            <h1>Data Supplier Biji Kopi</h1>
                        <!-- Form untuk menghapus semua hasil laporan -->
                        <form method="POST" action="">
                    <button type="submit" name="delete_all_alternatives" class="button" onclick="return confirm('Yakin ingin menghapus semua data?');">
                        Hapus Semua Data
                    </button>
                        </form>


            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Supplier</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Memasukkan file config.php untuk koneksi database
                    include 'config.php';

                    
        // Query untuk mengambil data dari tabel saw_alternatives
        $query = "SELECT id_alternative, name FROM saw_alternatives";
        $result = mysqli_query($conn, $query);

        // Mengecek apakah query berhasil
        if (!$result) {
            error_log("Query failed: " . mysqli_error($conn));
            echo "<tr><td colspan='2'>Terjadi kesalahan saat mengambil data.</td></tr>";
        } else {
            // Mengecek apakah data tersedia
            if (mysqli_num_rows($result) > 0) {
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    // Menampilkan data dalam tabel
                    echo "<tr>
                        <td>{$no}</td>
                        <td>" . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . "</td>
                    </tr>";
                    $no++;
                }
            } else {
                echo "<tr><td colspan='2'>Tidak ada data supplier tersedia.</td></tr>";
            }
        }

                    // Cek jika tombol hapus semua data diklik
if (isset($_POST['delete_all_alternatives'])) {
    // Hapus data di saw_evaluations terlebih dahulu
    $delete_evaluations_query = "DELETE FROM saw_evaluations";
    if (mysqli_query($conn, $delete_evaluations_query)) {
        // Jika berhasil, hapus juga di saw_alternatives
        $delete_alternatives_query = "DELETE FROM saw_alternatives";
        if (mysqli_query($conn, $delete_alternatives_query)) {
            echo "<script>alert('Semua data berhasil dihapus!'); window.location.href='data_supplier.php';</script>";
            exit();
        } else {
            echo "<script>alert('Terjadi kesalahan saat menghapus data alternatives.');</script>";
        }
    } else {
        echo "<script>alert('Terjadi kesalahan saat menghapus data evaluations.');</script>";
    }
}

                    // Menutup koneksi
                    mysqli_close($conn);
                    ?>
                    
                    
                </tbody>
            </table>
        </div>
    </div>
    <script>
document.addEventListener("DOMContentLoaded", function () {
    let dropdowns = document.querySelectorAll(".dropdown > a");

    dropdowns.forEach(function (dropdown) {
        dropdown.addEventListener("click", function (event) {
            event.preventDefault(); // Mencegah link default

            let submenu = this.nextElementSibling;

            // Toggle submenu (buka/tutup)
            if (submenu.style.display === "block") {
                submenu.style.display = "none";
            } else {
                // Tutup semua submenu lainnya
                document.querySelectorAll(".submenu").forEach(function (menu) {
                    menu.style.display = "none";
                });

                submenu.style.display = "block";
            }
        });
    });
});
</script>

<script>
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
