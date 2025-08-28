<div class="sidebar">
    <h2>Menu</h2>
    <ul class="menu-item">
        <li class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
            <a href="dashboard-upt.php">
                <img src="https://img.icons8.com/material-rounded/20/ffffff/dashboard.png" alt="Dashboard Icon" style="margin-right: 10px;">
                Dashboard
            </a>
        </li>
        <li class="dropdown">
            <a href="#">
                <img src="https://img.icons8.com/material-rounded/20/ffffff/document.png" alt="Data Icon" style="margin-right: 10px;">
                Data
            </a>
            <ul class="submenu">
                <li><a href="kriteria.php">Kriteria</a></li>
                <li><a href="manage_supplier.php">Alternatif</a></li>
            </ul>
        </li>
        <li><a href="index.php"><img src="https://img.icons8.com/material-rounded/20/ffffff/add-database.png" style="margin-right:10px;">Input Nilai</a></li>
        <li><a href="data_supplier.php"><img src="https://img.icons8.com/hatch/15/FFFFFF/folders-group.png" style="margin-right:10px;">Data Alternatif</a></li>
        <li><a href="laporan.php"><img src="https://img.icons8.com/material-rounded/20/ffffff/report-card.png" style="margin-right:10px;">Hasil</a></li>
    </ul>
</div>
