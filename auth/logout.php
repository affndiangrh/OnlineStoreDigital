<?php
session_start(); // Mulai session

// Hapus semua data session
session_unset();

// Hancurkan session
session_destroy();

// Redirect ke halaman login atau halaman utama setelah logout
header("Location: login.php");
exit();
?>
