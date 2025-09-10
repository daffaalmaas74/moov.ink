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

$username = $_SESSION['login_user'];
$query = "SELECT id, file_gambar, nama_karya, description, tahun_pembuatan, ukuran_gambar FROM user WHERE username = '$username'";
$result = mysqli_query($koneksi, $query);
$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gambar yang Telah Anda Unggah</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body {
            background: linear-gradient(to right, #F7D1F8, #FCD9D2, #FEEFCB);
        }
        #cards_landscape_wrap-2 {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh; 
            padding: 20px;
        }
        .card-flyer {
            border-radius: 5px;
            background: #FFFFFF;
            margin-top: 50px;
            box-shadow: 0px 3px 4px rgba(0, 0, 0, 0.40);
            transition: all 0.2s ease-in;
            max-width: 300px; 
        }
        .card-flyer:hover {
            background: #fff;
            box-shadow: 0px 15px 26px rgba(0, 0, 0, 0.50);
            margin-top: 50px;
        }
        .card-flyer .image-box {
            background: #ffffff;
            overflow: hidden;
            box-shadow: 0px 2px 15px rgba(0, 0, 0, 0.50);
            border-radius: 5px;
        }
        .card-flyer .image-box img {
            transition: all .9s ease; 
            width: 100%;
            height: auto; 
            display: block; 
        }
        .card-flyer:hover .image-box img {
            opacity: 0.7;
            transform: scale(1.15);
        }
        .card-flyer .text-box {
            text-align: center;
        }
        .card-flyer .text-box .text-container {
            padding: 30px 18px;
        }
        .card-flyer .text-box h6 {
            margin-top: 0px;
            margin-bottom: 4px;
            font-size: 18px;
            font-weight: bold;
            color: #621E80;
        }
        .card-flyer .text-box p {
            margin-top: 10px;
            margin-bottom: 10px;
            padding: 0;
            font-size: 14px;
            letter-spacing: 1px;
            color: #000000;
        }
        .text-box a {
            text-decoration: none;
            color: #621E80;
        }
        .text-box a:hover {
            color: #015249;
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

        footer {
            background-color: #621E80;
            color: #fff;
            text-align: center;
            padding: 10px;
            width: 100%;
            bottom: 0;
        }

        footer a {
            color: #fff;
            margin: 0 10px;
            font-size: 20px; /* Perbesar ukuran icon */
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <a class="navbar-brand" href="#"><img src="img/logo.png" alt="Logo"></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item active">
                    <a class="nav-link" href="upload.php?id=<?php echo $row['id']; ?>">UPLOAD</a>
                </li>
                <li class="nav-item active">
                    <a class="nav-link" href="edit_account.php?id=<?php echo $row['id']; ?>">EDIT ACCOUNT</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="display.php?id=<?php echo $row['id']; ?>">DISPLAY</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">LOGOUT</a>
                </li>
            </ul>
        </div>
    </nav>

    <div id="cards_landscape_wrap-2">
        <div class="card-flyer">
            <div class="image-box">
                <img src="<?php echo $row['file_gambar']; ?>" alt="Karya">
            </div>
            <div class="text-box">
                <div class="text-container">
                    <h6><?php echo $row['nama_karya']; ?></h6>
                    <p>Year Production: <?php echo $row['tahun_pembuatan']; ?></p>
                    <p>Artwork Size: <?php echo $row['ukuran_gambar']; ?></p>
                    <p><?php echo $row['description']; ?></p>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Your Website. All rights reserved.</p>
        <a href="https://www.instagram.com" target="_blank" class="fa fa-instagram"></a>
        <a href="mailto:per666erakan@gmail.com" class="fa fa-envelope"></a>
    </footer>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
            // ikon footer
    document.querySelectorAll('footer a').forEach(function(icon) {
      icon.style.fontSize = '30px';
    });
    </script>
</body>
</html>
