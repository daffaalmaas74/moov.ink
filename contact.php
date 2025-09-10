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
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
    }

    .wrapper {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    .content {
      flex: 1;
    }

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

    footer {
      background-color: #621E80;
      color: #fff;
      text-align: center;
      padding: 10px;
      position: relative;
      width: 100%;
      bottom: 0;
      margin-top: auto;
    }

    footer a {
      color: #fff;
      margin: 0 10px;
      font-size: 20px; /* Perbesar ukuran icon */
    }

    .contact-info {
      display: block; /* Changed from inline-block to block */
      width: 100%;
      text-align: center;
      margin-bottom: 30px; /* Added margin for spacing between sections */
    }

    .contact-info-icon {
      margin-bottom: 15px;
    }

    .contact-info-item {
      background: #621E80; /* Background color changed to #621E80 */
      padding: 30px 0px;
    }

    .contact-page-sec .contact-page-form h2 {
      color: #071c34;
      text-transform: capitalize;
      font-size: 22px;
      font-weight: 700;
    }

    .contact-page-form .col-md-6.col-sm-6.col-xs-12 {
      padding-left: 0;
    }

    .contact-page-form.contact-form input {
      margin-bottom: 5px;
    }

    .contact-page-form.contact-form textarea {
      height: 110px;
    }

    .contact-page-form.contact-form input[type="submit"] {
      background: #071c34;
      width: 150px;
      border-color: #071c34;
    }

    .contact-info-icon i {
      font-size: 48px;
      color: #fda40b;
    }

    .contact-info-text p {
      margin-bottom: 0px;
    }

    .contact-info-text h2 {
      color: #fff;
      font-size: 22px;
      text-transform: capitalize;
      font-weight: 600;
      margin-bottom: 10px;
    }

    .contact-info-text span {
      color: #fff;
      font-size: 16px;
      display: inline-block;
      width: 100%;
    }

    .contact-page-form input {
      background: #f9f9f9 none repeat scroll 0 0;
      border: 1px solid #f9f9f9;
      margin-bottom: 20px;
      padding: 12px 16px;
      width: 100%;
      border-radius: 4px;
    }

    .contact-page-form .message-input {
      display: inline-block;
      width: 100%;
      padding-left: 0;
    }

    .single-input-field textarea {
      background: #f9f9f9 none repeat scroll 0 0;
      border: 1px solid #f9f9f9;
      width: 100%;
      height: 120px;
      padding: 12px 16px;
      border-radius: 4px;
    }

    .single-input-fieldsbtn input[type="submit"] {
      background: #fda40b none repeat scroll 0 0;
      color: #fff;
      display: inline-block;
      font-weight: 600;
      padding: 10px 0;
      text-transform: capitalize;
      width: 150px;
      margin-top: 20px;
      font-size: 16px;
    }

    .single-input-fieldsbtn input[type="submit"]:hover {
      background: #071c34;
      transition: all 0.4s ease-in-out 0s;
      border-color: #071c34;
    }

    .single-input-field h4 {
      color: #464646;
      text-transform: capitalize;
      font-size: 14px;
    }

    .contact-page-form {
      display: inline-block;
      width: 100%;
      margin-top: 30px;
    }

    .contact-page-map {
      margin-top: 36px;
    }

    .contact-page-form form {
      padding: 20px 15px 0;
    }
  </style>
</head>
<body>
  <div class="wrapper">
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

    <div class="content">
      <section class="contact-page-sec">
        <div class="container" style="margin-top: 40px;">
          <div class="row">
            <div class="col-md-12">
              <div class="contact-info">
                <div class="contact-info-item">
                  <div class="contact-info-icon">
                    <i class="fas fa-map-marked"></i>
                  </div>
                  <div class="contact-info-text">
                    <h2>Address</h2>
                    <span>Jl. Damai 2, Rt 003/06 No. 24, Cilangkap Jakarta Timur</span> 
                    
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-12">
              <div class="contact-info">
                <div class="contact-info-item">
                  <div class="contact-info-icon"></div>
                  <div class="contact-info-text">
                    <h2>Contact</h2>
                    <span>per666erakan@gmail.com</span> 
                    <span>0877-7464-4617</span>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-12">
              <div class="contact-info">
                <div class="contact-info-item">
                  <div class="contact-info-icon">
                    <i class="fas fa-clock"></i>
                  </div>
                  <div class="contact-info-text">
                    <h2>Time</h2>
                    <span>Mon - Fri  09:00 - 20:00</span>
                    <span>Sat - Sun  11:00 am - 22:00</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
    
   
  </div>

  <!-- JavaScript -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  
</body>
</html>
