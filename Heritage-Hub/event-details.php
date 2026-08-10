<?php
// Improved code for event detail page (event-details.php)

session_start();
require_once 'config.php'; 

// Helper function for database errors
function handleDatabaseError($conn, $message) {
    echo "
        <div class='container mt-5'>
            <div class='alert alert-danger'>
                <h4>Database Error</h4>
                <p>$message</p>
                <p>Error: " . $conn->error . "</p>
                <a href='events.php' class='btn btn-primary'>Back to Events</a>
            </div>
        </div>";
    exit;
}

// Get event ID
$eventId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// AJAX save/unsave handler - process AJAX requests first
if (isset($_POST['ajax_save_event'])) {
    header('Content-Type: application/json');
    
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Please login to save this event.']);
        exit;
    }
    
    $user_id = $_SESSION['user_id'];
    $event_id = isset($_POST['event_id']) ? (int)$_POST['event_id'] : 0;
    
    if ($event_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid event ID.']);
        exit;
    }
    
    // Check if already saved
    $check_stmt = $conn->prepare("SELECT id FROM saved_events WHERE user_id = ? AND event_id = ?");
    if (!$check_stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error.']);
        exit;
    }
    
    $check_stmt->bind_param("ii", $user_id, $event_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    $is_saved = $check_result->num_rows > 0;
    $check_stmt->close();
    
    if ($is_saved) {
        // Unsave event
        $stmt = $conn->prepare("DELETE FROM saved_events WHERE user_id = ? AND event_id = ?");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Database error.']);
            exit;
        }
        
        $stmt->bind_param("ii", $user_id, $event_id);
        $success = $stmt->execute();
        $stmt->close();
        
        if ($success) {
            echo json_encode(['success' => true, 'saved' => false, 'message' => 'Event removed from your saved list.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to remove event.']);
        }
    } else {
        // Save event
        $stmt = $conn->prepare("INSERT INTO saved_events (user_id, event_id, saved_at) VALUES (?, ?, NOW())");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Database error.']);
            exit;
        }
        
        $stmt->bind_param("ii", $user_id, $event_id);
        $success = $stmt->execute();
        $stmt->close();
        
        if ($success) {
            echo json_encode(['success' => true, 'saved' => true, 'message' => 'Event saved to your profile!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to save event.']);
        }
    }
    
    exit;
}

// Regular page load handling
if ($eventId > 0) {
    $sql = "SELECT * FROM cultural_events WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        handleDatabaseError($conn, "Failed to prepare statement for event details.");
    }
    
    $stmt->bind_param("i", $eventId);
    $executed = $stmt->execute();
    
    if (!$executed) {
        handleDatabaseError($conn, "Failed to execute statement for event details.");
    }
    
    $result = $stmt->get_result();
    $event = $result->fetch_assoc();
    
    if (!$event) {
        header("Location: events.php");
        exit;
    }
    
    // Get related events (same category or location)
    $relatedSql = "SELECT * FROM cultural_events 
                   WHERE (category = ? OR location = ?) 
                   AND id != ? 
                   ORDER BY start_date ASC LIMIT 3";
                   
    $relatedStmt = $conn->prepare($relatedSql);
    $relatedEvents = [];
    
    if ($relatedStmt !== false) {
        $relatedStmt->bind_param("ssi", $event['category'], $event['location'], $eventId);
        $relatedExecuted = $relatedStmt->execute();
        
        if ($relatedExecuted) {
            $relatedResult = $relatedStmt->get_result();
            while ($relatedEvent = $relatedResult->fetch_assoc()) {
                $relatedEvents[] = $relatedEvent;
            }
        }
    }
    
    // Check if event is saved by the current user
    $is_saved = false;
    if (isset($_SESSION['user_id'])) {
        $save_stmt = $conn->prepare("SELECT id FROM saved_events WHERE user_id = ? AND event_id = ?");
        
        if ($save_stmt) {
            $save_stmt->bind_param("ii", $_SESSION['user_id'], $eventId);
            $save_stmt->execute();
            $save_result = $save_stmt->get_result();
            $is_saved = $save_result->num_rows > 0;
            $save_stmt->close();
        }
    }
    
} else {
    // Invalid event ID, redirect to events page
    header("Location: events.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($event['name']) ?> | Heritage Hub</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">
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
        line-height: 1.6;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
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
        transition: color 0.3s ease;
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

    .nav-link:hover {
        color: var(--primary);
    }

    .nav-link:hover::after {
        width: 100%;
    }

    .nav-link.active {
        color: var(--primary);
    }

    .nav-link.active::after {
        width: 100%;
    }

    /* Event Details Header */
    .event-detail-header {
        background-size: cover;
        background-position: center;
        padding: 180px 0 80px;
        color: white;
        position: relative;
    }

    .event-detail-header h1 {
        font-size: 3rem;
        margin-bottom: 1.5rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    }

    .event-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 20px;
    }

    .event-meta div {
        display: flex;
        align-items: center;
        font-weight: 500;
    }

    .event-meta i {
        margin-right: 8px;
        color: var(--primary);
    }

    .event-actions {
        margin-top: 20px;
    }

    .btn-primary {
        background-color: var(--primary);
        border-color: var(--primary);
        padding: 10px 25px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #d62b39;
        border-color: #d62b39;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(230, 57, 70, 0.3);
    }

    .btn-outline-light {
        padding: 10px 25px;
        font-weight: 500;
        transition: all 0.3s ease;
        margin-left: 10px;
    }

    .btn-outline-light:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(255, 255, 255, 0.2);
    }

    /* Event Content */
    .event-detail-container {
        padding: 60px 0;
    }

    .event-description-section,
    .event-schedule-section,
    .event-gallery-section,
    .event-map-section {
        margin-bottom: 50px;
    }

    .event-description-section h2,
    .event-schedule-section h2,
    .event-gallery-section h2,
    .event-map-section h2 {
        font-size: 2.2rem;
        margin-bottom: 25px;
        position: relative;
        padding-bottom: 15px;
    }

    .event-description-section h2::after,
    .event-schedule-section h2::after,
    .event-gallery-section h2::after,
    .event-map-section h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 70px;
        height: 3px;
        background-color: var(--primary);
    }

    .description-content,
    .schedule-content {
        font-size: 1.1rem;
        line-height: 1.8;
    }

    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }

    .gallery-item {
        overflow: hidden;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .gallery-item:hover {
        transform: translateY(-10px);
    }

    .gallery-item img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .gallery-item:hover img {
        transform: scale(1.1);
    }

    #eventMap {
        height: 400px;
        width: 100%;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        background-color: #eee;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #777;
        font-size: 1.2rem;
    }

    /* Custom map popup styles */
    .leaflet-popup-content-wrapper {
        border-radius: 8px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
    }

    .map-popup {
        text-align: center;
        padding: 5px;
    }

    .map-popup h5 {
        color: var(--primary);
        margin-bottom: 5px;
        font-weight: 600;
    }

    .map-popup p {
        margin-bottom: 5px;
    }

    .map-popup-icon {
        font-size: 24px;
        color: var(--primary);
        margin-bottom: 8px;
    }

    /* Event Sidebar */
    .event-sidebar {
        position: sticky;
        top: 100px;
    }

    .sidebar-widget {
        background-color: white;
        border-radius: 8px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .sidebar-widget h3 {
        font-size: 1.5rem;
        margin-bottom: 20px;
        position: relative;
        padding-bottom: 10px;
    }

    .sidebar-widget h3::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 2px;
        background-color: var(--primary);
    }

    .event-info-list {
        list-style: none;
        padding: 0;
    }

    .event-info-list li {
        margin-bottom: 15px;
        display: flex;
        align-items: center;
    }

    .event-info-list li strong {
        width: 120px;
        color: var(--dark);
    }

    .share-buttons {
        display: flex;
        gap: 15px;
    }

    .share-buttons a {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        transition: all 0.3s ease;
    }

    .share-facebook {
        background-color: #3b5998;
    }

    .share-twitter {
        background-color: #1da1f2;
    }

    .share-whatsapp {
        background-color: #25d366;
    }

    .share-email {
        background-color: #ea4335;
    }

    .share-buttons a:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
    }

    .related-events {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .related-event {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .related-event img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
    }

    .related-event-info h4 {
        font-size: 1rem;
        margin-bottom: 5px;
    }

    .related-event-info h4 a {
        color: var(--dark);
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .related-event-info h4 a:hover {
        color: var(--primary);
    }

    .related-event-info p {
        margin: 0;
        font-size: 0.9rem;
        color: #666;
    }

    .related-event-info .date {
        color: var(--primary);
        font-weight: 500;
    }

    /* Calendar Popup */
    .calendar-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 1000;
    }

    .calendar-popup {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: white;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        z-index: 1001;
        width: 90%;
        max-width: 400px;
    }

    .calendar-popup h4 {
        margin-bottom: 20px;
        text-align: center;
    }

    .calendar-popup ul {
        list-style: none;
        padding: 0;
        margin-bottom: 20px;
    }

    .calendar-popup ul li {
        margin-bottom: 10px;
    }

    .calendar-popup ul li a {
        display: block;
        padding: 12px;
        border-radius: 5px;
        background-color: #f5f5f5;
        color: var(--dark);
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .calendar-popup ul li a:hover {
        background-color: var(--primary);
        color: white;
    }

    .close-popup {
        display: block;
        width: 100%;
        padding: 12px;
        border: none;
        background-color: var(--dark);
        color: white;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .close-popup:hover {
        background-color: var(--primary);
    }

    /* Newsletter */
    .newsletter {
        background-color: var(--dark);
        padding: 80px 0;
        margin-top: 80px;
        color: white;
    }

    .newsletter-container {
        max-width: 600px;
        margin: 0 auto;
        text-align: center;
    }

    .newsletter h2 {
        font-size: 2.2rem;
        margin-bottom: 20px;
    }

    .newsletter p {
        margin-bottom: 30px;
        color: rgba(255, 255, 255, 0.8);
    }

    .newsletter-form {
        display: flex;
        max-width: 500px;
        margin: 0 auto;
    }

    .newsletter-form input {
        flex-grow: 1;
        padding: 15px;
        border: none;
        border-radius: 5px 0 0 5px;
        font-size: 1rem;
    }

    .newsletter-form button {
        background-color: var(--primary);
        color: white;
        border: none;
        padding: 0 25px;
        border-radius: 0 5px 5px 0;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .newsletter-form button:hover {
        background-color: #d62b39;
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
        text-decoration: none;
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
        text-decoration: none;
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

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in {
        opacity: 0;
        transform: translateY(20px);
    }

    /* Error container */
    .error-container {
        max-width: 600px;
        margin: 150px auto 50px;
        text-align: center;
        padding: 30px;
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .error-container h2 {
        color: var(--primary);
        margin-bottom: 20px;
    }

    .error-container p {
        margin-bottom: 20px;
    }

    /* Responsive styles */
    @media (max-width: 991px) {
        .event-detail-header h1 {
            font-size: 2.5rem;
        }

        .event-meta {
            gap: 15px;
        }

        .event-sidebar {
            margin-top: 50px;
            position: static;
        }

        .newsletter {
            padding: 60px 0;
        }

        .newsletter h2 {
            font-size: 1.8rem;
        }
    }

    @media (max-width: 767px) {
        .event-detail-header {
            padding: 150px 0 60px;
        }

        .event-detail-header h1 {
            font-size: 2rem;
        }

        .event-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-items: flex-start;
        }

        .btn-outline-light {
            margin-left: 0;
        }

        .gallery-grid {
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        }
    }

    @media (max-width: 576px) {
        .event-detail-header h1 {
            font-size: 1.8rem;
        }

        .event-meta {
            flex-direction: column;
            gap: 10px;
        }

        #eventMap {
            height: 300px;
        }

        .related-event {
            flex-direction: column;
            align-items: flex-start;
            text-align: center;
        }

        .related-event img {
            width: 100%;
            height: 120px;
        }
    }

    .toast-notification {
        position: fixed;
        top: 20px;
        /* position at the top */
        left: 50%;
        transform: translateX(-50%);
        z-index: 9999;
        background-color: #fff;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        min-width: 280px;
        max-width: 90%;
        opacity: 0;
        transition: opacity 0.3s ease, transform 0.3s ease;
    }

    .toast-notification.show {
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }

    .toast-notification.success {
        border-left: 5px solid #28a745;
    }

    .toast-notification.warning {
        border-left: 5px solid #ffc107;
    }

    .toast-notification.error {
        border-left: 5px solid #dc3545;
    }

    .toast-notification .notification-close {
        background: none;
        border: none;
        font-size: 16px;
        color: #333;
        float: right;
        cursor: pointer;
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
                        <a class="nav-link" href="attires.php">Traditional Attires</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="events.php">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="videos.php">Videos</a>
                    </li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Event Details Header -->
    <header class="event-detail-header"
        style="background-image: linear-gradient(rgba(29, 53, 87, 0.8), rgba(29, 53, 87, 0.8)), url('<?= !empty($event['image_url']) ? htmlspecialchars($event['image_url']) : 'images/default-event.jpg' ?>');">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <h1 class="fade-in"><?= htmlspecialchars($event['name']) ?></h1>
                    <div class="event-meta fade-in">
                        <div>
                            <i class="far fa-calendar-alt"></i>
                            <?= date("F j, Y", strtotime($event['start_date'])) ?>
                            <?php if (!empty($event['end_date']) && $event['end_date'] != $event['start_date']): ?>
                            - <?= date("F j, Y", strtotime($event['end_date'])) ?>
                            <?php endif; ?>
                        </div>
                        <div><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($event['location']) ?></div>
                        <?php if (!empty($event['category'])): ?>
                        <div><i class="fas fa-tag"></i> <?= htmlspecialchars($event['category']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="event-actions fade-in">
                        <button class="btn btn-outline-light add-to-calendar" data-event-id="<?= $event['id'] ?>"
                            data-event-name="<?= htmlspecialchars($event['name']) ?>"
                            data-event-date="<?= $event['start_date'] ?>"
                            data-event-location="<?= htmlspecialchars($event['location']) ?>">
                            <i class="far fa-calendar-plus"></i> Add to Calendar
                        </button>

                        <button id="saveEventBtn" class="btn btn-outline-light ms-2"
                            data-event-id="<?= $event['id'] ?>">
                            <?php if ($is_saved): ?>
                            <i class="fas fa-heart me-2"></i>Saved to My List
                            <?php else: ?>
                            <i class="far fa-heart me-2"></i>Save to My List
                            <?php endif; ?>
                        </button>
                    </div>
                </div>
    </header>

    <div id="toast-container"></div>

    <!-- Event Content -->
    <div class="container event-detail-container">
        <div class="row">
            <div class="col-lg-8">
                <!-- Event Description -->
                <section class="event-description-section fade-in">
                    <h2>About This Event</h2>
                    <div class="description-content">
                        <?= nl2br(htmlspecialchars($event['description'])) ?>
                    </div>
                </section>

                <!-- Event Schedule (if applicable) -->
                <?php if (!empty($event['schedule'])): ?>
                <section class="event-schedule-section fade-in">
                    <h2>Event Schedule</h2>
                    <div class="schedule-content">
                        <?= nl2br(htmlspecialchars($event['schedule'])) ?>
                    </div>
                </section>
                <?php endif; ?>

                <!-- Event Gallery (if applicable) -->
                <?php if (!empty($event['gallery'])): ?>
                <section class="event-gallery-section fade-in">
                    <h2>Event Gallery</h2>
                    <div class="gallery-grid">
                        <?php 
                        $gallery = explode(',', $event['gallery']);
                        foreach ($gallery as $image): ?>
                        <div class="gallery-item">
                            <img src="<?= trim($image) ?>" alt="Event Image">
                        </div>
                        <?php endforeach; ?>
                    </div>
                </section>
                <?php endif; ?>

            </div>

            <div class="col-lg-4">
                <!-- Event Sidebar -->
                <aside class="event-sidebar">
                    <!-- Event Quick Info -->
                    <div class="sidebar-widget event-info-widget fade-in">
                        <h3>Event Information</h3>
                        <ul class="event-info-list">
                            <li><strong>Date:</strong> <?= date("F j, Y", strtotime($event['start_date'])) ?></li>
                            <?php if (!empty($event['end_date']) && $event['end_date'] != $event['start_date']): ?>
                            <li><strong>End Date:</strong> <?= date("F j, Y", strtotime($event['end_date'])) ?></li>
                            <?php endif; ?>
                            <li><strong>Location:</strong> <?= htmlspecialchars($event['location']) ?></li>
                            <?php if (!empty($event['organizer'])): ?>
                            <li><strong>Organizer:</strong> <?= htmlspecialchars($event['organizer']) ?></li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <!-- Event Share -->
                    <div class="sidebar-widget event-share-widget fade-in">
                        <h3>Share This Event</h3>
                        <div class="share-buttons">
                            <a href="#" class="share-facebook" onclick="shareOnFacebook(); return false;"><i
                                    class="fab fa-facebook-f"></i></a>
                            <a href="#" class="share-twitter" onclick="shareOnTwitter(); return false;"><i
                                    class="fab fa-twitter"></i></a>
                            <a href="#" class="share-whatsapp" onclick="shareOnWhatsapp(); return false;"><i
                                    class="fab fa-whatsapp"></i></a>
                            <a href="#" class="share-email" onclick="shareByEmail(); return false;"><i
                                    class="fas fa-envelope"></i></a>
                        </div>
                    </div>

                    <!-- Related Events -->
                    <?php if (!empty($relatedEvents)): ?>
                    <div class="sidebar-widget related-events-widget fade-in">
                        <h3>Related Events</h3>
                        <div class="related-events">
                            <?php foreach($relatedEvents as $relatedEvent): ?>
                            <div class="related-event">
                                <?php if (!empty($relatedEvent['image_url'])): ?>
                                <img src="<?= htmlspecialchars($relatedEvent['image_url']) ?>"
                                    alt="<?= htmlspecialchars($relatedEvent['name']) ?>">
                                <?php else: ?>
                                <img src="images/default-event-thumb.jpg"
                                    alt="<?= htmlspecialchars($relatedEvent['name']) ?>">
                                <?php endif; ?>
                                <div class="related-event-info">
                                    <h4><a
                                            href="event-details.php?id=<?= $relatedEvent['id'] ?>"><?= htmlspecialchars($relatedEvent['name']) ?></a>
                                    </h4>
                                    <p class="date"><?= date("F j, Y", strtotime($relatedEvent['start_date'])) ?></p>
                                    <p class="location"><?= htmlspecialchars($relatedEvent['location']) ?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Additional Widget: Event Tags -->
                    <?php if (!empty($event['tags'])): ?>
                    <div class="sidebar-widget event-tags-widget fade-in">
                        <h3>Event Tags</h3>
                        <div class="event-tags">
                            <?php
                            $tags = explode(',', $event['tags']);
                            foreach($tags as $tag): ?>
                            <a href="events.php?tag=<?= urlencode(trim($tag)) ?>"
                                class="event-tag"><?= htmlspecialchars(trim($tag)) ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </aside>
            </div>
        </div>
    </div>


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
                        <li><a href="videos.php"><i class="fas fa-chevron-right"></i> Videos</a></li>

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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.padding = '0.7rem 2rem';
                navbar.style.boxShadow = '0 5px 20px rgba(0, 0, 0, 0.1)';
            } else {
                navbar.style.padding = '1rem 2rem';
                navbar.style.boxShadow = '0 2px 15px rgba(0, 0, 0, 0.1)';
            }
        });

        // Animation on scroll
        const fadeElements = document.querySelectorAll('.fade-in');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeInUp 0.6s ease forwards';
                }
            });
        }, {
            threshold: 0.1
        });

        fadeElements.forEach(element => {
            observer.observe(element);
        });

        // Add to Calendar functionality - only for logged in users
        const addToCalendarButtons = document.querySelectorAll('.add-to-calendar');
        if (addToCalendarButtons.length) {
            addToCalendarButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();

                    // Check if user is logged in
                    <?php if (!isset($_SESSION['user_id'])): ?>
                    showNotification(
                        'Please login to add this event to your calendar.','warning');
                    return;
                    <?php endif; ?>

                    const eventId = this.getAttribute('data-event-id');
                    const eventName = this.getAttribute('data-event-name');
                    const eventDate = this.getAttribute('data-event-date');
                    const eventLocation = this.getAttribute('data-event-location');

                    // Direct to Google Calendar
                    createGoogleCalendarEvent(eventName, eventDate, eventLocation);

                    // Optional: Save event to your system
                    if (typeof saveEventToCalendar === 'function') {
                        saveEventToCalendar(eventId, 'google');
                    }

                    // Show success notification
                    showNotification('Event added to your Google Calendar!', 'success');
                });
            });
        }

        // Social sharing functions
        window.shareOnFacebook = function() {
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent(document.title);
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}&t=${title}`, '_blank');
        };

        window.shareOnTwitter = function() {
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent(document.title);
            window.open(`https://twitter.com/intent/tweet?url=${url}&text=${title}`, '_blank');
        };

        window.shareOnWhatsapp = function() {
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent(document.title);
            window.open(`https://api.whatsapp.com/send?text=${title} ${url}`, '_blank');
        };

        window.shareByEmail = function() {
            const url = window.location.href;
            const title = document.title;
            window.location.href = `mailto:?subject=${title}&body=Check out this event: ${url}`;
        };

        // Map placeholder
        const mapElement = document.getElementById('eventMap');
        if (mapElement) {
            mapElement.innerHTML = `<div style="text-align: center;">
                                    <i class="fas fa-map-marked-alt" style="font-size: 48px; color: var(--primary); margin-bottom: 15px;"></i>
                                    <p style="font-size: 18px; font-weight: 500;">${mapElement.querySelector('p').textContent}</p>
                                    <p style="color: #777;">Interactive map would be displayed here</p>
                                </div>`;
        }

        // Add event tag styles if not already defined
        if (!document.querySelector('style#event-tag-style')) {
            const style = document.createElement('style');
            style.id = 'event-tag-style';
            style.textContent = `
            .event-tags {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
            }
            .event-tag {
                display: inline-block;
                padding: 6px 12px;
                background-color: var(--accent);
                color: var(--dark);
                border-radius: 20px;
                font-size: 0.8rem;
                text-decoration: none;
                transition: all 0.3s ease;
            }
            .event-tag:hover {
                background-color: var(--primary);
                color: white;
                transform: translateY(-3px);
            }
        `;
            document.head.appendChild(style);
        }

        // Check for notifications
        checkForEventNotifications();
    });

    // Function to create Google Calendar event
    function createGoogleCalendarEvent(eventName, eventDate, eventLocation) {
        const startDate = new Date(eventDate);
        const endDate = new Date(startDate);
        endDate.setHours(endDate.getHours() + 2); // Default 2-hour event

        // Format dates for Google Calendar
        const startDateFormatted = startDate.toISOString().replace(/-|:|\.\d+/g, '');
        const endDateFormatted = endDate.toISOString().replace(/-|:|\.\d+/g, '');

        // Create Google Calendar URL
        const googleCalendarUrl =
            `https://www.google.com/calendar/render?action=TEMPLATE&text=${encodeURIComponent(eventName)}&dates=${startDateFormatted}/${endDateFormatted}&location=${encodeURIComponent(eventLocation)}&details=${encodeURIComponent('Event added from Heritage Hub')}`;

        // Open Google Calendar in new tab
        window.open(googleCalendarUrl, '_blank');
    }

    // Function to check for upcoming event notifications
    function checkForEventNotifications() {
        // Check if user is logged in before making the request
        fetch('get-event-notifications.php')
            .then(response => response.json())
            .then(data => {
                if (data.success && data.notifications && data.notifications.length > 0) {
                    // Display notifications
                    data.notifications.forEach(notification => {
                        setTimeout(() => {
                            showEventNotification(notification);
                        }, 1000); // Small delay to ensure page is loaded
                    });
                }
            })
            .catch(error => {
                console.error('Error checking for notifications:', error);
            });
    }

    // Function to show event notifications
    function showEventNotification(notification) {
        const notificationDiv = document.createElement('div');
        notificationDiv.className = 'event-notification';

        let messageText = '';

        switch (notification.notification_type) {
            case '5_days_before':
                messageText = `Event Reminder: ${notification.event_name} is happening in 5 days!`;
                break;
            case '2_days_before':
                messageText = `Event Reminder: ${notification.event_name} is happening in 2 days!`;
                break;
            case '1_day_before':
                messageText = `Event Reminder: ${notification.event_name} is happening tomorrow!`;
                break;
            case 'event_day':
                messageText = `Event Reminder: ${notification.event_name} is happening today!`;
                break;
            default:
                messageText = `Event Reminder: ${notification.event_name}`;
        }

        notificationDiv.innerHTML = `
    <div class="notification-icon"><i class="fas fa-calendar-check"></i></div>
    <div class="notification-content">
        <p>${messageText}</p>
        <a href="event-details.php?id=${notification.event_id}" class="btn btn-sm btn-primary">View Event</a>
    </div>
    <button class="notification-close"><i class="fas fa-times"></i></button>
    `;

        document.body.appendChild(notificationDiv);

        // Animation to show notification
        setTimeout(() => {
            notificationDiv.classList.add('show');
        }, 100);

        // Close button functionality
        notificationDiv.querySelector('.notification-close').addEventListener('click', function() {
            notificationDiv.classList.remove('show');
            setTimeout(() => {
                notificationDiv.remove();
            }, 300);

            // Mark notification as read in the database
            markNotificationAsRead(notification.id);
        });

        // Auto hide after 10 seconds
        setTimeout(() => {
            if (document.body.contains(notificationDiv)) {
                notificationDiv.classList.remove('show');
                setTimeout(() => {
                    notificationDiv.remove();
                }, 300);
            }
        }, 10000);
    }

    // Function to mark notification as read
    function markNotificationAsRead(notificationId) {
        const formData = new FormData();
        formData.append('notification_id', notificationId);

        fetch('mark-notification-read.php', {
                method: 'POST',
                body: formData
            })
            .catch(error => {
                console.error('Error marking notification as read:', error);
            });
    }

    // Function to show general notification
    function showNotification(message, type = 'info') {
        const containerId = 'toast-container';
        let container = document.getElementById(containerId);
        
        const notification = document.createElement('div');
        notification.className = `toast-notification ${type}`;
        notification.innerHTML = `
        <div class="notification-content">
            <p>${message}</p>
        </div>
        <button class="notification-close"><i class="fas fa-times"></i></button>
    `;

        container.appendChild(notification);

        setTimeout(() => {
            notification.classList.add('show');
        }, 10);

        notification.querySelector('.notification-close').addEventListener('click', function() {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        });

        setTimeout(() => {
            if (container.contains(notification)) {
                notification.classList.remove('show');
                setTimeout(() => notification.remove(), 300);
            }
        }, 5000);
    }

    // Save/Unsave Event functionality
    document.addEventListener('DOMContentLoaded', function() {
        const saveEventBtn = document.getElementById('saveEventBtn');
        if (saveEventBtn) {
            saveEventBtn.addEventListener('click', function() {
                const eventId = this.getAttribute('data-event-id');

                // Check if user is logged in
                <?php if (!isset($_SESSION['user_id'])): ?>
                showNotification('Please login to save this event.', 'warning');
                return;
                <?php endif; ?>

                // Send AJAX request
                const formData = new FormData();
                formData.append('ajax_save_event', 1);
                formData.append('event_id', eventId);

                fetch('event-details.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Update button appearance
                            if (data.saved) {
                                saveEventBtn.innerHTML =
                                    '<i class="fas fa-heart me-2"></i>Saved to My List';
                            } else {
                                saveEventBtn.innerHTML =
                                    '<i class="far fa-heart me-2"></i>Save to My List';
                            }

                            // Show notification
                            showNotification(data.message, 'success');
                        } else {
                            showNotification(data.message, 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showNotification('An error occurred. Please try again.', 'error');
                    });
            });
        }
    });
    </script>
</body>

</html>