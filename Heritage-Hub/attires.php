<?php
require_once 'config.php';

// Handle search query
$search = isset($_GET['q']) ? trim($_GET['q']) : '';

// Initialize variable
$attires = [];

// Build SQL with optional search
if ($search !== '') {
    $stmt = $conn->prepare(
        "SELECT id, name, description, image_path, region, created_at
         FROM traditional_attires
         WHERE name LIKE ? OR region LIKE ?
         ORDER BY created_at DESC"
    );
    $like = "%" . $search . "%";
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query(
        "SELECT id, name, description, image_path, region, created_at
         FROM traditional_attires
         ORDER BY created_at DESC"
    );
}

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $attires[] = $row;
    }
}
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cultural Attires | Heritage Hub</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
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

        /* Search Section */
        .search-section {
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }

        .search-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: var(--card-shadow);
            width: 90%;
            max-width: 900px;
            margin: 0 auto;
        }

        .search-form {
            display: flex;
            gap: 15px;
        }

        .search-input {
            flex: 1;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 15px 20px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(42, 100, 112, 0.2);
        }

        .search-button {
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 15px 30px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-button:hover {
            background-color: #1e4954;
            transform: translateY(-2px);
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

        /* Attire Grid */
        .attire-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }

        .attire-card {
            background-color: var(--card-bg);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
        }

        .attire-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 30px rgba(0, 0, 0, 0.1);
        }

        .card-image-container {
            position: relative;
            height: 250px;
            overflow: hidden;
        }

        .card-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .attire-card:hover .card-img {
            transform: scale(1.05);
        }

        .card-region-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background-color: var(--secondary-color);
            color: white;
            font-weight: 600;
            font-size: 12px;
            padding: 6px 15px;
            border-radius: 30px;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 3px 10px rgba(232, 168, 124, 0.3);
        }

        .card-body {
            padding: 25px;
        }

        .card-title {
            font-family: var(--heading-font);
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 12px;
            color: var(--text-color);
        }

        .card-text {
            color: var(--text-light);
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .details-link {
            display: inline-flex;
            align-items: center;
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .details-link i {
            transition: transform 0.3s ease;
        }

        .details-link:hover {
            color: var(--secondary-color);
        }

        .details-link:hover i {
            transform: translateX(5px);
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

            .search-form {
                flex-direction: column;
            }

            .search-button {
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

            .footer-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .search-container {
                padding: 20px;
            }

            .attire-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- Header/Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="homePage.php" class="navbar-brand" >
                 Heritage Hub
            </a>
            <button class="mobile-toggle" id="mobileToggle">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="navbar-menu" id="navMenu">
                <li><a href="homePage.php">Home</a></li>
                <li><a href="attractions.php">Attractions</a></li>
                <li><a href="cuisines.php">Cuisines</a></li>
                <li><a href="attires.php" class="active">Traditional Attire</a></li>
                <li><a href="events.php">Events</a></li>
                <li><a href="videos.php">Videos</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-container">
            <div class="hero-content">
                <p class="hero-subtitle">Discover Traditions</p>
                <h1 class="hero-title">Cultural Attires from Across India</h1>
                <p class="hero-description">Explore traditional fashion from around the world and discover the stories behind them.</p>
            </div>
        </div>
        <div class="hero-pattern"></div>
    </section>

    <!-- Search Section -->
    <section class="search-section">
        <div class="search-container">
            <form method="get" class="search-form">
                <input type="text" name="q" class="search-input" placeholder="Search by name or region..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="search-button">
                    <i class="fas fa-search"></i>
                    <span>Search Attires</span>
                </button>
            </form>
        </div>
    </section>

    <!-- Content Section -->
    <section class="content-section">
        <div class="content-container">
            <?php if (!empty($search)): ?>
                <div class="section-header">
                    <h2 class="section-title">Search Results for "<?= htmlspecialchars($search) ?>"</h2>
                </div>
            <?php else: ?>
                <div class="section-header">
                    <h2 class="section-title">Explore Traditional Attires</h2>
                </div>
            <?php endif; ?>

            <div class="attire-grid">
                <?php if (count($attires) > 0): ?>
                    <?php foreach ($attires as $attire): ?>
                        <div class="attire-card">
                            <div class="card-image-container">
                                <img src="<?= htmlspecialchars($attire['image_path']) ?>" class="card-img" alt="<?= htmlspecialchars($attire['name']) ?>">
                                <!-- <div class="card-region-badge"><?= htmlspecialchars($attire['region']) ?></div> -->
                            </div>
                            <div class="card-body">
                                <h3 class="card-title"><?= htmlspecialchars($attire['name']) ?></h3>
                                <p class="card-text"><?= nl2br(htmlspecialchars(substr($attire['description'], 0, 120))) ?>...</p>
                                <a href="attire-details.php?id=<?= $attire['id'] ?>" class="details-link">
                                    View Details <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon"><i class="fas fa-tshirt"></i></div>
                        <h3 class="empty-title">No Attires Found</h3>
                        <p class="empty-description">Try searching with different keywords or check back later as we add more traditional attires.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3>Heritage Hub</h3>
                    <p>Dedicated to preserving and promoting the world's rich cultural heritage through education, exploration, and community engagement.</p>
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
                        <li><a href="index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                        <li><a href="attractions.php"><i class="fas fa-chevron-right"></i> Attractions</a></li>
                        <li><a href="cuisines.php"><i class="fas fa-chevron-right"></i> Cuisines</a></li>
                        <li><a href="traditional-attire.php"><i class="fas fa-chevron-right"></i> Traditional Attire</a></li>
                        <li><a href="events.php"><i class="fas fa-chevron-right"></i> Events</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Explore More</h3>
                    <ul class="footer-links">
                        <li><a href="about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                        <li><a href="gallery.php"><i class="fas fa-chevron-right"></i> Photo Gallery</a></li>
                        <li><a href="videos.php"><i class="fas fa-chevron-right"></i> Videos</a>
                    </li><li><a href="login.php" class="login-btn">Login</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <div class="contact-info">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>123 Heritage Street, Rajgad, India</span>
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

            <div class="copyright">
                © 2025 Heritage Hub. All Rights Reserved. Designed with <i class="fas fa-heart" style="color: #e8a87c;"></i>
            </div>
        </div>
    </footer>

    <script>
        // Mobile Menu Toggle
        document.getElementById('mobileToggle').addEventListener('click', function() {
            document.getElementById('navMenu').classList.toggle('active');
            
            // Change icon based on menu state
            const icon = this.querySelector('i');
            if (icon.classList.contains('fa-bars')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });
    </script>
</body>
</html>
