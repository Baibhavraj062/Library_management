<?php
include('../includes/config.php'); 

if (isset($_GET['dept_id'])) {
    $dept_id = mysqli_real_escape_string($con, $_GET['dept_id']);
    
    // Sirf selected department ki categories fetch karein
    $query = mysqli_query($con, "SELECT id, category_name FROM `category` WHERE `department_id` = '$dept_id'");
    
    $categories = array();
    while ($row = mysqli_fetch_assoc($query)) {
        $categories[] = $row;
    }
    // Data ko JSON format mein return karein taaki JS isko samajh sake
    echo json_encode($categories);
}
?>