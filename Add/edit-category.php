<?php
session_start();
#if the admin is logged in
if (isset($_SESSION['user_id']) && 
 isset($_SESSION['user_email'])) {

#database connection file
include "../db_conn.php";

 //check if category name is submitted
if (isset($_POST['category_name']) && 
    isset($_POST['category_id']) )  {
//get data from post request and store them in a variable
$name = $_POST['category_name'];
$id = $_POST['category_id'];
    if (empty($name)) {
    $em = "Category name is required";
    header("Location: ../Edits/edit-category.php?error=$em&id=$id");
    exit;
        }else{
            //Update database
            $sql = "UPDATE categories SET name=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $rem = $stmt->execute([$name, $id]);

    //if there is no error while inserting data into database
     if ($rem){
        $sm = "Updated successfully";
        header("Location: ../Edits/edit-category.php?success=$sm&id=$id");
    exit;
            }else{
                $em = "Unknown error occurred!!!";
                header("Location: ../Edits/edit-category.php?error=$em&id=$id");
                exit;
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
