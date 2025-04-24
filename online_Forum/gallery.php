<?php
// session_start(); // Start the session

include "partials/db_connect.php"; // Database connection
include "partials/_header.php"; // Header

// Handle Delete Operation
$deleted_image = null; // Store deleted image details for undo feature
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['delete'])) {
        if (!empty($_POST['image_id'])) {
            $image_id = $_POST['image_id'];

            // Check if user is logged in
            if (isset($_SESSION['sno'])) {
                $user_id = $_SESSION['sno'];

                // Fetch image details along with user_id
                $sql_get_image = "SELECT id, user_id, image_path FROM upload_image WHERE id = ? AND user_id = ?";
                $stmt = mysqli_prepare($conn, $sql_get_image);
                mysqli_stmt_bind_param($stmt, "ii", $image_id, $user_id);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);

                if ($row = mysqli_fetch_assoc($result)) {
                    $deleted_image = $row; // Store image details for undo
                    $image_path = $row['image_path'];

                    // Delete the file from the server
                    if (file_exists($image_path)) {
                        unlink($image_path);
                    }

                    // Delete from database
                    $sql_delete = "DELETE FROM upload_image WHERE id = ?";
                    $stmt = mysqli_prepare($conn, $sql_delete);
                    mysqli_stmt_bind_param($stmt, "i", $image_id);

                    if (mysqli_stmt_execute($stmt)) {
                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                    Image deleted successfully!
                                    <form method="post" style="display:inline;">
                                        <input type="hidden" name="undo_id" value="' . $deleted_image['id'] . '">
                                    </form>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>';
                    } else {
                        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    Error deleting image.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>';
                    }
                } else {
                    echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                                You can only delete images that you have uploaded.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';
                }
            } else {
                echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                            You must be logged in to delete images.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>';
            }
        }
    }


    // Handle Undo Delete Operation
    if (isset($_POST['undo'])) {
        if (!empty($_POST['undo_id']) && !empty($_POST['undo_path'])) {
            $undo_id = $_POST['undo_id'];
            $undo_path = $_POST['undo_path'];

            // Re-insert the deleted image into the database
            $sql_restore = "INSERT INTO upload_image (id, user_id, image_path) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql_restore);
            mysqli_stmt_bind_param($stmt, "iis", $undo_id, $_SESSION['sno'], $undo_path);

            if (mysqli_stmt_execute($stmt)) {
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            Image restored successfully!
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>';
            } else {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            Error restoring image.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>';
            }
        }
    }
}

$sql = "SELECT id, user_id, image_path, image_name, image_description FROM upload_image"; 
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo '<div class="container my-2">';
    echo '<div class="row row-cols-1 row-cols-md-3 g-4">'; 

    while ($row = mysqli_fetch_assoc($result)) {
        $image_path = $row['image_path'];
        $image_name = htmlspecialchars($row['image_name']);
        $image_description = htmlspecialchars($row['image_description']);
    
        echo '<div class="col">
                <div class="card shadow-sm" style="border-radius: 10px; overflow: hidden;">
                    <div class="card-body p-0">
                        <img src="' . $image_path . '?t=' . time() . '" 
                             alt="Uploaded Image" 
                             class="img-fluid clickable-image" 
                             data-src="' . $image_path . '"
                             data-name="' . $image_name . '"
                             data-description="' . $image_description . '"
                             style="width: 100%; height: 200px; object-fit: cover; border-radius: 10px;">
                    </div>';
    
        if (isset($_SESSION['sno']) && $_SESSION['sno'] == $row['user_id']) {
            echo '<div class="text-center my-2">
                    <form action="' . htmlspecialchars($_SERVER["PHP_SELF"]) . '" method="post">
                        <input type="hidden" name="image_id" value="' . $row['id'] . '">
                        <button type="submit" name="delete" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                  </div>';
        }
    
        echo '</div></div>'; 
    }
    
    echo '</div>'; 
    echo '</div>'; 
}

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Heritage-Hub</title>
    <style>
    </style>
</head>

<body>

    <div class="modal fade" id="imageModal" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalImageName"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="" class="modal-image img-fluid" id="modalImageSource" alt="Full Size Image">
                    <p class="mt-3" id="modalImageDescription"></p>
                </div>
            </div>
        </div>
    </div>


    <?php
    include "partials/_footer.php";
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const clickableImages = document.querySelectorAll('.clickable-image');
        const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
        const modalImageSource = document.getElementById('modalImageSource');
        const modalImageName = document.getElementById('modalImageName');
        const modalImageDescription = document.getElementById('modalImageDescription');

        clickableImages.forEach(image => {
            image.addEventListener('click', function() {
                modalImageSource.src = this.dataset.src;
                modalImageName.innerText = this.dataset.name;
                modalImageDescription.innerText = this.dataset.description;
                imageModal.show();
            });
        });
    });
    </script>

</body>

</html>

<!-- 
/The code snippet above is from the upload.php file in the online_Forum directory. The code is responsible for handling file uploads from the user. The code checks if the file type is allowed (jpg, jpeg, png, pdf) and if the file size is less than or equal to 1MB. If the file passes these checks, it is moved to the 'images' directory and its details are stored in the database. If there are any errors during the upload process, appropriate error messages are displayed to the user. The code also includes Bootstrap alerts for displaying these messages to the user. The code snippet also includes the necessary HTML and PHP code for handling the file upload form submission. The code snippet demonstrates how to handle file uploads securely and provide feedback to the user during the process. -->