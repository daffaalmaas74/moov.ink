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

$row = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $instagram_profile = mysqli_real_escape_string($koneksi, $_POST['instagram_profile']);
    $domisili = mysqli_real_escape_string($koneksi, $_POST['domisili']);
    // Check if new password is provided
    if (!empty($_POST['password'])) {
        $password = mysqli_real_escape_string($koneksi, $_POST['password']);
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $update_query = "UPDATE user SET username='$new_username', nama='$nama', email='$email', telepon='$telepon', password='$hashed_password', instagram_profile='$instagram_profile', domisili='$domisili' WHERE id=$id";
    } else {
        // Use existing hashed password if new password is not provided
        $update_query = "UPDATE user SET username='$new_username', nama='$nama', email='$email', telepon='$telepon', instagram_profile='$instagram_profile' , domisili='$domisili' WHERE id=$id";
    }

    if (mysqli_query($koneksi, $update_query)) {
        $_SESSION['login_user'] = $new_username;
        header("Location: display.php");
        exit;
    } else {
        echo "Error: " . $update_query . "<br>" . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Account</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #F7D1F8, #FCD9D2, #FEEFCB);
            height: 100vh;
        }
        .card {
            border-radius: 5px;
            background: #FFFFFF;
            padding: 20px;
            box-shadow: 0px 3px 4px rgba(0, 0, 0, 0.40);
            max-width: 400px;
            width: 100%;
            margin: auto;
            margin-top: 30px;
        }

        .card h2     {
            text-align: center;
            color: #621E80;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.4);
            margin-bottom: 20px;
        }
        .form-group label {
            font-weight: bold;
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
                    <a class="nav-link" href="upload.php?id=<?php echo $id; ?>">UPLOAD</a>
                </li>
                <li class="nav-item active">
                    <a class="nav-link" href="edit_account.php?id=<?php echo $id; ?>">EDIT ACCOUNT</a>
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

    <div class="card">
        <h2 class="text-center">Edit Account</h2>
        <form action="" method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" value="<?php echo $row['username']; ?>" required>
            </div>
            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $row['nama']; ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo $row['email']; ?>" required>
            </div>

            <div class="form-group">
                <label for="instagram_profile">Instagram Account</label>
                <input type="text" class="form-control" id="instagram_profile" name="instagram_profile" value="<?php echo $row['instagram_profile']; ?>" required>
            </div>

            <div class="form-group">
                <label for="telepon">Phone Number</label>
                <input type="text" class="form-control" id="telepon" name="telepon" value="<?php echo $row['telepon']; ?>" required>
            </div>

            <div class="form-group">
                <label for="domisili">Domicile</label>
                <input type="text" class="form-control" id="domisili" name="domisili" value="<?php echo $row['domisili']; ?>" required>
            </div>

            <div class="form-group">
                <label for="password">New Password</label>
                <input type="password" class="form-control" id="password" name="password">
                <small class="form-text text-muted">Leave blank to keep the current password.</small>
            </div>
            <button type="submit" class="btn btn-primary btn-block" style="background-color: #621E80;">Update Account</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
