<?php
session_start();
include 'config.php'; // Koneksi ke database

// Cek apakah user memiliki akses admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo "<script>
        alert('Anda tidak memiliki akses ke halaman ini!');
        window.location.href = 'account.php';
    </script>";
    exit();
}

// Hapus User
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // Gunakan prepared statement untuk keamanan
    $deleteQuery = $conn->prepare("DELETE FROM saw_users WHERE id_user = ?");
    $deleteQuery->bind_param("i", $id);
    $deleteQuery->execute();

    header("Location: data_user.php");
    exit();
}

// Ambil data user untuk ditampilkan dalam tabel
$query = "SELECT * FROM saw_users";
$result = $conn->query($query);

// Ambil data user yang akan diedit
$editUser = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];

    $queryEdit = $conn->prepare("SELECT * FROM saw_users WHERE id_user = ?");
    $queryEdit->bind_param("i", $id);
    $queryEdit->execute();
    $resultEdit = $queryEdit->get_result();

    if ($resultEdit->num_rows > 0) {
        $editUser = $resultEdit->fetch_assoc();
    }
}

// Simpan perubahan setelah edit
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $id = $_POST['id'];
    $username = $_POST['username'];
    
    // Jika password baru diisi, update juga password
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $updateQuery = $conn->prepare("UPDATE saw_users SET username = ?, password = ? WHERE id_user = ?");
        $updateQuery->bind_param("ssi", $username, $password, $id);
    } else {
        $updateQuery = $conn->prepare("UPDATE saw_users SET username = ? WHERE id_user = ?");
        $updateQuery->bind_param("si", $username, $id);
    }

    $updateQuery->execute();
    header("Location: data_user.php");
    exit();
}

// Tambah User Baru
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tambah'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $insertQuery = $conn->prepare("INSERT INTO saw_users (username, password, role) VALUES (?, ?, ?)");
    $insertQuery->bind_param("sss", $username, $password, $role);

    if ($insertQuery->execute()) {
        echo "<script>alert('User berhasil ditambahkan!'); window.location.href='data_user.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan user!');</script>";
    }
}

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo "<script>
        alert('Anda tidak memiliki akses ke halaman ini!');
        window.location.href = 'dashboard.php'; // Arahkan ke halaman account setelah OK
    </script>";
    exit();
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Data User</title>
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
    }
    table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    margin-bottom: 20px;
}


table {
    width: 90%;
    border-collapse: collapse;
    background: #fff;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    overflow: hidden;
    margin: 20px auto;
    height: fit-content;
}

table th, table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

table th {
    background-color:#4a47a3;
    color: white;
    text-transform: uppercase;
}

table tr:nth-child(even) {
    background-color: #f9f9f9;
}

table tr:hover {
    background-color: #f1f1f1;
}

a {
    text-decoration: none;
    padding: 5px 10px;
    color: white;
    border-radius: 4px;
}

a[href*='edit'] {
    background-color: #ffc107;
}

a[href*='delete'] {
    background-color: #dc3545;
}

a:hover {
    opacity: 0.8;
}

form {
    width: 100%;
    max-width: 700px;
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    margin: auto;
}

input[type="text"] {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ddd;
    border-radius: 4px;
}

button {
    background-color: #28a745;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

button:hover {
    background-color: #218838;
}
h2 {
    text-align: center;
}

.user-form {
    width: 100%;
    max-width: 800px;
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    margin: auto;
}

.form-title {
    text-align: center;
    font-size: 24px;
    margin-bottom: 15px;
    color: #333;
}

.form-label {
    display: block;
    font-weight: bold;
    margin: 10px 0 5px;
    color: #555;
}

.form-input, .form-select {
    width: 70vh;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
    margin-bottom: 10px;
}

.form-input:focus, .form-select:focus {
    border-color: #007bff;
    outline: none;
}

.form-button {
    width: 100%;
    padding: 8px;
    background-color: #007bff;
    border: none;
    border-radius: 5px;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s;
}

.form-button:hover {
    background-color: #0056b3;
}
input[type="password"], input[type="text"] {
    width: 80%;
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

        <!-- Main content -->
        <div class="main-content" id="dashboard">
    <h1 id="dashboard-title">Daftar User</h1>
        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['id_user'] ?></td>
                <td><?= $row['username'] ?></td>
                <td><?= ucfirst($row['role']) ?></td>
                <td>
                    <a href="data_user.php?edit=<?= $row['id_user'] ?>">Edit</a> | 
                    <a href="data_user.php?delete=<?= $row['id_user'] ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
    </table>
    <?php if ($editUser) { ?>
    <h2 class="form-title">Edit User</h2>
    <form class="user-form" method="POST">
        <input type="hidden" name="id" value="<?= $editUser['id_user'] ?>">

        <label class="form-label">Username:</label>
        <input class="form-input" type="text" name="username" value="<?= $editUser['username'] ?>" required>

        <label class="form-label">Password (kosongkan jika tidak ingin mengubah):</label>
        <div style="display: flex; align-items: center; gap: 10px;">
            <input class="form-input" type="password" name="password" id="password-edit" placeholder="Masukkan password baru jika ingin mengganti">
            <button type="button" onclick="togglePassword('password-edit', this)">👁 Show</button>
        </div>


        <label class="form-label">Role:</label>
        <select class="form-select" name="role">
            <option value="admin" <?= ($editUser['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
            <option value="user" <?= ($editUser['role'] == 'user') ? 'selected' : '' ?>>User</option>
        </select>

        <button class="form-button" type="submit" name="update">Update</button>
    </form>
<?php } ?>

<h2 class="form-title">Tambah User</h2>
<form class="user-form" method="post">
    <label class="form-label">Username:</label>
    <input class="form-input" type="text" name="username" required>

    <label class="form-label">Password:</label>
    <input class="form-input" type="password" name="password" required>

    <label class="form-label">Role:</label>
    <select class="form-select" name="role">
        <option value="admin">Admin</option>
        <option value="user">User</option>
    </select>

    <button class="form-button" type="submit" name="tambah">Tambah</button>
</form>

<script>
function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    if (input.type === "password") {
        input.type = "text";
        button.innerHTML = "🙈 Hide";
    } else {
        input.type = "password";
        button.innerHTML = "👁 Show";
    }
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
</script>
    </div>
</div>
    </div>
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
