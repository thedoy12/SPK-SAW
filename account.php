<?php
session_start();
require 'config.php'; // Koneksi ke database

// Periksa apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Ambil data pengguna dari database
$username = $_SESSION['username'];
$query = $conn->prepare("SELECT * FROM saw_users WHERE username = ?");
$query->bind_param("s", $username);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();

// Periksa apakah data pengguna ditemukan
if (!$user) {
    echo "<script>alert('User tidak ditemukan di database!'); window.location='login.php';</script>";
    exit();
}

// Tangani perubahan username
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_username'])) {
    $new_username = trim($_POST['new_username']);

    // Pastikan username baru tidak kosong
    if (!empty($new_username)) {
        $updateQuery = $conn->prepare("UPDATE saw_users SET username = ? WHERE username = ?");
        $updateQuery->bind_param("ss", $new_username, $username);
        
        if ($updateQuery->execute()) {
            $_SESSION['username'] = $new_username; // Perbarui sesi
            echo "<script>alert('Username berhasil diperbarui!'); window.location='account.php';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui username!');</script>";
        }
    } else {
        echo "<script>alert('Username baru tidak boleh kosong!');</script>";
    }
}

// Tangani perubahan password
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_password'])) {
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Verifikasi password lama
    if (password_verify($old_password, $user['password'])) {
        if ($new_password === $confirm_password) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $updatePassQuery = $conn->prepare("UPDATE saw_users SET password = ? WHERE username = ?");
            $updatePassQuery->bind_param("ss", $hashed_password, $username);
            
            if ($updatePassQuery->execute()) {
                echo "<script>alert('Password berhasil diperbarui!'); window.location='account.php';</script>";
            } else {
                echo "<script>alert('Gagal memperbarui password!');</script>";
            }
        } else {
            echo "<script>alert('Konfirmasi password tidak cocok!');</script>";
        }
    } else {
        echo "<script>alert('Password lama salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Akun - SPK Supplier Biji Kopi</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<style> 
/* ====== GLOBAL STYLES ====== */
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


/* SHOW DROPDOWN ON HOVER */
.dropdown-header:hover .header-submenu {
    display: block;
}

/* ====== MAIN CONTENT ====== */
.main-content {
        flex: 1;
        background: #f6f8ff;
        padding: 20px;
    }

.main-content h1 {
    font-size: 24px;
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}
.main-content h2 {
    font-size: 24px;
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}
.main-content p {
    font-size: 24px;
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}
/* ====== FORM STYLES ====== */
.form-wrapper {
    display: flex;
    flex-direction: column;
    gap: 30px;
    margin-top: 30px;
    width: 80%;
}

/* Diperluas dari max-width ke lebar penuh konten utama */
.form-card {
    background: #ecf0f1;
    padding: 30px 40px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    width: 90%;
    max-width: none;
}

/* Tambahan agar form mengikuti kontainer utama */
.main-content .form-wrapper {
    width: 100%;
}

/* Gaya heading form tetap */
.form-card h3 {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #4a47a3;
    margin-bottom: 20px;
    font-size: 20px;
}

/* Label */
.form-card label {
    font-weight: 600;
    margin-bottom: 8px;
    display: block;
    color: #333;
}

/* Input field */
.form-card input {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 15px;
    border: 1px solid #bbb;
    border-radius: 6px;
    font-size: 14px;
}

/* Tombol submit */
.form-card button {
    background-color: #4a47a3;
    color: #fff;
    padding: 12px;
    border: none;
    border-radius: 6px;
    width: 100%;
    font-size: 15px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.form-card button:hover {
    background-color: #6a67ce;
}

/* Responsive layout */
@media (max-width: 768px) {
    .form-card {
        padding: 20px;
    }

    .form-wrapper {
        gap: 20px;
    }
}

/* ====== RESPONSIVE DESIGN ====== */
@media screen and (max-width: 768px) {
    .container {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
        padding: 15px;
        text-align: center;
    }

    .main-content {
        margin: 10px;
        padding: 20px;
    }

    form {
        width: 90%;
    }
}
.btn {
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
        width: 50%;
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
        <div class="form-wrapper">
    <div class="form-card">
        <h3><img src="https://img.icons8.com/material-sharp/20/4a47a3/user.png"/> Ganti Username</h3>
        <form method="POST">
            <label for="new_username">Username Baru</label>
            <input type="text" name="new_username" id="new_username" required>
            <button type="submit" name="update_username">Update Username</button>
        </form>
    </div>

    <div class="form-card">
        <h3><img src="https://img.icons8.com/material-sharp/20/4a47a3/lock--v1.png"/> Ganti Password</h3>
        <form method="POST">
            <label for="old_password">Password Lama</label>
            <input type="password" name="old_password" id="old_password" required>

            <label for="new_password">Password Baru</label>
            <input type="password" name="new_password" id="new_password" required>

            <label for="confirm_password">Konfirmasi Password Baru</label>
            <input type="password" name="confirm_password" id="confirm_password" required>

            <button type="submit" name="update_password">Update Password</button>
        </form>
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
