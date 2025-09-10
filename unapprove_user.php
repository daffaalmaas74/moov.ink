<?php
session_start();
if (!isset($_SESSION['admin_user'])) {
    header("Location: login_admin.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $hostname = "localhost";
    $user = "root";
    $password = "";
    $db_name = "administrasi";

    $koneksi = mysqli_connect($hostname, $user, $password, $db_name);
    if (!$koneksi) {
        die("Koneksi gagal: " . mysqli_connect_error());
    }

    // Update the approve status
    $query = "UPDATE user SET approve = 0 WHERE id = $id";
    if (mysqli_query($koneksi, $query)) {
        header("Location: verification.php");
    } else {
        echo "Error updating record: " . mysqli_error($koneksi);
    }

    mysqli_close($koneksi);
}
?>
