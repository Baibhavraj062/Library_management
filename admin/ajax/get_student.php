<?php
include('../includes/config.php');

if (isset($_POST['student_id'])) {

    $id = $_POST['student_id'];

    $query = mysqli_query($con, "SELECT users.*, academic_session.session, academic_session.semester, department.department_name
    FROM users
    LEFT JOIN academic_session ON users.session_id = academic_session.id
    LEFT JOIN department ON users.department_id = department.id
    WHERE users.id = '$id'
");
    $row = mysqli_fetch_assoc($query);
    echo json_encode($row);
}
