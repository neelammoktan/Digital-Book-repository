<?php
session_start();

#database connection file
include "db_conn.php";

# Books helper function
include "func_book.php";
$books = get_all_books($conn);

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


<form action = "search.php" 
      method="GET"
      style="width: 100%; max-width: 30rem">

<div class="input-group my-5">
  <input type="text" 
         class="form-control" 
         name="key"
         placeholder="Search Book...." 
         aria-label="Search Book...." 
         aria-describedby="basic-addon2">
  <button class="input-group-text btn btn-primary"
           id="basic-addon2">
           <img src ="img/search-icon.png" width="20">
  </button>
</div>
</form>

<div class="d-flex pt-3">
    <?php if ($books == 0) { ?>
    <div class="alert alert-warning p-5 text-center" role="alert">
    <img src ="img/empty.png" width="100"><br>
          there is no book in the database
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
</body>
</html>