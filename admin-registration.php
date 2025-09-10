<?php
session_start();

$hostname = "localhost";
$user = "root";
$password = "";
$db_name = "administrasi";

// Koneksi ke database
$koneksi = mysqli_connect($hostname, $user, $password, $db_name);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Lakukan validasi tambahan jika diperlukan

    // Query untuk memasukkan admin ke dalam database
    $sql = "INSERT INTO admin (username, password) VALUES ('$username', '$password')";

    if (mysqli_query($koneksi, $sql)) {
        echo "Admin berhasil dibuat.";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
    }
}

mysqli_close($koneksi);
?>
