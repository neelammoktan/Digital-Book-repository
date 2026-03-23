<?php
#Get all functions of books
function get_all_books($conn){
    $sql  ="SELECT * FROM books ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $books = $stmt->fetchAll();
    }else{
        $books = 0;
    }
    return $books;
}
#get book by id
function get_book($conn, $id){
    $sql  ="SELECT * FROM books WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        $book = $stmt->fetch();
    }else{
        $book = 0;
    }
    return $book;
}

#search function 
function search_books($conn, $key){
    $key = "%{$key}%";

    $sql = "SELECT books.* 
            FROM books
            JOIN authors ON books.authors_id = authors.id
            JOIN categories ON books.category_id = categories.id
            WHERE books.tittle LIKE ?
            OR books.description LIKE ?
            OR authors.name LIKE ?
            OR categories.name LIKE ?";  // added this line

    $stmt = $conn->prepare($sql);
    $stmt->execute([$key, $key, $key, $key]);

    if ($stmt->rowCount() > 0) {
        $books = $stmt->fetchAll();
    } else {
        $books = 0;
    }

    return $books;
}



