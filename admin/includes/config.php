<?php
date_default_timezone_set('Asia/Kolkata');

/* Database configuration */
$host     = "localhost";
$username = "root";
$password = "";
$database = "library";

/* Create database connection */
$con = mysqli_connect($host, $username, $password, $database);

/* Check connection */
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
