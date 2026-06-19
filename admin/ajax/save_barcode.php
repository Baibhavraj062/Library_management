<?php
// ajax_save_barcode.php
session_start();
include('../includes/config.php');

// Read the incoming JSON data
$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['copy_id']) && isset($data['image']) && isset($data['unique_code'])) {

    $copy_id = mysqli_real_escape_string($con, $data['copy_id']);
    $unique_code = mysqli_real_escape_string($con, $data['unique_code']);

    // Clean up the base64 string
    $image_parts = explode(";base64,", $data['image']);
    $image_type_aux = explode("image/", $image_parts[0]);
    $image_type = $image_type_aux[1];
    $image_base64 = base64_decode($image_parts[1]);

    // Define where to save the images on your server
    // Note: Make sure the 'uploads' and 'barcodes' folders exist!
    $folderPath = '../uploads/barcodes/';

    // Create the folder automatically if it doesn't exist
    if (!is_dir($folderPath)) {
        mkdir($folderPath, 0777, true);
    }

    $fileName = $unique_code . '.png';
    $filePath = $folderPath . $fileName;

    // Save the file to the server folder
    if (file_put_contents($filePath, $image_base64)) {

        // Update the book_copies table with the file path
        $updateQuery = "UPDATE `book_copies` SET `barcode` = '$filePath' WHERE `id` = '$copy_id'";

        if (mysqli_query($con, $updateQuery)) {
            echo json_encode(['success' => true, 'message' => 'Saved successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database update failed']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'File save failed']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
}

?>