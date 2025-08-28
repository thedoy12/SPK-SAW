<?php
session_start();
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
    <title>Laporan - SPK Supplier Biji Kopi</title>
    <link rel="stylesheet" href="assets/style.css">

    <!-- jsPDF v2.x dan autotable -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            overflow-y: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
        }

        .table th, .table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
        }

        .table thead th {
            background-color: #4a47a3;
            color: #fff;
        }

        .button {
            background-color: #4a47a3;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }

        .button:hover {
            background-color: #6a67ce;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <h1 style="text-align: center;">Laporan - SPK Supplier Biji Kopi</h1>
        <form method="POST" action="">
            <button type="submit" name="delete_all_reports" class="button">Hapus Semua Laporan</button>
        </form>

        <table class="table" id="laporan-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Supplier</th>
                    <th>Total Nilai</th>
                    <th>Hasil Evaluasi</th>
                    <th>Tanggal Perhitungan</th>
                    <th>Peringkat</th>
                </tr>
            </thead>
            <tbody>
            <?php
                include 'config.php';
                $query = "SELECT nama, total_nilai, created_at FROM laporan ORDER BY total_nilai DESC";
                $result = mysqli_query($conn, $query);

                if (!$result) {
                    echo "<tr><td colspan='6'>Terjadi kesalahan saat mengambil data.</td></tr>";
                } else {
                    if (mysqli_num_rows($result) > 0) {
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                            $evaluasi = $row['total_nilai'] >= 0.8 ? "Sangat Baik" :
                                        ($row['total_nilai'] >= 0.6 ? "Baik" : "Kurang Baik");

                            echo "<tr>
                                    <td>{$no}</td>
                                    <td>" . htmlspecialchars($row['nama']) . "</td>
                                    <td>" . number_format($row['total_nilai'], 4) . "</td>
                                    <td>{$evaluasi}</td>
                                    <td>" . date('d-m-Y H:i:s', strtotime($row['created_at'])) . "</td>
                                    <td>Ranking ke-{$no}</td>
                                  </tr>";
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='6'>Belum ada data laporan yang tersedia.</td></tr>";
                    }
                }

                if (isset($_POST['delete_all_reports'])) {
                    $delete_query = "DELETE FROM laporan";
                    if ($conn->query($delete_query) === TRUE) {
                        echo "<script>alert('Semua laporan berhasil dihapus!'); window.location.href='laporan.php';</script>";
                    } else {
                        echo "<script>alert('Terjadi kesalahan saat menghapus laporan.');</script>";
                    }
                }

                mysqli_close($conn);
            ?>
            </tbody>
        </table>

        <button onclick="confirmDownload()" class="button">Unduh PDF</button>
    </div>
</div>

<script>
    function confirmDownload() {
        if (confirm("Apakah Anda ingin mengunduh laporan ini?")) {
            generatePDF();
        } else {
            alert("Unduhan dibatalkan.");
        }
    }

    async function generatePDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('landscape', 'mm', 'a4');

    doc.setFont("helvetica", "bold");
    doc.setFontSize(16);
    doc.text("Laporan - SPK Supplier Biji Kopi", 14, 15);

    doc.autoTable({
        html: '#laporan-table',
        startY: 25,
        styles: { fontSize: 10 },
        headStyles: { fillColor: [74, 71, 163] },
        alternateRowStyles: { fillColor: [240, 240, 240] },
        margin: { top: 20 }
    });

    // Simpan dokumen
    doc.save("laporan.pdf");

    // Tampilkan notifikasi setelah berhasil
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Laporan berhasil diunduh 📄🎉',
        confirmButtonColor: '#4a47a3'
    });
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
