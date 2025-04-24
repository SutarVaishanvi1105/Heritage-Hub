<?php
session_start();
require_once 'config.php';

// Get event ID from URL
$eventId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$event = null;
$relatedEvents = [];

// Function to handle database errors
function handleDatabaseError($conn, $message) {
    echo "<div class='error-container'>
            <h2>Database Error</h2>
            <p>$message</p>
            <p>Error: " . $conn->error . "</p>
            <a href='events.php' class='btn btn-primary'>Back to Events</a>
          </div>";
    exit;
}

// Validate and fetch event details
if ($eventId > 0) {
    $sql = "SELECT * FROM cultural_events WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    // Check if statement preparation was successful
    if ($stmt === false) {
        handleDatabaseError($conn, "Failed to prepare statement for event details.");
    }
    
    $stmt->bind_param("i", $eventId);
    $executed = $stmt->execute();
    
    // Check if execution was successful
    if (!$executed) {
        handleDatabaseError($conn, "Failed to execute statement for event details.");
    }
    
    $result = $stmt->get_result();
    $event = $result->fetch_assoc();
    
    // If event not found, redirect to events page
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
    
    // Check if statement preparation was successful
    if ($relatedStmt === false) {
        // Don't exit here, just don't show related events
        $relatedEvents = [];
    } else {
        $relatedStmt->bind_param("ssi", $event['category'], $event['location'], $eventId);
        $relatedExecuted = $relatedStmt->execute();
        
        if ($relatedExecuted) {
            $relatedResult = $relatedStmt->get_result();
            while ($relatedEvent = $relatedResult->fetch_assoc()) {
                $relatedEvents[] = $relatedEvent;
            }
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

        .newsletter-form {
            flex-direction: column;
        }

        .newsletter-form input {
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .newsletter-form button {
            border-radius: 5px;
            padding: 12px;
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
                        <a class="nav-link" href="games.php">Traditional Games</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="events.php">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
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
                        <?php if (!empty($event['ticket_url'])): ?>
                        <a href="<?= htmlspecialchars($event['ticket_url']) ?>" class="btn btn-primary" target="_blank">
                            <i class="fas fa-ticket-alt"></i> Get Tickets
                        </a>
                        <?php endif; ?>
                        <button class="btn btn-outline-light add-to-calendar" data-event-id="<?= $event['id'] ?>"
                            data-event-name="<?= htmlspecialchars($event['name']) ?>"
                            data-event-date="<?= $event['start_date'] ?>"
                            data-event-location="<?= htmlspecialchars($event['location']) ?>">
                            <i class="far fa-calendar-plus"></i> Add to Calendar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>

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

                <!-- Event Map -->
                <section class="event-map-section fade-in">
                    <h2>Event Location</h2>
                    <div class="map-container">
                        <div id="eventMap">
                            
                            <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($event['location']) ?></p>
                        </div>
                    </div>
                </section>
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
                            <li><strong>Time:</strong>
                                <?= !empty($event['time']) ? htmlspecialchars($event['time']) : 'TBA' ?></li>
                            <li><strong>Location:</strong> <?= htmlspecialchars($event['location']) ?></li>
                            <?php if (!empty($event['organizer'])): ?>
                            <li><strong>Organizer:</strong> <?= htmlspecialchars($event['organizer']) ?></li>
                            <?php endif; ?>
                            <?php if (!empty($event['price'])): ?>
                            <li><strong>Entry Fee:</strong> ₹<?= htmlspecialchars($event['price']) ?></li>
                            <?php else: ?>
                            <li><strong>Entry Fee:</strong> Free</li>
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

    <!-- Newsletter Section -->
    <section class="newsletter">
        <div class="container">
            <div class="newsletter-container fade-in">
                <h2>Stay Updated on Cultural Events</h2>
                <p>Subscribe to our newsletter and never miss an upcoming festival, exhibition, or cultural celebration.
                </p>
                <form class="newsletter-form" id="newsletterForm">
                    <input type="email" placeholder="Your email address" required>
                    <button type="submit">Subscribe</button>
                </form>
            </div>
        </div>
    </section>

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
                        <li><a href="games.php"><i class="fas fa-chevron-right"></i> Traditional Games</a></li>
                        <li><a href="events.php"><i class="fas fa-chevron-right"></i> Events</a></li>
                        <li><a href="about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-5">
                    <h4 class="footer-title">Explore More</h4>
                    <ul class="footer-links">
                        <li><a href="blog.php"><i class="fas fa-chevron-right"></i> Cultural Blog</a></li>
                        <li><a href="gallery.php"><i class="fas fa-chevron-right"></i> Photo Gallery</a></li>
                        <li><a href="resources.php"><i class="fas fa-chevron-right"></i> Educational Resources</a></li>
                        <li><a href="contribute.php"><i class="fas fa-chevron-right"></i> Contribute</a></li>
                        <li><a href="faq.php"><i class="fas fa-chevron-right"></i> FAQs</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-5">
                    <h4 class="footer-title">Contact Us</h4>
                    <div class="contact-info">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>123 Heritage Street,  Raigad, India</span>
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

        // Newsletter form submission
        const newsletterForm = document.getElementById('newsletterForm');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const emailInput = this.querySelector('input[type="email"]');
                if (!emailInput.value) return;

                // Here you would normally send the data to a server via AJAX
                // For demo purposes, we'll just show a success message
                const originalButtonText = this.querySelector('button').textContent;
                this.querySelector('button').textContent = 'Subscribing...';

                setTimeout(() => {
                    // Show success message
                    const successMessage = document.createElement('div');
                    successMessage.classList.add('alert', 'alert-success', 'mt-3');
                    successMessage.textContent =
                        'Thank you for subscribing! You will now receive updates about upcoming events.';

                    newsletterForm.parentNode.appendChild(successMessage);

                    // Reset form
                    emailInput.value = '';
                    this.querySelector('button').textContent = originalButtonText;

                    // Remove success message after 5 seconds
                    setTimeout(() => successMessage.remove(), 5000);
                }, 1000);
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Initialize the map
            const eventLocation = "<?= htmlspecialchars($event['location']) ?>";
            const eventName = "<?= htmlspecialchars($event['name']) ?>";

            // Default coordinates for India if geocoding fails
            let lat = 20.5937;
            let lng = 78.9629;

            // For demo, we'll use some predefined locations
            // In a real app, you would use a geocoding service
            const locationMap = {
                'New Raigad': [28.6139, 77.2090],
                'Mumbai': [19.0760, 72.8777],
                'Chennai': [13.0827, 80.2707],
                'Kolkata': [22.5726, 88.3639],
                'Jaipur': [26.9124, 75.7873],
                'Agra': [27.1767, 78.0081],
                'Bengaluru': [12.9716, 77.5946],
                'Hyderabad': [17.3850, 78.4867],
                'Varanasi': [25.3176, 82.9739],
                'Udaipur': [24.5854, 73.7125]
            };

            // Check if we have coordinates for this location
            for (const [location, coordinates] of Object.entries(locationMap)) {
                if (eventLocation.includes(location)) {
                    lat = coordinates[0];
                    lng = coordinates[1];
                    break;
                }
            }

            // Initialize the map
            const map = L.map('eventMap').setView([lat, lng], 13);

            // Add the tile layer (OpenStreetMap)
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            // Add a marker for the event location
            const marker = L.marker([lat, lng]).addTo(map);

            // Add a popup to the marker
            marker.bindPopup(`
                <div class="map-popup">
                    <div class="map-popup-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <h5>${eventName}</h5>
                    <p>${eventLocation}</p>
                    <p><a href="https://www.google.com/maps/search/?api=1&query=${lat},${lng}" target="_blank" class="btn btn-sm btn-primary">Directions</a></p>
                </div>
            `).openPopup();

            // Add a circle to highlight the area
            L.circle([lat, lng], {
                color: '#e63946',
                fillColor: '#e63946',
                fillOpacity: 0.2,
                radius: 500
            }).addTo(map);

            // Handle window resize to fix map display issues
            window.addEventListener('resize', function() {
                map.invalidateSize();
            });
        });

        // Add to Calendar functionality
        const addToCalendarButtons = document.querySelectorAll('.add-to-calendar');
        if (addToCalendarButtons.length) {
            addToCalendarButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();

                    const eventId = this.getAttribute('data-event-id');
                    const eventName = this.getAttribute('data-event-name');
                    const eventDate = this.getAttribute('data-event-date');
                    const eventLocation = this.getAttribute('data-event-location');

                    // Create calendar options
                    const options = document.createElement('div');
                    options.classList.add('calendar-options');
                    options.innerHTML = `
                    <div class="calendar-overlay"></div>
                    <div class="calendar-popup">
                        <h4>Add to Calendar</h4>
                        <ul>
                            <li><a href="#" class="google-cal">Google Calendar</a></li>
                            <li><a href="#" class="outlook-cal">Outlook</a></li>
                            <li><a href="#" class="apple-cal">Apple Calendar</a></li>
                            <li><a href="#" class="yahoo-cal">Yahoo Calendar</a></li>
                        </ul>
                        <button class="close-popup">Close</button>
                    </div>
                    `;

                    document.body.appendChild(options);

                    // Close popup functionality
                    options.querySelector('.close-popup').addEventListener('click', function() {
                        options.remove();
                    });

                    options.querySelector('.calendar-overlay').addEventListener('click',
                        function() {
                            options.remove();
                        });

                    // Calendar-specific links 
                    // For a real implementation, you would generate proper calendar links here
                    options.querySelector('.google-cal').addEventListener('click', function(e) {
                        e.preventDefault();
                        alert(
                            'This would add the event to Google Calendar in a real implementation'
                        );
                        options.remove();
                    });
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

        // In a real implementation, you would use a mapping API like Google Maps
        const mapElement = document.getElementById('eventMap');
        if (mapElement) {
            // This is just a placeholder - you would replace this with actual map implementation
            mapElement.innerHTML = `<div style="text-align: center;">
                                        <i class="fas fa-map-marked-alt" style="font-size: 48px; color: var(--primary); margin-bottom: 15px;"></i>
                                        <p style="font-size: 18px; font-weight: 500;">${mapElement.querySelector('p').textContent}</p>
                                        <p style="color: #777;">Interactive map would be displayed here</p>
                                    </div>`;
        }

        // Add an event tag style if not already defined in CSS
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
    });
    </script>
</body>

</html>