<?php
session_start();
if (!isset($_SESSION['login_user'])) {
    header("Location: login.php");
    exit;
}

// Koneksi ke database
$hostname = "localhost";
$user = "root";
$password = "";
$db_name = "administrasi";

$koneksi = mysqli_connect($hostname, $user, $password, $db_name);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_karya = mysqli_real_escape_string($koneksi, $_POST['nama_karya']);
    $description = mysqli_real_escape_string($koneksi, $_POST['description']);
    $domisili = mysqli_real_escape_string($koneksi, $_POST['domisili']);
    $tahun_pembuatan = (int) $_POST['tahun_pembuatan'];
    $ukuran_gambar = mysqli_real_escape_string($koneksi, $_POST['ukuran_gambar']);
    $file_gambar = $_FILES['file_gambar']['name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($file_gambar);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    // Additional server-side validation for the year
    if ($tahun_pembuatan < 1000 || $tahun_pembuatan > 9999) {
        echo "Tahun pembuatan harus antara 1000 dan 9999.";
        exit;
    }

    // Move uploaded file to the server
    if (move_uploaded_file($_FILES['file_gambar']['tmp_name'], $target_file)) {
        $username = $_SESSION['login_user'];
        $query = "UPDATE user SET nama_karya='$nama_karya', description='$description', domisili='$domisili', tahun_pembuatan='$tahun_pembuatan', ukuran_gambar='$ukuran_gambar', file_gambar='$target_file', telepon='$telepon' WHERE username='$username'";
        if (mysqli_query($koneksi, $query)) {
            header("Location: display.php");
            exit;
        } else {
            echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
        }
    } else {
        echo "Sorry, there was an error uploading your file.";
    }
}
?>
