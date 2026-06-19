<?php
include('../includes/config.php');

if (isset($_POST['session_id']) && isset($_POST['status'])) {

    $id = $_POST['session_id'];
    $status = $_POST['status'];

    // 1️⃣ Update session status
    $updateSession = mysqli_query($con, "UPDATE academic_session SET `status`='$status' WHERE id='$id'");

    // 2️⃣ Update users status of that session
    $updateUsers = mysqli_query($con, "UPDATE users SET `status`='$status' WHERE session_id='$id'");

    if ($updateSession && $updateUsers) {
        echo "success";
    } else {
        echo "error";
    }
}
