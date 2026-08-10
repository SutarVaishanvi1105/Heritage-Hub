<?php
session_start();
require_once 'config.php';

// Check if ID is provided in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: attractions.php');
    exit;
}

$attraction_id = intval($_GET['id']);

// Connect to database
try {
    $pdo = new PDO("mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Fetch attraction details
try {
    $stmt = $pdo->prepare("SELECT * FROM attractions WHERE id = ?");
    $stmt->execute([$attraction_id]);
    $attraction = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$attraction) {
        header('Location: attractions.php');
        exit;
    }

    // ✅ NOW it's safe to access location_link
    $locationLink = $attraction['location_link'];

    // Fetch related attractions from the same state
    $stmt = $pdo->prepare("SELECT * FROM attractions WHERE `state` = ? AND id != ? LIMIT 3");
    $stmt->execute([$attraction['state'], $attraction_id]);
    $related_attractions = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Query failed: " . $e->getMessage());
}


// Fetch related videos - Updated query to properly filter videos
try {
    // Query to get videos related to this attraction by category AND state
    $video_stmt = $pdo->prepare("
        SELECT cv.id, cv.title, cv.description, cv.video_url, cv.thumbnail, cv.category, s.state_name 
        FROM cultural_videos cv 
        JOIN `state` s ON cv.state_id = s.state_id 
        WHERE (cv.category = ? OR s.state_name = ?) 
        ORDER BY 
            CASE 
                WHEN cv.category = ? THEN 1 
                WHEN s.state_name = ? THEN 2 
                ELSE 3 
            END,
            cv.created_at DESC 
        LIMIT 6
    ");
    $video_stmt->execute([
        $attraction['category'], 
        $attraction['state'],
        $attraction['category'], 
        $attraction['state']
    ]);
    $related_videos = $video_stmt->fetchAll(PDO::FETCH_ASSOC);
    $video_count = count($related_videos);
} catch (PDOException $e) {
    $related_videos = [];
    $video_count = 0;
}

// Check if attraction is saved by the current user
$is_saved = false;
if (isset($_SESSION['user_id'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM saved_attractions WHERE user_id = ? AND attraction_id = ?");
        $stmt->execute([$_SESSION['user_id'], $attraction_id]);
        $is_saved = $stmt->fetch() ? true : false;
    } catch (PDOException $e) {
        // Just ignore and default to not saved
        $is_saved = false;
    }
}

// Handle save/unsave attraction
$save_message = '';
if (isset($_POST['save_attraction'])) {
    if (!isset($_SESSION['user_id'])) {
        $save_message = '<div class="alert alert-warning">Please login to save this attraction.</div>';
    } else {
        $user_id = $_SESSION['user_id'];
        
        try {
            if ($is_saved) {
                // Unsave attraction
                $stmt = $pdo->prepare("DELETE FROM saved_attractions WHERE user_id = ? AND attraction_id = ?");
                $stmt->execute([$user_id, $attraction_id]);
                $is_saved = false;
                $save_message = '<div class="alert alert-success">Attraction removed from your saved list.</div>';
            } else {
                // Save attraction
                $stmt = $pdo->prepare("INSERT INTO saved_attractions (user_id, attraction_id, saved_at) VALUES (?, ?, NOW())");
                $stmt->execute([$user_id, $attraction_id]);
                $is_saved = true;
                $save_message = '<div class="alert alert-success">Attraction saved to your profile!</div>';
            }
        } catch (PDOException $e) {
            $save_message = '<div class="alert alert-danger">Failed to update saved attractions. Please try again.</div>';
        }
    }
}

// Function to format date
function formatDate($date) {
    return date('F j, Y', strtotime($date));
}

// Get reviews for this attraction if available
try {
    $stmt = $pdo->prepare("SELECT r.*, u.username FROM reviews r 
                           JOIN users u ON r.user_id = u.id 
                           WHERE r.attraction_id = ? 
                           ORDER BY r.created_at DESC");
    $stmt->execute([$attraction_id]);
    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $reviews = [];
}

// Check if user is logged in for reviews
$is_logged_in = isset($_SESSION['user_id']);
$user_id = $is_logged_in ? $_SESSION['user_id'] : null;

// Handle review submission
$review_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if (!$is_logged_in) {
        $review_message = '<div class="alert alert-warning">Please login to leave a review.</div>';
    } else {
        $rating = intval($_POST['rating']);
        $comment = trim($_POST['comment']);
        
        if ($rating < 1 || $rating > 5) {
            $review_message = '<div class="alert alert-danger">Please select a valid rating.</div>';
        } elseif (empty($comment)) {
            $review_message = '<div class="alert alert-danger">Please enter a comment.</div>';
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO reviews (attraction_id, user_id, rating, comment, created_at) 
                                      VALUES (?, ?, ?, ?, NOW())");
                $stmt->execute([$attraction_id, $user_id, $rating, $comment]);
                $review_message = '<div class="alert alert-success">Your review has been submitted successfully!</div>';
                
                // Refresh the page to show the new review
                header("Location: attraction-details.php?id=$attraction_id&reviewed=1");
                exit;
            } catch (PDOException $e) {
                $review_message = '<div class="alert alert-danger">Failed to submit review. Please try again.</div>';
            }
        }
    }
}

// Show success message if review was just submitted
if (isset($_GET['reviewed']) && $_GET['reviewed'] == 1) {
    $review_message = '<div class="alert alert-success">Your review has been submitted successfully!</div>';
}

// Calculate average rating
$average_rating = 0;
$total_reviews = count($reviews);
if ($total_reviews > 0) {
    $sum = 0;
    foreach ($reviews as $review) {
        $sum += $review['rating'];
    }
    $average_rating = round($sum / $total_reviews, 1);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $attraction['name']; ?> | Heritage Hub</title>

    <!-- Fonts & Icons -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700;900&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Lightbox CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css">

    <style>
    :root {
        --primary: #e63946;
        --secondary: #457b9d;
        --dark: #1d3557;
        --light: #f1faee;
        --accent: #a8dadc;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--light);
        color: var(--dark);
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        font-family: 'Playfair Display', serif;
    }

    /* Header/Nav */
    .navbar {
        background-color: rgba(255, 255, 255, 0.95);
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        padding: 1rem 2rem;
        position: fixed;
        width: 100%;
        z-index: 1000;
        transition: all 0.3s ease;
    }

    .navbar-brand {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: 1.5rem;
        color: var(--primary);
    }

    .nav-link {
        font-weight: 500;
        margin: 0 10px;
        position: relative;
        color: var(--dark);
    }

    .nav-link::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 0;
        height: 2px;
        background-color: var(--primary);
        transition: width 0.3s ease;
    }

    .nav-link:hover::after {
        width: 100%;
    }

    /* Page Header */
    .attraction-header {
        background-size: cover;
        background-position: center;
        position: relative;
        height: 70vh;
        display: flex;
        align-items: flex-end;
        color: white;
    }

    .attraction-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.7));
        z-index: 1;
    }

    .attraction-header-content {
        position: relative;
        z-index: 2;
        padding-bottom: 60px;
    }

    .attraction-title {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 15px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    }

    .attraction-location {
        font-size: 1.2rem;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
    }

    .attraction-location i {
        margin-right: 10px;
        color: var(--primary);
    }

    .attraction-badge {
        display: inline-block;
        background-color: var(--primary);
        color: white;
        padding: 5px 15px;
        border-radius: 50px;
        font-weight: 500;
        margin-right: 10px;
    }

    /* Save Attraction Button */
    .btn-outline-light {
        border-color: white;
        color: white;
    }

    .btn-outline-light:hover {
        background-color: rgba(255, 255, 255, 0.2);
    }

    /* Content Section */
    .section {
        padding: 80px 0;
    }

    .section-title {
        font-size: 2.5rem;
        color: var(--dark);
        margin-bottom: 30px;
        position: relative;
        padding-bottom: 15px;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 80px;
        height: 3px;
        background-color: var(--primary);
    }

    .attraction-content {
        background-color: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        padding: 40px;
        margin-bottom: 40px;
    }

    .attraction-description {
        line-height: 1.8;
        margin-bottom: 30px;
    }

    .key-info {
        background-color: var(--light);
        border-radius: 10px;
        padding: 30px;
        margin-bottom: 30px;
    }

    .info-item {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }

    .info-item:last-child {
        margin-bottom: 0;
    }

    .info-icon {
        width: 50px;
        height: 50px;
        background-color: var(--accent);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 20px;
        color: var(--dark);
        font-size: 1.2rem;
    }

    .info-content h5 {
        font-size: 1.1rem;
        margin-bottom: 5px;
    }

    .info-content p {
        color: #666;
        margin-bottom: 0;
    }

    /* Gallery */
    .gallery-section {
        margin-bottom: 40px;
    }

    .gallery-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        grid-gap: 15px;
    }

    .gallery-item {
        overflow: hidden;
        border-radius: 10px;
        position: relative;
    }

    .gallery-item img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .gallery-item:hover img {
        transform: scale(1.1);
    }

    /* Map */
    .map-container {
        height: 400px;
        border-radius: 15px;
        overflow: hidden;
        margin-bottom: 40px;
    }

    /* Reviews Section */
    .reviews-section {
        margin-bottom: 40px;
    }

    .review-card {
        background-color: white;
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .reviewer {
        font-weight: 600;
    }

    .review-date {
        color: #777;
        font-size: 0.9rem;
    }

    .review-rating {
        color: #ffc107;
        margin-bottom: 10px;
    }

    .review-text {
        color: #555;
        line-height: 1.6;
    }

    .review-form {
        background-color: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    .rating-container {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }

    .rating-stars {
        display: flex;
        margin-left: 15px;
    }

    .rating-stars i {
        color: #ddd;
        font-size: 1.5rem;
        margin-right: 5px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .rating-stars i.active {
        color: #ffc107;
    }

    /* Related Attractions */
    .related-section {
        background-color: var(--light);
        padding: 80px 0;
    }

    .related-title {
        text-align: center;
        font-size: 2.5rem;
        margin-bottom: 50px;
        position: relative;
    }

    .related-title::after {
        content: '';
        position: absolute;
        bottom: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background-color: var(--primary);
    }

    .attraction-card {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
        transition: all 0.3s ease;
        background: white;
        height: 100%;
    }

    .attraction-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .attraction-img {
        width: 100%;
        height: 220px;
        object-fit: cover;
    }

    .attraction-details {
        padding: 25px;
    }

    .attraction-details h3 {
        font-size: 1.5rem;
        margin-bottom: 10px;
        color: var(--dark);
    }

    .card-location {
        margin-bottom: 15px;
        color: var(--primary);
        font-weight: 500;
        display: flex;
        align-items: center;
    }

    .card-location i {
        margin-right: 8px;
    }

    .attraction-description {
        color: #666;
        margin-bottom: 20px;
        line-height: 1.6;
    }

    .attraction-link {
        color: var(--primary);
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .attraction-link i {
        margin-left: 5px;
        transition: all 0.3s ease;
    }

    .attraction-link:hover {
        color: var(--dark);
    }

    .attraction-link:hover i {
        transform: translateX(5px);
    }

    .attraction-key-info {
        background-color: rgba(241, 250, 238, 0.5);
        border-radius: 8px;
        padding: 12px;
        margin: 15px 0;
    }

    .info-row {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
        font-size: 0.9rem;
        color: #444;
    }

    .info-row:last-child {
        margin-bottom: 0;
    }

    .info-row i {
        color: var(--primary);
        margin-right: 10px;
        min-width: 18px;
    }

    .attraction-description {
        margin: 15px 0;
        line-height: 1.6;
    }

    .cultural-significance {
        background-color: rgba(168, 218, 220, 0.2);
        border-left: 3px solid var(--secondary);
        padding: 12px 15px;
        margin-bottom: 20px;
        border-radius: 0 8px 8px 0;
    }

    .cultural-significance h5 {
        color: var(--dark);
        margin-bottom: 8px;
        font-size: 1rem;
    }

    .cultural-significance p {
        font-size: 0.9rem;
        color: #555;
        margin-bottom: 0;
        line-height: 1.5;
    }

    /* Video Section Styles */
    .videos-section {
        margin-top: 40px;
        margin-bottom: 40px;
    }

    .video-card {
        background-color: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }

    .video-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
    }

    .video-thumbnail {
        position: relative;
        overflow: hidden;
        height: 180px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f4f4f4;
    }

    .video-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .default-thumbnail {
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #e8f4f8;
        color: var(--secondary);
        font-size: 2.5rem;
    }

    .play-button {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 50px;
        height: 50px;
        background-color: rgba(230, 57, 70, 0.8);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .video-card:hover .play-button {
        opacity: 1;
    }

    .video-title {
        padding: 15px;
        font-size: 1rem;
        font-weight: 600;
        color: var(--dark);
        margin: 0;
        line-height: 1.4;
    }

    .video-link {
        text-decoration: none;
        color: inherit;
        display: block;
    }

    @media (max-width: 767px) {
        .videos-section .row {
            margin-left: -10px;
            margin-right: -10px;
        }

        .videos-section .col-md-4 {
            padding-left: 10px;
            padding-right: 10px;
        }

        .video-thumbnail {
            height: 150px;
        }
    }

    .attraction-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }

    .attraction-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .related-section {
        background-color: var(--light);
        padding: 80px 0;
    }

    /* Improved responsive styling */
    @media (max-width: 991px) {
        .attraction-card {
            margin-bottom: 30px;
        }
    }

    /* Back button */
    .back-button {
        display: inline-flex;
        align-items: center;
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        margin-bottom: 30px;
        transition: all 0.3s ease;
    }

    .back-button i {
        margin-right: 10px;
        transition: all 0.3s ease;
    }

    .back-button:hover {
        color: var(--dark);
    }

    .back-button:hover i {
        transform: translateX(-5px);
    }

    /* Average Rating */
    .average-rating {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }

    .average-stars {
        color: #ffc107;
        font-size: 1.5rem;
        margin-right: 15px;
    }

    .average-number {
        font-size: 1.2rem;
        font-weight: 600;
    }

    .total-reviews {
        color: #777;
        margin-left: 10px;
    }

    /* Footer */
    footer {
        background-color: var(--dark);
        color: white;
        padding: 80px 0 30px;
    }

    .footer-logo {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 700;
        color: white;
        margin-bottom: 20px;
        display: block;
    }

    .footer-about p {
        color: rgba(255, 255, 255, 0.7);
        line-height: 1.8;
        margin-bottom: 25px;
    }

    .social-icons {
        display: flex;
        gap: 15px;
    }

    .social-icons a {
        width: 40px;
        height: 40px;
        background-color: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
        transition: all 0.3s ease;
    }

    .social-icons a:hover {
        background-color: var(--primary);
        transform: translateY(-5px);
    }

    .footer-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 25px;
        position: relative;
        padding-bottom: 10px;
    }

    .footer-title:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 2px;
        background-color: var(--primary);
    }

    .footer-links {
        list-style: none;
        padding: 0;
    }

    .footer-links li {
        margin-bottom: 12px;
    }

    .footer-links a {
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
    }

    .footer-links a i {
        margin-right: 10px;
        color: var(--primary);
        font-size: 0.8rem;
    }

    .footer-links a:hover {
        color: white;
        transform: translateX(5px);
    }

    .contact-info {
        margin-bottom: 20px;
        display: flex;
        align-items: flex-start;
    }

    .contact-info i {
        color: var(--primary);
        font-size: 1.2rem;
        margin-right: 15px;
        margin-top: 5px;
    }

    .contact-info span {
        color: rgba(255, 255, 255, 0.7);
        line-height: 1.6;
    }

    .footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 30px;
        margin-top: 50px;
        text-align: center;
    }

    .footer-bottom p {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9rem;
    }

    /* Responsive styles */
    @media (max-width: 991px) {
        .page-title {
            font-size: 2.8rem;
        }

        .section {
            padding: 60px 0;
        }
    }

    @media (max-width: 767px) {
        .page-title {
            font-size: 2.2rem;
        }

        .filter-buttons {
            justify-content: center;
        }

        .state-title {
            font-size: 1.8rem;
        }
    }

    /* Add responsive styles for mobile devices */
    @media (max-width: 768px) {
        .attraction-header {
            height: 50vh;
        }

        .attraction-title {
            font-size: 2.5rem;
        }

        .gallery-container {
            grid-template-columns: repeat(2, 1fr);
        }

        .section {
            padding: 60px 0;
        }

        .attraction-content {
            padding: 25px;
        }
    }

    @media (max-width: 576px) {
        .attraction-title {
            font-size: 2rem;
        }

        .gallery-container {
            grid-template-columns: 1fr;
        }

        .attraction-header-content {
            padding-bottom: 40px;
        }

        .section-title {
            font-size: 2rem;
        }

        .footer-logo {
            font-size: 1.8rem;
        }
    }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">Heritage Hub</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="attractions.php">Attractions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cuisines.php">Cuisines</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="attires.php">Attires</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="events.php">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="videos.php">Videos</a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">My Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="videos.php">Login</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Attraction Header -->
    <header class="attraction-header" style="background-image: url('<?php echo $attraction['image_path']; ?>');">
        <div class="container attraction-header-content">
            <h1 class="attraction-title"><?php echo $attraction['name']; ?></h1>
            <div class="attraction-location">
                <i class="fas fa-map-marker-alt"></i>
                <span><?php echo $attraction['location'] . ', ' . $attraction['state']; ?></span>
            </div>
            <div class="mb-4">
                <?php if (!empty($attraction['category'])): ?>
                <span class="attraction-badge">
                    <i class="fas fa-tag me-1"></i><?php echo $attraction['category']; ?>
                </span>
                <?php endif; ?>

                <?php if ($average_rating > 0): ?>
                <span class="attraction-badge">
                    <i class="fas fa-star me-1"></i><?php echo $average_rating; ?> (<?php echo $total_reviews; ?>
                    reviews)
                </span>
                <?php endif; ?>
            </div>
            <form method="post" action="" class="d-inline">
                <button type="submit" name="save_attraction" class="btn btn-outline-light">
                    <?php if ($is_saved): ?>
                    <i class="fas fa-heart me-2"></i>Saved to My List
                    <?php else: ?>
                    <i class="far fa-heart me-2"></i>Save to My List
                    <?php endif; ?>
                </button>
            </form>

            <!-- <div class="mt-4">
                <a href="videos.php?attraction_id=<?php echo $attraction_id; ?>" class="btn btn-light">
                    <i class="fas fa-video me-2"></i>Watch Related Videos
                </a>
            </div> -->
        </div>
    </header>

    <!-- Save Message -->
    <?php if (!empty($save_message)): ?>
    <div class="container mt-4">
        <?php echo $save_message; ?>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <div class="container section">
        <a href="attractions.php" class="back-button">
            <i class="fas fa-arrow-left"></i> Back to All Attractions
        </a>

        <div class="row">
            <div class="col-lg-10">
                <div class="attraction-content">
                    <h2 class="section-title">About</h2>
                    <div class="attraction-description">
                        <?php echo nl2br($attraction['description']); ?>
                    </div>

                    <?php if (!empty($attraction['cultural_significance'])): ?>
                    <div class="cultural-significance">
                        <h5><i class="fas fa-landmark me-2"></i>Cultural Significance</h5>
                        <p><?php echo nl2br($attraction['cultural_significance']); ?></p>
                    </div>
                    <?php endif; ?>

                    <!-- Updated HTML section for videos in attraction-details.php -->
                    <?php if ($video_count > 0): ?>
                    <div class="videos-section mt-5">
                        <h3 class="mb-4">
                            <i class="fas fa-video me-2"></i>
                            Related Videos (<?php echo $video_count; ?>)
                        </h3>
                        <div class="row">
                            <?php foreach ($related_videos as $video): ?>
                            <div class="col-md-4 mb-4">
                                <div class="video-card">
                                    <div class="video-thumbnail-container"
                                        onclick="openVideoModal('<?php echo htmlspecialchars($video['video_url']); ?>')">
                                        <?php if (!empty($video['thumbnail'])): ?>
                                        <div class="video-thumbnail">
                                            <img src="<?php echo htmlspecialchars($video['thumbnail']); ?>"
                                                alt="<?php echo htmlspecialchars($video['title']); ?>"
                                                class="img-fluid rounded">
                                            <div class="play-button">
                                                <i class="fas fa-play"></i>
                                            </div>
                                        </div>
                                        <?php else: ?>
                                        <div class="video-thumbnail default-thumbnail">
                                            <i class="fas fa-video"></i>
                                            <div class="play-button">
                                                <i class="fas fa-play"></i>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="video-details mt-2">
                                        <h5 class="video-title"><?php echo htmlspecialchars($video['title']); ?></h5>
                                        <p class="video-description text-muted small">
                                            <?php echo htmlspecialchars(substr($video['description'], 0, 80)) . '...'; ?>
                                        </p>
                                        <span
                                            class="badge bg-primary me-1"><?php echo htmlspecialchars($video['category']); ?></span>
                                        <span
                                            class="badge bg-secondary"><?php echo htmlspecialchars($video['state_name']); ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <!-- Updated link to pass attraction-specific parameters -->
                        <div class="text-center mt-3">
                            <a href="videos.php?category=<?php echo urlencode($attraction['category']); ?>&region=<?php echo urlencode($attraction['state']); ?>&attraction_related=1"
                                class="btn btn-outline-primary me-2">
                                <i class="fas fa-film me-2"></i>View All Related Videos
                            </a>
                            <a href="videos.php" class="btn btn-outline-secondary">
                                <i class="fas fa-video me-2"></i>Browse All Videos
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($locationLink)): ?>
                    <div class="map-container" style="margin-top: 20px;">
                        <iframe src="<?php echo htmlspecialchars($locationLink); ?>" width="100%" height="400"
                            style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>

                    <!-- Video Modal for attraction details page -->
                    <div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-xl">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="videoModalLabel">Video Player</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-0">
                                    <div class="ratio ratio-16x9">
                                        <video id="modalVideoPlayer" class="w-100" controls style="display: none;">
                                            <source src="" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                        <iframe id="modalVideoIframe" class="w-100" frameborder="0"
                                            style="display: none;" allow="autoplay; fullscreen; picture-in-picture"
                                            allowfullscreen></iframe>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                    // Video modal functionality for attraction details page
                    function openVideoModal(videoUrl) {
                        const modal = new bootstrap.Modal(document.getElementById('videoModal'));
                        const videoPlayer = document.getElementById('modalVideoPlayer');
                        const videoIframe = document.getElementById('modalVideoIframe');

                        // Reset both players
                        videoPlayer.style.display = 'none';
                        videoIframe.style.display = 'none';
                        videoPlayer.pause();
                        videoIframe.src = "";

                        if (videoUrl.includes("youtube.com") || videoUrl.includes("youtu.be")) {
                            // YouTube videos
                            let videoId = "";
                            if (videoUrl.includes("youtube.com/watch?v=")) {
                                videoId = videoUrl.split("v=")[1].split("&")[0];
                            } else if (videoUrl.includes("youtu.be/")) {
                                videoId = videoUrl.split("youtu.be/")[1];
                            }

                            if (videoId) {
                                const embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0`;
                                videoIframe.src = embedUrl;
                                videoIframe.style.display = 'block';
                            }
                        } else if (videoUrl.includes("vimeo.com")) {
                            // Vimeo videos
                            let vimeoId = videoUrl.split("vimeo.com/")[1].split("?")[0];
                            if (vimeoId) {
                                const embedUrl = `https://player.vimeo.com/video/${vimeoId}?autoplay=1`;
                                videoIframe.src = embedUrl;
                                videoIframe.style.display = 'block';
                            }
                        } else {
                            // Direct video files
                            videoPlayer.querySelector("source").src = videoUrl;
                            videoPlayer.load();
                            videoPlayer.style.display = 'block';
                            videoPlayer.play().catch(e => console.log("Autoplay prevented:", e));
                        }

                        modal.show();
                    }

                    // Clean up when modal is hidden
                    document.getElementById('videoModal').addEventListener('hidden.bs.modal', function() {
                        const videoPlayer = document.getElementById('modalVideoPlayer');
                        const videoIframe = document.getElementById('modalVideoIframe');

                        videoPlayer.pause();
                        videoPlayer.currentTime = 0;
                        videoPlayer.querySelector("source").src = "";
                        videoPlayer.load();
                        videoIframe.src = "";
                    });
                    </script>

                    <?php endif; ?>


                    <!-- Gallery Section -->
                    <?php if (!empty($attraction['gallery'])): ?>
                    <div class="gallery-section">
                        <h3 class="mb-4">Photo Gallery</h3>
                        <div class="gallery-container">
                            <?php
                            $gallery = explode(',', $attraction['gallery']);
                            foreach ($gallery as $image): ?>
                            <div class="gallery-item">
                                <a href="<?php echo trim($image); ?>" data-lightbox="attraction-gallery">
                                    <img src="<?php echo trim($image); ?>" alt="<?php echo $attraction['name']; ?>">
                                </a>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Reviews Section
                <div class="reviews-section">
                    <h2 class="section-title">Reviews</h2>

                    <?php if (!empty($review_message)): ?>
                    <?php echo $review_message; ?>
                    <?php endif; ?>

                    <?php if ($total_reviews > 0): ?>
                    <div class="average-rating">
                        <div class="average-stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star <?php echo ($i <= $average_rating) ? 'active' : ''; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <div class="average-number"><?php echo $average_rating; ?></div>
                        <div class="total-reviews">(<?php echo $total_reviews; ?> reviews)</div>
                    </div>

                    <div class="reviews-container">
                        <?php foreach ($reviews as $review): ?>
                        <div class="review-card">
                            <div class="review-header">
                                <div class="reviewer"><?php echo htmlspecialchars($review['username']); ?></div>
                                <div class="review-date"><?php echo formatDate($review['created_at']); ?></div>
                            </div>
                            <div class="review-rating">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?php echo ($i <= $review['rating']) ? 'active' : ''; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <div class="review-text"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <p>No reviews yet. Be the first to review this attraction!</p>
                    <?php endif; ?>
                </div> -->


                <!-- Map Section -->
                <?php if (!empty($attraction['map_latitude']) && !empty($attraction['map_longitude'])): ?>
                <div class="map-container" id="attractionMap"></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Related Attractions Section -->
    <?php if (count($related_attractions) > 0): ?>
    <section class="related-section">
        <div class="container">
            <h2 class="related-title">You Might Also Like</h2>
            <div class="row">
                <?php foreach ($related_attractions as $related): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="attraction-card">
                        <img src="<?php echo $related['image_path']; ?>" alt="<?php echo $related['name']; ?>"
                            class="attraction-img">
                        <div class="attraction-details">
                            <h3><?php echo $related['name']; ?></h3>
                            <div class="card-location">
                                <i class="fas fa-map-marker-alt"></i>
                                <?php echo $related['location'] . ', ' . $related['state']; ?>
                            </div>
                            <p class="attraction-description">
                                <?php echo substr($related['description'], 0, 100) . '...'; ?>
                            </p>
                            <a href="attraction-details.php?id=<?php echo $related['id']; ?>" class="attraction-link">
                                Explore <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-5">
                    <div class="footer-about">
                        <a href="homePage.php" class="footer-logo">Heritage Hub</a>
                        <p>Dedicated to preserving and promoting India's rich cultural heritage through education,
                            exploration, and community engagement.</p>
                        <div class="social-icons">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-5">
                    <h4 class="footer-title">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="homePage.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                        <li><a href="attractions.php"><i class="fas fa-chevron-right"></i> Attractions</a></li>
                        <li><a href="cuisines.php"><i class="fas fa-chevron-right"></i> Cuisines</a></li>
                        <li><a href="attires.php"><i class="fas fa-chevron-right"></i> Traditional Atttires</a></li>
                        <li><a href="events.php"><i class="fas fa-chevron-right"></i> Events</a></li>

                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-5">
                    <h4 class="footer-title">Explore More</h4>
                    <ul class="footer-links">
                        <li><a href="about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                        <li><a href="gallery.php"><i class="fas fa-chevron-right"></i> Photo Gallery</a></li>
                        <li><a href="videos.php"><i class="fas fa-chevron-right"></i> Videos </a></li>

                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-5">
                    <h4 class="footer-title">Contact Us</h4>
                    <div class="contact-info">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>123 Heritage Street, Raigad, India</span>
                    </div>
                    <div class="contact-info">
                        <i class="fas fa-phone-alt"></i>
                        <span>+91 98765 43210</span>
                    </div>
                    <div class="contact-info">
                        <i class="fas fa-envelope"></i>
                        <span>info@heritagehub.com</span>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Heritage Hub. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Lightbox JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

    <!-- Map Script -->
    <?php if (!empty($attraction['map_latitude']) && !empty($attraction['map_longitude'])): ?>
    <script>
    function initMap() {
        const attractionLocation = {
            lat: <?php echo $attraction['map_latitude']; ?>,
            lng: <?php echo $attraction['map_longitude']; ?>
        };

        const map = new google.maps.Map(document.getElementById("attractionMap"), {
            zoom: 15,
            center: attractionLocation,
        });

        const marker = new google.maps.Marker({
            position: attractionLocation,
            map: map,
            title: "<?php echo $attraction['name']; ?>"
        });
    }
    </script>
    <script async defer src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&callback=initMap">
    </script>
    <?php endif; ?>

    <!-- Rating Script -->
    <script>
    // Handle star rating selection
    const stars = document.querySelectorAll('.rating-stars i');
    const ratingInput = document.getElementById('selected-rating');

    stars.forEach(star => {
        star.addEventListener('click', () => {
            const rating = star.getAttribute('data-rating');
            ratingInput.value = rating;

            // Update star display
            stars.forEach(s => {
                if (s.getAttribute('data-rating') <= rating) {
                    s.classList.add('active');
                } else {
                    s.classList.remove('active');
                }
            });
        });

        star.addEventListener('mouseover', () => {
            const rating = star.getAttribute('data-rating');

            stars.forEach(s => {
                if (s.getAttribute('data-rating') <= rating) {
                    s.classList.add('active');
                } else {
                    s.classList.remove('active');
                }
            });
        });

        star.addEventListener('mouseout', () => {
            const selectedRating = ratingInput.value;

            stars.forEach(s => {
                if (s.getAttribute('data-rating') <= selectedRating) {
                    s.classList.add('active');
                } else {
                    s.classList.remove('active');
                }
            });
        });
    });
    </script>
</body>

</html>