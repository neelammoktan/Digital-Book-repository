<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "db_conn.php";

$msg = "";

if(isset($_POST['send'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    if(empty($name) || empty($email) || empty($message)){
        $msg = "Please fill all fields!";
    }else{
        $sql = "INSERT INTO contact(name,email,message)
                VALUES(:name,:email,:message)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':message' => $message
        ]);
        $msg = "Message sent successfully!";
    }
}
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

<!-- Contact Form -->
<div class="container mt-5" style="max-width:600px; background:white; padding:30px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1);">

<h3 class="mb-4 text-center">Contact Us</h3>

<?php if($msg != "") { ?>
<div class="alert alert-info"><?php echo $msg; ?></div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label class="form-label">Name</label>
<input type="text" name="name" class="form-control" placeholder="Your Name">
</div>

<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" placeholder="Your Email">
</div>

<div class="mb-3">
<label class="form-label">Message</label>
<textarea name="message" class="form-control" rows="5" placeholder="Your Message"></textarea>
</div>

<button type="submit" name="send" class="btn w-100" style="background-color:#001e4d;color:white;">Send Message</button>

</form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>