<?php
session_start();
require_once 'config.php'; // Include database configuration

// Get cuisine details by ID
function getCuisineById($cuisineId) {
    global $conn;
    $sql = "SELECT c.*, s.state_name FROM cuisines c 
            JOIN state s ON c.state_id = s.state_id
            WHERE c.id = ?";
    $stmt = $conn->prepare($sql);
    
    // Check if statement preparation was successful
    if (!$stmt) {
        // Handle preparation error
        error_log("Prepare failed: " . $conn->error);
        return null;
    }
    
    $stmt->bind_param("i", $cuisineId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

// Get dishes by cuisine ID
function getDishesByCuisine($cuisineId) {
    global $conn;
    $sql = "SELECT * FROM dishes WHERE cuisine_id = ? ORDER BY dish_name";
    $stmt = $conn->prepare($sql);
    
    // Check if statement preparation was successful
    if (!$stmt) {
        // Handle preparation error
        error_log("Prepare failed: " . $conn->error);
        return array();
    }
    
    $stmt->bind_param("i", $cuisineId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $dishes = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $dishes[] = $row;
        }
    }
    return $dishes;
}

// Get related cuisines from the same state
function getRelatedCuisines($stateId, $currentCuisineId) {
    global $conn;
    $sql = "SELECT * FROM cuisines WHERE state_id = ? AND id != ? LIMIT 4";
    $stmt = $conn->prepare($sql);
    
    // Check if statement preparation was successful
    if (!$stmt) {
        // Handle preparation error
        error_log("Prepare failed: " . $conn->error);
        return array();
    }
    
    $stmt->bind_param("ii", $stateId, $currentCuisineId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $relatedCuisines = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $relatedCuisines[] = $row;
        }
    }
    return $relatedCuisines;
}

// Process cuisine ID from URL
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // Redirect to main page if no valid ID provided
    header("Location: index.php");
    exit();
}

$cuisineId = $_GET['id'];
$cuisine = getCuisineById($cuisineId);

if (!$cuisine) {
    // Cuisine not found, redirect to main page
    header("Location: index.php");
    exit();
}

// Get dishes for this cuisine - with error handling
try {
    $dishes = getDishesByCuisine($cuisineId);
} catch (Exception $e) {
    error_log("Error fetching dishes: " . $e->getMessage());
    $dishes = array(); // Set empty array in case of error
}

// Get related cuisines from the same state - with error handling
try {
    $relatedCuisines = getRelatedCuisines($cuisine['state_id'], $cuisineId);
} catch (Exception $e) {
    error_log("Error fetching related cuisines: " . $e->getMessage());
    $relatedCuisines = array(); // Set empty array in case of error
}

/* =========================================================
   CUISINE RATING SYSTEM
   ========================================================= */

// Default values
$userRating = 0;

$ratingCounts = [
    5 => 0,
    4 => 0,
    3 => 0,
    2 => 0,
    1 => 0
];

$totalRatings = 0;
$averageRating = 0;

// ---------------------------------------------------------
// Submit / Update Rating
// ---------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_rating'])) {

    if (!isset($_SESSION['user_id'])) {

        $_SESSION['rating_message'] = "Please login to rate this cuisine.";

    } else {

        $loggedInUserId = (int) $_SESSION['user_id'];
        $submittedRating = (int) ($_POST['rating'] ?? 0);

        if ($submittedRating >= 1 && $submittedRating <= 5) {

            // Check whether this user already rated this cuisine
            $checkSql = "SELECT rating_id 
                         FROM cuisine_ratings 
                         WHERE cuisine_id = ? AND user_id = ?";

            $checkStmt = $conn->prepare($checkSql);

            if ($checkStmt) {

                $checkStmt->bind_param(
                    "ii",
                    $cuisineId,
                    $loggedInUserId
                );

                $checkStmt->execute();

                $checkResult = $checkStmt->get_result();

                // User already rated -> UPDATE
                if ($checkResult->num_rows > 0) {

                    $existingRating = $checkResult->fetch_assoc();

                    $updateSql = "UPDATE cuisine_ratings
                                  SET rating = ?, created_at = NOW()
                                  WHERE rating_id = ?";

                    $updateStmt = $conn->prepare($updateSql);

                    if ($updateStmt) {

                        $updateStmt->bind_param(
                            "ii",
                            $submittedRating,
                            $existingRating['rating_id']
                        );

                        $updateStmt->execute();
                        $updateStmt->close();
                    }

                } 
                // New rating -> INSERT
                else {

                    $insertSql = "INSERT INTO cuisine_ratings
                                  (cuisine_id, user_id, rating, review_text, created_at)
                                  VALUES (?, ?, ?, NULL, NOW())";

                    $insertStmt = $conn->prepare($insertSql);

                    if ($insertStmt) {

                        $insertStmt->bind_param(
                            "iii",
                            $cuisineId,
                            $loggedInUserId,
                            $submittedRating
                        );

                        $insertStmt->execute();
                        $insertStmt->close();
                    }
                }

                $checkStmt->close();
            }

            $_SESSION['rating_message'] = "Rating submitted successfully.";
        }
    }

    // Prevent form resubmission
    header("Location: cuisine-details.php?id=" . $cuisineId);
    exit();
}


// ---------------------------------------------------------
// Get Current User's Rating
// ---------------------------------------------------------
if (isset($_SESSION['user_id'])) {

    $loggedInUserId = (int) $_SESSION['user_id'];

    $userRatingSql = "SELECT rating
                      FROM cuisine_ratings
                      WHERE cuisine_id = ? AND user_id = ?
                      LIMIT 1";

    $userRatingStmt = $conn->prepare($userRatingSql);

    if ($userRatingStmt) {

        $userRatingStmt->bind_param(
            "ii",
            $cuisineId,
            $loggedInUserId
        );

        $userRatingStmt->execute();

        $userRatingResult = $userRatingStmt->get_result();

        if ($userRatingResult->num_rows > 0) {

            $userRatingRow = $userRatingResult->fetch_assoc();

            $userRating = (int) $userRatingRow['rating'];
        }

        $userRatingStmt->close();
    }
}


// ---------------------------------------------------------
// Get Rating Snapshot
// ---------------------------------------------------------
$ratingSql = "SELECT rating, COUNT(*) AS rating_count
              FROM cuisine_ratings
              WHERE cuisine_id = ?
              GROUP BY rating
              ORDER BY rating DESC";

$ratingStmt = $conn->prepare($ratingSql);

if ($ratingStmt) {

    $ratingStmt->bind_param("i", $cuisineId);

    $ratingStmt->execute();

    $ratingResult = $ratingStmt->get_result();

    while ($ratingRow = $ratingResult->fetch_assoc()) {

        $rating = (int) $ratingRow['rating'];
        $count = (int) $ratingRow['rating_count'];

        if (isset($ratingCounts[$rating])) {
            $ratingCounts[$rating] = $count;
        }
    }

    $ratingStmt->close();
}


// ---------------------------------------------------------
// Get Total Ratings
// ---------------------------------------------------------
$totalRatingsSql = "SELECT COUNT(*) AS total_ratings,
                           COALESCE(AVG(rating), 0) AS average_rating
                    FROM cuisine_ratings
                    WHERE cuisine_id = ?";

$totalRatingsStmt = $conn->prepare($totalRatingsSql);

if ($totalRatingsStmt) {

    $totalRatingsStmt->bind_param("i", $cuisineId);

    $totalRatingsStmt->execute();

    $totalRatingsResult = $totalRatingsStmt->get_result();

    if ($totalRatingsRow = $totalRatingsResult->fetch_assoc()) {

        $totalRatings = (int) $totalRatingsRow['total_ratings'];

        $averageRating = round(
            (float) $totalRatingsRow['average_rating'],
            1
        );
    }

    $totalRatingsStmt->close();
}


// Rating message
$ratingMessage = $_SESSION['rating_message'] ?? '';
unset($_SESSION['rating_message']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($cuisine['name']); ?> - Indian Cuisines</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
    :root {
        --primary-color: rgb(162, 7, 7);
        --secondary-color: #4ecdc4;
        --dark-color: #1a1a2e;
        --light-color: #f7f7f7;
        --gray-color: #6c757d;
        --success-color: #4ecdc4;
        --warning-color: #ffe66d;
        --danger-color: #ff6b6b;
        --font-main: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: var(--font-main);
        line-height: 1.6;
        background-color: var(--light-color);
        color: var(--dark-color);
        overflow-x: hidden;
    }

    .container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Header Styles */
    .cuisine-header {
        position: relative;
        height: 500px;
        color: white;
        display: flex;
        align-items: flex-end;
        justify-content: flex-start;
        overflow: hidden;
    }

    .cuisine-header-img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: 1;
    }

    .cuisine-header-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.2) 0%, rgba(0, 0, 0, 0.8) 100%);
        z-index: 2;
    }

    .cuisine-header-content {
        position: relative;
        z-index: 3;
        padding: 60px 40px;
        width: 100%;
    }

    .cuisine-back {
        position: fixed;
        left: 10px;
        background-color: var(--primary-color);
        color: white;
        padding: 10px 20px;
        border-radius: 30px;
        text-decoration: none;
        font-size: 1rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .cuisine-title {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 15px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    .cuisine-state {
        display: inline-flex;
        align-items: center;
        background-color: rgba(255, 255, 255, 0.2);
        padding: 6px 15px;
        border-radius: 50px;
        font-size: 1rem;
        margin-bottom: 20px;
    }

    .cuisine-state i {
        margin-right: 8px;
        color: var(--warning-color);
    }

    .cuisine-badges {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }

    .cuisine-badge {
        background-color: var(--primary-color);
        color: white;
        padding: 6px 15px;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
    }

    .cuisine-badge i {
        margin-right: 8px;
    }

    .cuisine {
        background-color: var(--primary-color);
        color: white;
        padding: 6px 15px;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
    }

    /* Main Content */
    .main-content {
        padding: 60px 0;
    }

    .cuisine-details {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 40px;
        margin-bottom: 60px;
    }

    .cuisine-about {
        background-color: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    .section-title {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 25px;
        color: var(--dark-color);
        position: relative;
        padding-bottom: 15px;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 4px;
        background: var(--primary-color);
        border-radius: 2px;
    }

    .cuisine-description {
        margin-bottom: 30px;
        font-size: 1.1rem;
        line-height: 1.8;
        color: #444;
    }

    .cuisine-info {
        background-color: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    .info-list {
        list-style: none;
    }

    .info-item {
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        display: flex;
        align-items: center;
    }

    .info-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .info-icon {
        width: 50px;
        height: 50px;
        background-color: var(--light-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 1.2rem;
        color: var(--primary-color);
    }

    .info-content {
        flex: 1;
    }

    .info-label {
        font-size: 0.9rem;
        color: var(--gray-color);
        margin-bottom: 5px;
    }

    .info-value {
        font-weight: 600;
        font-size: 1.1rem;
        color: var(--dark-color);
    }

    /* Dishes Section */
    .dishes-section {
        margin-bottom: 60px;
    }

    .dishes-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 30px;
    }

    .dish-card {
        background-color: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .dish-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .dish-image {
        height: 200px;
        background-size: cover;
        background-position: center;
    }

    .dish-content {
        padding: 30px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .dish-name {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 10px;
        color: var(--dark-color);
    }

    .dish-description {
        color: var(--gray-color);
        margin-bottom: 20px;
        line-height: 1.7;
        flex: 1;
    }

    .dish-meta {
        display: flex;
        align-items: center;
        margin-top: auto;
    }

    .dish-tag {
        background-color: var(--light-color);
        color: var(--gray-color);
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.85rem;
        margin-right: 10px;
    }

    .key-features-section {
        margin-bottom: 60px;
        background-color: var(--light-color);
        padding: 60px 0;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 30px;
    }

    .feature-card {
        background-color: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .feature-icon {
        width: 60px;
        height: 60px;
        background-color: rgba(162, 7, 7, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 20px;
        font-size: 1.5rem;
        color: var(--primary-color);
    }

    .feature-content {
        flex: 1;
    }

    .feature-title {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 5px;
        color: var(--dark-color);
    }

    /* Ingredients Section */
    .ingredients-section {
        margin-bottom: 60px;
    }

    .ingredients-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 20px;
    }

    .ingredient-card {
        background-color: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        text-align: center;
    }

    .ingredient-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
    }

    .ingredient-image {
        height: 120px;
        background-size: cover;
        background-position: center;
    }

    .ingredient-name {
        padding: 15px;
        font-weight: 600;
        color: var(--dark-color);
    }

    /* Cooking Method Showcase */
    .cooking-method-section {
        margin: 60px 0;
        background-color: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    .method-content {
        display: flex;
        flex-direction: column;
        gap: 30px;
    }

    .method-card {
        display: flex;
        gap: 30px;
        align-items: center;
        padding: 20px;
        border-radius: 15px;
        background-color: var(--light-color);
        transition: all 0.3s ease;
    }

    .method-card:hover {
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .method-icon {
        font-size: 2rem;
        color: var(--primary-color);
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background-color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .method-details h3 {
        font-size: 1.3rem;
        margin-bottom: 10px;
        color: var(--dark-color);
    }

    .method-details p {
        color: var(--gray-color);
        line-height: 1.7;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {

        .features-grid,
        .ingredients-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        }

        .method-card {
            flex-direction: column;
            text-align: center;
        }

        .method-icon {
            margin-bottom: 20px;
        }
    }

    @media (max-width: 576px) {

        .features-grid,
        .ingredients-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Related Cuisines */
    .related-cuisines {
        margin-bottom: 60px;
    }

    .related-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 30px;
    }

    .related-card {
        background-color: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .related-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .related-image {
        height: 180px;
        background-size: cover;
        background-position: center;
    }

    .related-content {
        padding: 25px;
    }

    .related-name {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 10px;
        color: var(--dark-color);
    }

    .related-button {
        background-color: transparent;
        color: var(--primary-color);
        border: 2px solid var(--primary-color);
        border-radius: 50px;
        padding: 8px 20px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        margin-top: 15px;
    }

    .related-button:hover {
        background-color: var(--primary-color);
        color: white;
    }

    .related-button i {
        margin-left: 8px;
    }

    /* Empty States */
    .empty-state {
        text-align: center;
        padding: 60px 30px;
        background-color: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .empty-state i {
        font-size: 3rem;
        color: var(--gray-color);
        margin-bottom: 20px;
    }

    .empty-state h2 {
        font-size: 1.8rem;
        margin-bottom: 15px;
        color: var(--dark-color);
    }

    .empty-state p {
        color: var(--gray-color);
        max-width: 500px;
        margin: 0 auto;
    }

    /* Footer */
    footer {
        background-color: var(--dark-color);
        color: white;
        padding: 60px 0 30px;
    }

    .footer-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 40px;
        margin-bottom: 40px;
    }

    .footer-logo {
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 20px;
        color: white;
    }

    .footer-description {
        opacity: 0.8;
        margin-bottom: 20px;
        line-height: 1.8;
    }

    .social-links {
        display: flex;
        gap: 15px;
    }

    .social-link {
        width: 40px;
        height: 40px;
        background-color: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .social-link:hover {
        background-color: var(--primary-color);
        transform: translateY(-5px);
    }

    .footer-title {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 25px;
        color: white;
        position: relative;
        padding-bottom: 15px;
    }

    .footer-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 40px;
        height: 3px;
        background: var(--primary-color);
        border-radius: 1.5px;
    }

    .footer-links {
        list-style: none;
    }

    .footer-link {
        margin-bottom: 15px;
    }

    .footer-link a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
    }

    .footer-link a:hover {
        color: var(--secondary-color);
        padding-left: 5px;
    }

    .footer-link i {
        margin-right: 10px;
        font-size: 0.8rem;
    }

    .footer-bottom {
        text-align: center;
        padding-top: 30px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 0.9rem;
        opacity: 0.7;
    }

    /* Back to top button */
    .back-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        background-color: var(--primary-color);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 999;
    }

    .back-to-top.visible {
        opacity: 1;
        visibility: visible;
    }

    .back-to-top:hover {
        background-color: #8e0505;
        transform: translateY(-5px);
    }

    /* Responsive */
    @media (max-width: 992px) {
        .cuisine-details {
            grid-template-columns: 1fr;
        }

        .cuisine-title {
            font-size: 2.8rem;
        }
    }

    @media (max-width: 768px) {
        .cuisine-header {
            height: 400px;
        }

        .cuisine-header-content {
            padding: 40px 20px;
        }

        .cuisine-title {
            font-size: 2.2rem;
        }

        .dishes-grid,
        .related-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        }

        .footer-content {
            grid-template-columns: 1fr;
        }

        .cuisine-about,
        .cuisine-info {
            padding: 30px;
        }
    }

    @media (max-width: 576px) {
        .cuisine-header {
            height: 350px;
        }

        .cuisine-badges {
            flex-wrap: wrap;
        }

        .dishes-grid,
        .related-grid {
            grid-template-columns: 1fr;
        }

        .dish-image {
            height: 180px;
        }

        .dish-content,
        .related-content {
            padding: 20px;
        }
    }

    /* =========================================================
   CUISINE RATING SECTION
   ========================================================= */

    .cuisine-rating-section {
        background: #ffffff;
        border-radius: 18px;
        padding: 25px 30px;
        margin: 25px 0;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
        max-width: 750px;
    }


    /* Main title */

    .rating-main-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #111b35;
        margin-bottom: 15px;
        position: relative;
        padding-bottom: 12px;
    }

    .rating-main-title::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 55px;
        height: 4px;
        background: #a20707;
        border-radius: 5px;
    }


    /* User rating */

    .user-rating-area {
        text-align: center;
        padding: 10px 0 20px;
    }

    .your-rating-title {
        font-size: 1rem;
        color: #777;
        margin-bottom: 8px;
    }

    .rating-stars-input {
        display: flex;
        justify-content: center;
        gap: 3px;
        margin: 5px 0;
    }

    .rating-star {
        background: none;
        border: none;
        padding: 0;
        font-size: 2rem;
        color: #d8d8d8;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .rating-star.selected,
    .rating-star:hover {
        color: #ffb000;
        transform: scale(1.08);
    }

    .rating-status {
        color: #777;
        font-size: 0.9rem;
        margin: 6px 0 12px;
    }

    .rating-submit-btn {
        border: none;
        background: #b00000;
        color: white;
        padding: 9px 24px;
        border-radius: 25px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .rating-submit-btn:hover {
        background: #8e0000;
        transform: translateY(-2px);
    }


    /* =========================================================
   RATING SNAPSHOT
   ========================================================= */

    .rating-snapshot {
        border-top: 1px solid #eeeeee;
        padding-top: 18px;
        margin-top: 5px;
    }

    .rating-snapshot>h3 {
        font-size: 1.2rem;
        color: #111b35;
        margin-bottom: 15px;
    }


    /* Two columns */

    .snapshot-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        align-items: start;
    }


    /* Snapshot rows */

    .snapshot-row {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 7px;
    }

    .snapshot-stars {
        width: 82px;
        white-space: nowrap;
        font-size: 0.85rem;
        letter-spacing: 1px;
    }

    .snapshot-stars .filled {
        color: #ffb000;
    }

    .snapshot-stars .empty {
        color: #d8d8d8;
    }

    .snapshot-bar {
        width: 110px;
        height: 6px;
        background: #e5e5e5;
        border-radius: 10px;
        overflow: hidden;
    }

    .snapshot-bar-fill {
        height: 100%;
        background: #ffb000;
        border-radius: 10px;
    }

    .snapshot-count {
        width: 20px;
        text-align: right;
        font-size: 0.85rem;
        color: #555;
    }


    /* =========================================================
   OVERALL RATING
   ========================================================= */

    .overall-rating {
        padding-left: 5px;
    }

    .overall-rating h3 {
        font-size: 1.2rem;
        color: #111b35;
        margin-bottom: 15px;
    }

    .overall-rating-row {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .overall-label {
        font-size: 0.95rem;
        color: #555;
    }

    .overall-stars {
        white-space: nowrap;
        font-size: 1.15rem;
        letter-spacing: 1px;
    }

    .overall-stars .filled {
        color: #ffb000;
    }

    .overall-stars .empty {
        color: #d8d8d8;
    }

    .average-number {
        font-size: 1.2rem;
        color: #222;
    }

    .total-ratings {
        margin-top: 12px;
        color: #777;
        font-size: 0.85rem;
    }


    /* Responsive */

    @media (max-width: 650px) {

        .cuisine-rating-section {
            padding: 20px;
            max-width: 100%;
        }

        .snapshot-content {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .overall-rating {
            padding-left: 0;
        }
    }
    </style>
</head>

<body>
    <!-- Cuisine Header -->
    <header class="cuisine-header">
        <img src="<?php echo htmlspecialchars($cuisine['image_path'] ?? 'images/default-cuisine.jpg'); ?>"
            alt="<?php echo htmlspecialchars($cuisine['name']); ?>" class="cuisine-header-img">
        <div class="cuisine-header-overlay"></div>
        <div class="container">
            <div class="cuisine-header-content">
                <a href="cuisines.php" class="cuisine-back">
                    <i class="fas fa-arrow-left"></i> Back to All Cuisines
                </a>
                <h1 class="cuisine-title"><?php echo htmlspecialchars($cuisine['name']); ?></h1>
                <div class="cuisine-state">
                    <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($cuisine['state_name']); ?>
                </div>
                <div class="cuisine-badges">
                    <?php if (isset($cuisine['is_popular']) && $cuisine['is_popular']): ?>
                    <span class="cuisine-badge">
                        <i class="fas fa-star"></i> Popular
                    </span>
                    <?php endif; ?>
                    <span class="cuisine-badge">
                        <i class="fas fa-utensils"></i> Traditional
                    </span>
                    <span class="cuisine-badge">
                        <i class="fas fa-certificate"></i> Authentic
                    </span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <!-- Cuisine Details Section -->
            <div class="cuisine-details">
                <div class="cuisine-about">
                    <h2 class="section-title">About This Cuisine</h2>
                    <p class="cuisine-description">
                        <?php echo nl2br(htmlspecialchars($cuisine['description'] ?? 'Description coming soon...')); ?>
                    </p>

                    <!-- Cuisine Highlights -->
                    <h3 class="section-title">Cuisine Highlights</h3>
                    <div class="highlights-content">
                        <p>
                            <?php echo htmlspecialchars($cuisine['name']); ?> is known for its unique flavors and
                            cooking techniques
                            that have been passed down through generations. The cuisine reflects the cultural heritage
                            and geographical conditions of <?php echo htmlspecialchars($cuisine['state_name']); ?>,
                            utilizing local ingredients and traditional preparation methods.
                        </p>
                    </div>
                </div>

                <div class="cuisine-info">
                    <h2 class="section-title">Quick Info</h2>
                    <ul class="info-list">
                        <li class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-seedling"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Key Ingredients</div>
                                <div class="info-value">
                                    <?php echo htmlspecialchars($cuisine['ingredients'] ?? 'Local Spices, Fresh Produce'); ?>
                                </div>
                            </div>
                        </li>
                        <li class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-fire"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Traditional Method</div>
                                <div class="info-value">
                                    <?php echo htmlspecialchars($cuisine['traditional_cooking_method'] ?? 'Traditional Methods'); ?>
                                </div>
                            </div>
                        </li>
                        <li class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Rating</div>
                                <div class="info-value">4.8/5</div>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="key-features-section">
                    <div class="container">
                        <h2 class="section-title">Key Features</h2>

                        <div class="features-block">
                            <?php 
                                $keyFeatures = [];
                                if (isset($cuisine['key_features']) && !empty($cuisine['key_features'])) {
                                    $keyFeatures = explode('\n', $cuisine['key_features']);
                                } else {
                                    $keyFeatures = ['Rich Flavor Profile', 'Unique Spice Blends', 'Traditional Techniques'];
                                }

                                // Join with line breaks
                                $formatted = implode("\n", array_map('trim', $keyFeatures));

                                // Convert \n to <br> and safely echo
                                echo '<p class="feature-list">' . nl2br(htmlspecialchars($formatted)) . '</p>';
                                ?>

                        </div>
                    </div>
                </div>
                <!-- =========================================================
     CUISINE RATING SECTION
     ========================================================= -->

                <section class="cuisine-rating-section">

                    <h2 class="rating-main-title">Rate This Cuisine</h2>

                    <!-- User Rating -->
                    <div class="user-rating-area">

                        <div class="your-rating-title">
                            Your Rating
                        </div>

                        <form method="POST" action="cuisine-details.php?id=<?php echo (int)$cuisineId; ?>">

                            <div class="rating-stars-input">

                                <?php for ($i = 1; $i <= 5; $i++): ?>

                                <button type="button"
                                    class="rating-star <?php echo ($i <= $userRating) ? 'selected' : ''; ?>"
                                    data-rating="<?php echo $i; ?>" aria-label="Rate <?php echo $i; ?> stars">
                                    ★
                                </button>

                                <?php endfor; ?>

                            </div>

                            <input type="hidden" name="rating" id="selected-rating"
                                value="<?php echo (int)$userRating; ?>">

                            <p class="rating-status" id="rating-status">

                                <?php if ($userRating > 0): ?>

                                You selected <?php echo $userRating; ?>
                                <?php echo ($userRating == 1) ? 'star' : 'stars'; ?>

                                <?php else: ?>

                                Select your rating

                                <?php endif; ?>

                            </p>

                            <button type="submit" name="submit_rating" class="rating-submit-btn">
                                <?php echo ($userRating > 0) ? 'Update Rating' : 'Submit Rating'; ?>
                            </button>

                        </form>

                    </div>


                    <!-- Rating Snapshot -->
                    <div class="rating-snapshot">

                        <h3>Rating Snapshot</h3>

                        <div class="snapshot-content">

                            <div class="snapshot-left">

                                <?php
                $maxRatingCount = max($ratingCounts);
                ?>

                                <?php for ($rating = 5; $rating >= 1; $rating--): ?>

                                <?php
                    $count = $ratingCounts[$rating];

                    if ($maxRatingCount > 0) {
                        $percentage = ($count / $maxRatingCount) * 100;
                    } else {
                        $percentage = 0;
                    }
                    ?>

                                <div class="snapshot-row">

                                    <div class="snapshot-stars">

                                        <?php for ($star = 5; $star >= 1; $star--): ?>

                                        <span class="<?php echo ($star <= $rating) ? 'filled' : 'empty'; ?>">
                                            ★
                                        </span>

                                        <?php endfor; ?>

                                    </div>

                                    <div class="snapshot-bar">

                                        <div class="snapshot-bar-fill" style="width: <?php echo $percentage; ?>%;">
                                        </div>

                                    </div>

                                    <span class="snapshot-count">
                                        <?php echo $count; ?>
                                    </span>

                                </div>

                                <?php endfor; ?>

                            </div>


                            <!-- Overall Rating -->
                            <div class="overall-rating">

                                <h3>Overall Rating</h3>

                                <div class="overall-rating-row">

                                    <span class="overall-label">
                                        Overall
                                    </span>

                                    <span class="overall-stars">

                                        <?php
                        $roundedRating = round($averageRating);
                        ?>

                                        <?php for ($i = 1; $i <= 5; $i++): ?>

                                        <span class="<?php echo ($i <= $roundedRating) ? 'filled' : 'empty'; ?>">
                                            ★
                                        </span>

                                        <?php endfor; ?>

                                    </span>

                                    <strong class="average-number">
                                        <?php echo number_format($averageRating, 1); ?>
                                    </strong>

                                </div>

                                <p class="total-ratings">

                                    Based on
                                    <strong><?php echo $totalRatings; ?></strong>
                                    <?php echo ($totalRatings == 1) ? 'rating' : 'ratings'; ?>

                                </p>

                            </div>

                        </div>

                    </div>

                </section>

                <!-- Related Cuisines -->
                <?php if (count($relatedCuisines) > 0): ?>
                <div class="related-cuisines">
                    <h2 class="section-title">Other Cuisines from
                        <?php echo htmlspecialchars($cuisine['state_name']); ?></h2>
                    <div class="related-grid">
                        <?php foreach ($relatedCuisines as $relatedCuisine): ?>
                        <div class="related-card">
                            <div class="related-image"
                                style="background-image: url('<?php echo htmlspecialchars($relatedCuisine['image_path'] ?? 'images/default-cuisine.jpg'); ?>')">
                            </div>
                            <div class="related-content">
                                <h3 class="related-name"><?php echo htmlspecialchars($relatedCuisine['name']); ?></h3>
                                <a href="cuisine-details.php?id=<?php echo (int)$relatedCuisine['id']; ?>"
                                    class="related-button">
                                    Explore <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Footer -->
        <footer>
            <div class="container">
                <div class="footer-content">
                    <div class="footer-section">
                        <h2 class="footer-logo">Indian Cuisines</h2>
                        <p class="footer-description">
                            Discover the rich culinary heritage of India through our extensive collection of regional
                            cuisines and traditional dishes.
                        </p>
                        <div class="social-links">
                            <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-pinterest"></i></a>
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
                            <li><a href="videos.php"><i class="fas fa-chevron-right"></i> Videos</a></li>

                        </ul>
                    </div>
                </div>

                <div class="footer-bottom">
                    <p>&copy; <?php echo date('Y'); ?> Heritage-Hub. All Rights Reserved.</p>
                </div>
            </div>
        </footer>

        <!-- Back to Top Button -->
        <a href="#" class="back-to-top" id="back-to-top">
            <i class="fas fa-arrow-up"></i>
        </a>

        <script>
        // Back to top button functionality
        document.addEventListener('DOMContentLoaded', function() {
            const backToTopButton = document.getElementById('back-to-top');

            // Show/hide back to top button based on scroll position
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTopButton.classList.add('visible');
                } else {
                    backToTopButton.classList.remove('visible');
                }
            });

            // Smooth scroll to top when button is clicked
            backToTopButton.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Make the dish cards expandable for more details
            const dishCards = document.querySelectorAll('.dish-card');

            dishCards.forEach(card => {
                card.addEventListener('click', function() {
                    this.classList.toggle('expanded');

                    // You could add more functionality here like showing additional dish details
                    // or implementing a modal for full dish information
                });
            });
        });

        document.addEventListener("DOMContentLoaded", function() {

            const stars = document.querySelectorAll(".rating-star");
            const ratingInput = document.getElementById("selected-rating");
            const ratingStatus = document.getElementById("rating-status");

            stars.forEach(function(star) {

                star.addEventListener("click", function() {

                    const selectedRating = parseInt(
                        this.getAttribute("data-rating")
                    );

                    ratingInput.value = selectedRating;

                    stars.forEach(function(item) {

                        const itemRating = parseInt(
                            item.getAttribute("data-rating")
                        );

                        if (itemRating <= selectedRating) {
                            item.classList.add("selected");
                        } else {
                            item.classList.remove("selected");
                        }

                    });

                    ratingStatus.textContent =
                        "You selected " +
                        selectedRating +
                        (selectedRating === 1 ? " star" : " stars");
                });

            });

        });
        </script>