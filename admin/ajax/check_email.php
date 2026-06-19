<?php
include('../includes/config.php');

if (isset($_POST['email'])) {
    $email = $_POST['email'];

    $check = mysqli_query($con, "SELECT status, is_verified 
    FROM users 
    WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        $row = mysqli_fetch_assoc($check);
        // Agar dono 1 hain → already active
        if ($row['status'] == 1 && $row['is_verified'] == 1) {
            echo "exists";
        } else {
            // status=0 & is_verified=0 (ya koi bhi incomplete case)
            echo "available";
        }
    } else {
        // Email DB me hai hi nahi
        echo "available";
    }
}
