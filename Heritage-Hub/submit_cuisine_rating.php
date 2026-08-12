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

// // ==========================================
// // CUISINE RATING SYSTEM
// // ==========================================

// // Get average rating and total number of ratings
// $ratingSql = "
//     SELECT 
//         AVG(rating) AS average_rating,
//         COUNT(*) AS total_ratings
//     FROM cuisine_ratings
//     WHERE cuisine_id = ?
// ";

// $ratingStmt = $conn->prepare($ratingSql);

// $averageRating = 0;
// $totalRatings = 0;

// if ($ratingStmt) {

//     $ratingStmt->bind_param("i", $cuisineId);
//     $ratingStmt->execute();

//     $ratingResult = $ratingStmt->get_result();

//     if ($ratingResult && $ratingResult->num_rows > 0) {

//         $ratingData = $ratingResult->fetch_assoc();

//         $averageRating = $ratingData['average_rating'] !== null
//             ? (float)$ratingData['average_rating']
//             : 0;

//         $totalRatings = (int)$ratingData['total_ratings'];
//     }

//     $ratingStmt->close();
// }


// // Get current user's rating
// $userRating = 0;

// if (isset($_SESSION['user_id'])) {

//     $userId = (int)$_SESSION['user_id'];

//     $userRatingSql = "
//         SELECT rating
//         FROM cuisine_ratings
//         WHERE cuisine_id = ?
//         AND user_id = ?
//     ";

//     $userRatingStmt = $conn->prepare($userRatingSql);

//     if ($userRatingStmt) {

//         $userRatingStmt->bind_param(
//             "ii",
//             $cuisineId,
//             $userId
//         );

//         $userRatingStmt->execute();

//         $userRatingResult = $userRatingStmt->get_result();

//         if ($userRatingResult && $userRatingResult->num_rows > 0) {

//             $userRatingData = $userRatingResult->fetch_assoc();

//             $userRating = (int)$userRatingData['rating'];
//         }

//         $userRatingStmt->close();
//     }
// }

// // Get dishes for this cuisine - with error handling
// try {
//     $dishes = getDishesByCuisine($cuisineId);
// } catch (Exception $e) {
//     error_log("Error fetching dishes: " . $e->getMessage());
//     $dishes = array(); // Set empty array in case of error
// }

// // Get related cuisines from the same state - with error handling
// try {
//     $relatedCuisines = getRelatedCuisines($cuisine['state_id'], $cuisineId);
// } catch (Exception $e) {
//     error_log("Error fetching related cuisines: " . $e->getMessage());
//     $relatedCuisines = array();
// }

/* =====================================================
   RATING SYSTEM
===================================================== */

// Total ratings
$totalRatings = 0;

// Average rating
$averageRating = 0;

// Rating breakdown
$ratingBreakdown = [
    1 => 0,
    2 => 0,
    3 => 0,
    4 => 0,
    5 => 0
];

// Get rating statistics
$ratingSql = "
    SELECT 
        COUNT(*) AS total_ratings,
        AVG(rating) AS average_rating
    FROM cuisine_ratings
    WHERE cuisine_id = ?
";

$ratingStmt = $conn->prepare($ratingSql);

if ($ratingStmt) {

    $ratingStmt->bind_param("i", $cuisineId);
    $ratingStmt->execute();

    $ratingResult = $ratingStmt->get_result();

    if ($ratingRow = $ratingResult->fetch_assoc()) {

        $totalRatings = (int)$ratingRow['total_ratings'];

        $averageRating = $ratingRow['average_rating']
            ? round((float)$ratingRow['average_rating'], 1)
            : 0;
    }

    $ratingStmt->close();
}


// Get rating count for each star
$breakdownSql = "
    SELECT rating, COUNT(*) AS rating_count
    FROM cuisine_ratings
    WHERE cuisine_id = ?
    GROUP BY rating
";

$breakdownStmt = $conn->prepare($breakdownSql);

if ($breakdownStmt) {

    $breakdownStmt->bind_param("i", $cuisineId);
    $breakdownStmt->execute();

    $breakdownResult = $breakdownStmt->get_result();

    while ($row = $breakdownResult->fetch_assoc()) {

        $ratingBreakdown[(int)$row['rating']] =
            (int)$row['rating_count'];
    }

    $breakdownStmt->close();
}


// Calculate percentage for each rating
$ratingPercentages = [];

for ($i = 5; $i >= 1; $i--) {

    if ($totalRatings > 0) {

        $ratingPercentages[$i] =
            ($ratingBreakdown[$i] / $totalRatings) * 100;

    } else {

        $ratingPercentages[$i] = 0;
    }
}


// Get current user's rating
$userRating = 0;

if (isset($_SESSION['user_id'])) {

    $userId = (int)$_SESSION['user_id'];

    $userRatingSql = "
        SELECT rating
        FROM cuisine_ratings
        WHERE cuisine_id = ?
        AND user_id = ?
    ";

    $userRatingStmt = $conn->prepare($userRatingSql);

    if ($userRatingStmt) {

        $userRatingStmt->bind_param(
            "ii",
            $cuisineId,
            $userId
        );

        $userRatingStmt->execute();

        $userRatingResult =
            $userRatingStmt->get_result();

        if ($userRatingRow =
            $userRatingResult->fetch_assoc()) {

            $userRating =
                (int)$userRatingRow['rating'];
        }

        $userRatingStmt->close();
    }
}

// ==========================================
// RATING PERCENTAGES
// ==========================================

$ratingPercentages = [];

for ($i = 5; $i >= 1; $i--) {

    if ($totalRatings > 0) {

        $ratingPercentages[$i] =
            ($ratingBreakdown[$i] / $totalRatings) * 100;

    } else {

        $ratingPercentages[$i] = 0;

    }
}
// ==========================================
// GET CUSTOMER REVIEWS
// ==========================================

$reviews = [];

$reviewsSql = "
    SELECT 
        cr.rating,
        cr.review_text,
        cr.created_at,
        u.name
    FROM cuisine_ratings cr
    JOIN users u ON cr.user_id = u.user_id
    WHERE cr.cuisine_id = ?
      AND cr.review_text IS NOT NULL
      AND cr.review_text != ''
    ORDER BY cr.created_at DESC
";

$reviewsStmt = $conn->prepare($reviewsSql);

if ($reviewsStmt) {

    $reviewsStmt->bind_param("i", $cuisineId);
    $reviewsStmt->execute();

    $reviewsResult = $reviewsStmt->get_result();

    while ($row = $reviewsResult->fetch_assoc()) {
        $reviews[] = $row;
    }

    $reviewsStmt->close();
}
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

    /* ==========================================
   RATING SECTION
========================================== */

    .cuisine-rating-section {
        margin-bottom: 60px;
        background-color: white;
        border-radius: 20px;
        padding: 45px 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        text-align: center;
    }


    /* Overall Rating */

    .overall-rating {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-bottom: 30px;
    }

    .average-number {
        font-size: 30px;
        font-weight: 700;
        color: var(--dark-color);
    }

    .average-stars {
        display: flex;
        gap: 3px;
    }

    .average-stars .star {
        font-size: 28px;
    }

    .average-stars .filled {
        color: #ffc107;
    }

    .average-stars .empty {
        color: #ddd;
    }

    .rating-count {
        font-size: 16px;
        color: var(--gray-color);
    }


    /* No ratings */

    .no-ratings {
        font-size: 18px;
        color: var(--gray-color);
        margin-bottom: 25px;
    }


    /* User Rating */

    .user-rating {
        margin-top: 20px;
    }

    .rating-label {
        font-size: 18px;
        color: var(--gray-color);
        margin-bottom: 12px;
    }


    /* Clickable Stars */

    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: center;
        gap: 5px;
        margin: 10px 0 25px;
    }


    /* Hide radio buttons */

    .star-rating input {
        display: none;
    }


    /* Stars */

    .star-rating label {
        font-size: 45px;
        color: #d5d5d5;
        cursor: pointer;
        transition: color 0.2s ease,
            transform 0.2s ease;
    }


    /* Hover effect */

    .star-rating label:hover {
        transform: scale(1.1);
    }


    /* Highlight hovered star and stars before it */

    .star-rating label:hover,
    .star-rating label:hover~label {
        color: #ffc107;
    }


    /* Selected stars */

    .star-rating input:checked~label {
        color: #ffc107;
    }


    /* Submit button */

    .rating-submit {
        background-color: var(--primary-color);
        color: white;
        border: none;
        padding: 13px 35px;
        border-radius: 50px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .rating-submit:hover {
        background-color: #8e0505;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }


    /* Login message */

    .login-rating {
        color: var(--gray-color);
        font-size: 16px;
        margin-top: 20px;
    }


    /* Mobile */

    @media (max-width: 576px) {

        .cuisine-rating-section {
            padding: 35px 20px;
        }

        .overall-rating {
            flex-wrap: wrap;
        }

        .star-rating label {
            font-size: 38px;
        }

        .average-stars .star {
            font-size: 24px;
        }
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


    /* ==========================================
   REVIEWS SECTION
========================================== */

    .rating-summary-section {
        margin: 25px 0 40px;
        background: #ffffff;
        border-radius: 18px;
        padding: 25px 30px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
    }

    .rating-summary {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        padding: 22px 25px;
        background: #fafafa;
        border: 1px solid #eeeeee;
        border-radius: 10px;
    }

    /* ==========================================
   HEADER
========================================== */

    .reviews-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .reviews-header h2 {
        font-size: 2rem;
        color: var(--dark-color);
        font-weight: 700;
    }

    .write-review-btn {
        background-color: var(--primary-color);
        color: white;
        border: none;
        padding: 10px 22px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .write-review-btn:hover {
        background-color: #8e0505;
    }


    /* ==========================================
   RATING SUMMARY
========================================== */

    .rating-summary {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        background: #fafafa;
        border-top: 1px solid #eee;
        border-bottom: 1px solid #eee;
        padding: 30px;
    }


    /* ==========================================
   RATING SNAPSHOT
========================================== */

    .rating-snapshot h3,
    .overall-customer-rating h3 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 15px;
        color: #333;
    }

    .snapshot-description {
        font-size: 13px;
        color: #777;
        margin-bottom: 18px;
    }


    /* Snapshot row */

    .snapshot-row {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 10px;
    }


    /* Stars */

    .snapshot-label {
        width: 95px;
        flex-shrink: 0;
    }

    .snapshot-star {
        font-size: 14px;
        color: #ffc107;
    }

    .snapshot-star.empty {
        color: #d8d8d8;
    }


    /* Bar */

    .snapshot-bar {
        flex: 1;
        height: 10px;
        background-color: #e5e5e5;
        border-radius: 3px;
        overflow: hidden;
    }

    .snapshot-fill {
        height: 100%;
        background-color: #ffc107;
        border-radius: 3px;
        transition: width 0.4s ease;
    }


    /* Count */

    .snapshot-count {
        width: 45px;
        font-size: 14px;
        color: #555;
    }


    /* ==========================================
   OVERALL CUSTOMER RATING
========================================== */

    .overall-customer-rating {
        padding-left: 20px;
    }

    .overall-rating-row {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-top: 20px;
    }

    .overall-label {
        width: 75px;
        font-size: 16px;
        color: #444;
    }

    .overall-stars {
        display: flex;
    }

    .big-star {
        font-size: 24px;
    }

    .big-star.filled {
        color: #ffc107;
    }

    .big-star.empty {
        color: #d5d5d5;
    }

    .overall-number {
        font-size: 22px;
        font-weight: 600;
        color: #333;
    }

    .total-rating-text {
        margin-top: 20px;
        font-size: 14px;
        color: #777;
    }

    /* Review stars */

    .review-stars {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        margin-bottom: 20px;
    }

    .review-stars input {
        display: none;
    }

    .review-stars label {
        font-size: 35px;
        color: #d5d5d5;
        cursor: pointer;
        margin-right: 5px;
    }

    .review-stars label:hover,
    .review-stars label:hover~label,
    .review-stars input:checked~label {
        color: #ffc107;
    }


    /* Textarea */

    .write-review-box textarea {
        width: 100%;
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 15px;
        resize: vertical;
        font-family: inherit;
        font-size: 15px;
        margin-bottom: 15px;
    }

    .write-review-box textarea:focus {
        outline: none;
        border-color: var(--primary-color);
    }


    /* Submit */

    .submit-review-btn {
        background-color: var(--primary-color);
        color: white;
        border: none;
        padding: 12px 28px;
        border-radius: 30px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
    }

    .submit-review-btn:hover {
        background-color: #8e0505;
    }

    /* ==========================================
   RESPONSIVE
========================================== */

    @media (max-width: 768px) {

        .reviews-section {
            padding: 30px 20px;
        }

        .rating-summary {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .overall-customer-rating {
            padding-left: 0;
        }

        .reviews-header {
            align-items: flex-start;
            gap: 15px;
        }

        .reviews-header h2 {
            font-size: 1.7rem;
        }

        .review-top {
            align-items: flex-start;
            gap: 15px;
            flex-direction: column;
        }
    }


    @media (max-width: 500px) {

        .snapshot-label {
            width: 85px;
        }

        .snapshot-star {
            font-size: 12px;
        }

        .overall-rating-row {
            gap: 8px;
        }

        .big-star {
            font-size: 20px;
        }

        .overall-number {
            font-size: 18px;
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
                                <div class="info-value">

                                    <?php if ($totalRatings > 0): ?>

                                    <?php echo number_format($averageRating, 1); ?>/5

                                    <?php else: ?>

                                    Not rated yet

                                    <?php endif; ?>

                                </div>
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
                <!-- ==========================================
     RATING SUMMARY
========================================== -->

                <div class="rating-summary-section">

                    <div class="rating-summary">

                    <div class="rating-snapshot">

                        <h3>Rating Snapshot</h3>

                        <p class="snapshot-description">
                            Select a rating to see how users rated this cuisine.
                        </p>

                        <?php for ($i = 5; $i >= 1; $i--): ?>

                        <div class="snapshot-row">


                            <!-- Star Label -->

                            <div class="snapshot-label">

                                <?php for ($j = 1; $j <= 5; $j++): ?>

                                <?php if ($j <= $i): ?>

                                <span class="snapshot-star">
                                    ★
                                </span>

                                <?php else: ?>

                                <span class="snapshot-star empty">
                                    ★
                                </span>

                                <?php endif; ?>

                                <?php endfor; ?>

                            </div>


                            <!-- Progress -->

                            <div class="snapshot-bar">

                                <div class="snapshot-fill" style="
                                    width:
                                    <?php echo $ratingPercentages[$i]; ?>%;
                                "></div>

                            </div>


                            <!-- Count -->

                            <div class="snapshot-count">

                                <?php echo $ratingBreakdown[$i]; ?>

                            </div>

                        </div>

                        <?php endfor; ?>

                    </div>

                    <!-- RIGHT : OVERALL RATING -->

                    <div class="overall-customer-rating">

                        <h3>Overall Customer Ratings</h3>


                        <div class="overall-rating-row">


                            <div class="overall-label">
                                Overall
                            </div>


                            <div class="overall-stars">

                                <?php

                                        $roundedRating = round($averageRating);

                                        for ($i = 1; $i <= 5; $i++) {

                                            if ($i <= $roundedRating) {

                                                echo '<span class="big-star filled">★</span>';

                                            } else {

                                                echo '<span class="big-star empty">★</span>';

                                            }

                                        }

                                        ?>

                            </div>


                            <div class="overall-number">

                                <?php echo number_format($averageRating, 1); ?>

                            </div>

                        </div>


                        <div class="total-rating-text">

                            Based on
                            <strong>
                                <?php echo $totalRatings; ?>
                            </strong>

                            <?php echo ($totalRatings == 1)
                        ? 'rating'
                        : 'ratings'; ?>

                        </div>

                    </div>

                    </div>

                </div>


                <!-- Footer -->
                <footer>
                    <div class="container">
                        <div class="footer-content">
                            <div class="footer-section">
                                <h2 class="footer-logo">Indian Cuisines</h2>
                                <p class="footer-description">
                                    Discover the rich culinary heritage of India through our extensive collection of
                                    regional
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
                                    <li><a href="index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                                    <li><a href="attractions.php"><i class="fas fa-chevron-right"></i> Attractions</a>
                                    </li>
                                    <li><a href="cuisines.php"><i class="fas fa-chevron-right"></i> Cuisines</a></li>
                                    <li><a href="attires.php"><i class="fas fa-chevron-right"></i> Traditional
                                            Atttires</a></li>
                                    <li><a href="events.php"><i class="fas fa-chevron-right"></i> Events</a></li>

                                </ul>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-5">
                                <h4 class="footer-title">Explore More</h4>
                                <ul class="footer-links">
                                    <li><a href="about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                                    <li><a href="gallery.php"><i class="fas fa-chevron-right"></i> Photo Gallery</a>
                                    </li>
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

  
                </script>