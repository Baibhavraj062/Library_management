<?php
include('../includes/config.php');

// fetch setting 
$setting = mysqli_query($con, "SELECT * FROM `setting` WHERE 1");
$settingRow = mysqli_fetch_assoc($setting);
$lateFineMoney = $settingRow['late_fine'];

if (isset($_GET['id'])) {

    $id = $_GET['id'];
    $today = date("Y-m-d");

    $query = mysqli_query($con, "SELECT issued_books.due_date, users.reg_no, books.title, books.isbn, book_copies.unique_code 
        FROM issued_books
        JOIN users ON issued_books.user_id = users.id
        JOIN books ON issued_books.book_id = books.id
        JOIN book_copies ON issued_books.book_unique_code = book_copies.id AND books.id = book_copies.book_id
        WHERE issued_books.id='$id'
    ");

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);

        $late_days = 0;
        $fine = 0;
        if ($today > $row['due_date']) {
            $late_days = (strtotime($today) - strtotime($row['due_date'])) / (60 * 60 * 24);
            $fine = $late_days * $lateFineMoney; // ₹5 per day
        }
        echo json_encode([
            "reg_no" => $row['reg_no'],
            "isbn" => $row['isbn'],
            "title" => $row['title'],
            "late_days" => $late_days,
            "fine" => $fine,
            "uniqueCode" => $row['unique_code']
        ]);
    }
}
