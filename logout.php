<?php
session_start();

// Hapus semua session yang ada
session_unset();

// Hancurkan session
session_destroy();

// Alihkan pengguna ke halaman login
header("Location: login.php");
exit();
?>
