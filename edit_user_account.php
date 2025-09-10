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

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM user WHERE id = $id";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        $user = mysqli_fetch_assoc($result);
    } else {
        die("Query gagal: " . mysqli_error($koneksi));
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nama = $_POST['nama'] ?? '';
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $telepon = $_POST['telepon'] ?? '';
    $domisili = $_POST['domisili'] ?? '';
    $instagram_profile = $_POST['instagram_profile'] ?? '';

    $query = "UPDATE user SET nama='$nama', username='$username', email='$email', telepon='$telepon', domisili='$domisili', instagram_profile='$instagram_profile' WHERE id=$id";

    if (mysqli_query($koneksi, $query)) {
        header("Location: view_users_admin.php");
        exit;
    } else {
        die("Query gagal: " . mysqli_error($koneksi));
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
            background: linear-gradient(to right, #F7D1F8, #FCD9D2, #FEEFCB);
            height: 100vh;
        }
        .card {
            max-width: 600px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            margin: auto;
            margin-top: 50px;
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

    <div class="card">
        <h2 class="text-center mb-4">Edit User Account</h2>
        <form action="edit_user_account.php?id=<?php echo htmlspecialchars($user['id']); ?>" method="POST">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id']); ?>">
            <div class="form-group">
                <label for="nama">Name:</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
            </div>
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="instagram_profile">Instagram Account</label>
                <input type="text" class="form-control" id="instagram_profile" name="instagram_profile" value="<?php echo htmlspecialchars($user['instagram_profile']); ?>" required>
            </div>
            <div class="form-group">
                <label for="telepon">Phone Number:</label>
                <input type="text" class="form-control" id="telepon" name="telepon" value="<?php echo htmlspecialchars($user['telepon']); ?>" required>
            </div>
            <div class="form-group">
                <label for="domisili">domisili</label>
                <input type="text" class="form-control" id="domisili" name="domisili" value="<?php echo htmlspecialchars($user['domisili']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="view_users_admin.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>

<?php
if (isset($result)) {
    mysqli_free_result($result);
}
mysqli_close($koneksi);
?>
