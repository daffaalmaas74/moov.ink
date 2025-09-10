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

// Sorting for Selection
$selection_order = "ASC"; // Default order
if (isset($_GET['selection_sort'])) {
    if ($_GET['selection_sort'] == 'asc') {
        $selection_order = "ASC";
    } elseif ($_GET['selection_sort'] == 'desc') {
        $selection_order = "DESC";
    }
}

// Proses pencarian untuk Selection
$selection_search = "";
if (isset($_POST['selection_search'])) {
    $selection_search = mysqli_real_escape_string($koneksi, $_POST['selection_search']);
}

$selection_query = "SELECT * FROM user WHERE approve = 1";

// Tambahkan kondisi pencarian jika ada input
if (!empty($selection_search)) {
    $selection_query .= " AND (nama LIKE '%$selection_search%' OR nama_karya LIKE '%$selection_search%')";
}

$selection_query .= " ORDER BY id $selection_order";
$selection_result = mysqli_query($koneksi, $selection_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
            font-size: 22px;
            font-family: fantasy;
        }
        .nav-link:hover {
            color: #E88F4A !important;
        }
        /* Custom CSS for card */
        #cards_landscape_wrap-2, #approved_cards_wrap {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .card-flyer {
            border-radius: 5px;
            background: #FFFFFF;
            margin: 10px;
            box-shadow: 0px 3px 4px rgba(0, 0, 0, 0.40);
            transition: all 0.2s ease-in;
            width: 300px;
        }
        .card-flyer:hover {
            background: #fff;
            box-shadow: 0px 15px 26px rgba(0, 0, 0, 0.50);
        }
        .card-flyer .image-box {
            background: #ffffff;
            overflow: hidden;
            box-shadow: 0px 2px 15px rgba(0, 0, 0, 0.50);
            border-radius: 5px;
        }
       .card-flyer .image-box img {
    width: 300px;
    height: 300px;
    object-fit: cover, scale-down;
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
            padding: 15px;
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
            text-align: left;
        }
        .text-box a {
            text-decoration: none;
            color: #E88F4A;
            font-weight: bold;
        }
        .text-box a:hover {
            color: #621E80;
        }
        .sort-buttons {
            text-align: center;
            margin: 20px;
        }
        .sort-buttons a {
            margin: 0 10px;
            text-decoration: none;
            color: #ffffff;
            background-color: #621E80;
            padding: 10px 20px;
            border-radius: 5px;
        }
        .sort-buttons a:hover {
            background-color: #E88F4A;
            color: #621E80;
        }

        .close-search {
    cursor: pointer;
    font-size: 24px; /* Ubah ukuran ikon close */
    margin-left: 10px; /* Berikan margin agar terpisah dari input */
    color: #ccc; /* Ubah warna sesuai kebutuhan */
}


        /* Sidebar */
        .content {
            padding: 20px;
        }
        .content h2{
            text-align: center;
        }


        /* Responsiveness for smaller screens */
        @media (max-width: 768px) {
            .navbar-brand img {
                width: 20%; /* Adjust logo width */
            }

            .sort-buttons {
                margin: 10px 0; /* Adjust margin */
            }

            .sort-buttons a {
                display: block;
                margin: 10px auto; /* Center align buttons */
                width: 80%; /* Make buttons full width */
                max-width: 200px; /* Limit max width */
                padding: 12px 24px; /* Adjust padding */
            }

            .card-flyer {
                width: calc(50% - 20px); /* Two cards per row */
                max-width: 100%; /* Full width on smaller screens */
            }
        }

        /* Responsiveness for smartphones */
        @media (max-width: 576px) {
            .navbar-brand img {
                width: 20%; /* Adjust logo width */
            }

            .sort-buttons a {
                padding: 10px 20px; /* Further adjust padding */
            }

            .card-flyer {
                width: calc(100% - 20px); /* Full width on smaller screens */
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




    <div class="content">
        <h2>Selection</h2>
        <div id="approved_cards_wrap">
            <?php while ($row = mysqli_fetch_assoc($selection_result)) : ?>
                <div class="card-flyer">
                    <div class="image-box">
                        <img src="<?php echo $row['file_gambar']; ?>" alt="Artwork">
                    </div>
                    <div class="text-box">
                        <div class="text-container">
                            <h6><?php echo $row['nama_karya']; ?></h6>
                            <p>ID: <?php echo $row['id']; ?></p>
                            <p>Description: <?php echo $row['description']; ?></p>
                            <?php if ($row['pass'] == 0): ?>
                                <a href="pass.php?id=<?php echo $row['id']; ?>">Pass</a>
                            <?php else: ?>
                                <a href="unpass.php?id=<?php echo $row['id']; ?>" style="color: #000;">Unpass</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>