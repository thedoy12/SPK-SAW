<?php
session_start();
session_regenerate_id(true); // Mencegah session fixation

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SPK Supplier Biji Kopi</title>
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
            background: linear-gradient(180deg, #4a47a3, #6a1b9a);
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            background-color: rgb(0, 107, 179);
            color: white;
            font-size: 1.2rem;
        }

        td {
            background-color: #ecf0f1;
            font-size: 1rem;
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
                <h1 class="-title">Dashboard</h1>

    <div class="spk-welcome-message" style="background-color: #d4edda; padding: 15px; border-radius: 8px; margin-top: 10px; color: #155724;">
        Selamat datang !!!
    </div>

    <div class="spk-dashboard-cards" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px;">
        <a href="kriteria.php" class="spk-card" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 5px solid #00bcd4; text-decoration: none; color: #333;">
            <strong>Data Kriteria (4)</strong>
        </a>
        <a href="data_supplier.php" class="spk-card" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 5px solid #f44336; text-decoration: none; color: #333;">
            <strong>Data Alternatif (9)</strong>
        </a>
        <a href="index.php" class="spk-card" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 5px solid #673ab7; text-decoration: none; color: #333;">
            <strong>Data Perhitungan</strong>
        </a>
        <a href="laporan.php" class="spk-card" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 5px solid #ffb300; text-decoration: none; color: #333;">
            <strong>Data Hasil Akhir (9)</strong>
        </a>
    </div>
    </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Sidebar dropdown
            let dropdowns = document.querySelectorAll(".dropdown > a");
            dropdowns.forEach(function (dropdown) {
                dropdown.addEventListener("click", function (event) {
                    event.preventDefault();
                    let submenu = this.nextElementSibling;
                    document.querySelectorAll(".submenu").forEach(function (menu) {
                        if (menu !== submenu) {
                            menu.style.display = "none";
                        }
                    });
                    submenu.style.display = submenu.style.display === "block" ? "none" : "block";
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
        });
    </script>
</body>
</html>
