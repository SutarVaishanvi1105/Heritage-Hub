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
$traditionalGames = getTraditionalGames();

// Get today's event
$todaysEvent = getTodaysEvent();

// Get upcoming events
$upcomingEvents = getUpcomingEvents(3);

// Function to format dates
function formatEventDate($startDate, $endDate) {
    $startFormatted = date('M j', strtotime($startDate));
    
    if ($endDate === $startDate) {
        return $startFormatted;
    }
    
    $endFormatted = date('M j', strtotime($endDate));
    return $startFormatted . '-' . $endFormatted;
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

    /* Language Selector */
    .lang-selector {
        position: fixed;
        top: 90px;
        right: 20px;
        z-index: 999;
        background-color: white;
        padding: 10px 15px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .lang-selector select {
        background-color: var(--light);
        color: var(--dark);
        padding: 8px 12px;
        font-size: 14px;
        border: 1px solid var(--accent);
        border-radius: 8px;
        outline: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .lang-selector select:hover {
        border-color: var(--primary);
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
        animation: pulse 2s infinite;
    }

    .event-btn:hover {
        background-color: #c1121f;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(230, 57, 70, 0.4);
        color: white;
    }

    @keyframes pulse {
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
        height: 350px;
        position: relative;
    }

    .attraction-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .attraction-img {
        width: 100%;
        height: 260px;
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

    /* Traditional Games Section
    .games {
        background-color: white;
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
    } */

    /* Games Carousel Styling */
    .games-carousel {
        position: relative;
        padding: 0 50px;
        margin-bottom: 40px;
    }

    #gamesTrack {
        flex-wrap: nowrap;
        overflow-x: hidden;
        scrollbar-width: none;
        /* Firefox */
        -ms-overflow-style: none;
        /* IE and Edge */
        transition: transform 0.5s ease;
    }

    #gamesTrack::-webkit-scrollbar {
        display: none;
        /* Chrome, Safari, Opera */
    }

    .view-more-card {
        height: 100%;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        margin: 15px;
        transition: all 0.3s ease;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        height: 350px;
    }

    .view-more-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .view-more-content {
        padding: 30px;
        color: white;
    }

    .view-more-content h3 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 15px;
        color: white;
    }

    .view-more-content p {
        font-size: 1rem;
        margin-bottom: 20px;
        color: rgba(255, 255, 255, 0.9);
    }

    .view-more-btn {
        background-color: white;
        color: var(--primary);
        padding: 12px 25px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .view-more-btn:hover {
        background-color: var(--light);
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(255, 255, 255, 0.3);
        color: var(--primary);
    }

    /* Ensure all game cards have consistent height */
    .game-card {
        height: 350px;
        margin: 15px;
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
                        <a class="nav-link" href="#games">Traditional Games</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#events">Events</a>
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

    <!-- Language Selector -->
    <div class="lang-selector">
        <select id="languageSelect">
            <option value="en">English</option>
            <option value="hi">Hindi</option>
            <option value="ta">Tamil</option>
            <option value="te">Telugu</option>
            <option value="bn">Bengali</option>
        </select>
    </div>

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

    <!-- Attractions Section -->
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
                                <h3><?php echo $attraction['name']; ?></h3>
                                <p><?php echo $attraction['description']; ?></p>
                                <h6><i class="fas fa-map-marker-alt"></i><?php echo $attraction['location']; ?></h6>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="carousel-arrows">
                    <button class="arrow-btn" id="prevAttraction"><i class="fas fa-arrow-left"></i></button>
                    <button class="arrow-btn" id="nextAttraction"><i class="fas fa-arrow-right"></i></button>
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
                <p>A taste of India's rich culinary heritage</p>
            </div>

            <div class="cuisine-slider">
                <?php foreach ($cuisines as $index => $cuisine): ?>
                <div class="cuisine-slide <?php echo $index === 0 ? 'active' : ''; ?>">
                    <img src="<?php echo $cuisine['image_path']; ?>" alt="<?php echo $cuisine['name']; ?>"
                        class="cuisine-img">
                    <div class="cuisine-content">
                        <h3><?php echo $cuisine['name']; ?></h3>
                        <p><?php echo $cuisine['description']; ?></p>
                        <h6><?php echo $cuisine['state']; ?></h6>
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
                <?php foreach ($cuisines as $index => $cuisine): ?>
                <span class="cuisine-dot <?php echo $index === 0 ? 'active' : ''; ?>"
                    onclick="goToCuisineSlide(<?php echo $index; ?>)"></span>
                <?php endforeach; ?>
            </div>

            <div class="text-center mt-5">
                <a href="cuisines.php" class="discover-more">Explore All Cuisines</a>
            </div>
        </div>
    </section>

    <!-- Traditional Games Section -->
    <section class="section games" id="games">
        <div class="container">
            <div class="section-title">
                <h2>Traditional Games</h2>
                <p>Rediscover ancient pastimes that have entertained generations</p>
            </div>

            <div class="games-carousel">
                <div class="row flex-nowrap overflow-hidden" id="gamesTrack">
                    <?php foreach ($traditionalGames as $index => $game): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="game-card">
                            <div class="game-img-container">
                                <img src="<?php echo $game['image_path']; ?>" alt="<?php echo $game['name']; ?>"
                                    class="game-img">
                            </div>
                            <div class="game-info">
                                <h3><?php echo $game['name']; ?></h3>
                                <p><?php echo substr($game['description'], 0, 120); ?>...</p>
                                <a href="game-details.php?id=<?php echo $game['id']; ?>" class="game-read-more">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <?php if ($index === 11): ?>
                    <!-- Add View More button after the 9th card -->
                    <div class="col-lg-4 col-md-6">
                        <div class="view-more-card">
                            <div class="view-more-content">
                                <h3>Explore More</h3>
                                <p>Discover our complete collection of traditional games from across India</p>
                                <a href="games.php" class="view-more-btn">
                                    View All Games <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php break; ?>
                    <?php endif; ?>

                    <?php endforeach; ?>
                </div>

                <div class="carousel-arrows">
                    <button class="arrow-btn" id="prevGame"><i class="fas fa-arrow-left"></i></button>
                    <button class="arrow-btn" id="nextGame"><i class="fas fa-arrow-right"></i></button>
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
                <?php foreach ($upcomingEvents as $event): ?>
                <div class="event-card">
                    <div class="event-date">
                        <span class="event-date-day"><?php echo date('d', strtotime($event['start_date'])); ?></span>
                        <span class="event-date-month"><?php echo date('M', strtotime($event['start_date'])); ?></span>
                    </div>
                    <div class="event-content">
                        <h4><?php echo $event['name']; ?></h4>
                        <p><?php echo substr($event['description'], 0, 100); ?>...</p>
                        <div class="event-footer">
                            <div class="event-location">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo $event['location']; ?></span>
                            </div>
                            <a href="event-details.php?id=<?php echo $event['id']; ?>" class="event-link">
                                Details <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

                <div class="text-center mt-5">
                    <a href="events.php" class="discover-more">View All Events</a>
                </div>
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
                        <li><a href="#home"><i class="fas fa-chevron-right"></i> Home</a></li>
                        <li><a href="#attractions"><i class="fas fa-chevron-right"></i> Attractions</a></li>
                        <li><a href="#cuisines"><i class="fas fa-chevron-right"></i> Cuisines</a></li>
                        <li><a href="#games"><i class="fas fa-chevron-right"></i> Traditional Games</a></li>
                        <li><a href="#events"><i class="fas fa-chevron-right"></i> Cultural Events</a></li>
                        <li><a href="about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-5">
                    <h4 class="footer-title">Explore More</h4>
                    <ul class="footer-links">
                        <li><a href="blog.php"><i class="fas fa-chevron-right"></i> Cultural Blog</a></li>
                        <li><a href="gallery.php"><i class="fas fa-chevron-right"></i> Photo Gallery</a></li>
                        <li><a href="resources.php"><i class="fas fa-chevron-right"></i> Educational Resources</a></li>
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

    // Language selector
    const languageSelect = document.getElementById('languageSelect');

    if (languageSelect) {
        languageSelect.addEventListener('change', () => {
            const selectedLanguage = languageSelect.value;
            console.log(`Language changed to: ${selectedLanguage}`);
            // Example of how to handle language change:
            // window.location.href = `homePage.php?lang=${selectedLanguage}`;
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

    // Games carousel
    const prevGameBtn = document.getElementById('prevGame');
    const nextGameBtn = document.getElementById('nextGame');
    const gamesTrack = document.getElementById('gamesTrack');
    let gamesPosition = 0;
    let maxGamesPosition = 0;

    // Function to calculate max position based on visible items
    function calculateMaxGamesPosition() {
        const cards = document.querySelectorAll('#gamesTrack > div');
        const totalItems = cards.length;
        const itemsPerView = window.innerWidth > 1200 ? 3 : window.innerWidth > 768 ? 2 : 1;
        maxGamesPosition = Math.max(0, totalItems - itemsPerView);
    }

    // Function to handle games carousel movement
    function moveGames(direction) {
        calculateMaxGamesPosition();

        gamesPosition += direction;

        // Ensure position stays within bounds
        if (gamesPosition > maxGamesPosition) {
            gamesPosition = maxGamesPosition;
        }

        if (gamesPosition < 0) {
            gamesPosition = 0;
        }

        updateGamesPosition();
    }

    function updateGamesPosition() {
        // Calculate card width including margins
        const cardWidth = document.querySelector('#gamesTrack > div').offsetWidth;
        gamesTrack.style.transition = 'transform 0.5s ease';
        gamesTrack.style.transform = `translateX(-${gamesPosition * cardWidth}px)`;

        // Update button states based on position
        prevGameBtn.disabled = gamesPosition === 0;
        prevGameBtn.style.opacity = gamesPosition === 0 ? '0.5' : '1';

        nextGameBtn.disabled = gamesPosition >= maxGamesPosition;
        nextGameBtn.style.opacity = gamesPosition >= maxGamesPosition ? '0.5' : '1';
    }

    // Add event listeners for games carousel buttons
    if (prevGameBtn && nextGameBtn) {
        prevGameBtn.addEventListener('click', () => moveGames(-1));
        nextGameBtn.addEventListener('click', () => moveGames(1));

        // Initialize button states
        window.addEventListener('load', () => {
            calculateMaxGamesPosition();
            updateGamesPosition();
        });

        // Update on window resize
        window.addEventListener('resize', () => {
            calculateMaxGamesPosition();

            // Reset position if current position is now invalid
            if (gamesPosition > maxGamesPosition) {
                gamesPosition = maxGamesPosition;
            }

            updateGamesPosition();
        });
    }
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>