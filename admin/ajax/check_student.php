<?php
include('../includes/config.php');

if (isset($_GET['reg_no'])) {
    $reg_no = $_GET['reg_no'];

    $query = mysqli_query(
        $con,
        "SELECT `name`, `status` 
         FROM users 
         WHERE reg_no='$reg_no'"
    );

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        // ✅ Active account
        if ($row['status'] == 1) {
            echo "<div class='text-success fw-bold'>✔ Student Name: " . $row['name'] . "</div>";
        }
        // ❌ Inactive account
        else {
            echo "<div class='text-warning fw-bold'>⚠ Account Inactive</div>";
        }
    } else {
        echo "<div class='text-danger fw-bold'>✖ Student Not Found</div>";
    }
}
