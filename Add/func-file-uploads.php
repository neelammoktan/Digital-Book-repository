<?php
#file upload helper function
function upload_file($files, $allowed_exs, $path){
    $file_name= $files['name'];
    $tmp_name= $files['tmp_name'];
    $error = $files['error'];
    #if there is no error occurred while uploading
    if ($error === 0) {
#get file extension store it in var
    $file_ex = pathinfo($file_name, PATHINFO_EXTENSION);

//convert file extension to lower case and store it in var
    $file_ex_lc = strtolower($file_ex);

    //check if the file extension is in allowed extensions array
    if (in_array ( $file_ex_lc, $allowed_exs)) {

    //renaming the file with random straing
        $new_file_name = uniqid("BOOK-", true).'.'.$file_ex_lc;

        #assgining  upload path to a variable
        $file_upload_path = $path . $new_file_name;

        #moving the file to the upload path
        move_uploaded_file($tmp_name, $file_upload_path);
 #creating success message associated array with named keys status and data
        $sm['status'] = "success";
        $sm ['data'] =  $new_file_name;

        return $sm;

    }else{
//creating error message associated array with named keys status and data
   $em['status'] = "error";
    $em['data'] =  "You can't upload files of this type!";

    return $em;
    }
    }else{
//creating error message associated array with named keys status and data
   $em['status'] = "error";
   $em['data'] =  "Error occurred while uploading!";

    return $em;
   
    }
}
 ?>