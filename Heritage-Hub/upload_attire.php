<?php
// Connect to DB
require_once "config.php";

$name = $description = $region = $image_path = "";
$update = false;

// If updating an existing record
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $update = true;
    $result = $conn->query("SELECT * FROM traditional_attires WHERE id=$id");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $name = $row['name'];
        $description = $row['description'];
        $region = $row['region'];
        $image_path = $row['image_path'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $update ? 'Update' : 'Upload'; ?> Traditional Attire</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f1f1;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background: #fff;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 500px;
        }
        .form-container h2 {
            margin-bottom: 20px;
            text-align: center;
        }
        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #28a745;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 16px;
        }
        button:hover {
            background: #218838;
        }
        img.preview {
            max-width: 100%;
            height: auto;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2><?php echo $update ? 'Update' : 'Upload'; ?> Traditional Attire</h2>
    <form action="save_attire.php" method="post" enctype="multipart/form-data">
        <?php if ($update): ?>
            <input type="hidden" name="id" value="<?php echo $id; ?>">
        <?php endif; ?>

        <input type="text" name="name" placeholder="Attire Name" value="<?php echo $name; ?>" required>

        <textarea name="description" placeholder="Description" rows="4" required><?php echo $description; ?></textarea>

        <input type="text" name="region" placeholder="Region (e.g., Rajasthan, Tamil Nadu)" value="<?php echo $region; ?>">

        <label>Upload Image:</label>
        <input type="file" name="image">
        <?php if ($image_path): ?>
            <img src="<?php echo $image_path; ?>" alt="Preview" class="preview">
        <?php endif; ?>

        <button type="submit" name="<?php echo $update ? 'update' : 'upload'; ?>">
            <?php echo $update ? 'Update Attire' : 'Upload Attire'; ?>
        </button>
    </form>
</div>

</body>
</html>
