<?php
include('../includes/config.php');

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $query = mysqli_query($con, "SELECT users.reg_no, books.isbn, books.title, book_copies.unique_code
        FROM issued_books
        JOIN users ON issued_books.user_id = users.id
        JOIN books ON issued_books.book_id = books.id
        JOIN book_copies ON issued_books.book_unique_code = book_copies.id AND books.id = book_copies.book_id
        WHERE issued_books.id='$id'
    ");

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        echo json_encode([
            "reg_no" => $row['reg_no'],
            "isbn" => $row['isbn'],
            "book_title" => $row['title'],
            "book_unique_code" => $row['unique_code']
        ]);
    }
}
