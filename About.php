<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Repository</title>
    
    <!--boststrap 5 CND -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
     rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous">
    <!--boststrap 5 js bundle CND -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
     integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
     crossorigin="anonymous"></script>

    <link rel="stylesheet" href="style.css">
</head>
<body style="background-color: #fbfbfb;">

  <div class ="container">
  <nav class="navbar navbar-expand-lg navbar-dark custom-navbar">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Digital Book Repository</a>
    <button class="navbar-toggler"
     type="button"
     data-bs-toggle="collapse" 
     data-bs-target="#navbarNav"
     aria-controls="navbarNav" 
     aria-expanded="false" 
     aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" 
             aria-current="page"
             href="index.php">Books</a>
        </li>
        <li class="nav-item">
          <a class="nav-link"
           href="contact.php">contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link"
             href="About.php">About</a>
        </li>
        <li class="nav-item">
            <?php if (isset($_SESSION['user_id'])) {
                ?>
          <a class="nav-link"
           href="admin.php">Admin</a>

          <?php  }else{ ?>
          <a class="nav-link"
           href="login.php">Login</a>
           <?php  } ?>
        </li>
      </ul>
    </div>
  </div>
</nav>
<!-- About us -->
<div class="container my-5">
    <div class="text-center mb-5">
        <h2 class="display-5 fw-bold text-primary">About Digital Book Repository</h2>
        <p class="lead text-secondary">Bridging the gap between knowledge and readers.</p>
        <hr class="mx-auto" style="width: 100px; height: 3px; background-color: #0d6efd;">
    </div>

    <div class="row align-items-center g-5">
        <div class="col-lg-6">
            <img src="img/about-img.png" 
                 class="img-fluid rounded-3 shadow" 
                 alt="Library" 
                 onerror="this.src='https:images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&q=80&w=800'">
        </div>

        <div class="col-lg-6">
            <h3 class="h4 mb-3">WELCOME!!</h3>
            <p class="text-muted">
                Welcome to <b>Digital Book Repository (DBR)</b>. We aim to make literature easily available to 
                students, researchers, and book lovers, completely free of charge. We believe in the power of 
                education and strive to remove barriers to accessible reading.
            </p>

            <div class="row mt-4">
                <div class="col-sm-6 mb-3">
                    <div class="p-3 border-start border-primary border-4 bg-white shadow-sm">
                        <h5 class="h6 mb-1">Search & Browse</h5>
                        <p class="small mb-0 text-muted">Find books by Title, Author, or Category.</p>
                    </div>
                </div>
                <div class="col-sm-6 mb-3">
                    <div class="p-3 border-start border-success border-4 bg-white shadow-sm">
                        <h5 class="h6 mb-1">Free Access</h5>
                        <p class="small mb-0 text-muted">Read online or download for offline use.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- Three feature section -->
   <div class="row mt-5 g-4 text-center">
    <div class="col-md-4">
        <div class="p-4 bg-white shadow-sm rounded-3 border-bottom border-primary border-5">
            <h2 class="fw-bold text-primary">Free</h2>
            <p class="text-muted mb-0">No Subscription Fees</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-4 bg-white shadow-sm rounded-3 border-bottom border-success border-5">
            <h2 class="fw-bold text-success">24/7</h2>
            <p class="text-muted mb-0">Read Online or Offline</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-4 bg-white shadow-sm rounded-3 border-bottom border-info border-5">
            <h2 class="fw-bold text-info">Global</h2>
            <p class="text-muted mb-0">Education for Everyone</p>
        </div>
    </div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>