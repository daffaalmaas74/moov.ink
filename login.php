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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Cari user berdasarkan username
    $query = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $stored_password = $row['password'];
        $user_id = $row['id'];  // Fetch the user ID

        // Verifikasi password
        if (password_verify($password, $stored_password) || $password === $stored_password) {
            $_SESSION['login_user'] = $username;
            $_SESSION['user_id'] = $user_id;  // Store user ID in session

            header("location: upload.php?id=$user_id"); // Redirect to update.php with user ID
            exit;
        } else {
            // Handle login yang tidak valid
            echo "<script>
            alert('Username atau Password Anda salah');
            window.location = 'login.php';
            </script>";
            exit;
        }
    } else {
        // Handle login yang tidak valid
        echo "<script>
        alert('Username atau Password Anda salah');
        window.location = 'login.php';
        </script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        /* Custom CSS */
        body {
            background: linear-gradient(to right, #F7D1F8, #FCD9D2, #FEEFCB);
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: auto;
        }
        .card {
            border-radius: 5px;
            background: #FFFFFF;
            box-shadow: 0px 3px 4px rgba(0, 0, 0, 0.40);
            max-width: 400px;
            width: 100%;
            padding: 20px;
            margin: auto;
            margin-top: 50px;
        }
        .card h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #621E80;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
        }
        .btn-login {
            background-color: #621E80;
            color: #ffffff;
            border: none;
            width: 100%;
        }
        .btn-login:hover {
            background-color: #E88F4A;
        }
        .register-link {
            display: block;
            text-align: center;
            margin-top: 10px;
        }
        .register-link a {
            color: #621E80;
            text-decoration: underline;
        }
        .register-link a:hover {
            color: #E88F4A;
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
            <li class="nav-item">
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
    <h1 class="text-center">Login</h1>
    <form action="" method="POST">
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-login">Login</button>
    </form>
    <div class="register-link">
        <p>Don't have an account? <a href="registration.php">Register</a></p>
    </div>
</div>



<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
