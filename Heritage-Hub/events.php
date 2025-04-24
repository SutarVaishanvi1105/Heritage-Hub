<?php
session_start();
require_once 'config.php'; // Your DB connection

// Get filter parameters
$category = isset($_GET['category']) ? $_GET['category'] : '';
$month = isset($_GET['month']) ? $_GET['month'] : '';
$location = isset($_GET['location']) ? $_GET['location'] : '';

// Base query
$sql = "SELECT * FROM cultural_events WHERE 1=1";

// Add filters
if (!empty($category)) {
    $sql .= " AND category = '" . $conn->real_escape_string($category) . "'";
}
if (!empty($month)) {
    $sql .= " AND MONTH(start_date) = '" . $conn->real_escape_string($month) . "'";
}
if (!empty($location)) {
    $sql .= " AND location LIKE '%" . $conn->real_escape_string($location) . "%'";
}

// Add sorting
$sql .= " ORDER BY start_date ASC";

$result = $conn->query($sql);

// Get unique categories and locations for filters
$categorySql = "SELECT DISTINCT category FROM cultural_events ORDER BY category";
$categoryResult = $conn->query($categorySql);

$locationSql = "SELECT DISTINCT location FROM cultural_events ORDER BY location";
$locationResult = $conn->query($locationSql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cultural Events | Heritage Hub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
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
    .page-header {
        background: linear-gradient(rgba(29, 53, 87, 0.8), rgba(29, 53, 87, 0.8)), url('images/events/header-bg.jpg');
        background-size: cover;
        background-position: center;
        padding: 150px 0 80px;
        text-align: center;
        color: white;
        margin-bottom: 50px;
    }

    .page-title {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 15px;
        animation: fadeInUp 1s ease;
    }

    .page-subtitle {
        font-size: 1.2rem;
        max-width: 800px;
        margin: 0 auto;
        opacity: 0.9;
        animation: fadeInUp 1s ease 0.2s;
        animation-fill-mode: both;
    }

    /* Events Filter Section */
    .filter-section {
        background-color: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
        margin-bottom: 50px;
    }

    .filter-title {
        font-size: 1.5rem;
        margin-bottom: 20px;
        color: var(--dark);
        position: relative;
        display: inline-block;
    }

    .filter-title:after {
        content: "";
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 40px;
        height: 3px;
        background: var(--primary);
    }

    .filter-form select,
    .filter-form input {
        border: 1px solid #e1e1e1;
        padding: 10px 15px;
        border-radius: 5px;
        font-family: 'Poppins', sans-serif;
        margin-right: 10px;
        margin-bottom: 10px;
        background-color: white;
    }

    .filter-form button {
        background-color: var(--primary);
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .filter-form button:hover {
        background-color: #d62b39;
        transform: translateY(-2px);
    }

    .reset-filter {
        background-color: #6c757d;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
        margin-left: 10px;
    }

    .reset-filter:hover {
        background-color: #5a6268;
    }

    /* Events Grid */
    .events-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 30px;
    }

    .event-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: all 0.3s ease;
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .event-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    .event-card img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .event-card:hover img {
        transform: scale(1.05);
    }

    .category-badge {
        position: absolute;
        top: 20px;
        right: 20px;
        background-color: var(--primary);
        color: white;
        padding: 8px 15px;
        border-radius: 30px;
        font-size: 0.8rem;
        font-weight: 500;
        z-index: 2;
    }

    .event-info {
        padding: 25px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .event-info h2 {
        margin: 0 0 15px;
        color: var(--dark);
        font-size: 1.5rem;
        font-weight: 700;
    }

    .event-info .date,
    .event-info .location {
        display: flex;
        align-items: center;
        font-size: 0.95rem;
        color: #555;
        margin-bottom: 10px;
    }

    .event-info .date i,
    .event-info .location i {
        margin-right: 10px;
        color: var(--primary);
    }

    .event-description {
        margin: 15px 0;
        line-height: 1.6;
        color: #666;
        flex-grow: 1;
    }

    .event-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }

    .ticket-price {
        font-weight: 600;
        color: var(--primary);
    }

    .details-btn {
        display: inline-block;
        padding: 8px 20px;
        background-color: var(--secondary);
        color: white;
        border-radius: 5px;
        text-decoration: none;
        transition: all 0.3s ease;
        text-align: center;
    }

    .details-btn:hover {
        background-color: var(--dark);
    }

    /* Events count */
    .events-count {
        margin-bottom: 30px;
        color: #666;
        font-style: italic;
    }

    /* Empty state */
    .no-events {
        text-align: center;
        padding: 60px 20px;
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .no-events i {
        font-size: 3rem;
        color: #ccc;
        margin-bottom: 20px;
    }

    .no-events h3 {
        color: #555;
        margin-bottom: 15px;
    }

    .no-events p {
        color: #777;
        max-width: 500px;
        margin: 0 auto 20px;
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

    /* Responsive styles */
    @media (max-width: 991px) {
        .page-title {
            font-size: 2.8rem;
        }

        .newsletter {
            padding: 60px 0;
        }
    }

    @media (max-width: 767px) {
        .page-title {
            font-size: 2.2rem;
        }

        .events-grid {
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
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
        .filter-form {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-form select,
        .filter-form input {
            width: 100%;
            margin-right: 0;
        }

        .filter-buttons {
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        .filter-buttons button {
            width: 100%;
            margin: 5px 0;
        }

        .reset-filter {
            margin-left: 0;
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

    <!-- Page Header -->
    <header class="page-header">
        <div class="container">
            <h1 class="page-title">Cultural Events</h1>
            <p class="page-subtitle">Discover and experience the rich tapestry of Indian cultural celebrations,
                festivals, and performances happening across the country.</p>
        </div>
    </header>

    <!-- Main Content -->
    <div class="container">
        <!-- Filter Section -->
        <section class="filter-section">
            <h2 class="filter-title">Find Events</h2>
            <form class="filter-form row" method="GET" action="events.php">
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        <?php if ($categoryResult && $categoryResult->num_rows > 0): ?>
                        <?php while($cat = $categoryResult->fetch_assoc()): ?>
                        <option value="<?= $cat['category'] ?>"
                            <?= ($category == $cat['category']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['category']) ?>
                        </option>
                        <?php endwhile; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="month" class="form-select">
                        <option value="">All Months</option>
                        <?php
                        $months = [
                            '1' => 'January', '2' => 'February', '3' => 'March',
                            '4' => 'April', '5' => 'May', '6' => 'June',
                            '7' => 'July', '8' => 'August', '9' => 'September',
                            '10' => 'October', '11' => 'November', '12' => 'December'
                        ];
                        foreach ($months as $num => $name): ?>
                        <option value="<?= $num ?>" <?= ($month == $num) ? 'selected' : '' ?>>
                            <?= $name ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="location" class="form-select">
                        <option value="">All Locations</option>
                        <?php if ($locationResult && $locationResult->num_rows > 0): ?>
                        <?php while($loc = $locationResult->fetch_assoc()): ?>
                        <option value="<?= $loc['location'] ?>"
                            <?= ($location == $loc['location']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($loc['location']) ?>
                        </option>
                        <?php endwhile; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-md-3 filter-buttons">
                    <button type="submit" class="btn">Filter Events</button>
                    <a href="events.php" class="reset-filter">Reset</a>
                </div>
            </form>
        </section>

        <!-- Events Count -->
        <?php if ($result && $result->num_rows > 0): ?>
        <div class="events-count">
            <p>Showing <?= $result->num_rows ?> events</p>
        </div>
        <?php endif; ?>

        <!-- Events Grid -->
        <div class="events-grid">
            <?php if ($result && $result->num_rows > 0): ?>
            <?php while($event = $result->fetch_assoc()): ?>
            <div class="event-card fade-in">
                <?php if (!empty($event['category'])): ?>
                <div class="category-badge"><?= htmlspecialchars($event['category']) ?></div>
                <?php endif; ?>

                <?php if (!empty($event['image_url'])): ?>
                <img src="<?= $event['image_url'] ?>" alt="<?= htmlspecialchars($event['name']) ?>">
                <?php else: ?>
                <img src="images/events/default-event.jpg" alt="Default Event Image">
                <?php endif; ?>

                <div class="event-info">
                    <h2><?= htmlspecialchars($event['name']) ?></h2>

                    <div class="date">
                        <i class="far fa-calendar-alt"></i>
                        <?= date("F j, Y", strtotime($event['start_date'])) ?>
                        <?php if (!empty($event['end_date']) && $event['end_date'] != $event['start_date']): ?>
                        - <?= date("F j, Y", strtotime($event['end_date'])) ?>
                        <?php endif; ?>
                    </div>

                    <div class="location">
                        <i class="fas fa-map-marker-alt"></i>
                        <?= htmlspecialchars($event['location']) ?>
                    </div>

                    <div class="event-description">
                        <?php 
                                // Show a truncated description
                                $desc = htmlspecialchars($event['description']);
                                echo (strlen($desc) > 150) ? substr($desc, 0, 150) . '...' : $desc;
                                ?>
                    </div>

                    <div class="event-footer">
                        <?php if (!empty($event['price'])): ?>
                        <div class="ticket-price">₹<?= htmlspecialchars($event['price']) ?></div>
                        <?php else: ?>
                        <div class="ticket-price">Free Entry</div>
                        <?php endif; ?>

                        <a href="event-details.php?id=<?= $event['id'] ?>" class="details-btn">View Details</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            <?php else: ?>
            <div class="no-events">
                <i class="far fa-calendar-times"></i>
                <h3>No Events Found</h3>
                <p>We couldn't find any events matching your criteria. Please try different filters or check back later.
                </p>
                <a href="events.php" class="details-btn">View All Events</a>
            </div>
            <?php endif; ?>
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

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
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

                    // Calendar-specific links would go here
                    // This would require server-side generation of actual calendar links
                });
            });
        }

        // Filter mobile toggle
        const filterToggle = document.querySelector('.filter-toggle');
        const filterForm = document.querySelector('.filter-form');

        if (filterToggle && filterForm) {
            filterToggle.addEventListener('click', function() {
                filterForm.classList.toggle('show-filter');
                this.textContent = filterForm.classList.contains('show-filter') ? 'Hide Filters' :
                    'Show Filters';
            });
        }

        // Create event-details.php page functionality
        document.querySelectorAll('.details-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                // The link will naturally navigate to event-details.php
                // Additional tracking code could go here

                // Example of tracking click for analytics
                const eventName = this.closest('.event-card').querySelector('h2').textContent;
                console.log(`User clicked to view details for: ${eventName}`);
            });
        });
    });

    // Create a small popup when hovering over event cards for desktop
    if (window.innerWidth > 768) {
        const eventCards = document.querySelectorAll('.event-card');

        eventCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                const description = this.querySelector('.event-description');
                const fullText = description.getAttribute('data-full-text');

                if (fullText && description.textContent.includes('...')) {
                    const popup = document.createElement('div');
                    popup.classList.add('description-popup');
                    popup.textContent = fullText;

                    this.appendChild(popup);

                    // Position the popup
                    const rect = description.getBoundingClientRect();
                    popup.style.top = `${description.offsetTop + description.offsetHeight}px`;
                    popup.style.left = `${description.offsetLeft}px`;
                    popup.style.maxWidth = `${this.offsetWidth - 40}px`;

                    // Add animation
                    setTimeout(() => popup.classList.add('show-popup'), 10);
                }
            });

            card.addEventListener('mouseleave', function() {
                const popup = this.querySelector('.description-popup');
                if (popup) {
                    popup.classList.remove('show-popup');
                    setTimeout(() => popup.remove(), 300);
                }
            });
        });
    }
    </script>

</body>

</html>