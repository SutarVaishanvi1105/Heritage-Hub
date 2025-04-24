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

    // Fetch related attractions from the same state
    $stmt = $pdo->prepare("SELECT * FROM attractions WHERE state = ? AND id != ? LIMIT 3");
    $stmt->execute([$attraction['state'], $attraction_id]);
    $related_attractions = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Query failed: " . $e->getMessage());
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

    /* Responsive */
    @media (max-width: 991px) {
        .attraction-title {
            font-size: 2.8rem;
        }

        .section {
            padding: 60px 0;
        }

        .gallery-container {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 767px) {
        .attraction-title {
            font-size: 2.2rem;
        }

        .attraction-content {
            padding: 30px;
        }

        .gallery-container {
            grid-template-columns: 1fr;
        }

        .gallery-item img {
            height: 250px;
        }

        .map-container {
            height: 300px;
        }
    }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="homePage.php">Heritage Hub</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="homePage.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="attractions.php">Attractions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cuisines.php">Cuisines</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="games.php">Traditional Games</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="events.php">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Attraction Header -->
    <div class="attraction-header" style="background-image: url('<?php echo $attraction['image_path']; ?>');">
        <div class="container attraction-header-content">
            <h1 class="attraction-title"><?php echo $attraction['name']; ?></h1>
            <div class="attraction-location">
                <i class="fas fa-map-marker-alt"></i>
                <span><?php echo $attraction['location']; ?>, <?php echo $attraction['state']; ?></span>
            </div>
            <div>
                <span class="attraction-badge"><?php echo ucfirst($attraction['category']); ?></span>
                <?php if (isset($attraction['unesco']) && $attraction['unesco'] == 1): ?>
                <span class="attraction-badge">UNESCO World Heritage</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="section">
        <div class="container">
            <a href="attractions.php" class="back-button">
                <i class="fas fa-arrow-left"></i> Back to all attractions
            </a>

            <div class="row">
                <div class="col-lg-8">
                    <div class="attraction-content">
                        <h2 class="section-title">About</h2>
                        <div class="attraction-description">
                            <?php echo nl2br($attraction['description']); ?>
                        </div>

                        <!-- Key Information -->
                        <div class="key-info">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <div class="info-icon">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                        <div class="info-content">
                                            <h5>Visiting Hours</h5>
                                            <p><?php echo isset($attraction['visiting_hours']) ? $attraction['visiting_hours'] : '9:00 AM - 6:00 PM'; ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <div class="info-icon">
                                            <i class="fas fa-ticket-alt"></i>
                                        </div>
                                        <div class="info-content">
                                            <h5>Entry Fee</h5>
                                            <p><?php echo isset($attraction['entry_fee']) ? $attraction['entry_fee'] : 'Adults: ₹50 | Children: ₹30'; ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <div class="info-icon">
                                            <i class="fas fa-calendar-alt"></i>
                                        </div>
                                        <div class="info-content">
                                            <h5>Best Time to Visit</h5>
                                            <p><?php echo isset($attraction['best_time']) ? $attraction['best_time'] : 'October to March'; ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <div class="info-icon">
                                            <i class="fas fa-history"></i>
                                        </div>
                                        <div class="info-content">
                                            <h5>Established</h5>
                                            <p><?php echo isset($attraction['established']) ? $attraction['established'] : 'Historical'; ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Gallery -->
                        <div class="gallery-section">
                            <h2 class="section-title">Gallery</h2>
                            <div class="gallery-container">
                                <?php
                                // For demo, use the main image and some placeholders
                                $gallery_images = [
                                    $attraction['image_path'],
                                    'images/attractions/gallery-1.jpg',
                                    'images/attractions/gallery-2.jpg',
                                    'images/attractions/gallery-3.jpg',
                                    'images/attractions/gallery-4.jpg',
                                    'images/attractions/gallery-5.jpg'
                                ];
                                
                                foreach ($gallery_images as $index => $image) {
                                    echo '<div class="gallery-item">';
                                    echo '<a href="' . $image . '" data-lightbox="attraction-gallery" data-title="' . $attraction['name'] . ' - Image ' . ($index + 1) . '">';
                                    echo '<img src="' . $image . '" alt="' . $attraction['name'] . ' Gallery Image">';
                                    echo '</a>';
                                    echo '</div>';
                                }
                                ?>
                            </div>
                        </div>

                        <!-- Location Map
                        <h2 class="section-title">Location</h2>
                        <div class="map-container">
                             Replace the src with actual coordinates for the attraction -->
                            <!-- <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3505.070250964397!2d77.21056587466548!3d28.541272189548066!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce20d00a208c1%3A0xef30c594d8f6f8b4!2sIndia!5e0!3m2!1sen!2sin!4v1679000000000!5m2!1sen!2sin"
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div> -->

                <div class="col-lg-4">
                    <!-- Reviews Section -->
                    <div class="reviews-section">
                        <h3 class="section-title">Reviews</h3>

                        <!-- Average Rating -->
                        <div class="average-rating">
                            <div class="average-stars">
                                <?php 
                                for ($i = 1; $i <= 5; $i++) {
                                    if ($i <= $average_rating) {
                                        echo '<i class="fas fa-star"></i>';
                                    } elseif ($i - 0.5 <= $average_rating) {
                                        echo '<i class="fas fa-star-half-alt"></i>';
                                    } else {
                                        echo '<i class="far fa-star"></i>';
                                    }
                                }
                                ?>
                            </div>
                            <div class="average-number"><?php echo $average_rating; ?></div>
                            <div class="total-reviews">(<?php echo $total_reviews; ?> reviews)</div>
                        </div>

                        <?php echo $review_message; ?>

                        <!-- Review Form -->
                        <div class="review-form mb-4">
                            <h4 class="mb-4">Leave a Review</h4>
                            <form action="attraction-details.php?id=<?php echo $attraction_id; ?>" method="POST">
                                <div class="rating-container">
                                    <label for="rating">Rating:</label>
                                    <div class="rating-stars" id="rating-stars">
                                        <i class="far fa-star" data-value="1"></i>
                                        <i class="far fa-star" data-value="2"></i>
                                        <i class="far fa-star" data-value="3"></i>
                                        <i class="far fa-star" data-value="4"></i>
                                        <i class="far fa-star" data-value="5"></i>
                                    </div>
                                    <input type="hidden" name="rating" id="rating-value" value="0">
                                </div>

                                <div class="mb-3">
                                    <label for="comment" class="form-label">Your Review</label>
                                    <textarea class="form-control" id="comment" name="comment" rows="4"
                                        placeholder="Share your experience with this attraction"></textarea>
                                </div>

                                <button type="submit" name="submit_review" class="btn btn-primary">Submit
                                    Review</button>
                            </form>
                        </div>

                        <!-- Reviews List -->
                        <?php if (count($reviews) > 0): ?>
                        <?php foreach ($reviews as $review): ?>
                        <div class="review-card">
                            <div class="review-header">
                                <span class="reviewer"><?php echo $review['username']; ?></span>
                                <span class="review-date"><?php echo formatDate($review['created_at']); ?></span>
                            </div>
                            <div class="review-rating">
                                <?php 
                                        for ($i = 1; $i <= 5; $i++) {
                                            if ($i <= $review['rating']) {
                                                echo '<i class="fas fa-star"></i>';
                                            } else {
                                                echo '<i class="far fa-star"></i>';
                                            }
                                        }
                                        ?>
                            </div>
                            <div class="review-text">
                                <?php echo nl2br($review['comment']); ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <div class="alert alert-info">No reviews yet. Be the first to review this attraction!</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Related Attractions -->
    <div class="related-section">
        <div class="container">
            <h2 class="related-title">More to Explore in <?php echo $attraction['state']; ?></h2>

            <div class="row">
                <?php foreach ($related_attractions as $related): ?>
                <div class="col-md-4">
                    <div class="attraction-card">
                        <img src="<?php echo $related['image_path']; ?>" alt="<?php echo $related['name']; ?>"
                            class="attraction-img">
                        <div class="attraction-details">
                            <h3><?php echo $related['name']; ?></h3>
                            <div class="card-location">
                                <i class="fas fa-map-marker-alt"></i> <?php echo $related['location']; ?>
                            </div>

                            <!-- Added Key Information -->
                            <div class="attraction-key-info">
                                <div class="info-row">
                                    <i class="fas fa-history"></i>
                                    <span><strong>Established:</strong>
                                        <?php echo isset($related['established']) ? $related['established'] : 'Historical'; ?></span>
                                </div>
                                <div class="info-row">
                                    <i class="fas fa-ticket-alt"></i>
                                    <span><strong>Entry Fee:</strong>
                                        <?php echo isset($related['entry_fee']) ? $related['entry_fee'] : 'Adults: ₹50 | Children: ₹30'; ?></span>
                                </div>
                                <div class="info-row">
                                    <i class="fas fa-calendar-check"></i>
                                    <span><strong>Best Time:</strong>
                                        <?php echo isset($related['best_time']) ? $related['best_time'] : 'October to March'; ?></span>
                                </div>
                            </div>

                            <div class="attraction-description">
                                <?php echo substr($related['description'], 0, 150) . '...'; ?>
                            </div>

                            <!-- Cultural Significance -->
                            <div class="cultural-significance">
                                <h5>Cultural Importance</h5>
                                <p><?php echo isset($related['significance']) ? $related['significance'] : 'This site holds significant cultural and historical importance, representing the rich heritage of the region.'; ?>
                                </p>
                            </div>

                            <a href="attraction-details.php?id=<?php echo $related['id']; ?>"
                                class="attraction-link">Explore More <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>


    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-about mb-5">
                        <a href="homePage.php" class="footer-logo">Heritage Hub</a>
                        <p>Discover, preserve, and celebrate the rich cultural heritage of India. Join us on a journey
                            through time and traditions.</p>
                        <div class="social-icons">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h4 class="footer-title">Explore</h4>
                    <ul class="footer-links">
                    <li><a href="homePage.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                        <li><a href="attractions.php"><i class="fas fa-chevron-right"></i> Attractions</a></li>
                        <li><a href="cuisines.php"><i class="fas fa-chevron-right"></i> Cuisines</a></li>
                        <li><a href="games.php"><i class="fas fa-chevron-right"></i> Traditional Games</a></li>
                        <li><a href="events.php"><i class="fas fa-chevron-right"></i> Events</a></li>
                        <li><a href="about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h4 class="footer-title">Links</h4>
                    <ul class="footer-links">
                    <li><a href="blog.php"><i class="fas fa-chevron-right"></i> Cultural Blog</a></li>
                        <li><a href="gallery.php"><i class="fas fa-chevron-right"></i> Photo Gallery</a></li>
                        <li><a href="resources.php"><i class="fas fa-chevron-right"></i> Educational Resources</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6">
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
                    <div class="contact-info">
                        <i class="fas fa-clock"></i>
                        <span>Monday - Friday: 9AM - 5PM</span>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Heritage Hub. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

    <script>
    // Rating stars functionality
    document.addEventListener('DOMContentLoaded', function() {
        const stars = document.querySelectorAll('#rating-stars i');
        const ratingInput = document.getElementById('rating-value');

        stars.forEach(star => {
            star.addEventListener('click', function() {
                const value = parseInt(this.dataset.value);
                ratingInput.value = value;

                // Update star appearance
                stars.forEach(s => {
                    const starValue = parseInt(s.dataset.value);
                    if (starValue <= value) {
                        s.classList.remove('far');
                        s.classList.add('fas');
                    } else {
                        s.classList.remove('fas');
                        s.classList.add('far');
                    }
                });
            });

            star.addEventListener('mouseover', function() {
                const value = parseInt(this.dataset.value);

                stars.forEach(s => {
                    const starValue = parseInt(s.dataset.value);
                    if (starValue <= value) {
                        s.classList.remove('far');
                        s.classList.add('fas');
                    } else {
                        s.classList.remove('fas');
                        s.classList.add('far');
                    }
                });
            });

            star.addEventListener('mouseout', function() {
                const currentRating = parseInt(ratingInput.value);

                stars.forEach(s => {
                    const starValue = parseInt(s.dataset.value);
                    if (starValue <= currentRating) {
                        s.classList.remove('far');
                        s.classList.add('fas');
                    } else {
                        s.classList.remove('fas');
                        s.classList.add('far');
                    }
                });
            });
        });
    });

    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.style.padding = '0.5rem 2rem';
            navbar.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.1)';
        } else {
            navbar.style.padding = '1rem 2rem';
            navbar.style.boxShadow = '0 2px 15px rgba(0, 0, 0, 0.1)';
        }
    });
    </script>
</body>

</html>