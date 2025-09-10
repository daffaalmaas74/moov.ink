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

$query = "SELECT id, nama, username, email, telepon, instagram_profile, domisili FROM user";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Account</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #F7D1F8, #FCD9D2, #FEEFCB);
            height: 100vh;
        }
        .card {
            max-width: 1200px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            margin: auto;
            margin-top: 50px;
            overflow-x: auto; /* Scroll horizontal jika tabel terlalu lebar */
        }
        table {
            width: 100%;
            border-collapse: collapse; /* Menyatukan border tabel */
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            white-space: nowrap; /* Mencegah teks agar tidak membungkus */
        }
        th {
            background-color: #621E80;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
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
        @media (max-width: 768px) {
            .nav-link {
                font-size: 18px;
            }
            .card {
                padding: 15px;
                margin-top: 20px;
            }
            th, td {
                padding: 8px;
                font-size: 14px;
            }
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
                        <a class="nav-link" href="view_users_admin.php">Users Account</a>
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
        <h2 class="text-center mb-4">User Data</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th>Instagram Account</th>
                    <th>Domicile</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama']); ?></td>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['telepon']); ?></td>
                        <td><?php echo htmlspecialchars($row['instagram_profile']); ?></td>
                        <td><?php echo htmlspecialchars($row['domisili']); ?></td>
                        <td>
                            <a href="edit_user_account.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                            <a href="delete_user_account.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
mysqli_free_result($result);
mysqli_close($koneksi);
?>
