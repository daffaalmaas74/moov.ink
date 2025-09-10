<?php
$host = 'localhost'; // Ganti dengan host database Anda
$username = 'root'; // Ganti dengan username database Anda
$password = ''; // Ganti dengan password database Anda
$database = 'administrasi'; // Ganti dengan nama database Anda

// Buat koneksi
$koneksi = new mysqli($host, $username, $password, $database);

// Periksa koneksi
if ($koneksi->connect_error) {
    die("Koneksi ke database gagal: " . $koneksi->connect_error);
}

// Query untuk mengambil semua user yang sudah diapprove
$query = "SELECT nama, nama_karya, file_gambar FROM user WHERE approve = 1";

// Eksekusi query
$result = $koneksi->query($query);

// Inisialisasi array untuk menyimpan data pengguna
$users = [];

// Periksa apakah query berhasil dieksekusi
if ($result->num_rows > 0) {
    // Ambil semua baris hasil query
    $users = $result->fetch_all(MYSQLI_ASSOC);
} else {
    echo "Data tidak ditemukan";
}

// Tutup koneksi database
$koneksi->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gallery</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <style>
    /* Custom CSS */
    body {
      font-family: 'Roboto', sans-serif;
      background: linear-gradient(to right, #F7D1F8, #FCD9D2, #FEEFCB);
      background-size: cover;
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

    .card {
      margin: 15px;
      border-radius: 5px;
      box-shadow: 0px 3px 4px rgba(0, 0, 0, 0.40);
      transition: all 0.2s ease-in;
    }

    .card:hover {
      box-shadow: 0px 15px 26px rgba(0, 0, 0, 0.50);
      transition: all 0.2s ease-in;
    }

    .card img {
      height: 200px;
      transition: all .9s ease;
      cursor: pointer;
    }

    .card img:hover {
      opacity: 0.7;
      transform: scale(1.15);
    }

    .card .card-body {
      text-align: center;
    }

    .card .card-title {
      font-size: 18px;
      font-weight: bold;
      text-transform: uppercase;
      font-family: 'Roboto Black', 'sans-serif';
      letter-spacing: 1px;
      color: #E88F4A;
    }

    .card .card-text {
      font-size: 14px;
      letter-spacing: 1px;
      color: #000;
      font-weight: bold;
      font-family: 'Roboto Black', 'sans-serif';
    }



    @media (max-width: 767px) {
      .card img {
        height: 150px;
      }
    }

    @media (max-width: 575px) {
      .card img {
        height: 200px;
      }
    }

    .line {
      border: 2px solid #000000;
      width: 70%;
      margin: 20px auto;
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

  <!-- Card Section -->
  <div class="container mt-5 mb-5">
    <div class="row">
      <?php foreach ($users as $user): ?>
      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="card">
          <img src="<?php echo $user['file_gambar']; ?>" class="card-img-top" alt="<?php echo $user['nama']; ?>" data-toggle="modal" data-target="#imageModal" data-src="<?php echo $user['file_gambar']; ?>">
          <div class="card-body">
            <h5 class="card-title"><?php echo $user['nama_karya']; ?></h5>
            <h6 class="card-text"><?php echo $user['nama']; ?></h6>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Modal for Image -->
  <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="imageModalLabel">Image Preview</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <img id="modalImage" src="" alt="Full Image" class="img-fluid">
        </div>
      </div>
    </div>
  </div>



  <!-- JavaScript -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script>
    // Script to handle the modal image
    $('#imageModal').on('show.bs.modal', function (event) {
      var button = $(event.relatedTarget); // Button that triggered the modal
      var src = button.data('src'); // Extract info from data-* attributes
      var modal = $(this);
      modal.find('.modal-body img').attr('src', src);
    });


  </script>
</body>
</html>
