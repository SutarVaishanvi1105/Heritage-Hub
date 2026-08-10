<?php
// upload_handler.php
require_once "config.php";
// $conn = new mysqli('localhost', 'root', '', 'your_database_name');
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }

// Get form data
$id = $_POST['id'];
$name = $_POST['name'];
$description = $_POST['description'];
$state = $_POST['state'];
$state_id = $_POST['state_id'];
$is_popular = isset($_POST['is_popular']) ? 1 : 0;

// Handle image upload
$image_path = "";

if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir);
    }
    $file_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $image_path = $target_file;
    } else {
        echo "Error uploading image.";
        exit;
    }
}

// Insert or Update logic
if ($id == "") {
    // Insert
    $sql = "INSERT INTO cuisines (name, description, state, image_path, is_popular, state_id)
            VALUES ('$name', '$description', '$state', '$image_path', '$is_popular', '$state_id')";
} else {
    // Update
    if ($image_path != "") {
        $sql = "UPDATE cuisines SET 
                name='$name', description='$description', state='$state', image_path='$image_path', is_popular='$is_popular', state_id='$state_id' 
                WHERE id=$id";
    } else {
        $sql = "UPDATE cuisines SET 
                name='$name', description='$description', state='$state', is_popular='$is_popular', state_id='$state_id' 
                WHERE id=$id";
    }
}

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Data saved successfully.'); window.location.href='upload_form.php';</script>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
