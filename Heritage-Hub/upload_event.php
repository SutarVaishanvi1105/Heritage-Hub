<?php
require_once "config.php";

// Initialize fields
$id = "";
$name = "";
$description = "";
$location = "";
$state = "";
$start_date = "";
$end_date = "";
$image_path = "";
$featured = 0;

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM events WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $name = $row['name'];
        $description = $row['description'];
        $location = $row['location'];
        $state = $row['state'];
        $start_date = $row['start_date'];
        $end_date = $row['end_date'];
        $image_path = $row['image_path'];
        $featured = $row['featured'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $id ? "Update" : "Upload"; ?> Event</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 400px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .form-box h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        input, textarea {
            width: 100%;
            margin: 10px 0;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type="file"] {
            border: none;
        }
        label {
            font-weight: bold;
        }
        .form-box button {
            width: 100%;
            padding: 12px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 6px;
            margin-top: 10px;
            cursor: pointer;
        }
        .form-box button:hover {
            background: #45a049;
        }
        .preview img {
            max-width: 100%;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="form-box">
    <h2><?php echo $id ? "Update" : "Upload"; ?> Event</h2>
    <form action="event_upload_handler.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <label>Name</label>
        <input type="text" name="name" required value="<?php echo htmlspecialchars($name); ?>">

        <label>Description</label>
        <textarea name="description" required><?php echo htmlspecialchars($description); ?></textarea>

        <label>Location</label>
        <input type="text" name="location" required value="<?php echo htmlspecialchars($location); ?>">

        <label>State</label>
        <input type="text" name="state" required value="<?php echo htmlspecialchars($state); ?>">

        <label>Start Date</label>
        <input type="date" name="start_date" required value="<?php echo $start_date; ?>">

        <label>End Date</label>
        <input type="date" name="end_date" required value="<?php echo $end_date; ?>">

        <label>Image</label>
        <input type="file" name="image">
        <?php if ($image_path): ?>
            <div class="preview"><img src="<?php echo $image_path; ?>" alt="Current Image"></div>
        <?php endif; ?>

        <label><input type="checkbox" name="featured" <?php echo $featured ? 'checked' : ''; ?>> Featured</label>

        <button type="submit"><?php echo $id ? "Update" : "Upload"; ?></button>
    </form>
</div>

</body>
</html>
