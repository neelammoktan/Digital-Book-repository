<?php
session_start();
if (!isset($_GET['key']) || empty($_GET['key'])) {
    header("Location: index.php");
    exit();
}
$key = $_GET['key'];

#database connection file
include "db_conn.php";

# Books helper function
include "func_book.php";
$books = search_books($conn, $key);

# authors helper function
include "func_author.php";
$authors = get_all_author($conn);

# Categories helper function
include "func_category.php";
$categories = get_all_categories($conn);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Store</title>
    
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
<body>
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
           href="#">contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link"
             href="#">About</a>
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
</nav><br>
Search result for  <b><?= $key?></b>
<div class="d-flex pt-3">
    <?php if ($books == 0) { ?>
    <div class="alert alert-warning p-5 text-center pdf-list" role="alert">
    <img src ="img/notfound.png" width="150"><br>
     Sorry <b><?= $key?></b> Book not found!
    </div>
    <?php }else{ ?>
      <div class="row">
        <?php foreach ($books as $book) { ?>
           <div class="card m-2" style="width: 19rem;">

               <img src ="uploads/cover/<?= $book['cover']?>" 
                    class="card-img-top"> 

                <div class="card-body">
                 <h5 class="card-title"><?= $book['tittle']?></h5>

                 <p class="card-text"> 
                 <i><b>By: <?php foreach($authors as $author){
                    if ($author['id'] == $book['authors_id']) {
                        echo $author['name'];
                        break;
                    }
                    ?>
                    <?php } ?>
                    </b></i><br>   
                 <?= $book['description'] ?>
                 <br><i><b>Category: <?php foreach($categories as $category){
                    if ($category['id'] == $book['category_id']) {
                        echo $category['name'];
                        break;
                    }
                    ?>
                    <?php } ?>
                    </b></i><br>
             
                   </p>

                 <a 
                    href="uploads/file/<?= $book['file']?>"
                    class="btn btn-success">open</a>

                 <a href="uploads/file/<?= $book['file']?>"
                  class="btn btn-primary"
                  download="<?= $book['tittle']?>">download</a>
                  </div>

                </div>
                <?php } ?>
            </div>
        </div>
        <?php } ?>
    </div>
</div>
</body>
</html>