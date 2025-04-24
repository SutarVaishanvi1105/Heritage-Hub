<?php

include "partials/db_connect.php"; // Database connection
include "partials/_header.php"; // Header for the page

// Check if user is logged in and file is uploaded
if (isset($_POST['submit']) && isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
    if (isset($_FILES['image']) && isset($_POST['image_description']) && isset($_POST['image_name'])) {
        $file = $_FILES['image'];
        $file_name = $file['name'];  
        $file_temp_name = $file['tmp_name'];  
        $file_size = $file['size'];
        $file_error = $file['error'];
        $image_description = trim($_POST['image_description']);
        $image_name = trim($_POST['image_name']); // Added dish name field

        // Validate dish name length (max 100 characters)
        if (strlen($image_name) > 100 || strlen($image_name) === 0) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> Image name is required and must be within 100 characters.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
        } 
        // Validate description length (max 1000 characters)
        elseif (strlen($image_description) > 1000 || strlen($image_description) === 0) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> Description is required and must be within 1000 characters.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
        } 
        else {
            // Get the file extension
            $fileExt = explode('.', $file_name);
            $fileActualExt = strtolower(end($fileExt));
            $allowed = array('jpg', 'jpeg', 'png', 'pdf','avif','webp'); // Allowed file types

            if (in_array($fileActualExt, $allowed)) {
                if ($file_error === 0) {
                    if ($file_size <= 1000000) {  // 1MB limit
                        $file_name_new = uniqid('', true) . "." . $fileActualExt;
                        $folder = 'images/' . $file_name_new;
                        if (move_uploaded_file($file_temp_name, $folder)) {

                            $image_description = mysqli_real_escape_string($conn, $image_description);
                            $image_name = mysqli_real_escape_string($conn, $image_name);
                            $user_id = $_SESSION['sno']; // Assuming user ID is stored in session as 'sno'
                            
                            // Store file details, dish name, and description in the database
                            $sql = "INSERT INTO upload_image (user_id, image_name, image_path, image_description) VALUES ('$user_id', '$image_name', '$folder', '$image_description')";
                            mysqli_query($conn, $sql);
                            
                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <strong>Success!</strong> File uploaded successfully.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                  </div>';
                        } else {
                            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <strong>Error!</strong> Error moving the file.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                  </div>';
                        }
                    } else {
                        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <strong>Warning!</strong> File should be less than 1MB!
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                              </div>';
                    }
                } else {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong> There was an error uploading the file.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                }
            } else {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error!</strong> File type not allowed.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            }
        }
    }
}

// Check if the user is logged in and show the upload form
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
    echo '
        <div class="container my-3">
          <h1 class="py-2">Upload an Image</h1>
          <form action="' . $_SERVER["REQUEST_URI"] . '" method="post" enctype="multipart/form-data" onsubmit="return validateFile()">
            <div class="mb-3">
              <label for="fileInput" class="form-label">Select an Image</label>
              <input type="file" class="form-control" id="fileInput" name="image" required>
            </div>
            <div class="mb-3">
              <label for="image_name" class="form-label">Image Name (Max 100 characters)</label>
              <input type="text" class="form-control" id="image_name" name="image_name" maxlength="100" required>
              <small id="dishCounter" class="text-muted">0/100</small>
            </div>
            <div class="mb-3">
              <label for="image_description" class="form-label">Image Description (Max 1000 characters)</label>
              <textarea class="form-control" id="image_description" name="image_description" rows="3" placeholder="Enter a description for the image (required)" required maxlength="1000"></textarea>
              <small id="descCounter" class="text-muted">0/1000</small>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Upload</button>
          </form>
        </div>';
} else {
    echo '<div class="container my-3">
          <h1 class="py-2">Upload an Image</h1>
          <p class="lead">You are not logged in. Please login to upload images.</p>
          </div>';
}

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Heritage-Hub</title>
</head>
<body>

<script>
    function validateFile() {
        var dishName = document.getElementById("image_name").value.trim();
        var imageDescription = document.getElementById("image_description").value.trim();

        if (dishName.length === 0 || dishName.length > 100) {
            alert("Error: Dish name is required and should be within 100 characters.");
            return false;
        }

        if (imageDescription.length === 0 || imageDescription.length > 1000) {
            alert("Error: Description is required and should be within 1000 characters.");
            return false;
        }

        return true; 
    }

    // Live character counter
    document.addEventListener("DOMContentLoaded", function () {
        function updateCounter(inputId, counterId, limit) {
            var input = document.getElementById(inputId);
            var counter = document.getElementById(counterId);

            input.addEventListener("input", function () {
                counter.textContent = input.value.length + "/" + limit;
            });
        }

        updateCounter("image_name", "dishCounter", 100);
        updateCounter("image_description", "descCounter", 1000);
    });
</script>   

</body>
</html>




<!-- 
/The code snippet above is from the upload.php file in the online_Forum directory. The code is responsible for handling file uploads from the user. The code checks if the file type is allowed (jpg, jpeg, png, pdf) and if the file size is less than or equal to 1MB. If the file passes these checks, it is moved to the 'images' directory and its details are stored in the database. If there are any errors during the upload process, appropriate error messages are displayed to the user. The code also includes Bootstrap alerts for displaying these messages to the user. The code snippet also includes the necessary HTML and PHP code for handling the file upload form submission. The code snippet demonstrates how to handle file uploads securely and provide feedback to the user during the process. -->