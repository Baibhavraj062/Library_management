<?php
include('../includes/config.php');

if (isset($_POST['id'])) {

    $id = $_POST['id'];

    $query = mysqli_query($con, "SELECT books.*, 
    department.department_name AS department,
    category.category_name AS category,
    rack_section.rack AS rack,
    rack_section.section AS section FROM books
    LEFT JOIN department ON books.department_id = department.id
    LEFT JOIN category ON books.category_id = category.id
    LEFT JOIN rack_section ON books.rack_id = rack_section.id
    WHERE books.id = '$id'
");

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        echo json_encode($row);
    } else {
        echo json_encode([]);
    }
}
exit();
