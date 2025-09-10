<?php
session_start();
if (!isset($_SESSION['admin_user'])) {
    header("Location: login-admin.php");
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

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query untuk menghapus data dalam kolom yang ditentukan
    $query = "
        UPDATE user 
        SET 
            file_gambar = NULL, 
            description = NULL, 
            nama_karya = NULL, 
            tahun_pembuatan = NULL, 
            ukuran_gambar = NULL, 
            approve = NULL, 
            pass = NULL
        WHERE id = '$id'
    ";

    if (mysqli_query($koneksi, $query)) {
        // Redirect kembali ke halaman admin dashboard setelah menghapus data
        header("Location: verification.php");
        exit;
    } else {
        echo "Error updating record: " . mysqli_error($koneksi);
    }
} else {
    echo "ID user tidak ditemukan.";
}
?>
