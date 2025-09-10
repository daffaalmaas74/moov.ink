<?php
session_start();

$hostname = "localhost";
$user = "root";
$password = "";
$db_name = "administrasi";

// Koneksi ke database menggunakan mysqli
$koneksi = mysqli_connect($hostname, $user, $password, $db_name);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Ambil username dari session
$username = $_SESSION['login_user'];

// Memeriksa apakah ID tersedia di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID not provided.");
}

$id = intval($_GET['id']);
$query = "SELECT * FROM user WHERE id = $id";
$result = mysqli_query($koneksi, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    die("User not found.");
}

// Query untuk mengambil data karya yang sudah diupload
$query = "SELECT nama_karya, description, tahun_pembuatan, ukuran_gambar FROM user WHERE username = '$username'";
$result = mysqli_query($koneksi, $query);
$row = mysqli_fetch_assoc($result);

// Tutup koneksi database
mysqli_close($koneksi);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload artwork</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* Custom CSS */
        body {
            background: linear-gradient(to right, #F7D1F8, #FCD9D2, #FEEFCB);
        }
        .card-form {
            max-width: 400px; /* Lebar maksimum card */
            margin: 50px auto;
            background: #FFFFFF;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0px 3px 4px rgba(0, 0, 0, 0.40);
        }

        .card-form h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #621E80;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            font-weight: bold;
            color: #621E80;
        }
        .form-group input[type="text"], 
        .form-group input[type="number"], 
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        .form-group textarea {
            resize: vertical; /* Biar bisa diresize vertikal */
        }
        .btn-update {
            background-color: #621E80; 
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
        }
        .btn-update:hover {
            background-color: #E88F4A; 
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
            font-size: 22px;
            font-family: fantasy;
        }
        .nav-link:hover {
            color: #E88F4A !important;
        }
    </style>
</head>
<body>


    <nav class="navbar navbar-expand-lg navbar-dark">
    <a class="navbar-brand" href="#"><img src="img/logo.png" alt="Logo"></a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item active">
                <a class="nav-link" href="upload.php?id=<?php echo $id; ?>">UPLOAD</a>
            </li>
            <li class="nav-item active">
                <a class="nav-link" href="edit_account.php?id=<?php echo $id; ?>">EDIT ACCOUNT</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="display.php?id=<?php echo $id; ?>">DISPLAY</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="logout.php">LOGOUT</a>
            </li>
        </ul>
    </div>
</nav>

    <div class="container">
        <div class="card-form">
            <h1 class="text-center">Upload</h1>
            <form action="update_process.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nama_karya">Artwork Name:</label>
                    <input type="text" id="nama_karya" name="nama_karya" value="<?php echo isset($row['nama_karya']) ? $row['nama_karya'] : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea id="description" name="description" rows="5" required><?php echo isset($row['description']) ? $row['description'] : ''; ?></textarea>
                </div>
                <div class="form-group">
                    <label for="tahun_pembuatan">Year Production:</label>
                    <input type="number" id="tahun_pembuatan" name="tahun_pembuatan" value="<?php echo isset($row['tahun_pembuatan']) ? $row['tahun_pembuatan'] : ''; ?>" maxlength="4" required>
                    <small class="form-text text-muted">Ex : 2020</small>
                </div>
                <div class="form-group">
                    <label for="ukuran_gambar">Artwork Size:</label>
                    <input type="text" id="ukuran_gambar" name="ukuran_gambar" value="<?php echo isset($row['ukuran_gambar']) ? $row['ukuran_gambar'] : ''; ?>" required>
                    <small class="form-text text-muted">Ex : 30x30cm or 30x30m</small>
                </div>
                <div class="form-group">
                    <label for="file_gambar">Artwork File::</label>
                    <input type="file" id="file_gambar" name="file_gambar">
                </div>
                <button type="submit" class="btn btn-update">UPLOAD</button>
            </form>
        </div>
    </div>
</body>
</html>
