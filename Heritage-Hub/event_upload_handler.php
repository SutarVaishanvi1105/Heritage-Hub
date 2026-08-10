<?php
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $state = $_POST['state'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $featured = isset($_POST['featured']) ? 1 : 0;

    $image_path = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "uploads/";
        $image_path = $target_dir . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
    }

    if (!empty($id)) {
        // UPDATE
        if ($image_path === "") {
            $stmt = $conn->prepare("UPDATE events SET name=?, description=?, location=?, state=?, start_date=?, end_date=?, featured=? WHERE id=?");
            if (!$stmt) {
                die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
            }
            $stmt->bind_param("ssssssii", $name, $description, $location, $state, $start_date, $end_date, $featured, $id);
        } else {
            $stmt = $conn->prepare("UPDATE events SET name=?, description=?, location=?, state=?, start_date=?, end_date=?, image_path=?, featured=? WHERE id=?");
            if (!$stmt) {
                die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
            }
            $stmt->bind_param("sssssssii", $name, $description, $location, $state, $start_date, $end_date, $image_path, $featured, $id);
        }
        $stmt->execute();
        $stmt->close();
        echo "<script>alert('Event updated successfully!'); window.location.href='upload_event.php';</script>";
    }
}    
?>
