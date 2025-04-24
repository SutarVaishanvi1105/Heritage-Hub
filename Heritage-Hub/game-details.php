<?php
session_start();
require_once 'config.php';

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: homePage.php#games");
    exit();
}

$gameId = intval($_GET['id']);

// Function to get game details
function getGameDetails($id) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM traditional_games WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        return null;
    }
    
    return $result->fetch_assoc();
}

// Function to get related games (games from the same region)
function getRelatedGames($gameId, $region, $limit = 3) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM traditional_games WHERE id != ? AND `state` = ? ORDER BY RAND() LIMIT ?");
    $stmt->bind_param("isi", $gameId, $region, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $games = [];
    while ($row = $result->fetch_assoc()) {
        $games[] = $row;
    }
    
    return $games;
}

// Function to get game gallery images
function getGameGallery($gameId) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM game_gallery WHERE game_id = ?");
    $stmt->bind_param("i", $gameId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $images = [];
    while ($row = $result->fetch_assoc()) {
        $images[] = $row;
    }
    
    return $images;
}

// Get game details
$game = getGameDetails($gameId);

if (!$game) {
    header("Location: homePage.php#games");
    exit();
}

// Get related games
$relatedGames = getRelatedGames($gameId, $game['state']);

// Get game gallery
$gallery = getGameGallery($gameId);

// Increment view count
$stmt = $conn->prepare("UPDATE traditional_games SET view_count = view_count + 1 WHERE id = ?");
$stmt->bind_param("i", $gameId);
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $game['name']; ?> - Heritage Hub</title>

    <!-- Fonts & Icons -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700;900&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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
        overflow-x: hidden;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        font-family: 'Playfair Display', serif;
    }

    /* Navbar */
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

    /* Game Hero */
    .game-hero {
        position: relative;
        height: 70vh;
        overflow: hidden;
        margin-top: 76px;
    }

    .game-hero-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(0.7);
    }

    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.7));
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 0 20px;
    }

    .hero-content {
        max-width: 800px;
        color: white;
        z-index: 1;
    }

    .hero-title {
        font-size: 3.5rem;
        font-weight: 900;
        margin-bottom: 15px;
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
    }

    .hero-subtitle {
        font-size: 1.2rem;
        margin-bottom: 20px;
        text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.5);
    }

    .game-tag {
        background-color: var(--primary);
        color: white;
        padding: 5px 15px;
        border-radius: 30px;
        font-size: 0.9rem;
        font-weight: 500;
        display: inline-block;
        margin-bottom: 15px;
    }

    /* Game Info Section */
    .game-info-section {
        padding: 80px 0;
        background-color: white;
    }

    .game-info-card {
        background-color: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        padding: 40px;
        margin-bottom: 30px;
    }

    .section-title {
        font-size: 2.5rem;
        color: var(--dark);
        margin-bottom: 30px;
        position: relative;
        padding-bottom: 15px;
    }

    .section-title:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 3px;
        background-color: var(--primary);
    }

    .game-info-text {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #555;
        margin-bottom: 30px;
    }

    .game-meta {
        display: flex;
        flex-wrap: wrap;
        margin-bottom: 30px;
        gap: 30px;
    }

    .meta-item {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }

    .meta-icon {
        color: var(--primary);
        font-size: 1.3rem;
        margin-right: 15px;
        width: 40px;
        height: 40px;
        background-color: rgba(230, 57, 70, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .meta-title {
        font-weight: 600;
        color: var(--dark);
        font-size: 1rem;
        margin-bottom: 5px;
    }

    .meta-value {
        color: #777;
        font-size: 0.95rem;
    }

    /* Game Gallery */
    .game-gallery {
        margin-top: 40px;
    }

    .gallery-title {
        font-size: 2rem;
        margin-bottom: 25px;
    }

    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }

    .gallery-item {
        overflow: hidden;
        border-radius: 10px;
        height: 200px;
        cursor: pointer;
        position: relative;
        transition: all 0.3s ease;
    }

    .gallery-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .gallery-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: all 0.5s ease;
    }

    .gallery-item:hover .gallery-img {
        transform: scale(1.1);
    }

    /* Game Rules */
    .game-rules {
        margin-top: 30px;
    }

    .rule-item {
        display: flex;
        margin-bottom: 15px;
        align-items: flex-start;
    }

    .rule-number {
        background-color: var(--primary);
        color: white;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        margin-right: 15px;
        flex-shrink: 0;
    }

    .rule-text {
        color: #555;
        font-size: 1.05rem;
        line-height: 1.6;
    }

    /* Video Section */
    .video-section {
        padding: 100px 0;
        background-color: var(--dark);
        color: white;
        text-align: center;
    }

    .video-title {
        font-size: 2.5rem;
        margin-bottom: 20px;
    }

    .video-subtitle {
        font-size: 1.1rem;
        margin-bottom: 40px;
        color: var(--accent);
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
    }

    .video-container {
        max-width: 800px;
        margin: 0 auto;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
    }

    .video-player {
        width: 100%;
        aspect-ratio: 16/9;
    }

    /* Related Games */
    .related-games {
        padding: 80px 0;
        background-color: var(--light);
    }

    .related-title {
        font-size: 2.5rem;
        text-align: center;
        margin-bottom: 40px;
        color: var(--dark);
    }

    .game-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
        transition: all 0.3s ease;
        height: 100%;
    }

    .game-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .game-img-container {
        width: 100%;
        height: 200px;
        overflow: hidden;
    }

    .game-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: all 0.5s ease;
    }

    .game-card:hover .game-img {
        transform: scale(1.1);
    }

    .game-info {
        padding: 25px;
    }

    .game-info h3 {
        font-size: 1.5rem;
        margin-bottom: 10px;
        color: var(--dark);
        font-weight: 700;
    }

    .game-info p {
        color: #777;
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 15px;
    }

    .game-read-more {
        color: var(--primary);
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .game-read-more i {
        margin-left: 5px;
        transition: all 0.3s ease;
    }

    .game-read-more:hover {
        color: var(--dark);
    }

    .game-read-more:hover i {
        transform: translateX(5px);
    }

    /* Share buttons */
    .share-section {
        margin-top: 40px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }

    .share-title {
        font-weight: 600;
        margin-bottom: 15px;
        color: var(--dark);
    }

    .share-buttons {
        display: flex;
        gap: 10px;
    }

    .share-btn {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: white;
        font-size: 1.2rem;
        transition: all 0.3s ease;
    }

    .share-btn:hover {
        transform: translateY(-3px);
    }

    .facebook {
        background-color: #3b5998;
    }

    .twitter {
        background-color: #1da1f2;
    }

    .whatsapp {
        background-color: #25d366;
    }

    .pinterest {
        background-color: #bd081c;
    }

    /* Comment Section */
    .comment-section {
        margin-top: 40px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }

    .comment-title {
        font-size: 1.5rem;
        margin-bottom: 20px;
    }

    .comment-form textarea {
        border-radius: 10px;
        padding: 15px;
        resize: none;
        margin-bottom: 15px;
        border: 1px solid #ddd;
    }

    .submit-btn {
        background-color: var(--primary);
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 30px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .submit-btn:hover {
        background-color: var(--dark);
        transform: translateY(-3px);
    }

    /* Modal Gallery */
    .modal-content {
        border-radius: 15px;
        overflow: hidden;
    }

    .modal-body {
        padding: 0;
    }

    .modal-img {
        width: 100%;
    }

    .modal-control {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background-color: rgba(255, 255, 255, 0.5);
        color: var(--dark);
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .modal-control:hover {
        background-color: white;
    }

    .modal-prev {
        left: 20px;
    }

    .modal-next {
        right: 20px;
    }

    /* Breadcrumb */
    .breadcrumb-section {
        background-color: white;
        padding: 15px 0;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .breadcrumb {
        margin-bottom: 0;
    }

    .breadcrumb-item {
        font-size: 0.9rem;
    }

    .breadcrumb-item a {
        color: var(--secondary);
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .breadcrumb-item a:hover {
        color: var(--primary);
    }

    .breadcrumb-item.active {
        color: var(--primary);
    }

    /* Back to Top Button */
    .back-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        background-color: var(--primary);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        cursor: pointer;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 999;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .back-to-top.active {
        opacity: 1;
        visibility: visible;
    }

    .back-to-top:hover {
        background-color: var(--dark);
        transform: translateY(-5px);
    }

    /* Responsive styles */
    @media (max-width: 991px) {
        .hero-title {
            font-size: 2.8rem;
        }

        .game-info-card {
            padding: 30px;
        }

        .section-title {
            font-size: 2.2rem;
        }
    }

    @media (max-width: 767px) {
        .game-hero {
            height: 60vh;
        }

        .hero-title {
            font-size: 2.3rem;
        }

        .hero-subtitle {
            font-size: 1rem;
        }

        .game-info-card {
            padding: 25px;
        }

        .section-title {
            font-size: 2rem;
        }

        .video-title {
            font-size: 2rem;
        }

        .gallery-grid {
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        }
    }

    @media (max-width: 575px) {
        .game-hero {
            height: 50vh;
        }

        .hero-title {
            font-size: 2rem;
        }

        .game-info-card {
            padding: 20px;
        }

        .section-title {
            font-size: 1.8rem;
        }

        .meta-item {
            width: 100%;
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
                        <a class="nav-link" href="attractions.php">Attractions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cuisines.php">Cuisines</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="games.php">Traditional Games</a>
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

    <!-- Breadcrumb -->
    <div class="breadcrumb-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="homePage.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="games.php">Traditional Games</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo $game['name']; ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Game Hero -->
    <section class="game-hero">
        <img src="<?php echo $game['image_path']; ?>" alt="<?php echo $game['name']; ?>" class="game-hero-img">
        <div class="hero-overlay">
            <div class="hero-content">
                <span class="game-tag"><?php echo $game['region']; ?></span>
                <h1 class="hero-title"><?php echo $game['name']; ?></h1>
                <p class="hero-subtitle">A traditional game from <?php echo $game['origin']; ?></p>
            </div>
        </div>
    </section>

    <!-- Game Info Section -->
    <section class="game-info-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="game-info-card">
                        <h2 class="section-title">About the Game</h2>
                        <div class="game-info-text">
                            <?php echo nl2br($game['description']); ?>
                        </div>

                        <div class="game-meta">
                            <div class="meta-item">
                                <div class="meta-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <div class="meta-title">Origin</div>
                                    <div class="meta-value"><?php echo $game['origin']; ?></div>
                                </div>
                            </div>

                            <div class="meta-item">
                                <div class="meta-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <div class="meta-title">Players</div>
                                    <div class="meta-value"><?php echo $game['players']; ?></div>
                                </div>
                            </div>

                            <div class="meta-item">
                                <div class="meta-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <div class="meta-title">Duration</div>
                                    <div class="meta-value"><?php echo $game['duration']; ?></div>
                                </div>
                            </div>

                            <div class="meta-item">
                                <div class="meta-icon">
                                    <i class="fas fa-star"></i>
                                </div>
                                <div>
                                    <div class="meta-title">Difficulty</div>
                                    <div class="meta-value"><?php echo $game['difficulty']; ?></div>
                                </div>
                            </div>
                        </div>

                        <!-- Game Rules -->
                        <div class="game-rules">
                            <h3 class="mb-4">How to Play</h3>
                            <?php
                            $rules = explode("\n", $game['rules']);
                            foreach ($rules as $index => $rule):
                                if (trim($rule)):
                            ?>
                            <div class="rule-item">
                                <div class="rule-number"><?php echo $index + 1; ?></div>
                                <div class="rule-text"><?php echo $rule; ?></div>
                            </div>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </div>

                        <!-- Game Gallery -->
                        <?php if (!empty($gallery)): ?>
                        <div class="game-gallery">
                            <h3 class="gallery-title">Gallery</h3>
                            <div class="gallery-grid">
                                <?php foreach ($gallery as $index => $image): ?>
                                <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal"
                                    data-slide="<?php echo $index; ?>">
                                    <img src="<?php echo $image['image_path']; ?>" alt="<?php echo $game['name']; ?>"
                                        class="gallery-img">
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Share Buttons -->
                        <div class="share-section">
                            <h4 class="share-title">Share this game:</h4>
                            <div class="share-buttons">
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>"
                                    target="_blank" class="share-btn facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&text=<?php echo urlencode('Check out this traditional Indian game: ' . $game['name']); ?>"
                                    target="_blank" class="share-btn twitter">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="https://api.whatsapp.com/send?text=<?php echo urlencode('Check out this traditional Indian game: ' . $game['name'] . ' https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>"
                                    target="_blank" class="share-btn whatsapp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="https://pinterest.com/pin/create/button/?url=<?php echo urlencode('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&media=<?php echo urlencode($game['image_path']); ?>&description=<?php echo urlencode($game['name'] . ' - Traditional Indian Game'); ?>"
                                    target="_blank" class="share-btn pinterest">
                                    <i class="fab fa-pinterest-p"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Comment Section -->
                        <div class="comment-section">
                            <h3 class="comment-title">Leave a Comment</h3>
                            <form class="comment-form">
                                <div class="mb-3">
                                    <textarea class="form-control" rows="4"
                                        placeholder="Share your experiences with this game..."></textarea>
                                </div>
                                <button type="submit" class="submit-btn">Post Comment</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="game-info-card">
                        <h3 class="mb-4">Did You Know?</h3>
                        <p><?php echo $game['fun_fact']; ?></p>

                        <div class="mt-4">
                            <h4 class="mb-3">Materials Needed</h4>
                            <ul class="ps-3">
                                <?php
                                $materials = explode(",", $game['materials']);
                                foreach ($materials as $material):
                                    if (trim($material)):
                                ?>
                                <li class="mb-2"><?php echo trim($material); ?></li>
                                <?php 
                                    endif;
                                endforeach; 
                                ?>
                            </ul>
                        </div>

                        <div class="mt-4">
                            <h4 class="mb-3">Benefits</h4>
                            <ul class="ps-3">
                                <?php
                                $benefits = explode(",", $game['benefits']);
                                foreach ($benefits as $benefit):
                                    if (trim($benefit)):
                                ?>
                                <li class="mb-2"><?php echo trim($benefit); ?></li>
                                <?php 
                                    endif;
                                endforeach; 
                                ?>
                            </ul>
                        </div>

                        <div class="mt-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-eye me-2 text-secondary"></i>
                                <span><?php echo number_format($game['view_count']); ?> views</span>
                            </div>
                            <div class="d-flex align-items-center mt-2">
                                <i class="fas fa-calendar-alt me-2 text-secondary"></i>
                                <span>Last updated: <?php echo date('F d, Y', strtotime($game['updated_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php if (!empty($game['video_url'])): ?>
    <!-- Video Section -->
    <section class="video-section">
        <div class="container">
            <h2 class="video-title">Watch How to Play</h2>
            <p class="video-subtitle">See the game in action and learn the traditional way to play
                <?php echo $game['name']; ?>.</p>
            <div class="video-container">
                <iframe class="video-player" src="<?php echo $game['video_url']; ?>" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen></iframe>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Related Games -->
    <section class="related-games">
        <div class="container">
            <h2 class="related-title">You May Also Like</h2>
            <div class="row">
                <?php foreach ($relatedGames as $relatedGame): ?>
                <div class="col-md-4 mb-4">
                    <div class="game-card">
                        <div class="game-img-container">
                            <img src="<?php echo $relatedGame['image_path']; ?>"
                                alt="<?php echo $relatedGame['name']; ?>" class="game-img">
                        </div>
                        <div class="game-info">
                            <h3><?php echo $relatedGame['name']; ?></h3>
                            <p><?php echo substr($relatedGame['description'], 0, 100); ?>...</p>
                            <a href="game-detail.php?id=<?php echo $relatedGame['id']; ?>" class="game-read-more">Learn
                                More <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h3 class="mb-3">Heritage Hub</h3>
                    <p>Connecting you to the rich cultural heritage of India through traditional games, cuisines,
                        attractions, and more.</p>
                </div>
                <div class="col-lg-2 mb-4">
                    <h5 class="mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="homePage.php" class="text-decoration-none text-white-50">Home</a></li>
                        <li class="mb-2"><a href="attractions.php"
                                class="text-decoration-none text-white-50">Attractions</a></li>
                        <li class="mb-2"><a href="cuisines.php" class="text-decoration-none text-white-50">Cuisines</a>
                        </li>
                        <li class="mb-2"><a href="games.php" class="text-decoration-none text-white-50">Traditional
                                Games</a></li>
                        <li class="mb-2"><a href="events.php" class="text-decoration-none text-white-50">Events</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5 class="mb-3">Contact Us</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i> info@heritagehub.com</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i> +91 123 456 7890</li>
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> Raigad, India</li>
                    </ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5 class="mb-3">Follow Us</h5>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white h4"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-white h4"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white h4"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white h4"><i class="fab fa-youtube"></i></a>
                    </div>
                    <div class="mt-3">
                        <p class="mb-1">Subscribe to our newsletter:</p>
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Email Address">
                            <button class="btn btn-danger" type="button">Join</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="border-top border-secondary pt-4 mt-4 text-center">
                <p class="small mb-0">&copy; <?php echo date('Y'); ?> Heritage Hub. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Gallery Modal -->
    <?php if (!empty($gallery)): ?>
    <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-body position-relative">
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"
                        aria-label="Close"></button>

                    <div id="galleryCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php foreach ($gallery as $index => $image): ?>
                            <div class="carousel-item <?php echo ($index === 0) ? 'active' : ''; ?>">
                                <img src="<?php echo $image['image_path']; ?>" class="d-block w-100 modal-img"
                                    alt="<?php echo $image['caption']; ?>">
                                <?php if (!empty($image['caption'])): ?>
                                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded py-2">
                                    <p class="mb-0"><?php echo $image['caption']; ?></p>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <button class="modal-control modal-prev" type="button" data-bs-target="#galleryCarousel"
                            data-bs-slide="prev">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="modal-control modal-next" type="button" data-bs-target="#galleryCarousel"
                            data-bs-slide="next">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Back to Top Button -->
    <a href="#" class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </a>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    // Back to top button
    const backToTopBtn = document.getElementById('backToTop');

    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopBtn.classList.add('active');
        } else {
            backToTopBtn.classList.remove('active');
        }
    });

    backToTopBtn.addEventListener('click', function(e) {
        e.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    // Gallery modal functionality
    const galleryModal = document.getElementById('galleryModal');
    if (galleryModal) {
        galleryModal.addEventListener('show.bs.modal', function(event) {
            const triggerElement = event.relatedTarget;
            const slideIndex = parseInt(triggerElement.getAttribute('data-slide'));
            const carousel = document.getElementById('galleryCarousel');
            const carouselInstance = new bootstrap.Carousel(carousel);

            carouselInstance.to(slideIndex);
        });
    }

    // Handle comment form submission
    const commentForm = document.querySelector('.comment-form');
    if (commentForm) {
        commentForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Comment functionality will be implemented soon!');
        });
    }

    // Sticky navbar
    const navbar = document.querySelector('.navbar');

    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 100) {
            navbar.style.padding = '0.5rem 2rem';
            navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.1)';
        } else {
            navbar.style.padding = '1rem 2rem';
            navbar.style.boxShadow = '0 2px 15px rgba(0, 0, 0, 0.1)';
        }
    });
    </script>
</body>

</html>