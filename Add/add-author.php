<?php
session_start();
#if the admin is logged in
if (isset($_SESSION['user_id']) && 
 isset($_SESSION['user_email'])) {

#database connection file
include "../db_conn.php";

 //check if author name is submitted
if (isset($_POST['author_name']))  {
//get data from post request and store it in a variable
$name = $_POST['author_name'];
    if (empty($name)) {
    $em = "Author name is required";
    header("Location: ../add-author.php?error=$em");
    exit;
        }else{
            //insert data into database
            $sql = "INSERT INTO authors(name) VALUES(?)";
            $stmt = $conn->prepare($sql);
            $rem = $stmt->execute([$name]);

    //if there is no error while inserting data into database
     if ($rem){
    // TEMPORARY TEST
    header("Location: ../add-author.php?success=Author added successfully!");
    exit;
            }else{
                $em = "Unknown error occurred!!!";
                header("Location: ../add-author.php?error=$em");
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
