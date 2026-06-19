<?php
// Include your database connection (adjust path if needed)
include('../includes/config.php');

if (isset($_GET['code'])) {
    $scanned_code = mysqli_real_escape_string($con, trim($_GET['code']));
    // JOIN Query: Added 'b.quantity' to get the total remaining books
    $query = "SELECT c.unique_code, c.status AS copy_status, b.title, b.author, b.quantity 
              FROM `book_copies` c 
              JOIN `books` b ON c.book_id = b.id 
              WHERE c.unique_code = '$scanned_code'";
    $result = mysqli_query($con, $query);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // Check if this specific physical copy is available
        if ($row['copy_status'] == '1' || $row['copy_status'] == 'Available') {
            // Success Message with Quantity
            echo "<span class='text-success fw-bold'>
                    <i class='bi bi-check-circle'></i> Book Title: " . htmlspecialchars($row['title']) . " (Available) | Total Qty Left: " . $row['quantity'] . "
                  </span>";
        } else {
            // If it is already issued to someone else, or lost/damaged
            echo "<span class='text-danger fw-bold'>
                    <i class='bi bi-x-circle'></i> Book Title: " . htmlspecialchars($row['title']) . " (Currently Issued/Unavailable) | Total Qty Left: " . $row['quantity'] . "
                  </span>";
        }
    } else {
        // If the barcode doesn't exist in the database at all
        echo "<span class='text-danger fw-bold'><i class='bi bi-exclamation-triangle'></i> Invalid Barcode! No book copy found.</span>";
    }
}
