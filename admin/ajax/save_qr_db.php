<?php
// Include your database connection
include('../includes/config.php');

// Read the raw JSON data sent by the fetch request
$rawData = file_get_contents("php://input");
$data = json_decode($rawData);

// Check if image and user details are received
if (isset($data->image) && isset($data->user_id) && isset($data->reg_no)) {

    $user_id = mysqli_real_escape_string($con, $data->user_id);
    $reg_no = mysqli_real_escape_string($con, $data->reg_no);

    // Process the Base64 image string
    $image_parts = explode(";base64,", $data->image);
    $image_base64 = base64_decode($image_parts[1]);

    // Create a unique file name
    $fileName = 'qr_' . $reg_no . '_' . time() . '.png';
    $folderPath = '../uploads/qrcodes/'; // The folder where images will be saved

    // Create the 'qrcodes' folder if it doesn't exist
    if (!is_dir($folderPath)) {
        mkdir($folderPath, 0777, true);
    }

    $filePath = $folderPath . $fileName;

    // Save the physical image file to your server
    if (file_put_contents($filePath, $image_base64)) {

        // Update the database column 'qr_code' with the file name
        $query = "UPDATE `users` SET `qr_code` = '$fileName' WHERE `id` = '$user_id'";

        if (mysqli_query($con, $query)) {
            // Success response
            echo json_encode(['success' => true, 'message' => 'Saved successfully']);
        } else {
            // DB error response
            echo json_encode(['success' => false, 'message' => 'Database update failed']);
        }
    } else {
        // File system error response
        echo json_encode(['success' => false, 'message' => 'Failed to save file on server']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid data received']);
}
