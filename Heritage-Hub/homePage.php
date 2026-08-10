<?php
session_start();
require_once 'config.php';

// Include helper functions
$included = true;
require_once 'get_attractions.php';
require_once 'get_cuisines.php';
require_once 'get_games.php';
require_once 'get_events.php';

// Get featured attractions
$featuredAttractions = getAttractions(true);

// Get cuisines for slider
$cuisines = getCuisines();

// Get traditional games
$traditionalGames = getTraditionalAttires();

// Get today's event
$todaysEvent = getTodaysEvent();

// Get upcoming events
$upcomingEvents = getUpcomingEvents(3);

?>

<?php
// Connect to database (assuming $conn is already available)
$today = date('Y-m-d'); // Dynamically gets today's date, e.g., "2025-05-02"

// Query to get upcoming events where start_date is today or later
$upcomingQuery = "SELECT * FROM cultural_events WHERE start_date >= '$today' ORDER BY start_date ASC LIMIT 3";
$upcomingResult = mysqli_query($conn, $upcomingQuery);

$upcomingEvents = [];
if ($upcomingResult && mysqli_num_rows($upcomingResult) > 0) {
    while ($row = mysqli_fetch_assoc($upcomingResult)) {
        $upcomingEvents[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heritage Hub | Explore India's Culture</title>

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
        overflow-x: hidden;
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

    /* Hero Section */
    .hero-section {
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .video-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: -1;
        filter: brightness(0.7);
    }

    .hero-content {
        z-index: 1;
        max-width: 800px;
        padding: 0 20px;
    }

    .hero-title {
        font-size: 4.5rem;
        color: white;
        font-weight: 900;
        margin-bottom: 1rem;
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
        animation: fadeInUp 1s ease-out forwards;
    }

    .hero-subtitle {
        font-size: 1.5rem;
        color: white;
        font-weight: 500;
        margin-bottom: 2rem;
        text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.5);
        animation: fadeInUp 1.2s ease-out forwards;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .event-btn {
        background-color: var(--primary);
        color: white;
        font-weight: 600;
        padding: 12px 30px;
        border-radius: 50px;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        display: inline-block;
        box-shadow: 0 4px 15px rgba(230, 57, 70, 0.3);
        animation: puls 2s infinite;
    }

    .event-btn:hover {
        background-color: #c1121f;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(230, 57, 70, 0.4);
        color: white;
    }

    @keyframes puls {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.05);
        }

        100% {
            transform: scale(1);
        }
    }

    /* Event Popup */
    .event-popup {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1100;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .event-popup.active {
        opacity: 1;
        visibility: visible;
    }

    .event-card {
        max-width: 500px;
        width: 90%;
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
        position: relative;
        transform: translateY(50px);
        transition: all 0.4s ease;
    }

    .event-popup.active .event-card {
        transform: translateY(0);
    }

    .event-close {
        position: absolute;
        top: 20px;
        right: 20px;
        font-size: 24px;
        color: #999;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .event-close:hover {
        color: var(--primary);
        transform: rotate(90deg);
    }

    .event-card h3 {
        color: var(--primary);
        font-size: 1.2rem;
        margin-bottom: 5px;
        font-weight: 700;
    }

    .event-card h2 {
        font-size: 2rem;
        margin-bottom: 15px;
        color: var(--dark);
    }

    .event-card p {
        color: #666;
        margin-bottom: 15px;
        line-height: 1.6;
    }

    .event-card strong {
        color: var(--dark);
    }

    /* Scroll Down Arrow */
    .scroll-arrow {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 1.8rem;
        color: white;
        cursor: pointer;
        animation: bounce 2s infinite;
        z-index: 1;
        transition: all 0.3s ease;
    }

    .scroll-arrow:hover {
        transform: translateX(-50%) scale(1.2);
    }

    @keyframes bounce {

        0%,
        20%,
        50%,
        80%,
        100% {
            transform: translateX(-50%) translateY(0);
        }

        40% {
            transform: translateX(-50%) translateY(-20px);
        }

        60% {
            transform: translateX(-50%) translateY(-10px);
        }
    }

    /* Section styling */
    .section {
        padding: 100px 0;
        position: relative;
    }

    .section-title {
        text-align: center;
        margin-bottom: 60px;
    }

    .section-title h2 {
        font-size: 3rem;
        color: var(--dark);
        font-weight: 700;
        margin-bottom: 10px;
        position: relative;
        display: inline-block;
    }

    .section-title h2:after {
        content: "";
        width: 60px;
        height: 3px;
        background: var(--primary);
        position: absolute;
        bottom: -15px;
        left: 50%;
        transform: translateX(-50%);
    }

    .section-title p {
        font-size: 1.2rem;
        color: #777;
        font-weight: 300;
    }

    /* Attractions Section */
    .attractions {
        background-color: white;
    }

    .attraction-card {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        margin: 15px;
        transition: all 0.3s ease;
        background: white;
        height: 400px;
        position: relative;
    }

    .attraction-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .attraction-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .attraction-caption {
        padding: 20px;
        text-align: center;
    }

    .attraction-caption h3 {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 10px;
        color: var(--dark);
    }

    .attraction-caption h6 {
        font-weight: 600;
        margin-bottom: 5px;
        color: var(--primary);
    }

    .attraction-caption p {
        font-size: 0.9rem;
        color: #777;
    }

    .attractions-carousel {
        position: relative;
        padding: 0 50px;
    }

    .carousel-arrows {
        display: flex;
        justify-content: center;
        margin-top: 30px;
        gap: 20px;
    }

    .arrow-btn {
        background-color: var(--light);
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
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .arrow-btn:hover {
        background-color: var(--primary);
        color: white;
        transform: translateY(-3px);
    }

    .discover-more {
        display: inline-block;
        margin-top: 40px;
        background-color: var(--dark);
        color: white;
        padding: 12px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(29, 53, 87, 0.2);
    }

    .discover-more:hover {
        background-color: var(--primary);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(230, 57, 70, 0.3);
        color: white;
    }

    /* Cuisines Section */
    .cuisines {
        background-color: #1d3557;
        padding: 120px 0;
        color: white;
    }

    .cuisines .section-title h2 {
        color: white;
        font-size: 3.5rem;
        font-weight: 900;
    }

    .cuisines .section-title p {
        color: #a8dadc;
        font-size: 1.2rem;
    }

    .cuisine-slider {
        position: relative;
        max-width: 1000px;
        margin: 30px auto 0;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        height: 500px;
    }

    .cuisine-slide {
        height: 500px;
        position: relative;
        display: none;
        width: 100%;
    }

    .cuisine-slide.active {
        display: block;
    }

    .cuisine-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(0.8);
        display: block;
        max-width: 100%;
        max-height: 100%;
    }

    .cuisine-content {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 40px;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
        color: white;
        text-align: left;
    }

    .cuisine-content h3 {
        font-size: 2.5rem;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .cuisine-content p {
        font-size: 1.1rem;
        margin-bottom: 10px;
        line-height: 1.6;
    }

    .cuisine-content h6 {
        font-size: 1.2rem;
        color: #e63946;
        font-weight: 600;
        margin-top: 5px;
    }

    .cuisine-nav {
        position: absolute;
        top: 50%;
        width: 100%;
        display: flex;
        justify-content: space-between;
        padding: 0 30px;
        transform: translateY(-50%);
        z-index: 10;
    }

    .cuisine-nav .nav-btn {
        background-color: rgba(255, 255, 255, 0.3);
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cuisine-nav .nav-btn:hover {
        background-color: #e63946;
        transform: scale(1.1);
    }

    .cuisine-dots {
        display: flex;
        justify-content: center;
        margin-top: 30px;
        gap: 10px;
    }

    .cuisine-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.3);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .cuisine-dot.active {
        background-color: white;
        transform: scale(1.2);
    }

    .cuisines .discover-more {
        background-color: #e63946;
        color: white;
        padding: 12px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        display: inline-block;
        margin-top: 40px;
    }

    .cuisines .discover-more:hover {
        background-color: white;
        color: #1d3557;
        transform: translateY(-3px);
    }

    /* Updated Traditional Attires Section Styling */
    .section.attires {
        padding: 80px 0;
        background-color: #f9f5f0;
        position: relative;
    }

    .attire-card {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        height: 450px;
        display: flex;
        flex-direction: column;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .attire-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .attire-img-container {
        height: 250px;
        overflow: hidden;
    }

    .attire-img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .attire-card:hover .attire-img {
        transform: scale(1.1);
    }

    .attire-info {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .attire-info h3 {
        color: #8b4513;
        font-size: 1.5rem;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .attire-info p {
        color: #666;
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 15px;
        flex-grow: 1;
    }

    .attire-read-more {
        color: #e6a157;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: color 0.3s ease;
        margin-top: auto;
    }

    .attire-read-more i {
        margin-left: 5px;
        transition: transform 0.3s ease;
    }

    .attire-read-more:hover {
        color: #8b4513;
    }

    .attire-read-more:hover i {
        transform: translateX(5px);
    }

    /* View More Card */
    .view-more-card {
        background: linear-gradient(135deg, #e6a157, #8b4513);
        color: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        height: 450px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .view-more-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .view-more-content {
        padding: 30px;
        text-align: center;
    }

    .view-more-content h3 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .view-more-content p {
        font-size: 1.1rem;
        margin-bottom: 30px;
        opacity: 0.9;
    }

    .view-more-btn {
        background-color: white;
        color: #8b4513;
        padding: 12px 25px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .view-more-btn i {
        margin-left: 10px;
        transition: transform 0.3s ease;
    }

    .view-more-btn:hover {
        background-color: #f5f5f5;
        transform: scale(1.05);
    }

    .view-more-btn:hover i {
        transform: translateX(5px);
    }

    /* Responsive Adjustments */
    @media (max-width: 992px) {

        .attire-card,
        .view-more-card {
            height: 400px;
        }

        .attire-img-container {
            height: 200px;
        }
    }

    @media (max-width: 768px) {
        .section.attires {
            padding: 60px 0;
        }

        .attire-card,
        .view-more-card {
            margin-bottom: 20px;
        }
    }

    /* Carousel Layout */
    .attires-carousel {
        position: relative;
        padding: 0 40px;
    }

    .overflow-hidden {
        overflow-x: hidden;
    }

    .flex-nowrap {
        flex-wrap: nowrap;
    }

    #attiresTrack {
        transition: transform 0.5s ease;
    }

    /* Navigation Arrows */
    .carousel-arrows {
        display: flex;
        justify-content: center;
        margin-top: 30px;
        gap: 20px;
    }

    .arrow-btn {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: #fff;
        border: 2px solid #e6a157;
        color: #e6a157;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .arrow-btn:hover {
        background-color: #e6a157;
        color: white;
    }

    .arrow-btn:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(230, 161, 87, 0.3);
    }

    #attiresTrack {
        display: flex;
        overflow-x: auto;
        scroll-behavior: smooth;
        gap: 20px;
        padding-bottom: 10px;
    }

    .attire-card,
    .view-more-card {
        flex: 0 0 auto;
        min-width: 280px;
    }


    /* Responsive Adjustments */
    @media (max-width: 992px) {

        .attire-card,
        .view-more-card {
            height: 400px;
        }

        .attire-img-container {
            height: 200px;
        }
    }

    @media (max-width: 768px) {
        .section.attires {
            padding: 60px 0;
        }

        .section-title h2 {
            font-size: 2rem;
        }

        .attire-card,
        .view-more-card {
            margin: 10px;
        }

        .attire-info h3 {
            font-size: 1.3rem;
        }
    }

    @media (max-width: 576px) {
        .carousel-arrows {
            margin-top: 20px;
        }

        .arrow-btn {
            width: 40px;
            height: 40px;
        }
    }

    /* Events Section */
    .events {
        background-color: var(--light);
    }

    .todays-event {
        background: white;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        margin-bottom: 50px;
        position: relative;
        overflow: hidden;
    }

    .event-tag {
        position: absolute;
        top: 20px;
        right: 20px;
        background: var(--primary);
        color: white;
        padding: 8px 20px;
        border-radius: 30px;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .todays-event h3 {
        font-size: 2.2rem;
        margin-bottom: 15px;
        color: var(--dark);
    }

    .todays-event p {
        color: #777;
        font-size: 1rem;
        line-height: 1.7;
        margin-bottom: 20px;
    }

    .event-info {
        display: flex;
        gap: 20px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .event-detail {
        display: flex;
        align-items: center;
        color: var(--secondary);
    }

    .event-detail i {
        margin-right: 10px;
        font-size: 1.2rem;
    }

    .join-event-btn {
        background-color: var(--dark);
        color: white;
        padding: 12px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        display: inline-block;
    }

    .join-event-btn:hover {
        background-color: var(--primary);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(230, 57, 70, 0.3);
        color: white;
    }

    .upcoming-events {
        margin-top: 50px;
    }

    .event-card {
        display: flex;
        flex-direction: column;
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
        margin-bottom: 25px;
        transition: all 0.3s ease;
    }

    .event-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }

    .event-date {
        width: 100px;
        background: var(--secondary);
        color: white;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 15px;
        transition: all 0.3s ease;
    }

    .event-card:hover .event-date {
        background: var(--primary);
    }

    .event-date-day {
        font-size: 2rem;
        font-weight: 700;
        line-height: 1;
    }

    .event-date-month {
        font-size: 1rem;
        font-weight: 500;
    }

    .event-content {
        padding: 20px;
        flex-grow: 1;
    }

    .event-content h4 {
        font-size: 1.3rem;
        margin-bottom: 10px;
        color: var(--dark);
        font-weight: 600;
    }

    .event-content p {
        color: #777;
        font-size: 0.9rem;
        margin-bottom: 15px;
        line-height: 1.6;
    }

    .event-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .event-location {
        color: var(--secondary);
        font-size: 0.9rem;
        display: flex;
        align-items: center;
    }

    .event-location i {
        margin-right: 5px;
    }

    .event-link {
        color: var(--primary);
        font-weight: 600;
        text-decoration: none;
        display: flex;
        align-items: center;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .event-link i {
        margin-left: 5px;
        transition: all 0.3s ease;
    }

    .event-link:hover {
        color: var(--dark);
    }

    .event-link:hover i {
        transform: translateX(5px);
    }

    /* Newsletter Section */
    .newsletter {
        background-color: white;
        padding: 80px 0;
    }

    .newsletter-box {
        background-color: var(--accent);
        padding: 60px;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .newsletter-box::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transform: translate(100px, -100px);
        z-index: -1;
    }

    .newsletter-box::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 50%;
        transform: translate(-50px, 50px);
        z-index: -1;
    }

    .newsletter-content h3 {
        font-size: 2.5rem;
        color: var(--dark);
        margin-bottom: 20px;
    }

    .newsletter-content p {
        font-size: 1.1rem;
        color: var(--dark);
        opacity: 0.8;
        margin-bottom: 30px;
    }

    .newsletter-form {
        display: flex;
        max-width: 500px;
    }

    .newsletter-input {
        flex-grow: 1;
        padding: 15px 25px;
        border: none;
        border-radius: 50px 0 0 50px;
        font-size: 1rem;
        outline: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .newsletter-btn {
        background-color: var(--primary);
        color: white;
        border: none;
        padding: 0 30px;
        border-radius: 0 50px 50px 0;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .newsletter-btn:hover {
        background-color: var(--dark);
    }

    .game-launcher {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 1000;
    }

    .game-launcher-pulse {
        position: absolute;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: rgba(255, 87, 34, 0.3);
        animation: pulse 2s infinite;
        z-index: -1;
        right: 5px;
        bottom: 5px;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
            opacity: 0.7;
        }

        70% {
            transform: scale(1.5);
            opacity: 0;
        }

        100% {
            transform: scale(1);
            opacity: 0;
        }
    }

    .game-launcher-button {
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, #FF5722, #FF9800);
        color: white;
        border-radius: 50px;
        padding: 12px 25px;
        box-shadow: 0 4px 15px rgba(255, 87, 34, 0.4);
        transition: all 0.3s ease;
        text-decoration: none;
        font-family: 'Playfair Display', serif;
        font-weight: bold;
    }

    .game-launcher-button:hover {
        transform: translateY(-5px);
        box-shadow: 0 7px 20px rgba(255, 87, 34, 0.6);
        color: white;
        text-decoration: none;
    }

    .game-launcher-button i {
        font-size: 22px;
        margin-right: 10px;
        animation: wiggle 3s infinite;
    }

    @keyframes wiggle {

        0%,
        7% {
            transform: rotateZ(0);
        }

        15% {
            transform: rotateZ(-15deg);
        }

        20% {
            transform: rotateZ(10deg);
        }

        25% {
            transform: rotateZ(-10deg);
        }

        30% {
            transform: rotateZ(6deg);
        }

        35% {
            transform: rotateZ(-4deg);
        }

        40%,
        100% {
            transform: rotateZ(0);
        }
    }

    .game-launcher-button span {
        font-size: 16px;
    }

    /* For mobile devices */
    @media (max-width: 768px) {
        .game-launcher {
            bottom: 20px;
            right: 20px;
        }

        .game-launcher-button {
            padding: 10px 15px;
        }

        .game-launcher-button span {
            font-size: 14px;
        }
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
        .hero-title {
            font-size: 3.5rem;
        }

        .hero-subtitle {
            font-size: 1.3rem;
        }

        .section {
            padding: 80px 0;
        }

        .newsletter-box {
            padding: 40px;
        }
    }

    @media (max-width: 767px) {
        .hero-title {
            font-size: 2.8rem;
        }

        .hero-subtitle {
            font-size: 1.1rem;
        }

        .section-title h2 {
            font-size: 2.5rem;
        }

        .todays-event {
            padding: 30px;
        }

        .event-date {
            width: 80px;
        }

        .newsletter-form {
            flex-direction: column;
        }

        .newsletter-input {
            border-radius: 50px;
            margin-bottom: 15px;
        }

        .newsletter-btn {
            border-radius: 50px;
            padding: 15px;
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
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#attractions">Attractions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#cuisines">Cuisines</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#attires">Traditional Attires</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#events">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="videos.php"> Videos</a>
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

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <video class="video-bg" autoplay muted loop>
            <source src="v1.mp4" type="video/mp4">
        </video>
        <div class="hero-content">
            <h1 class="hero-title">Discover India's Rich Heritage</h1>
            <p class="hero-subtitle">Explore the vast tapestry of cultures, traditions, and history</p>
            <a href="#" class="event-btn" id="todaysEventBtn">Today's Cultural Event</a>
        </div>
        <a href="#attractions" class="scroll-arrow">
            <i class="fas fa-chevron-down"></i>
        </a>
    </section>

    <!-- Today's Event Popup -->
    <div class="event-popup" id="eventPopup">
        <div class="event-card">
            <div class="event-close" id="closeEventPopup">
                <i class="fas fa-times"></i>
            </div>
            <?php if ($todaysEvent): ?>
            <h3>TODAY'S FEATURED EVENT</h3>
            <h2><?php echo $todaysEvent['name']; ?></h2>
            <p><strong>Time:</strong> <?php echo date('g:i A', strtotime($todaysEvent['start_date'])); ?> -
                <?php echo date('g:i A', strtotime($todaysEvent['end_date'])); ?></p>
            <p><strong>Location:</strong> <?php echo $todaysEvent['location']; ?></p>
            <p><?php echo $todaysEvent['description']; ?></p>
            <a href="event-details.php?id=<?php echo $todaysEvent['id']; ?>" class="event-btn">Learn More</a>
            <?php else: ?>
            <h3>NO EVENTS TODAY</h3>
            <h2>Check Back Tomorrow</h2>
            <p>We're constantly updating our calendar with exciting cultural events across India.</p>
            <p>Meanwhile, explore our other sections to learn about India's rich heritage.</p>
            <a href="#events" class="event-btn">See Upcoming Events</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- attraction -->
    <section class="section attractions" id="attractions">
        <div class="container">
            <div class="section-title">
                <h2>Attractions</h2>
                <p>Explore India's most magnificent heritage sites and cultural landmarks</p>
            </div>

            <div class="attractions-carousel">
                <div class="row" id="attractionsTrack">
                    <?php foreach ($featuredAttractions as $attraction): ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="attraction-card">
                            <img src="<?php echo $attraction['image_path']; ?>" alt="<?php echo $attraction['name']; ?>"
                                class="attraction-img">
                            <div class="attraction-caption">
                                <h6><i class="fas fa-map-marker-alt"></i><?php echo $attraction['location']; ?></h6>
                                <h3><?php echo $attraction['name']; ?></h3>
                                <div class="description-container" style="text-align: left;">
                                    <p class="short-description">
                                        <?php 
                                    if(strlen($attraction['description']) > 80) {
                                        echo substr($attraction['description'], 0, 80) . '...';
                                    } else {
                                        echo $attraction['description'];
                                    }
                                    ?>
                                    </p>
                                    <?php if(strlen($attraction['description']) > 80): ?>
                                    <p class="full-description" style="display: none;">
                                        <?php echo $attraction['description']; ?>
                                    </p>
                                    <a href="attraction-details.php?id=<?php echo $attraction['id']; ?>"
                                        class="attraction-link"
                                        style=" font-family: 'Playfair Display', serif; font-weight:bold;">
                                        View Details <i class="fas fa-arrow-right"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
                                <h6><i class="fas fa-map-marker-alt"></i><?php echo $attraction['location']; ?></h6>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="text-center">
                    <a href="attractions.php" class="discover-more">Discover More</a>
                </div>
            </div>
        </div>
    </section>


    <!-- Cuisines Section -->
    <section class="section cuisines" id="cuisines">
        <div class="container">
            <div class="section-title">
                <h2>Traditional Cuisines</h2>
                <p>Discover the rich flavors and culinary traditions from across India.</p>
            </div>

            <div class="cuisine-slider">
                <?php
            // Limit the number of cuisines to 5
            $limited_cuisines = array_slice($cuisines, 0, 5);

            foreach ($limited_cuisines as $index => $cuisine): ?>
                <div class="cuisine-slide <?php echo $index === 0 ? 'active' : ''; ?>">
                    <img src="<?php echo $cuisine['image_path']; ?>"
                        alt="<?php echo htmlspecialchars($cuisine['name']); ?>" class="cuisine-img">
                    <div class="cuisine-content">
                        <h3><?php echo htmlspecialchars($cuisine['name']); ?></h3>
                        <p>
                            <?php 
                        $description = htmlspecialchars($cuisine['description']);
                        echo (strlen($description) > 120) ? substr($description, 0, 120) . '...' : $description;
                        ?>
                        </p>
                        <h6><?php echo htmlspecialchars($cuisine['state']); ?></h6>
                    </div>
                </div>
                <?php endforeach; ?>

                <div class="cuisine-nav">
                    <button class="nav-btn prev" onclick="moveCuisineSlide(-1)"><i
                            class="fas fa-chevron-left"></i></button>
                    <button class="nav-btn next" onclick="moveCuisineSlide(1)"><i
                            class="fas fa-chevron-right"></i></button>
                </div>
            </div>

            <div class="cuisine-dots">
                <?php foreach ($limited_cuisines as $index => $cuisine): ?>
                <span class="cuisine-dot <?php echo $index === 0 ? 'active' : ''; ?>"
                    onclick="goToCuisineSlide(<?php echo $index; ?>)"></span>
                <?php endforeach; ?>
            </div>

            <div class="text-center mt-5">
                <a href="cuisines.php" class="discover-more">Explore All Cuisines</a>
            </div>
        </div>
    </section>

    <!-- Traditional Attires Section -->
    <section class="section attires" id="attires">
        <div class="container">
            <div class="section-title">
                <h2>Traditional Attires</h2>
                <p>Experience the vibrant heritage of Indian clothing that reflects our cultural diversity</p>
            </div>

            <div class="row">
                <?php foreach ($traditionalGames as $index => $attire): ?>
                <?php if ($index < 5): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="attire-card">
                        <div class="attire-img-container">
                            <img src="<?php echo $attire['image_path']; ?>" alt="<?php echo $attire['name']; ?>"
                                class="attire-img">
                        </div>
                        <div class="attire-info">
                            <h3><?php echo $attire['name']; ?></h3>
                            <p class="attire-region"><strong>Region:</strong> <?php echo $attire['region']; ?></p>
                            <p><?php echo substr($attire['description'], 0, 120); ?>...</p>
                            <a href="attire-details.php?id=<?php echo $attire['id']; ?>" class="attire-read-more">
                                Read More <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <?php endforeach; ?>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="view-more-card">
                        <div class="view-more-content">
                            <h3>Explore More</h3>
                            <p>Discover our complete collection of traditional attires from across India</p>
                            <a href="attires.php" class="view-more-btn">
                                View All Attires <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section class="section events" id="events">
        <div class="container">
            <div class="section-title">
                <h2>Cultural Events</h2>
                <p>Immerse yourself in India's vibrant celebrations and traditions</p>
            </div>

            <!-- Today's Featured Event -->
            <?php if ($todaysEvent): ?>
            <div class="todays-event">
                <span class="event-tag">Today's Event</span>
                <h3><?php echo $todaysEvent['name']; ?></h3>
                <p><?php echo substr($todaysEvent['description'], 0, 200); ?>...</p>
                <div class="event-info">
                    <div class="event-detail">
                        <i class="far fa-clock"></i>
                        <span><?php echo date('g:i A', strtotime($todaysEvent['start_date'])); ?> -
                            <?php echo date('g:i A', strtotime($todaysEvent['end_date'])); ?></span>
                    </div>
                    <div class="event-detail">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo $todaysEvent['location']; ?></span>
                    </div>
                </div>
                <a href="event-details.php?id=<?php echo $todaysEvent['id']; ?>" class="join-event-btn">Join Event</a>
            </div>
            <?php endif; ?>

            <!-- Upcoming Events -->
            <div class="upcoming-events">
                <h3 class="mb-4">Upcoming Events</h3>
                <?php if (!empty($upcomingEvents)): ?>
                <?php foreach ($upcomingEvents as $event): ?>
                <div class="event-card">
                    <div class="event-date">
                        <span class="event-date-day"><?php echo date('d', strtotime($event['start_date'])); ?></span>
                        <span class="event-date-month"><?php echo date('M', strtotime($event['start_date'])); ?></span>
                    </div>
                    <div class="event-content">
                        <h4><?php echo htmlspecialchars($event['name']); ?></h4>
                        <p><?php echo substr(htmlspecialchars($event['description']), 0, 100); ?>...</p>
                        <div class="event-footer">
                            <div class="event-location">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo htmlspecialchars($event['location']); ?></span>
                            </div>
                            <a href="event-details.php?id=<?php echo $event['id']; ?>" class="event-link">
                                Details <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <p>No upcoming events found starting from today.</p>
                <?php endif; ?>

                <div class="text-center mt-5">
                    <a href="events.php" class="discover-more">View All Events</a>
                </div>
            </div>

        </div>
    </section>

    <div class="game-launcher">
        <div class="game-launcher-pulse"></div>
        <a href="games.php" class="game-launcher-button">
            <i class="fas fa-gamepad"></i>
            <span>Play Quiz Game</span>
        </a>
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
                        <li><a href="#home"><i class="fas fa-chevron-right"></i> Home</a></li>
                        <li><a href="#attractions"><i class="fas fa-chevron-right"></i> Attractions</a></li>
                        <li><a href="#cuisines"><i class="fas fa-chevron-right"></i> Cuisines</a></li>
                        <li><a href="#attires"><i class="fas fa-chevron-right"></i> Traditional Attires</a></li>
                        <li><a href="#events"><i class="fas fa-chevron-right"></i> Cultural Events</a></li>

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
                        <span>123 Heritage Street, Raigad , India</span>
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


    <!-- Custom JS -->

    <script>
    // Show/Hide Event Popup
    const eventBtn = document.getElementById('todaysEventBtn');
    const eventPopup = document.getElementById('eventPopup');
    const closeEventBtn = document.getElementById('closeEventPopup');

    eventBtn.addEventListener('click', (e) => {
        e.preventDefault();
        eventPopup.classList.add('active');
        document.body.style.overflow = 'hidden';
    });

    closeEventBtn.addEventListener('click', () => {
        eventPopup.classList.remove('active');
        document.body.style.overflow = 'auto';
    });

    // Close popup when clicking outside
    eventPopup.addEventListener('click', (e) => {
        if (e.target === eventPopup) {
            eventPopup.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    });

    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.style.padding = '0.7rem 2rem';
            navbar.style.boxShadow = '0 5px 20px rgba(0, 0, 0, 0.1)';
        } else {
            navbar.style.padding = '1rem 2rem';
            navbar.style.boxShadow = '0 2px 15px rgba(0, 0, 0, 0.1)';
        }
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            if (this.getAttribute('href') !== '#') {
                e.preventDefault();

                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);

                if (targetElement) {
                    const navbarHeight = document.querySelector('.navbar').offsetHeight;
                    const targetPosition = targetElement.getBoundingClientRect().top + window
                        .pageYOffset - navbarHeight;

                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });

    // Attractions carousel
    const prevAttractionBtn = document.getElementById('prevAttraction');
    const nextAttractionBtn = document.getElementById('nextAttraction');
    const attractionsTrack = document.getElementById('attractionsTrack');
    let attractionsPosition = 0;

    // Function to handle attraction carousel movement
    function moveAttractions(direction) {
        const cards = document.querySelectorAll('#attractionsTrack .attraction-card');
        const totalItems = cards.length;
        const itemsPerView = window.innerWidth > 768 ? 3 : window.innerWidth > 576 ? 2 : 1;

        attractionsPosition += direction;

        // Loop back to beginning if reached end
        if (attractionsPosition >= totalItems - itemsPerView + 1) {
            attractionsPosition = 0;
        }

        // Loop to end if going backward from start
        if (attractionsPosition < 0) {
            attractionsPosition = totalItems - itemsPerView;
        }

        updateAttractionsPosition();
    }

    function updateAttractionsPosition() {
        // Calculate card width including margins
        const cardWidth = document.querySelector('.attraction-card').offsetWidth + 30; // 30px for margins
        attractionsTrack.style.transition = 'transform 0.5s ease';
        attractionsTrack.style.transform = `translateX(-${attractionsPosition * cardWidth}px)`;
    }

    // Add event listeners for attraction carousel buttons
    if (prevAttractionBtn && nextAttractionBtn) {
        prevAttractionBtn.addEventListener('click', () => moveAttractions(-1));
        nextAttractionBtn.addEventListener('click', () => moveAttractions(1));
    }

    function toggleDescription(btn) {
        const cardBody = btn.closest('.description-container');
        const shortDesc = cardBody.querySelector('.short-description');
        const fullDesc = cardBody.querySelector('.full-description');

        if (shortDesc.style.display !== 'none') {
            shortDesc.style.display = 'none';
            fullDesc.style.display = 'block';
            btn.textContent = 'Read Less';
        } else {
            shortDesc.style.display = 'block';
            fullDesc.style.display = 'none';
            btn.textContent = 'Read More';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            const gameLauncher = document.querySelector('.game-launcher');
            gameLauncher.style.opacity = '0';
            gameLauncher.style.transition = 'opacity 1s ease';
            document.body.appendChild(gameLauncher);

            setTimeout(function() {
                gameLauncher.style.opacity = '1';
            }, 300);
        }, 2000); // Show the button after 2 seconds of page load
    });

    // Cuisine Slider functionality
    let currentCuisineIndex = 0;
    const cuisineSlides = document.querySelectorAll('.cuisine-slide');
    const cuisineDots = document.querySelectorAll('.cuisine-dot');

    function goToCuisineSlide(index) {
        // Remove active class from all slides and dots
        cuisineSlides.forEach(slide => slide.classList.remove('active'));
        cuisineDots.forEach(dot => dot.classList.remove('active'));

        // Set current index
        currentCuisineIndex = index;

        // Limit index to valid range
        if (currentCuisineIndex >= cuisineSlides.length) {
            currentCuisineIndex = 0;
        }
        if (currentCuisineIndex < 0) {
            currentCuisineIndex = cuisineSlides.length - 1;
        }

        // Add active class to current slide and dot
        cuisineSlides[currentCuisineIndex].classList.add('active');
        cuisineDots[currentCuisineIndex].classList.add('active');
    }

    function moveCuisineSlide(direction) {
        goToCuisineSlide(currentCuisineIndex + direction);
    }

    // Auto-play the cuisine slider
    let cuisineSlideInterval = setInterval(() => {
        moveCuisineSlide(1);
    }, 5000);

    // Pause auto-play when hovering over the slider
    const cuisineSlider = document.querySelector('.cuisine-slider');
    if (cuisineSlider) {
        cuisineSlider.addEventListener('mouseenter', () => {
            clearInterval(cuisineSlideInterval);
        });

        // Resume auto-play when mouse leaves the slider
        cuisineSlider.addEventListener('mouseleave', () => {
            cuisineSlideInterval = setInterval(() => {
                moveCuisineSlide(1);
            }, 5000);
        });
    }

    // Animation on scroll
    function animateOnScroll() {
        const elements = document.querySelectorAll(
            '.section-title, .attraction-card, .cuisine-slider, .game-card, .todays-event, .event-card');

        elements.forEach(element => {
            const elementPosition = element.getBoundingClientRect().top;
            const screenPosition = window.innerHeight * 0.85;

            if (elementPosition < screenPosition) {
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
            }
        });
    }

    // Initialize elements as invisible
    document.addEventListener('DOMContentLoaded', () => {
        const animatedElements = document.querySelectorAll(
            '.section-title, .attraction-card, .cuisine-slider, .game-card, .todays-event, .event-card');

        animatedElements.forEach(element => {
            element.style.opacity = '0';
            element.style.transform = 'translateY(30px)';
            element.style.transition = 'all 0.8s ease';
        });

        // Run once on load
        animateOnScroll();
    });

    // Run on scroll
    window.addEventListener('scroll', animateOnScroll);

    // Responsive adjustments
    window.addEventListener('resize', () => {
        // Reset attraction carousel position on window resize
        attractionsPosition = 0;
        updateAttractionsPosition();
    });

    // Attires carousel
    const prevAttireBtn = document.getElementById('prevAttire');
    const nextAttireBtn = document.getElementById('nextAttire');
    const attiresTrack = document.getElementById('attiresTrack');
    let attiresPosition = 0;
    let maxAttiresPosition = 0;

    // Function to calculate max position based on visible items
    function calculateMaxAttiresPosition() {
        const cards = document.querySelectorAll('#attiresTrack > div');
        const totalItems = cards.length;
        const itemsPerView = window.innerWidth > 1200 ? 3 : window.innerWidth > 768 ? 2 : 1;
        maxAttiresPosition = Math.max(0, totalItems - itemsPerView);
    }

    // Function to handle attires carousel movement
    function moveAttires(direction) {
        calculateMaxAttiresPosition();

        attiresPosition += direction;

        // Ensure position stays within bounds
        if (attiresPosition > maxAttiresPosition) {
            attiresPosition = maxAttiresPosition;
        }

        if (attiresPosition < 0) {
            attiresPosition = 0;
        }

        updateAttiresPosition();
    }

    function updateAttiresPosition() {
        // Calculate card width including margins
        const cardWidth = document.querySelector('#attiresTrack > div').offsetWidth;
        attiresTrack.style.transition = 'transform 0.5s ease';
        attiresTrack.style.transform = `translateX(-${attiresPosition * cardWidth}px)`;

        // Update button states based on position
        prevAttireBtn.disabled = attiresPosition === 0;
        prevAttireBtn.style.opacity = attiresPosition === 0 ? '0.5' : '1';

        nextAttireBtn.disabled = attiresPosition >= maxAttiresPosition;
        nextAttireBtn.style.opacity = attiresPosition >= maxAttiresPosition ? '0.5' : '1';
    }

    // Add event listeners for attires carousel buttons
    if (prevAttireBtn && nextAttireBtn) {
        prevAttireBtn.addEventListener('click', () => moveAttires(-1));
        nextAttireBtn.addEventListener('click', () => moveAttires(1));

        // Initialize button states
        window.addEventListener('load', () => {
            calculateMaxAttiresPosition();
            updateAttiresPosition();
        });

        // Update on window resize
        window.addEventListener('resize', () => {
            calculateMaxAttiresPosition();

            // Reset position if current position is now invalid
            if (attiresPosition > maxAttiresPosition) {
                attiresPosition = maxAttiresPosition;
            }

            updateAttiresPosition();
        });
    }

    // <!-- Bootstrap JS -->
    </script>
    <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>