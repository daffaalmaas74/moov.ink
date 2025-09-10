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

    // Query untuk mengambil data admin berdasarkan username
    $sql = "SELECT * FROM admin WHERE username = '$username'";
    $result = mysqli_query($koneksi, $sql);
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $stored_password = $row['password'];

        // Memeriksa apakah password yang disimpan adalah hash atau bukan
        if (password_verify($password, $stored_password) || $password == $stored_password) {
            $_SESSION['admin_user'] = $username;
            header("Location: verification.php");
            exit;
        } else {
            echo "<script>alert('Password Admin Salah.');
            window.location.href = 'login_admin.php';
            </script>";
        }
    } else {
        echo "<script>alert('Username atau Password Admin Salah.');
        window.location.href = 'login_admin.php';
        </script>";
    }
}

mysqli_close($koneksi);
?>
