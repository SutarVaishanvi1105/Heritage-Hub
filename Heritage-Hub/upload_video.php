<?php
include 'config.php';

// Define upload directory for video files and thumbnails
$upload_dir = 'uploads/videos/';
$thumbnail_dir = 'uploads/thumbnails/';
$success_message = '';
$upload_error = '';

// Create directories if they don't exist with proper permissions
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}
if (!file_exists($thumbnail_dir)) {
    mkdir($thumbnail_dir, 0755, true);
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload'])) {
    // Collect and sanitize form data
    $title = isset($_POST['title']) ? htmlspecialchars(trim($_POST['title'])) : '';
    $description = isset($_POST['description']) ? htmlspecialchars(trim($_POST['description'])) : '';
    $category = isset($_POST['category']) ? htmlspecialchars(trim($_POST['category'])) : '';
    $state_id = isset($_POST['state_id']) ? filter_var($_POST['state_id'], FILTER_VALIDATE_INT) : 0;
    $upload_type = isset($_POST['upload_type']) ? $_POST['upload_type'] : 'file';
    
    // Basic validation
    if (empty($title) || empty($category) || $state_id <= 0) {
        $upload_error = "Please fill in all required fields.";
    } else {
        // Variables to store paths
        $video_url = '';
        $thumbnail = '';
        
        // Process thumbnail if uploaded
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
            $temp_name = $_FILES['thumbnail']['tmp_name'];
            $thumbnail_name = time() . '_' . basename($_FILES['thumbnail']['name']);
            $thumbnail_path = $thumbnail_dir . $thumbnail_name;
            
            // Verify it's an image file
            $check = getimagesize($temp_name);
            if ($check !== false) {
                // Get file extension and validate
                $file_extension = strtolower(pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION));
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
                
                if (in_array($file_extension, $allowed_extensions)) {
                    // Move uploaded file
                    if (move_uploaded_file($temp_name, $thumbnail_path)) {
                        $thumbnail = $thumbnail_path;
                    } else {
                        $upload_error = "Failed to upload thumbnail. Check directory permissions.";
                    }
                } else {
                    $upload_error = "Invalid image format. Allowed formats: JPG, JPEG, PNG, GIF.";
                }
            } else {
                $upload_error = "Uploaded file is not a valid image.";
            }
        } else {
            // Use default thumbnail based on category
            $valid_categories = ['attractions', 'cuisines', 'attires', 'events'];
            $category = in_array($category, $valid_categories) ? $category : 'default';
            $thumbnail = "assets/images/defaults/{$category}.jpg";
        }
        
        // Process video based on upload type if no errors so far
        if (empty($upload_error)) {
            if ($upload_type === 'file') {
                // Handle file upload
                if (isset($_FILES['video_file']) && $_FILES['video_file']['error'] === UPLOAD_ERR_OK) {
                    $temp_name = $_FILES['video_file']['tmp_name'];
                    $video_name = time() . '_' . basename($_FILES['video_file']['name']);
                    $video_path = $upload_dir . $video_name;
                    
                    // Check file type
                    $allowed_types = ['video/mp4', 'video/webm', 'video/ogg'];
                    $file_type = $_FILES['video_file']['type'];
                    
                    // Get file extension for additional validation
                    $file_extension = strtolower(pathinfo($_FILES['video_file']['name'], PATHINFO_EXTENSION));
                    $allowed_extensions = ['mp4', 'webm', 'ogg'];
                    
                    if (in_array($file_type, $allowed_types) && in_array($file_extension, $allowed_extensions)) {
                        // Get file size
                        $file_size = $_FILES['video_file']['size'];
                        $max_size = 100 * 1024 * 1024; // 100MB
                        
                        if ($file_size <= $max_size) {
                            if (move_uploaded_file($temp_name, $video_path)) {
                                $video_url = $video_path;
                            } else {
                                $upload_error = "Failed to upload video file. Check directory permissions.";
                            }
                        } else {
                            $upload_error = "File size exceeds the maximum limit of 100MB.";
                        }
                    } else {
                        $upload_error = "Invalid video format. Allowed formats: MP4, WebM, OGG.";
                    }
                } else {
                    // Handle specific upload errors
                    switch ($_FILES['video_file']['error']) {
                        case UPLOAD_ERR_INI_SIZE:
                            $upload_error = "The uploaded file exceeds the upload_max_filesize directive in php.ini.";
                            break;
                        case UPLOAD_ERR_FORM_SIZE:
                            $upload_error = "The uploaded file exceeds the MAX_FILE_SIZE directive in the HTML form.";
                            break;
                        case UPLOAD_ERR_PARTIAL:
                            $upload_error = "The uploaded file was only partially uploaded.";
                            break;
                        case UPLOAD_ERR_NO_FILE:
                            $upload_error = "No file was uploaded. Please select a video file.";
                            break;
                        default:
                            $upload_error = "Unknown error occurred while uploading the file.";
                    }
                }
            } else {
                // Handle external URL
                if (isset($_POST['video_url']) && !empty($_POST['video_url'])) {
                    $input_url = trim($_POST['video_url']);
                    
                    // Validate URL format
                    if (filter_var($input_url, FILTER_VALIDATE_URL)) {
                        $video_url = htmlspecialchars($input_url);
                        
                        // Check if it's a known video platform (optional warning)
                        $is_youtube = preg_match('/youtube\.com|youtu\.be/', $video_url);
                        $is_vimeo = preg_match('/vimeo\.com/', $video_url);
                        
                        if (!$is_youtube && !$is_vimeo && !preg_match('/\.(mp4|webm|ogg)$/', $video_url)) {
                            // Not a recognized video URL, but we'll allow it with a warning
                            $warning = "URL doesn't appear to be from a recognized video platform. Please ensure it's a valid video link.";
                        }
                    } else {
                        $upload_error = "Please enter a valid URL.";
                    }
                } else {
                    $upload_error = "Please enter a video URL.";
                }
            }
        }
        
        // If no errors and we have a video URL, insert into database
        if (empty($upload_error) && !empty($video_url)) {
            // Prepare query with placeholders
            $stmt = $conn->prepare("INSERT INTO cultural_videos (title, description, video_url, thumbnail, category, state_id, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW())");
            
            if ($stmt) {
                $stmt->bind_param("sssssi", $title, $description, $video_url, $thumbnail, $category, $state_id);
                
                if ($stmt->execute()) {
                    $success_message = "Video uploaded successfully!";
                } else {
                    $upload_error = "Database error: " . $stmt->error;
                }
                
                $stmt->close();
            } else {
                $upload_error = "Database error: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Cultural Video | Heritage Hub</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary-color: #2a6470;
            --primary-light: #e7f3f5;
            --secondary-color: #e8a87c;
            --accent-color: #c38d9e;
            --text-color: #2d3748;
            --text-light: #718096;
            --background-color: #f8f9fa;
            --card-bg: #ffffff;
            --card-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            --heading-font: 'Poppins', sans-serif;
            --body-font: 'Inter', sans-serif;
        }

        body {
            font-family: var(--body-font);
            background-color: var(--background-color);
            color: var(--text-color);
            line-height: 1.6;
        }

        .container {
            max-width: 800px;
            margin: 80px auto;
            padding: 30px;
        }

        .upload-card {
            background: white;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            padding: 40px;
        }

        .upload-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .upload-title {
            font-family: var(--heading-font);
            font-size: 28px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .upload-subtitle {
            color: var(--text-light);
            font-size: 16px;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
        }

        .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 16px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(42, 100, 112, 0.2);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .upload-toggle {
            margin-bottom: 25px;
            display: flex;
            background: var(--primary-light);
            border-radius: 10px;
            overflow: hidden;
        }

        .upload-toggle-btn {
            flex: 1;
            text-align: center;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            color: var(--text-color);
            border: none;
            background: transparent;
        }

        .upload-toggle-btn.active {
            background: var(--primary-color);
            color: white;
        }

        .upload-toggle-btn:hover:not(.active) {
            background: rgba(42, 100, 112, 0.1);
        }

        .upload-section {
            display: none;
        }

        .upload-section.active {
            display: block;
        }

        .file-upload-container {
            border: 2px dashed #e2e8f0;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }

        .file-upload-container:hover {
            border-color: var(--primary-color);
            background: var(--primary-light);
        }

        .file-upload-icon {
            font-size: 40px;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .file-upload-text {
            font-weight: 500;
            margin-bottom: 5px;
        }

        .file-upload-info {
            color: var(--text-light);
            font-size: 14px;
        }

        .file-upload-input {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .selected-file {
            margin-top: 15px;
            padding: 10px;
            background: var(--primary-light);
            border-radius: 8px;
            display: none;
        }

        .thumbnail-preview {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
            display: none;
        }

        .btn-upload {
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 14px 25px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 20px;
        }

        .btn-upload:hover {
            background: #1e4954;
            transform: translateY(-2px);
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-warning {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
                margin: 60px auto;
            }
            
            .upload-card {
                padding: 25px;
            }
            
            .upload-title {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="upload-card">
            <div class="upload-header">
                <h1 class="upload-title">Upload Cultural Video</h1>
                <p class="upload-subtitle">Share your cultural heritage with our community</p>
            </div>
            
            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($upload_error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $upload_error; ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($warning) && !empty($warning)): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo $warning; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" enctype="multipart/form-data">
                <!-- Basic Info -->
                <label class="form-label" for="title">Video Title <span class="text-danger">*</span></label>
                <input type="text" id="title" name="title" class="form-control" placeholder="Enter video title" required>
                
                <label class="form-label" for="description">Description</label>
                <textarea id="description" name="description" class="form-control" placeholder="Describe the cultural significance of this video"></textarea>
                
                <!-- Category and State -->
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label" for="category">Category <span class="text-danger">*</span></label>
                        <select id="category" name="category" class="form-control" required>
                            <option value="" selected disabled>Select a category</option>
                            <option value="attractions">Attractions</option>
                            <option value="cuisines">Cuisines</option>
                            <option value="attires">Traditional Attires</option>
                            <option value="events">Cultural Events</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="state_id">State <span class="text-danger">*</span></label>
                        <select id="state_id" name="state_id" class="form-control" required>
                            <option value="" selected disabled>Select a state</option>
                            <?php
                            // Use prepared statement for security
                            $stmt = $conn->prepare("SELECT state_id, state_name FROM state ORDER BY state_name ASC");
                            if ($stmt) {
                                $stmt->execute();
                                $result = $stmt->get_result();
                                
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='" . $row['state_id'] . "'>" . htmlspecialchars($row['state_name']) . "</option>";
                                }
                                
                                $stmt->close();
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <!-- Upload Type Toggle -->
                <div class="upload-toggle">
                    <button type="button" class="upload-toggle-btn active" data-target="file-upload">
                        <i class="fas fa-file-upload"></i> Upload Video File
                    </button>
                    <button type="button" class="upload-toggle-btn" data-target="url-upload">
                        <i class="fas fa-link"></i> Video URL
                    </button>
                </div>
                
                <!-- Hidden input to track upload type -->
                <input type="hidden" name="upload_type" id="upload_type" value="file">
                
                <!-- File Upload Section -->
                <div id="file-upload" class="upload-section active">
                    <div class="file-upload-container" id="video-upload-container">
                        <div class="file-upload-icon">
                            <i class="fas fa-video"></i>
                        </div>
                        <h3 class="file-upload-text">Drop your video file here</h3>
                        <p class="file-upload-info">Supported formats: MP4, WebM, OGG (Max 100MB)</p>
                        <input type="file" name="video_file" id="video_file" class="file-upload-input" accept="video/mp4,video/webm,video/ogg">
                    </div>
                    <div class="selected-file" id="selected-video">
                        <i class="fas fa-file-video"></i> <span id="video-file-name"></span>
                    </div>
                </div>
                
                <!-- URL Upload Section -->
                <div id="url-upload" class="upload-section">
                    <label class="form-label" for="video_url">Video URL (YouTube, Vimeo, or direct video link) <span class="text-danger">*</span></label>
                    <input type="url" id="video_url" name="video_url" class="form-control" placeholder="https://www.youtube.com/watch?v=example">
                </div>
                
                <!-- Thumbnail Upload -->
                <label class="form-label">Video Thumbnail (Optional)</label>
                <img id="thumbnail-preview" class="thumbnail-preview" alt="Thumbnail preview">
                <div class="file-upload-container">
                    <div class="file-upload-icon">
                        <i class="fas fa-image"></i>
                    </div>
                    <h3 class="file-upload-text">Upload a thumbnail image</h3>
                    <p class="file-upload-info">Recommended size: 1280×720px (16:9)</p>
                    <input type="file" name="thumbnail" id="thumbnail" class="file-upload-input" accept="image/jpeg,image/png,image/gif">
                </div>
                <div class="selected-file" id="selected-thumbnail">
                    <i class="fas fa-file-image"></i> <span id="thumbnail-file-name"></span>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" name="upload" class="btn-upload">
                    <i class="fas fa-cloud-upload-alt"></i> Upload Video
                </button>
            </form>
        </div>
    </div>

    <script src="assets/js/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Toggle between upload types
            $('.upload-toggle-btn').on('click', function() {
                $('.upload-toggle-btn').removeClass('active');
                $(this).addClass('active');
                
                const target = $(this).data('target');
                $('.upload-section').removeClass('active');
                $('#' + target).addClass('active');
                
                // Update hidden input value
                $('#upload_type').val(target === 'file-upload' ? 'file' : 'url');
            });
            
            // Video file upload
            $('#video_file').on('change', function() {
                const file = this.files[0];
                if (file) {
                    $('#video-file-name').text(file.name);
                    $('#selected-video').css('display', 'block');
                    
                    // Validate file size (100MB max)
                    const maxSize = 100 * 1024 * 1024; // 100MB in bytes
                    if (file.size > maxSize) {
                        alert('File size exceeds 100MB. Please choose a smaller file.');
                        this.value = '';
                        $('#selected-video').css('display', 'none');
                    }
                    
                    // Validate file type
                    const fileType = file.type;
                    const validTypes = ['video/mp4', 'video/webm', 'video/ogg'];
                    if (!validTypes.includes(fileType)) {
                        alert('Invalid file type. Please upload MP4, WebM, or OGG video files only.');
                        this.value = '';
                        $('#selected-video').css('display', 'none');
                    }
                } else {
                    $('#selected-video').css('display', 'none');
                }
            });
            
            // Thumbnail upload and preview
            $('#thumbnail').on('change', function() {
                const file = this.files[0];
                if (file) {
                    // Validate file type
                    const fileType = file.type;
                    const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
                    
                    if (!validTypes.includes(fileType)) {
                        alert('Invalid image format. Please upload JPG, PNG, or GIF images only.');
                        this.value = '';
                        $('#selected-thumbnail').css('display', 'none');
                        $('#thumbnail-preview').css('display', 'none');
                        return;
                    }
                    
                    $('#thumbnail-file-name').text(file.name);
                    $('#selected-thumbnail').css('display', 'block');
                    
                    // Preview image
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#thumbnail-preview').attr('src', e.target.result);
                        $('#thumbnail-preview').css('display', 'block');
                    }
                    reader.readAsDataURL(file);
                } else {
                    $('#selected-thumbnail').css('display', 'none');
                    $('#thumbnail-preview').css('display', 'none');
                }
            });
            
            // Prevent form submission if required fields are empty
            $('form').on('submit', function(e) {
                const uploadType = $('#upload_type').val();
                
                if (uploadType === 'file' && !$('#video_file').val()) {
                    alert('Please select a video file to upload.');
                    e.preventDefault();
                    return false;
                } else if (uploadType === 'url' && !$('#video_url').val()) {
                    alert('Please enter a video URL.');
                    e.preventDefault();
                    return false;
                }
                
                if (!$('#title').val().trim()) {
                    alert('Please enter a video title.');
                    $('#title').focus();
                    e.preventDefault();
                    return false;
                }
                
                if (!$('#category').val()) {
                    alert('Please select a category.');
                    $('#category').focus();
                    e.preventDefault();
                    return false;
                }
                
                if (!$('#state_id').val()) {
                    alert('Please select a state.');
                    $('#state_id').focus();
                    e.preventDefault();
                    return false;
                }
            });
            
            // Drag and drop functionality
            $('#video-upload-container').on('dragover', function(e) {
                e.preventDefault();
                $(this).css('background-color', 'var(--primary-light)');
                $(this).css('border-color', 'var(--primary-color)');
            });
            
            $('#video-upload-container').on('dragleave', function(e) {
                e.preventDefault();
                $(this).css('background-color', '');
                $(this).css('border-color', '');
            });
            
            $('#video-upload-container').on('drop', function(e) {
                e.preventDefault();
                $(this).css('background-color', '');
                $(this).css('border-color', '');
                
                const dt = e.originalEvent.dataTransfer;
                const file = dt.files[0];
                
                if (file && file.type.startsWith('video/')) {
                    const validTypes = ['video/mp4', 'video/webm', 'video/ogg'];
                    if (validTypes.includes(file.type)) {
                        $('#video_file')[0].files = dt.files;
                        $('#video-file-name').text(file.name);
                        $('#selected-video').css('display', 'block');
                        
                        // Validate file size
                        const maxSize = 100 * 1024 * 1024; // 100MB
                        if (file.size > maxSize) {
                            alert('File size exceeds 100MB. Please choose a smaller file.');
                            $('#video_file').val('');
                            $('#selected-video').css('display', 'none');
                        }
                    } else {
                        alert('Invalid video format. Please upload MP4, WebM, or OGG format.');
                    }
                } else {
                    alert('Please drop a valid video file.');
                }
            });
        });
    </script>
</body>
</html>