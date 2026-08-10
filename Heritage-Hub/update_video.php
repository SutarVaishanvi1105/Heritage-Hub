<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Cultural Video</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"], select, textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        textarea { height: 100px; }
        .btn {
            padding: 10px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn:hover { background-color: #45a049; }
        .message { padding: 10px; margin: 10px 0; border-radius: 4px; }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
        .video-select { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Update Cultural Video</h2>

        <!-- Option to search by ID or select from list -->
        <div class="form-group">
            <form method="GET">
                <div class="form-group">
                    <label>Find Video:</label>
                    <select name="search_method" id="search_method" onchange="toggleSearchMethod()">
                        <option value="id">Search by ID</option>
                        <option value="list">Select from list</option>
                    </select>
                </div>
                
                <div id="id_search" class="form-group">
                    <label>Enter Video ID:</label>
                    <input type="number" name="id">
                </div>
                
                <div id="list_search" class="form-group" style="display:none;">
                    <label>Select a Video:</label>
                    <select name="id">
                        <option value="">-- Select a Video --</option>
                        <?php
                        $videos_result = mysqli_query($conn, "SELECT cv.id, cv.title, s.state_name 
                                                           FROM cultural_videos cv
                                                           JOIN state s ON cv.state_id = s.state_id
                                                           ORDER BY s.state_name, cv.title");
                        while ($video_option = mysqli_fetch_assoc($videos_result)) {
                            echo "<option value='{$video_option['id']}'>{$video_option['title']} ({$video_option['state_name']})</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <input type="submit" class="btn" value="Fetch Video">
                </div>
            </form>
        </div>

        <script>
            function toggleSearchMethod() {
                var method = document.getElementById('search_method').value;
                if (method === 'id') {
                    document.getElementById('id_search').style.display = 'block';
                    document.getElementById('list_search').style.display = 'none';
                } else {
                    document.getElementById('id_search').style.display = 'none';
                    document.getElementById('list_search').style.display = 'block';
                }
            }
        </script>

<?php
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $sql = "SELECT * FROM cultural_videos WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $video = mysqli_fetch_assoc($result);

    if ($video) {
?>
        <!-- Update Form -->
        <form method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars($video['id']) ?>">

            <div class="form-group">
                <label>Title:</label>
                <input type="text" name="title" value="<?= htmlspecialchars($video['title']) ?>" required>
            </div>

            <div class="form-group">
                <label>Description:</label>
                <textarea name="description"><?= htmlspecialchars($video['description']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Video Source:</label>
                <select name="video_source" id="video_source" onchange="toggleVideoInput()">
                    <option value="url" selected>External URL</option>
                    <option value="upload">Upload New Video</option>
                </select>
            </div>

            <div id="url_input" class="form-group">
                <label>Video URL:</label>
                <input type="text" name="video_url" id="video_url" value="<?= htmlspecialchars($video['video_url']) ?>">
                <small>Enter a direct video URL or embedding code from platforms like YouTube</small>
            </div>

            <div id="file_input" class="form-group" style="display:none;">
                <label>Upload Video:</label>
                <input type="file" name="video_file" id="video_file" accept="video/*">
                <small>Max file size: 50MB. Supported formats: MP4, WebM</small>
            </div>

            <div class="form-group">
                <label>Category:</label>
                <select name="category" required>
                    <?php
                    $categories = ['attractions', 'cuisines', 'attires', 'events'];
                    foreach ($categories as $cat) {
                        $selected = $video['category'] == $cat ? 'selected' : '';
                        echo "<option value='" . htmlspecialchars($cat) . "' $selected>" . ucfirst(htmlspecialchars($cat)) . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>State:</label>
                <select name="state_id" required>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM state ORDER BY state_name");
                    while ($row = mysqli_fetch_assoc($result)) {
                        $selected = $video['state_id'] == $row['state_id'] ? 'selected' : '';
                        echo "<option value='" . htmlspecialchars($row['state_id']) . "' $selected>" . htmlspecialchars($row['state_name']) . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <input type="submit" name="update" class="btn" value="Update Video">
            </div>
        </form>

        <script>
            function toggleVideoInput() {
                var source = document.getElementById('video_source').value;
                if (source === 'url') {
                    document.getElementById('url_input').style.display = 'block';
                    document.getElementById('file_input').style.display = 'none';
                } else {
                    document.getElementById('url_input').style.display = 'none';
                    document.getElementById('file_input').style.display = 'block';
                }
            }
        </script>

<?php
    } else {
        echo "<div class='message error'>Video not found.</div>";
    }
}

if (isset($_POST['update'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $state_id = mysqli_real_escape_string($conn, $_POST['state_id']);
    
    // Handle different video sources
    $video_url = '';
    
    if ($_POST['video_source'] == 'url') {
        $video_url = mysqli_real_escape_string($conn, $_POST['video_url']);
    } elseif ($_POST['video_source'] == 'upload' && isset($_FILES['video_file'])) {
        // Handle file upload
        $target_dir = "uploads/videos/";
        $file_name = time() . "_" . basename($_FILES["video_file"]["name"]);
        $target_file = $target_dir . $file_name;
        
        // Create directory if it doesn't exist
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        if (move_uploaded_file($_FILES["video_file"]["tmp_name"], $target_file)) {
            $video_url = $target_file;
        } else {
            echo "<div class='message error'>Sorry, there was an error uploading your file.</div>";
            exit;
        }
    }
    
    // If no new file was uploaded but using file option, keep existing URL
    if ($_POST['video_source'] == 'upload' && empty($video_url)) {
        $result = mysqli_query($conn, "SELECT video_url FROM cultural_videos WHERE id = $id");
        $current = mysqli_fetch_assoc($result);
        $video_url = $current['video_url'];
    }

    $sql = "UPDATE cultural_videos SET 
            title = '$title',
            description = '$description',
            video_url = '$video_url',
            category = '$category',
            state_id = '$state_id'
            WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        echo "<div class='message success'>Video updated successfully!</div>";
    } else {
        echo "<div class='message error'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>
    </div>
</body>
</html>