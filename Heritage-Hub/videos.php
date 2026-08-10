<?php
require_once 'config.php';

// Handle filters
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$region = isset($_GET['region']) ? trim($_GET['region']) : '';
$search = isset($_GET['q']) ? trim($_GET['q']) : '';

// Initialize videos array
$videos = [];

// Base SQL with JOIN to states
$sql = "SELECT cv.id, cv.title, cv.description, cv.video_url, cv.thumbnail,
               cv.category, s.state_name, s.region, cv.created_at 
        FROM cultural_videos cv
        JOIN `state` s ON cv.state_id = s.state_id
        WHERE 1=1";

$params = [];
$types = "";

// Search by title/description/state
if (!empty($search)) {
    $sql .= " AND (cv.title LIKE ? OR cv.description LIKE ? OR s.state_name LIKE ?)";
    $searchParam = "%" . $search . "%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
    $types .= "sss";
}

// Filter by category
if (!empty($category)) {
    $sql .= " AND cv.category = ?";
    $params[] = $category;
    $types .= "s";
}

// Filter by region
if (!empty($region)) {
    $sql .= " AND s.region = ?";
    $params[] = $region;
    $types .= "s";
}

// Order by recent
$sql .= " ORDER BY cv.created_at DESC";

// Prepare and execute
if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}

// Fetch videos
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $videos[] = $row;
    }
}

// Get unique regions from states table
$regions = [];
$regionResult = $conn->query("SELECT DISTINCT region FROM `state` ORDER BY region ASC");
if ($regionResult && $regionResult->num_rows > 0) {
    while ($row = $regionResult->fetch_assoc()) {
        $regions[] = $row['region'];
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cultural Videos | Heritage Hub</title>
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
        font-size: 16px;
    }

    /* Header/Navbar */
    .navbar {
        background-color: white;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
        padding: 15px 0;
        position: fixed;
        width: 100%;
        top: 0;
        z-index: 1000;
        transition: all 0.3s ease;
    }

    .navbar-scrolled {
        padding: 10px 0;
    }

    .navbar-container {
        width: 90%;
        max-width: 1400px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .navbar-brand {
        font-family: var(--heading-font);
        font-size: 24px;
        font-weight: 700;
        color: var(--primary-color);
        text-decoration: none;
        display: flex;
        align-items: center;
    }

    .navbar-brand i {
        margin-right: 10px;
        color: var(--secondary-color);
    }

    .navbar-menu {
        display: flex;
        gap: 30px;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .navbar-menu a {
        color: var(--text-color);
        text-decoration: none;
        font-weight: 500;
        font-size: 16px;
        position: relative;
        transition: color 0.3s;
        padding: 5px 0;
    }

    .navbar-menu a:hover {
        color: var(--primary-color);
    }

    .navbar-menu a::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: 0;
        left: 0;
        background-color: var(--primary-color);
        transition: width 0.3s ease;
    }

    .navbar-menu a:hover::after {
        width: 100%;
    }

    .navbar-menu .active::after {
        width: 100%;
    }

    .login-btn {
        background-color: var(--primary-color);
        color: white !important;
        padding: 8px 24px !important;
        border-radius: 30px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .login-btn:hover {
        background-color: #1e4954;
        transform: translateY(-2px);
    }

    .login-btn::after {
        display: none;
    }

    .mobile-toggle {
        display: none;
        background: none;
        border: none;
        font-size: 24px;
        color: var(--primary-color);
        cursor: pointer;
    }

    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, var(--primary-color), #164450);
        padding: 180px 0 120px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .hero-container {
        width: 90%;
        max-width: 1400px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }

    .hero-content {
        max-width: 650px;
    }

    .hero-subtitle {
        font-size: 18px;
        font-weight: 500;
        color: var(--secondary-color);
        margin-bottom: 20px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .hero-title {
        font-family: var(--heading-font);
        font-size: 52px;
        font-weight: 700;
        margin-bottom: 25px;
        line-height: 1.2;
    }

    .hero-description {
        font-size: 18px;
        opacity: 0.9;
        margin-bottom: 40px;
        max-width: 500px;
    }

    .hero-pattern {
        position: absolute;
        right: 0;
        top: 0;
        width: 40%;
        height: 100%;
        opacity: 0.1;
        background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='1' fill-rule='evenodd'/%3E%3C/svg%3E");
    }

    /* Filter Section */
    .filter-section {
        margin-top: -50px;
        position: relative;
        z-index: 10;
    }

    .filter-container {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: var(--card-shadow);
        width: 90%;
        max-width: 900px;
        margin: 0 auto;
    }

    .filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
    }

    .filter-group {
        flex: 1;
        min-width: 200px;
    }

    .filter-label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        color: var(--text-color);
    }

    .filter-select,
    .filter-input {
        width: 100%;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 15px;
        font-size: 16px;
        transition: all 0.3s ease;
        background-color: white;
    }

    .filter-select:focus,
    .filter-input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(42, 100, 112, 0.2);
    }

    .filter-button {
        background-color: var(--primary-color);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 12px 25px;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 24px;
    }

    .filter-button:hover {
        background-color: #1e4954;
        transform: translateY(-2px);
    }

    .filter-reset {
        background-color: #e2e8f0;
        color: var(--text-color);
        border: none;
        border-radius: 10px;
        padding: 12px 25px;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 24px;
    }

    .filter-reset:hover {
        background-color: #cbd5e0;
    }

    /* Content Section */
    .content-section {
        padding: 80px 0;
    }

    .content-container {
        width: 90%;
        max-width: 1400px;
        margin: 0 auto;
    }

    .section-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .section-title {
        font-family: var(--heading-font);
        font-size: 32px;
        font-weight: 700;
        color: var(--primary-color);
        position: relative;
        display: inline-block;
        padding-bottom: 15px;
    }

    .section-title::after {
        content: '';
        position: absolute;
        width: 60%;
        height: 3px;
        background-color: var(--secondary-color);
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
    }

    /* Video Grid */
    .video-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 30px;
    }

    .video-card {
        background-color: var(--card-bg);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
        /* Ensure cards have consistent height */
    }

    .video-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 30px rgba(0, 0, 0, 0.1);
    }

    .video-thumbnail-container {
        position: relative;
        height: 200px;
        overflow: hidden;
        cursor: pointer;
        border-radius: 12px 12px 0 0;
    }

    /* Make video players fit properly */
    .video-player {
        width: 100%;
        height: 100%;
        object-fit: cover;
        /* Ensure video covers the area nicely */
        background-color: #000;
        /* Black background for letterboxing */
    }

    .video-body {
        padding: 25px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
        /* Allow the body to expand to fill space */
    }

    .video-title {
        font-family: var(--heading-font);
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 12px;
        color: var(--text-color);
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        /* Limit to 2 lines */
        -webkit-box-orient: vertical;
        overflow: hidden;
        height: auto;
        /* Let it take natural height up to 2 lines */
    }

    .video-text {
        color: var(--text-light);
        margin-bottom: 20px;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        /* Limit description to 3 lines */
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex-grow: 1;
        /* Allow text to expand, pushing watch link to bottom */
    }

    /* Fix for video grid consistency */
    .video-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 30px;
        align-items: stretch;
        /* Make all items stretch to same height */
    }

    /* Keep watch link at bottom of card */
    .watch-link {
        display: inline-flex;
        align-items: center;
        color: var(--primary-color);
        font-weight: 600;
        text-decoration: none;
        gap: 8px;
        transition: all 0.3s ease;
        margin-top: auto;
        /* Push to bottom of flex container */
    }

    /* Video Modal Improvements */
    .video-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.9);
        z-index: 1100;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .modal-content {
        position: relative;
        width: 100%;
        max-width: 900px;
        background-color: black;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 30px rgba(0, 0, 0, 0.3);
    }

    .video-iframe-container {
        position: relative;
        padding-bottom: 56.25%;
        /* 16:9 aspect ratio */
        height: 0;
        overflow: hidden;
    }

    .video-iframe,
    #videoPlayer {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: none;
    }


    .video-thumbnail-container {
        position: relative;
        height: 200px;
        overflow: hidden;
        cursor: pointer;
        border-radius: 12px 12px 0 0;
    }

    .video-thumbnail {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.8s ease;
    }

    .close-modal {
        position: absolute;
        top: 15px;
        right: 15px;
        width: 40px;
        height: 40px;
        background-color: rgba(255, 255, 255, 0.15);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 20px;
        cursor: pointer;
        z-index: 10;
        transition: all 0.3s ease;
    }

    .close-modal:hover {
        background-color: white;
        color: black;
        transform: rotate(90deg);
    }

    .play-button {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 60px;
        height: 60px;
        background-color: rgba(42, 100, 112, 0.8);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 25px;
        transition: all 0.3s ease;
        z-index: 5;
    }

    .video-thumbnail-container:hover .play-button {
        background-color: var(--secondary-color);
        transform: translate(-50%, -50%) scale(1.1);
    }

    .video-thumbnail-container::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(0deg, rgba(0, 0, 0, 0.3) 0%, rgba(0, 0, 0, 0) 50%);
        z-index: 1;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background-color: white;
        border-radius: 15px;
        box-shadow: var(--card-shadow);
        grid-column: 1 / -1;
    }

    .empty-icon {
        font-size: 70px;
        color: #d1d5db;
        margin-bottom: 25px;
    }

    .empty-title {
        font-family: var(--heading-font);
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 15px;
        color: var(--text-color);
    }

    .empty-description {
        color: var(--text-light);
        font-size: 16px;
        max-width: 400px;
        margin: 0 auto;
    }

    /* Footer */
    .footer {
        background-color: #162730;
        color: #a0aec0;
        padding: 80px 0 30px;
    }

    .footer-container {
        width: 90%;
        max-width: 1400px;
        margin: 0 auto;
    }

    .footer-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 40px;
        margin-bottom: 60px;
    }

    .footer-section h3 {
        font-family: var(--heading-font);
        font-size: 22px;
        font-weight: 700;
        color: white;
        margin-bottom: 25px;
        position: relative;
        padding-bottom: 15px;
    }

    .footer-section h3::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 40px;
        height: 3px;
        background-color: var(--secondary-color);
    }

    .footer-section p {
        margin-bottom: 25px;
        line-height: 1.7;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 15px;
    }

    .footer-links a {
        color: #a0aec0;
        text-decoration: none;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .footer-links a:hover {
        color: var(--secondary-color);
        transform: translateX(5px);
    }

    .footer-links i {
        margin-right: 10px;
        color: var(--secondary-color);
        font-size: 14px;
    }

    .social-links {
        display: flex;
        gap: 15px;
        margin-top: 25px;
    }

    .social-links a {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 42px;
        height: 42px;
        background-color: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        color: white;
        font-size: 18px;
        transition: all 0.3s ease;
    }

    .social-links a:hover {
        background-color: var(--secondary-color);
        transform: translateY(-5px);
    }

    .contact-info {
        display: flex;
        align-items: flex-start;
        margin-bottom: 20px;
    }

    .contact-info i {
        margin-right: 15px;
        color: var(--secondary-color);
        font-size: 18px;
        margin-top: 3px;
    }

    .copyright {
        text-align: center;
        padding-top: 30px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 14px;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .hero-title {
            font-size: 42px;
        }

        .navbar-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            background-color: white;
            flex-direction: column;
            padding: 20px 0;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            gap: 0;
        }

        .navbar-menu.active {
            display: flex;
        }

        .navbar-menu li {
            width: 100%;
        }

        .navbar-menu a {
            display: block;
            padding: 15px 5%;
            width: 100%;
        }

        .navbar-menu a::after {
            display: none;
        }

        .mobile-toggle {
            display: block;
        }

        .filter-form {
            flex-direction: column;
        }

        .filter-button,
        .filter-reset {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 768px) {
        .hero-section {
            padding: 150px 0 100px;
        }

        .hero-title {
            font-size: 36px;
        }

        .hero-description {
            font-size: 16px;
        }

        .video-grid {
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        }

        .footer-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 576px) {
        .filter-container {
            padding: 20px;
        }

        .video-grid {
            grid-template-columns: 1fr;
        }
    }
    </style>
</head>

<body>
    <!-- Header/Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="homePage.php" class="navbar-brand">
                Heritage Hub
            </a>
            <button class="mobile-toggle" id="mobileToggle">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="navbar-menu" id="navMenu">
                <li><a href="homePage.php">Home</a></li>
                <li><a href="attractions.php">Attractions</a></li>
                <li><a href="cuisines.php">Cuisines</a></li>
                <li><a href="attires.php">Traditional Attire</a></li>
                <li><a href="events.php">Events</a></li>
                <li><a href="videos.php" class="active">Videos</a></li>
                
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-container">
            <div class="hero-content">
                <p class="hero-subtitle">Visual Experiences</p>
                <h1 class="hero-title">Cultural Heritage Videos</h1>
                <p class="hero-description">Immerse yourself in vibrant cultural experiences through our curated video
                    collection showcasing India's rich heritage.</p>
            </div>
        </div>
        <div class="hero-pattern"></div>
    </section>

    <!-- Filter Section -->
    <section class="filter-section">
        <div class="filter-container">
            <form method="get" class="filter-form">
                <div class="filter-group">
                    <label for="search" class="filter-label">Search</label>
                    <input type="text" id="search" name="q" class="filter-input" placeholder="Search videos..."
                        value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="filter-group">
                    <label for="category" class="filter-label">Category</label>
                    <select id="category" name="category" class="filter-select">
                        <option value="">All Categories</option>
                        <option value="attractions" <?= $category === 'attractions' ? 'selected' : '' ?>>Attractions
                        </option>
                        <option value="cuisines" <?= $category === 'cuisines' ? 'selected' : '' ?>>Cuisines</option>
                        <option value="attires" <?= $category === 'attires' ? 'selected' : '' ?>>Traditional Attires
                        </option>
                        <option value="events" <?= $category === 'events' ? 'selected' : '' ?>>Cultural Events</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="region" class="filter-label">Region / State</label>
                    <select id="region" name="region" class="filter-select">
                        <option value="">All Regions</option>
                        <?php foreach ($regions as $regionOption): ?>
                        <option value="<?= htmlspecialchars($regionOption) ?>"
                            <?= $region === $regionOption ? 'selected' : '' ?>>
                            <?= htmlspecialchars($regionOption) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filter-group">
                    <button type="submit" class="filter-button">
                        <i class="fas fa-filter"></i>
                        <span>Apply Filters</span>
                    </button>
                </div>
                <div class="filter-group">
                    <a href="videos.php" class="filter-reset">
                        <i class="fas fa-sync-alt"></i>
                        <span>Reset Filters</span>
                    </a>
                </div>
            </form>
        </div>
    </section>

    <!-- Content Section -->
    <section class="content-section">
        <div class="content-container">
            <div class="section-header">
                <h2 class="section-title">Explore Cultural Videos</h2>
            </div>

            <?php if (empty($videos)): ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-video-slash"></i>
                </div>
                <h3 class="empty-title">No Videos Found</h3>
                <p class="empty-description">
                    We couldn't find any videos matching your criteria. Try adjusting your filters or search terms.
                </p>
            </div>
            <?php else: ?>
            <div class="video-grid">
                <?php foreach ($videos as $video): ?>
                <div class="video-card">
                    <div class="video-thumbnail-container">
                        <video class="video-player" controls preload="metadata"
                            src="<?= htmlspecialchars($video['video_url']) ?>"
                            poster="<?= htmlspecialchars($video['thumbnail']) ?>">
                            Your browser does not support the video tag.
                        </video>
                        <span class="video-category-badge"><?= htmlspecialchars($video['category']) ?></span>
                        <span class="video-region-badge"><?= htmlspecialchars($video['region']) ?></span>
                    </div>
                    <div class="video-body">
                        <h3 class="video-title"><?= htmlspecialchars($video['title']) ?></h3>
                        <p class="video-text">
                            <?= strlen($video['description']) > 120 ? htmlspecialchars(substr($video['description'], 0, 120)) . '...' : htmlspecialchars($video['description']) ?>
                        </p>
                        <a href="<?= htmlspecialchars($video['video_url']) ?>" class="watch-link video-link"
                            target="_blank">
                            Watch Fullscreen <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Video Modal -->
    <div class="video-modal" id="videoModal">
        <div class="modal-content">
            <span class="close-modal" id="closeModal">
                <i class="fas fa-times"></i>
            </span>
            <div class="video-iframe-container">
                <video id="videoPlayer" class="video-iframe" controls>
                    <source src="" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                <iframe id="videoIframe" class="video-iframe" frameborder="0"
                    allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3>About Heritage Hub</h3>
                    <p>
                        Heritage Hub is dedicated to preserving and promoting India's rich cultural heritage through
                        interactive experiences, educational resources, and community engagement.
                    </p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="homePage.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                        <li><a href="attractions.php"><i class="fas fa-chevron-right"></i> Attractions</a></li>
                        <li><a href="cuisines.php"><i class="fas fa-chevron-right"></i> Cuisines</a></li>
                        <li><a href="attires.php"><i class="fas fa-chevron-right"></i> Traditional Attire</a></li>
                        <li><a href="events.php"><i class="fas fa-chevron-right"></i> Events</a></li>
                        <li><a href="videos.php"><i class="fas fa-chevron-right"></i> Videos</a></li>
                        <li><a href="login.php" class="login-btn">Login</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <div class="contact-info">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>123 Heritage Street, Raigad, India</span>
                    </div>
                    <div class="contact-info">
                        <i class="fas fa-envelope"></i>
                        <span>contact@heritagehub.com</span>
                    </div>
                    <div class="contact-info">
                        <i class="fas fa-phone-alt"></i>
                        <span>+91 98765 43210</span>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; <?= date('Y') ?> Heritage Hub. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
    // Wait for DOM to be fully loaded
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('videoModal');
        const videoPlayer = document.getElementById('videoPlayer');
        const videoIframe = document.getElementById('videoIframe');
        const closeModal = document.getElementById('closeModal');

        // Select all elements that can trigger the video modal
        const videoLinks = document.querySelectorAll('.video-link');
        const videoThumbnailContainers = document.querySelectorAll('.video-thumbnail-container');

        // Function to open modal and play video
        function openVideoModal(url) {
            if (!url) return;

            modal.style.display = 'flex'; // Using flex instead of block for better centering
            document.body.style.overflow = 'hidden'; // Prevent scrolling when modal is open

            // Reset both players
            videoPlayer.style.display = 'none';
            videoIframe.style.display = 'none';
            videoPlayer.pause();
            videoIframe.src = "";

            // Handle different video sources
            if (url.includes("youtube.com") || url.includes("youtu.be")) {
                // YouTube videos
                let videoId = "";
                if (url.includes("youtube.com/watch?v=")) {
                    videoId = url.split("v=")[1].split("&")[0];
                } else if (url.includes("youtu.be/")) {
                    videoId = url.split("youtu.be/")[1];
                }

                if (videoId) {
                    const embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0`;
                    videoIframe.src = embedUrl;
                    videoIframe.style.display = 'block';
                }
            } else if (url.includes("vimeo.com")) {
                // Vimeo videos
                let vimeoId = "";
                if (url.includes("vimeo.com/")) {
                    vimeoId = url.split("vimeo.com/")[1].split("?")[0];
                }

                if (vimeoId) {
                    const embedUrl = `https://player.vimeo.com/video/${vimeoId}?autoplay=1`;
                    videoIframe.src = embedUrl;
                    videoIframe.style.display = 'block';
                }
            } else {
                // Direct video files (MP4, etc.)
                videoPlayer.querySelector("source").src = url;
                videoPlayer.load();
                videoPlayer.style.display = 'block';
                // Play the video automatically
                videoPlayer.play().catch(e => console.log("Autoplay prevented:", e));
            }
        }

        // Close modal function
        function closeVideoModal() {
            modal.style.display = "none";
            document.body.style.overflow = ''; // Restore scrolling

            // Stop all video playback
            videoPlayer.pause();
            videoPlayer.currentTime = 0;
            videoPlayer.querySelector("source").src = "";
            videoPlayer.load();
            videoIframe.src = "";
        }

        // Add click event to all video links - directly play video
        videoLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                // Use the href attribute to get the video URL
                const url = this.getAttribute('href');
                openVideoModal(url);
            });
        });

        // Add click event to all video thumbnails - play video when clicking on thumbnails
        videoThumbnailContainers.forEach(container => {
            container.addEventListener('click', function() {
                // Find the closest parent video card
                const videoCard = this.closest('.video-card');
                if (videoCard) {
                    // Find the watch link inside this video card
                    const watchLink = videoCard.querySelector('.watch-link');
                    if (watchLink) {
                        const url = watchLink.getAttribute('href');
                        openVideoModal(url);
                    }
                }
            });
        });

        // Close modal when clicking the close button
        closeModal.addEventListener("click", closeVideoModal);

        // Close modal when clicking outside the content
        modal.addEventListener("click", function(e) {
            if (e.target === modal) {
                closeVideoModal();
            }
        });

        // Close modal with ESC key
        document.addEventListener("keydown", function(e) {
            if (e.key === "Escape" && modal.style.display === "flex") {
                closeVideoModal();
            }
        });

        // Mobile menu toggle
        const mobileToggle = document.getElementById('mobileToggle');
        const navMenu = document.getElementById('navMenu');

        if (mobileToggle && navMenu) {
            mobileToggle.addEventListener('click', function() {
                navMenu.classList.toggle('active');
            });
        }
    });
    </script>
    <script src="assets/js/jquery-3.6.0.min.js"></script>
</body>

</html>