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

// Ambil ID user dari parameter URL
$id = $_GET['id'];
$query = "SELECT * FROM user WHERE id = $id";
$result = mysqli_query($koneksi, $query);
$row = mysqli_fetch_assoc($result);

// Proses update data jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_karya = mysqli_real_escape_string($koneksi, $_POST['nama_karya']);
    $description = mysqli_real_escape_string($koneksi, $_POST['description']);
    $tahun_pembuatan = (int) $_POST['tahun_pembuatan'];
    $ukuran_gambar = mysqli_real_escape_string($koneksi, $_POST['ukuran_gambar']);
    $file_gambar = $_FILES['file_gambar']['name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($file_gambar);

    // Additional server-side validation for the year
    if ($tahun_pembuatan < 1000 || $tahun_pembuatan > 9999) {
        echo "Tahun pembuatan harus antara 1000 dan 9999.";
        exit;
    }

    // Move uploaded file to the server if a new file is uploaded
    if (!empty($file_gambar)) {
        if (move_uploaded_file($_FILES['file_gambar']['tmp_name'], $target_file)) {
            $update_query = "UPDATE user SET nama_karya='$nama_karya', description='$description', tahun_pembuatan='$tahun_pembuatan', ukuran_gambar='$ukuran_gambar', file_gambar='$target_file' WHERE id=$id";
            if (mysqli_query($koneksi, $update_query)) {
                header("Location: verification.php");
                exit;
            } else {
                echo "Error: " . $update_query . "<br>" . mysqli_error($koneksi);
            }
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    } else {
        // Update without changing the image file
        $update_query = "UPDATE user SET nama_karya='$nama_karya', description='$description', tahun_pembuatan='$tahun_pembuatan', ukuran_gambar='$ukuran_gambar' WHERE id=$id";
        if (mysqli_query($koneksi, $update_query)) {
            header("Location: verification.php");
            exit;
        } else {
            echo "Error: " . $update_query . "<br>" . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
       body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(to right, #F7D1F8, #FCD9D2, #FEEFCB);
            background-size: cover;
            height: 100vh;
        }
        .navbar {
            background: #621E80;
        }
        .navbar-brand img {
            width: 100px;
        }
        .nav-link {
            color: #fff !important;
            font-weight: 500;
            font-size: 20px;
            font-family: fantasy;
        }
        .nav-link:hover {
            color: #E88F4A !important;
        }
        .form-container {
            background-color: transparent   ;
            border-radius: 5px;
            box-shadow: 0px 3px 4px rgba(0, 0, 0, 0.40);
            padding: 20px;
            margin-bottom: 20px;
             margin-top: 20px;
        }
        .form-container img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
            margin-bottom: 20px;
        .navbar {
      background: #621E80;
    }

    .navbar {
            background: #621E80;
        }
        .navbar-brand img {
            width: 100px;
        }
        .nav-link {
            color: #fff !important;
            font-weight: 500;
            font-size: 20px;
            font-family: fantasy;
        }
        .nav-link:hover {
            color: #E88F4A !important;
        }
            
        
    </style>
</head>
<body>

<section id="nav-bar">
        <nav class="navbar navbar-expand-lg navbar-dark">
            <a class="navbar-brand" href="#"><img src="img/logo.png" alt="Logo"></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="users_account.php">Users Account</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="selection.php">Selection</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="verification.php">Verification</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="edit_account_admin.php">Edit Account</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout_admin.php">Logout</a>
                    </li>
                </ul>
            </div>
        </nav>
    </section>

    <div class="container">
        
        <div class="form-container">
            <h2 style="text-align: center;">Edit User Artwork</h2>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nama_karya">Artwork Name:</label>
                    <input type="text" class="form-control" id="nama_karya" name="nama_karya" value="<?php echo $row['nama_karya']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea class="form-control" id="description" name="description" rows="3" required><?php echo $row['description']; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="tahun_pembuatan">Year Production:</label>
                    <input type="number" class="form-control" id="tahun_pembuatan" name="tahun_pembuatan" value="<?php echo $row['tahun_pembuatan']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="ukuran_gambar">Artwork Size:</label>
                    <input type="text" class="form-control" id="ukuran_gambar" name="ukuran_gambar" value="<?php echo $row['ukuran_gambar']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="file_gambar">Upload File:</label>
                    <input type="file" class="form-control-file" id="file_gambar" name="file_gambar">
                    <img src="<?php echo $row['file_gambar']; ?>" alt="Karya" class="img-fluid">
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>

        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
