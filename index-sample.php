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
?>

<?php
// Query untuk mengambil 4 user terakhir yang sudah diapprove
$query = "SELECT nama, nama_karya, file_gambar FROM user WHERE approve = 1 ORDER BY id DESC LIMIT 4";

// Eksekusi query
$result = $koneksi->query($query);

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

<html>
<head>
<title>moov.ink</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

<div class='awesomeBG'>

<!-----NavigationBar---->
<section id="nav-bar">
 <nav class="navbar navbar-expand-lg navbar-dark">
  <a class="navbar-brand" href="#"><img src="img/logo.png"><h3></h3></a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link" href="#top">HOME</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#submission">SUBMISSION</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#gallery">GALLERY</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#top">CONTACT</a>
      </li>
    </ul>
  </div>
</nav>
</section>

<!-- Slider -->
<div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner" style=" "  >
    <div class="carousel-item active">
      <img src="img/banner1.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/banner2.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/banner3.jpg" class="d-block w-100" alt="...">
    </div>
  </div>
</div>

<hr>

<div class="text">
  <p>LAST UPLOADED</p>
</div>

<!-- Topic Cards -->
<div id="cards_landscape_wrap-2">
  <div class="container">
    <div class="row">
      <?php foreach ($users as $user): ?>
        <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3">
          <a href="#">
            <div class="card-flyer">
              <div class="text-box">
                <div class="image-box">
                  <img src="<?php echo $user['file_gambar']; ?>" alt="<?php echo $user['nama']; ?>" />
                </div>
                <div class="text-container">
                  <h6><?php echo $user['nama']; ?></h6>
                  <h6>" <?php echo $user['nama_karya']; ?> "</h6>
                </div>
              </div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<hr>
<!-- Submit Your Artwork Section -->
<div class="container mt-5 mb-5">
  <div class="row">
    <div class="col-md-12 text-center">
      <h2>Submit Your Artwork</h2>
      <p class="lead">We welcome all artists to submit their best works to be featured on our platform. Join our community and share your creativity with the world.</p>
      <a href="#submission" class="btn btn-primary">Submit Now</a>
    </div>
  </div>
</div>



<footer>
  <div class="footerContainer">
    <div class="socialIcons">
      <a href=""><i class="fa-brands fa-facebook"></i></a>
      <a href=""><i class="fa-brands fa-instagram"></i></a>
      <a href=""><i class="fa-brands fa-twitter"></i></a>
      <a href=""><i class="fa-brands fa-google-plus"></i></a>
      <a href=""><i class="fa-brands fa-youtube"></i></a>
    </div>
  </div>
  <div class="footerBottom">
    <p>Copyright &copy;2023; Designed by <span class="designer">Noman</span></p>
  </div>
</footer>

<!------Footer End------>
<script src="js/smooth-scroll.js"></script>
<script>
var scroll = new SmoothScroll('a[href*="#"]');
</script>

</body>
</html>
