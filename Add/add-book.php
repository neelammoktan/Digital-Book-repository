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

 //check if  all inputs field are filled
if (isset($_POST['book_tittle']) &&
 isset($_POST['book_description']) &&
 isset($_POST['book_author']) &&
 isset($_POST['book_category']) &&
 isset($_FILES['book_cover']) &&
 isset($_FILES['book_file']))  {

//get data from post request and store them in a variable
$tittle = $_POST['book_tittle'];
$description = $_POST['book_description'];
$author = $_POST['book_author'];
$category = $_POST['book_category'];

if (
    empty($tittle) &&
    empty($description) &&
    empty($author) &&   
    empty($category)
) {
    $em = "All fields are required to be filled";
    header("Location: ../add-book.php?error=$em");
    exit;
}

#making URL data format
$user_data = 'tittle=' . $tittle . '&desc=' . 
$description .'&category_id=' . $category .'&author_id=' . $author;

#simple form validation
$text ="Book tittle";
$location = "../add-book.php";
$ms = "error";
is_empty($tittle, $text, $location, $ms, $user_data);

$text ="Book Description";
$location = "../add-book.php";
$ms = "error";
is_empty($description, $text, $location, $ms,$user_data);

 $text ="Book Author";
$location = "../add-book.php";
$ms = "error";
is_empty($author, $text, $location, $ms, $user_data);

 $text ="Book Category";
$location = "../add-book.php";
$ms = "error";
is_empty($category, $text, $location, $ms, $user_data);

#book cover file upload
$allowed_image_exs = array("jpg", "jpeg", "png");
$path = "../uploads/cover/";
$book_cover =upload_file($_FILES['book_cover'], $allowed_image_exs, $path);

//if error occurred while uploading book cover    
if ($book_cover['status'] == "error") {
    $em = $book_cover['data'];
    //redirect to add-book.php page with error message
    header("Location: ../add-book.php?error=$em&$user_data");
    exit;
}else{
 # file uploading
$allowed_file_exs = array("pdf", "docx", "pptx");
$path = "../uploads/file/";
$file = upload_file($_FILES['book_file'], $allowed_file_exs, $path);

//if error occurred while uploading the file    
if ($file['status'] == "error") {
    $em = $file['data'];
    //redirect to add-book.php page with error message
    header("Location: ../add-book.php?error=$em&$user_data");
    exit;
}else{
   //getting the new file name and book cover name
   $file_URL =$file['data'];
   $book_cover_URL =$book_cover['data'];

   #inserring data into database
   $sql = "INSERT INTO books
   (tittle, authors_id, description, category_id, cover, file) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
       $rem = $stmt->execute([
                            $tittle,
                            $author,          // authors_id
                            $description,     // description
                            $category,        // category_id
                            $book_cover_URL,
                            $file_URL
                        ]);



    //if there is no error while inserting data into database
     if ($rem){
    $sm = "Book added successfully";
    header("Location: ../add-book.php?success=$sm");
    exit;
            }else{
                $em = "Unknown error occurred!!!";
                header("Location: ../add-book.php?error=$em");
                exit;
            }
        }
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
