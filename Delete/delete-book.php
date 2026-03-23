<?php
session_start();

#if the admin is logged in
if (isset($_SESSION['user_id']) && 
 isset($_SESSION['user_email'])) {

#database connection file
include "../db_conn.php";

 //check if book id set
if (isset($_GET['id']) )  {
//get data from get request and store it in var
    $id = $_GET['id'];

    if (empty($id)) {
    $em = "Error occurred!!!";
    header("Location: ../admin.php?error=$em");
    exit;
        }else{
            //GET the book data from database
            $sql2 = "SELECT * FROM books WHERE id=?";
            $stmt2 = $conn->prepare($sql2);
            $stmt2->execute([$id]);
            $the_book = $stmt2->fetch();

           if ($stmt2->rowCount() > 0) {
               //DELETE the book from database
            $sql = "DELETE FROM books WHERE id=?";
            $stmt = $conn->prepare($sql);
            $res = $stmt->execute([$id]);

    //if there is no error while Deleting data into database
     if ($res){
        //delete book cover and book file from server
        $cover = $the_book['cover'];
        $file = $the_book['file'];
        $c_b_p= "../uploads/cover/" . $cover;
        $c_f= "../uploads/file/" . $file;
                
        if (file_exists($c_b_p)) unlink($c_b_p);
        if (file_exists($c_f)) unlink($c_f);

     //success message
        $sm = "Deleted successfully!";
        header("Location: ../admin.php?success=$sm");

    exit;
            }else{
                $em = "Unknown error occurred!!!";
                header("Location: ../admin.php?error=$em");
                exit;
            }

           }else{
                $em = "Error occurred!!!";
                header("Location: ../admin.php?error=$em");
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
