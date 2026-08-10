<?php

require_once "config.php";

// If update mode
$id = "";
$name = "";
$description = "";
$state = "";
$image_path = "";
$is_popular = 0;
$state_id = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM cuisines WHERE id = $id");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $name = $row['name'];
        $description = $row['description'];
        $state = $row['state'];
        $image_path = $row['image_path'];
        $is_popular = $row['is_popular'];
        $state_id = $row['state_id'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload/Update Data</title>
    <style>
        body {
            background: #f2f2f2;
            font-family: Arial, sans-serif;
        }
        .form-container {
            width: 400px;
            margin: 80px auto;
            background: #fff;
            padding: 30px;
            box-shadow: 0 5px 10px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        .form-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }
        .form-container input, .form-container textarea, .form-container select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }
        .form-container input[type="checkbox"] {
            width: auto;
            margin-top: 10px;
        }
        .form-container button {
            width: 100%;
            background: #4CAF50;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .form-container button:hover {
            background: #45a049;
        }
        .form-container .image-preview {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2><?php echo ($id != "") ? "Update Data" : "Upload New Data"; ?></h2>
    <form action="upload_handler.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <input type="text" name="name" placeholder="Name" value="<?php echo $name; ?>" required>

        <textarea name="description" placeholder="Description" required><?php echo $description; ?></textarea>

        <input type="text" name="state" placeholder="State" value="<?php echo $state; ?>" required>

        <input type="number" name="state_id" placeholder="State ID" value="<?php echo $state_id; ?>" required>

        <div class="image-preview">
            <?php if ($image_path != "") { ?>
                <img src="<?php echo $image_path; ?>" width="100" alt="Current Image">
            <?php } ?>
        </div>
        <input type="file" name="image">

        <label>
            <input type="checkbox" name="is_popular" <?php echo ($is_popular) ? "checked" : ""; ?>>
            Is Popular
        </label>

        <button type="submit"><?php echo ($id != "") ? "Update" : "Upload"; ?></button>
    </form>
</div>

</body>
</html>
