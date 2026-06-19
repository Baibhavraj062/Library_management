<?php
include('../includes/config.php');

if (isset($_POST['user_id']) && isset($_POST['status'])) {

    $id = $_POST['user_id'];
    $status = $_POST['status'];

    $update = mysqli_query($con, "UPDATE users SET `status`='$status' WHERE id='$id'");

    if ($update) {
        echo "success";
    } else {
        echo "error";
    }
}
