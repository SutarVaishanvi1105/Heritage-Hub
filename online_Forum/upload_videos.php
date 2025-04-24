<?php
// Include database connection FIRST
include "partials/db_connect.php"; 
include "partials/_header.php";

// Handle video upload and insertion
if (isset($_POST['submit']) && isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
    // Get the user ID from the session
    $user_id = $_SESSION['sno'];

    // Ensure the user is logged in and their ID exists in the session
    if ($user_id) {
        if (isset($_FILES['video']) && isset($_POST['description'])) {
            $file = $_FILES['video'];
            $file_name = $file['name'];
            $file_temp_name = $file['tmp_name'];
            $file_size = $file['size'];
            $file_error = $file['error'];

            // Extract file extension
            $fileExt = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed = array('mp4', 'avi', 'mkv', 'mov');

            if (in_array($fileExt, $allowed)) {
                if ($file_error === 0) {
                    if ($file_size <= 50000000) {  // 50MB limit
                        $file_name_new = uniqid('', true) . "." . $fileExt;
                        $folder = 'videos/' . $file_name_new;

                        if (move_uploaded_file($file_temp_name, $folder)) {
                            // Fetch the user's email from the iforum_login table
                            $email_query = "SELECT `user_Email` FROM `iforum_login` WHERE sno = '$user_id'";
                            $email_result = mysqli_query($conn, $email_query);
                            if ($email_result) {
                                $user_email = mysqli_fetch_assoc($email_result)['user_Email'];
                            } else {
                                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <strong>Error!</strong> Unable to fetch user email.
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                      </div>';
                                exit;
                            }

                            // Get the description
                            $description = mysqli_real_escape_string($conn, $_POST['description']);
                            $file_name_safe = mysqli_real_escape_string($conn, $file_name);
                            $folder_safe = mysqli_real_escape_string($conn, $folder);

                            // Insert video details into the database
                            $sql = "INSERT INTO upload_video (user_id, video_name, video_path, uploaded_by, description) 
                                    VALUES ('$user_id', '$file_name_safe', '$folder_safe', '$user_email', '$description')";

                            if (mysqli_query($conn, $sql)) {
                                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <strong>Success!</strong> Video uploaded successfully.
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                      </div>';
                            } else {
                                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <strong>Error!</strong> Database insertion failed.
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                      </div>';
                            }
                        } else {
                            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <strong>Error!</strong> Failed to move the video file.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                  </div>';
                        }
                    } else {
                        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Error!</strong> Video should be less than 50MB.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                              </div>';
                    }
                } else {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong> Error uploading file.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                }
            } else {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error!</strong> Invalid file type. Only MP4, AVI, MKV, and MOV are allowed.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            }
        }
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> You must be logged in to upload a video.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    }
}

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
    echo '<div class="container my-5">
    <h2>Upload a Video</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="fileInput" class="form-label">Select Video</label>
            <input type="file" name="video" id="fileInput" class="form-control" required onchange="validateFileSize()">
            <small id="fileError" class="text-danger"></small>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Video Description</label>
            <textarea name="description" id="description" class="form-control" rows="3" required></textarea>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Upload</button>
    </form>
</div>';
} else {
    echo '<div class="container my-5">
    <h2>Upload a Video</h2>
    <p class="lead">You are not logged in. Please login to upload videos.</p>
    </div>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Heritage-Hub</title>
</head>
<body>



<?php include "partials/_footer.php"; ?>

<script>
    function validateFileSize() {
        let fileInput = document.getElementById("fileInput");
        let errorMessage = document.getElementById("fileError");
        let file = fileInput.files[0];

        if (file) {
            let maxSize = 50 * 1024 * 1024; // 50MB in bytes
            if (file.size > maxSize) {
                errorMessage.innerHTML = "⚠️ File size exceeds the 50MB limit. Please choose a smaller file.";
                fileInput.value = ""; // Clear the input field
                return false;
            } else {
                errorMessage.innerHTML = ""; // Clear the error if valid
            }
        }
        return true;
    }
</script>

</body>
</html>
