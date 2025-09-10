<?php
session_start();
if (!isset($_SESSION['login_user'])) {
    header("Location: index.php");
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
    $username = $_SESSION['login_user'];
    $nama_karya = mysqli_real_escape_string($koneksi, $_POST['nama_karya']);
    $description = mysqli_real_escape_string($koneksi, $_POST['description']);
    $domisili = mysqli_real_escape_string($koneksi, $_POST['domisili']);
    $tahun_pembuatan = mysqli_real_escape_string($koneksi, $_POST['tahun_pembuatan']);
    $ukuran_gambar = mysqli_real_escape_string($koneksi, $_POST['ukuran_gambar']);
    
    if (!empty($_FILES["file_gambar"]["name"])) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["file_gambar"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES["file_gambar"]["tmp_name"]);
        if($check === false) {
            echo "File is not an image.";
            exit;
        }

        // Check file size
        if ($_FILES["file_gambar"]["size"] > 5000000) {
            echo "Sorry, your file is too large.";
            exit;
        }

        // Allow certain file formats
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
            echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            exit;
        }

        if (move_uploaded_file($_FILES["file_gambar"]["tmp_name"], $target_file)) {
            $sql = "UPDATE user SET file_gambar='$target_file', nama_karya='$nama_karya', description='$description', domisili='$domisili', tahun_pembuatan='$tahun_pembuatan', ukuran_gambar='$ukuran_gambar' WHERE username='$username'";
        } else {
            echo "Sorry, there was an error uploading your file.";
            exit;
        }
    } else {
        $sql = "UPDATE user SET nama_karya='$nama_karya', description='$description', domisili='$domisili', tahun_pembuatan='$tahun_pembuatan', ukuran_gambar='$ukuran_gambar' WHERE username='$username'";
    }

    if (mysqli_query($koneksi, $sql)) {
        echo "Record updated successfully";
        header("Location: display.php");
    } else {
        echo "Error updating record: " . mysqli_error($koneksi);
    }
}
?>
