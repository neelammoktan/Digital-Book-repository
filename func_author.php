<?php
#get all author function
function get_all_author($conn){
    $sql = "SELECT * FROM authors";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $authors = $stmt->fetchAll();
    }else{
        $authors = 0;
    }
    return $authors;
}
#get author by id function
function get_author($conn, $id){
    $sql = "SELECT * FROM authors WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        $authors = $stmt->fetch();
    }else{
        $authors = 0;
    }
    return $authors;
}