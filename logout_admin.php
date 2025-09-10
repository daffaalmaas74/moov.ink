<?php
session_start();

// Menghapus semua variabel sesi
session_unset();

// Menghancurkan sesi
session_destroy();

// Redirect ke halaman login admin
header("Location: login-admin.php");
exit;
?>
