<?php
require_once "config.php";

function uploadImage($imageFile) {
    $targetDir = "uploads/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir);
    }
    $fileName = basename($imageFile["name"]);
    $targetFile = $targetDir . time() . "_" . $fileName;
    move_uploaded_file($imageFile["tmp_name"], $targetFile);
    return $targetFile;
}

if (isset($_POST['upload'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $region = $_POST['region'];
    $image_path = uploadImage($_FILES["image"]);

    $stmt = $conn->prepare("INSERT INTO traditional_attires (name, description, region, image_path) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $description, $region, $image_path);
    $stmt->execute();

    header("Location: upload_attire.php?success=1");
    exit();
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $region = $_POST['region'];

    // If new image uploaded
    if (!empty($_FILES['image']['name'])) {
        $image_path = uploadImage($_FILES["image"]);
        $stmt = $conn->prepare("UPDATE traditional_attires SET name=?, description=?, region=?, image_path=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $description, $region, $image_path, $id);
    } else {
        $stmt = $conn->prepare("UPDATE traditional_attires SET name=?, description=?, region=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $description, $region, $id);
    }

    $stmt->execute();
    header("Location: upload_attire.php?id=$id&updated=1");
    exit();
}
?>