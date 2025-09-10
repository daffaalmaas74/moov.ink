<?php
session_start();
if (!isset($_SESSION['admin_user'])) {
    header("Location: login_admin.php");
    exit;
}

$hostname = "localhost";
$user = "root";
$password = "";
$db_name = "administrasi";

$koneksi = mysqli_connect($hostname, $user, $password, $db_name);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$id = $_GET['id'];

$query = "UPDATE user SET pass = 0 WHERE id = '$id'";

if (mysqli_query($koneksi, $query)) {
    header("Location: selection.php"); // Ganti dengan halaman yang sesuai
    exit;
} else {
    echo "Error updating record: " . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>
