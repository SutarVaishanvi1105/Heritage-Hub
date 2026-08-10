<?php
session_start();
include 'config.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // Add this for debugging

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $location = $_POST['location'];
    $state = $_POST['state'];

    $target_dir = "uploads/";
    $file_name = basename($_FILES["image"]["name"]);
    $target_file = $target_dir . time() . "_" . $file_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO attractions (name, description, location, state, image_path, status) VALUES (?, ?, ?, ?, ?, 0)");
        if ($stmt === false) {
            die("Prepare failed: " . $conn->error); // Debug line
        }

        $stmt->bind_param("sssss", $name, $desc, $location, $state, $target_file);
        $stmt->execute();

        echo "Attraction submitted for verification!";
    } else {
        echo "Error uploading file.";
    }
}
?>
