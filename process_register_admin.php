<?php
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

    // Hash password sebelum disimpan ke database
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Query untuk menambahkan admin baru
    $query = "INSERT INTO admin (username, password) VALUES ('$username', '$hashed_password')";

    if (mysqli_query($koneksi, $query)) {
        // Redirect ke halaman login admin setelah registrasi berhasil
        header("Location: login_admin.php");
        exit;
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    }
}

mysqli_close($koneksi);
?>
