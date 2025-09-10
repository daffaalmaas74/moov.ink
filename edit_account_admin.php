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

// Koneksi ke database
$koneksi = mysqli_connect($hostname, $user, $password, $db_name);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$current_admin = $_SESSION['admin_user'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_username = mysqli_real_escape_string($koneksi, $_POST['new_username']);
    $new_password = mysqli_real_escape_string($koneksi, $_POST['new_password']);
    $update_query = "";
    
    if (!empty($new_username) && !empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_query = "UPDATE admin SET username = '$new_username', password = '$hashed_password' WHERE username = '$current_admin'";
        $_SESSION['admin_user'] = $new_username;
    } elseif (!empty($new_username)) {
        $update_query = "UPDATE admin SET username = '$new_username' WHERE username = '$current_admin'";
        $_SESSION['admin_user'] = $new_username;
    } elseif (!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_query = "UPDATE admin SET password = '$hashed_password' WHERE username = '$current_admin'";
    }

    if (!empty($update_query) && mysqli_query($koneksi, $update_query)) {
        echo "<script>alert('Update successful.');
        window.location.href = 'edit_account_admin.php';
        </script>";
    } else {
        echo "Error updating record: " . mysqli_error($koneksi);
    }
}

mysqli_close($koneksi);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Account Admin</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #F7D1F8, #FCD9D2, #FEEFCB);
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .card {
            max-width: 500px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            margin: auto;
            margin-top: 50px;
        }
        .btn-update {
            background-color: #621E80;
            color: #fff;
            border: none;
        }
        .btn-update:hover {
            background-color: #E88F4A;
        }

        .navbar {
            background: #621E80;
        }
        .navbar-brand img {
            width: 100px;
            max-width: 100%;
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
    <div class="card">
        <h2 class="text-center mb-4">Edit Account Admin</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label for="new_username">Username</label>
                <input type="text" id="new_username" name="new_username" class="form-control" value="<?php echo $current_admin; ?>" required>
            </div>
            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" class="form-control">
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-block btn-update">Update</button>
            </div>
        </form>
    </div>
</body>
</html>
