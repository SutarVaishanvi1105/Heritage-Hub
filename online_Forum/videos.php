<?php
// Include database connection FIRST
include "partials/db_connect.php";
include "partials/_header.php";

// Fetch uploaded videos from the database
$sql = "SELECT * FROM upload_video ORDER BY uploaded_at DESC";
$result = mysqli_query($conn, $sql);

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Heritage-Hub</title>
    <style>
        /* Custom styles for video container */
        .video-container {
            margin-bottom: 30px;
        }

        .video-box {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            background-color: #f9f9f9;
            text-align: center;
        }

        .video-box video {
            width: 100%;
            height: auto;
        }
    </style>
</head>

<body>

    <div class="container my-3">
        <h2 class="py-2">Uploaded Videos</h2>

        <div class="row">
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '
                    <div class="col-md-4 col-sm-6">
                        <div class="video-box">
                            <video controls>
                                <source src="' . $row['video_path'] . '" type="video/' . pathinfo($row['video_path'], PATHINFO_EXTENSION) . '">
                                Your browser does not support the video tag.
                            </video>
                            <p><strong>Uploaded by:</strong> ' . htmlspecialchars($row['uploaded_by']) . '</p>
                            <p><strong>Uploaded at:</strong> ' . $row['uploaded_at'] . '</p>
                            <p><strong>Description:</strong> ' . htmlspecialchars($row['description']) . '</p>';

                    // Display delete button only if user is logged in
                    if (isset($_SESSION['sno'])) {
                        echo '<div>
                                <a href="delete_video.php?video_id=' . $row['video_id'] . '" class="btn btn-danger btn-sm">Delete</a>
                            </div>';
                    }

                    echo '
                        </div>
                    </div>';
                }
            } else {
                echo '<p>No videos uploaded yet.</p>';
            }
            ?>
        </div>

    </div>


    <?php include "partials/_footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>