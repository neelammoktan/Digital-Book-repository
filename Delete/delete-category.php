<?php
session_start();

// if the admin is logged in
if (isset($_SESSION['user_id']) &&
    isset($_SESSION['user_email'])) {

    // database connection file
    include "../db_conn.php";

    // check if category id is set
    if (isset($_GET['id'])) {
        // get data from GET request and store it in a variable
        $id = $_GET['id'];

        if (empty($id)) {
            $em = "Error occurred!!!";
            header("Location: ../admin.php?error=$em");
            exit;
        } else {
            // DELETE the category from database
            $sql = "DELETE FROM categories WHERE id=?";
            $stmt = $conn->prepare($sql);
            $res = $stmt->execute([$id]);

            // if there is no error while deleting data
            if ($res) {
                // success message
                $sm = "Deleted successfully!";
                header("Location: ../admin.php?success=$sm");
                exit;
            } else {
                $em = "Unknown error occurred!!!";
                header("Location: ../admin.php?error=$em");
                exit;
            }
        }

    } else {
        header("Location: ../admin.php");
        exit;
    }

} else {
    header("Location: ../login.php");
    exit;
}
?>
