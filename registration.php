<?php
session_start();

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
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($koneksi, $_POST['confirm_password']);
    $instagram_profile = mysqli_real_escape_string($koneksi, $_POST['instagram_profile']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $domisili = mysqli_real_escape_string($koneksi, $_POST['domisili']);

    // Validasi password dan konfirmasi password
    if ($password !== $confirm_password) {
        echo "<script>
        alert('Password dan konfirmasi password tidak sama.');
        window.location = 'registration.php';
        </script>";
        exit;
    }

    // Hash password sebelum disimpan ke database
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO user (username, email, nama, instagram_profile, telepon, password, domisili) VALUES ('$username', '$email', '$nama', '$instagram_profile', '$telepon', '$hashed_password', '$domisili')";
    if (mysqli_query($koneksi, $sql)) {
        echo "<script>
        alert('Registrasi berhasil. Silakan login.');
        window.location = 'login.php';
        </script>";
    } else {
        echo "<script>
        alert('Error: " . mysqli_error($koneksi) . "');
        window.location = 'registration.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body {
            background: linear-gradient(to right, #F7D1F8, #FCD9D2, #FEEFCB);

            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .card {
            background: #FFFFFF;
            border-radius: 5px;
            box-shadow: 0px 3px 4px rgba(0, 0, 0, 0.40);
            transition: all 0.2s ease-in;
            max-width: 400px;
            width: 100%;
            padding: 20px;
            margin: auto;
            margin-top: 50px;
            margin-bottom: 50px;
        }
        .card h1 {
            text-align: center;
            color: #621E80;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.4);
            margin-bottom: 20px;
        }
        .form-group label {
            font-weight: bold;
        }
        .btn-primary {
            background-color: #621E80;
            border: none;
        }
        .btn-primary:hover {
            background-color: #E88F4A;
        }
        .login-link {
            margin-top: 10px;
            text-align: center;
        }
        .login-link a {
            color: #621E80;
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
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
      position: fixed; /* Ubah menjadi fixed agar tetap di bagian bawah */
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
          <a class="nav-link" href="index.php">HOME</a>
        </li>
        <li class="nav-item active">
          <a class="nav-link" href="gallery.php">GALLERY</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="login.php">LOGIN</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="contact.php">CONTACT</a>
        </li>
      </ul>
    </div>
  </nav>

    <div class="card">
        <h1 class="text-center">Registration</h1>
        <form action="" method="POST">

            <div class="form-group">
                <label for="nama">Name</label>
                <input type="text" name="nama" class="form-control" id="nama" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" class="form-control" id="email" required>
            </div>

            <div class="form-group">
                <label for="instagram_profile">Instagram Account</label>
                <input type="text" name="instagram_profile" class="form-control" id="instagram_profile" required>
            </div>

            <div class="form-group">
                <label for="telepon">Phone Number</label>
                <input type="text" name="telepon" class="form-control" id="telepon" required>
            </div>
            <div class="form-group">
                <label for="domisili">Domicile</label>
                <input type="text" name="domisili" class="form-control" id="domisili" required>
                <small class = "form-text text-muted">Enter the name of the city you live in</small>
                <small class="form-text text-muted">Ex : Jakarta</small>
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" class="form-control" id="username" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" class="form-control" id="password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" id="confirm_password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Register</button>
            <div class="login-link">
                <p>Already have an account? <a href="login.php">Login</a></p>
            </div>
        </form>
    </div>

    

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  
</body>
</html>
