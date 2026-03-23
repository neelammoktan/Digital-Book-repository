<?php
session_start();
#if the admin is logged in
if (isset($_SESSION['user_id']) && 
 isset($_SESSION['user_email'])) {

#database connection file
include "../db_conn.php";

 //check if category name is submitted
if (isset($_POST['category_name']))  {
//get data from post request and store it in a variable
$name = $_POST['category_name'];
    if (empty($name)) {
    $em = "Category name is required";
    header("Location: ../add-category.php?error=$em");
    exit;
        }else{
            //insert data into database
            $sql = "INSERT INTO categories(name) VALUES(?)";
            $stmt = $conn->prepare($sql);
            $rem = $stmt->execute([$name]);

    //if there is no error while inserting data into database
     if ($rem){
    header("Location: ../add-category.php?success=Category added successfully");
    exit;
            }else{
                $em = "Unknown error occurred!!!";
                header("Location: ../add-category.php?error=$em");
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
