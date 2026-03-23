<?php
session_start();
#if the admin is logged in
if (isset($_SESSION['user_id']) && 
 isset($_SESSION['user_email'])) {
  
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


//print_r($books);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN</title>
    
    <!--boststrap 5 CND -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
     rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous">
    <!--boststrap 5 js bundle CND -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
     integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

   <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class ="container">
     <nav class="navbar navbar-expand-lg navbar-dark custom-navbar">
  <div class="container-fluid">
    <a class="navbar-brand" href="admin.php">Admin</a>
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
          <a class="nav-link " 
             aria-current="page"
             href="index.php">Books</a>
        </li>

        <li class="nav-item">
          <a class="nav-link"
           href="add-book.php">Add Book</a>
        </li>

        <li class="nav-item">
          <a class="nav-link"
             href="add-category.php">Add Category</a>
        </li>

         <li class="nav-item">
          <a class="nav-link"
             href="add-author.php">Add Author</a>
        </li>

        <li class="nav-item">
          <a class="nav-link"
           href="logout.php">Logout</a>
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

 <!-- success message display -->
<?php if (isset($_GET['success'])) { ?>
    <div class="alert alert-success mt-3">
        <?= htmlspecialchars($_GET['success']) ?>
    </div>
<?php } ?>

<?php if (isset($_GET['error'])) { ?>
    <div class="alert alert-danger mt-3">
        <?= htmlspecialchars($_GET['error']) ?>
    </div>
<?php } ?>

<?php if ($books == 0) { ?>
<div class="alert alert-warning p-5 text-center" role="alert">
  <img src ="img/empty.png" width="100"><br>
    there is no book in the database
</div>
<?php } else { ?>

  <!-- list of all Books -->
<h4 class="mt-5">All Books</h4>
<table class="table table-bordered shadow">
<thead>
<tr>
  <th>#</th>
  <th>Title</th>
  <th>Author</th>
  <th>Description</th>
  <th>Category</th>
  <th>Action</th>
</tr>
</thead>
<tbody>
<?php
$i = 0;
foreach ($books as $i => $book) {
  $i++;
  ?>
<tr>
  <td><?= $i ?></td>
  <td>
    <img src="uploads/cover/<?= $book['cover'] ?>" width="100" alt="" >
   
   <a class="link-dark d-block text-center"
    href="uploads/file/<?= $book['file'] ?>">

     <?= $book['tittle'] ?>

    </a>
</td>

  <td>
<?php if ($authors == 0){
  echo "undefined"; 
  }else{
    foreach ($authors as $author) {
      if ($author['id'] == $book['authors_id']) {
        echo $author['name'];
      }
    }
  }
    ?>
</td>

  <td><?= $book['description'] ?></td>
  <td>
<?php if ($categories == 0){
  echo "undefined"; 
  }else{
    foreach ($categories as $category) {
      if ($category['id'] == $book['category_id']) {
        echo $category['name'];
      }
    }
  }
    ?>
  </td>

  <td>
    <a href="Edits/edit-book.php?id=<?=
        $book['id']?>" class="btn btn-sm btn-warning">Edit</a>

<a href="Delete/delete-book.php?id=<?= $book['id']?>" 
   class="btn btn-sm btn-danger"
   onclick="return confirm
   ('Are you sure you want to delete this book?');">
   Delete
</a>
  </td>
</tr>
<?php } ?>
</tbody>
</table>
 <!-- if category is empty this will display -->
<?php } ?>
<?php if ($categories == 0) { ?>
<div class="alert alert-warning p-5 text-center" role="alert">
  <img src ="img/categoryempt.png" width="80"><br>
    There is no category in the database
</div>
<?php } else { ?>

 <!-- list of all categories -->
  <h4 class="mt-5">All Categories</h4>
  <table class="table table-bordered shadow">
<thead>
<tr>
  <th>#</th>
  <th>categories</th>
  <th>Action</th>
</tr>
</thead>
<tbody>
  <?php
  $j = 0;
  foreach ($categories as  $category) { 
    $j++;
  ?>
   
  <tr>
  <td><?= $j?></td>
  <td><?= $category['name'] ?></td>
   <td>
    <a href="Edits/edit-category.php?id=<?=
        $category['id']?>" class="btn btn-warning">Edit</a>

    <a href="Delete/delete-category.php?id=<?= $category['id']?>" 
       class="btn btn-danger">
       Delete
    </a> 

</td>
</tr>
<?php } ?>
</tbody>
  </table>
<!-- If author is empty this will display -->
<?php } ?>
<?php if ($authors == 0) { ?>
    <div class="alert alert-warning p-5 text-center" role="alert">
  <img src ="img/authorempty.png" width="80"><br>
    There is no author in the database
</div>
<?php } else { ?>

 <!-- list of all authors -->
  <h4 class="mt-5">All Authors</h4>
    <table class="table table-bordered shadow">
<thead>
<tr>
  <th>#</th>
  <th>Author name</th>
  <th>Action</th>
</tr>
</thead>
<tbody>
  <?php
  $k = 0;
  foreach ($authors as  $author) { 
    $k++;
  ?>
   
  <tr>
  <td><?= $k?></td>
  <td><?= $author['name'] ?></td>
   <td>

    <a href="Edits/edit-author.php?id=<?= $author['id'] ?>"
       class="btn btn-sm btn-warning">Edit</a>
    <a href="Delete/delete-author.php?id=<?= $author['id']?>" 
       class="btn btn-sm btn-danger">
       Delete
  </td>
  </tr>
  <?php } ?>
</tbody>
  </table>
<?php } ?>

  </div>
</body>
</html>
<?php }else{
    header("Location: login.php");
    exit;
}?>