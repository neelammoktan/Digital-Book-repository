<?php
session_start();
#if the admin is logged in
if (isset($_SESSION['user_id']) && 
 isset($_SESSION['user_email'])) {

#database connection file
include "../db_conn.php";

#validation function file
include "../func_validation.php";

# File upload helper function file
require_once "func-file-uploads.php";

 //if all inputs field are filled
if (isset($_POST['book_id']) && 
    isset($_POST['book_tittle']) &&
    isset($_POST['book_description']) &&
    isset($_POST['book_author']) &&
    isset($_POST['book_category']) &&
    isset($_FILES['book_cover']) &&
    isset($_FILES['book_file'])  &&
    isset($_POST['Current_cover']) &&
    isset($_POST['Current_file'])) {

//get data from post request and store them in a variable
$id = $_POST['book_id'];
$tittle = $_POST['book_tittle'];
$description = $_POST['book_description'];
$author = $_POST['book_author'];
$category = $_POST['book_category'];


/*get current cover and current file from 
POST request and store them in a variable */
$current_cover = $_POST['Current_cover'];
$current_file = $_POST['Current_file'];

#simple form validation
$text ="Book tittle";
$location = "../Edits/edit-book.php";
$ms = "id=$id&error";
is_empty($tittle, $text, $location, $ms, "");

$text ="Book Description";
$location = "../Edits/edit-book.php";
$ms = "id=$id&error";
is_empty($description, $text, $location, $ms, "");

 $text ="Book Author";
$location = "../Edits/edit-book.php";
$ms = "id=$id&error";
is_empty($author, $text, $location, $ms, "");

 $text ="Book Category";
$location = "../Edits/edit-book.php";
$ms = "id=$id&error";
is_empty($category, $text, $location, $ms, "");

#update both book cover and book file
if (!empty($_FILES['book_cover']['name'])){

#book cover upload
$allowed_image_exs = array("jpg", "jpeg", "png");
$path = "../uploads/cover/";
$book_cover =upload_file($_FILES['book_cover'],
                         $allowed_image_exs, $path);

#book  file upload
$allowed_file_exs = array("pdf", "docx", "pptx");
$path = "../uploads/file/";
$book_file =upload_file($_FILES['book_file'],
                         $allowed_file_exs, $path);

//if error occurred while uploading book cover    
if ($book_cover['status'] == "error" || 
    $book_file['status'] == "error") {

    $em = $book_cover['data'];
    //redirect to edit-book.php page with error message & the id
    header("Location: ../Edits/edit-book.php?error=$em&id=$id&$user_data");
    exit;
}else{      
 //current cover and current file paths/locations
   $c_p_book_cover = "../uploads/cover/" . $current_cover; 
   $c_p_book_file = "../uploads/file/" . $current_file;
   
   #delete from the server both
   unlink($c_p_book_cover);
   unlink($c_p_book_file);

//getting the new book cover and book file names
   $file_URL =$book_file['data'];
   $book_cover_URL =$book_cover['data'];


#update data 
$sql = "UPDATE books 
        SET tittle=?,  authors_id=?, description=?, category_id=?, 
        file=?, cover=? WHERE id=?";
$stmt = $conn->prepare($sql);
$rem = $stmt->execute([
    $tittle,
    $author,
    $description,
    $category,
    $file_URL,
    $book_cover_URL,
    $id ]);
}
     //if there is no error while updating data into database
     if ($rem){
    $sm = "Book updated successfully";
    header("Location: ../Edits/edit-book.php?id=$id&success=$sm");
    exit;
    }else{
        $em = "Unknown error occurred!!!";
        header("Location: ../Edits/edit-book.php?id=$id&error=$em");
        exit;
}
}
else if(!empty($_FILES['book_file']['name'])){
    #update book file
}else{
#update data 
$sql = "UPDATE books 
        SET tittle=?,  authors_id=?, description=?, category_id=? 
        WHERE id=?";
$stmt = $conn->prepare($sql);
$rem = $stmt->execute([
    $tittle,
    $author,
    $description,
    $category,
    $id
]);
}
     //if there is no error while updating data into database
     if ($rem){
    $sm = "Book updated successfully";
    header("Location: ../Edits/edit-book.php?id=$id&success=$sm");
    exit;
            }else{
                $em = "Unknown error occurred!!!";
                header("Location: ../Edits/edit-book.php?id=$id&error=$em");
                exit;
            }

}else{
    header("Location: ../admin.php");
    exit;
}

}else{
    header("Location: ../login.php");
    exit;
}?>
<?php
