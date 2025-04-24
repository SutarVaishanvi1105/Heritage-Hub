<?php
// Database connection setup
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "heritage_hub";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to get featured cultural attractions
$attractionsSql = "SELECT id, name, region, description, image_url FROM cultural_attractions ORDER BY featured DESC LIMIT 3";
$attractionsResult = $conn->query($attractionsSql);

// Query to get upcoming events
$eventsSql = "SELECT id, event_name, event_date, location, description FROM cultural_events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 4";
$eventsResult = $conn->query($eventsSql);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Heritage Hub - Preserving Cultural Heritage</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #8b4513;
            --secondary-color: #d2b48c;
            --accent-color: #f0e68c;
            --text-color: #333;
            --light-color: #f9f6f0;
            --dark-color: #3a2a1d;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background-color: var(--light-color);
            color: var(--text-color);
            line-height: 1.6;
        }
        
        header {
            background-color: var(--primary-color);
            color: white;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .container {
            width: 85%;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--accent-color);
            text-decoration: none;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
        }
        
        .nav-links li {
            margin-left: 1.5rem;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: var(--accent-color);
        }
        
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('images/heritage-bg.jpg');
            background-size: cover;
            background-position: center;
            height: 60vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }
        
        .hero-content {
            max-width: 800px;
        }
        
        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1.5rem;
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }
        
        .btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .btn:hover {
            background-color: var(--dark-color);
            transform: translateY(-3px);
        }
        
        section {
            padding: 4rem 0;
        }
        
        .section-title {
            font-size: 2.2rem;
            text-align: center;
            margin-bottom: 3rem;
            color: var(--primary-color);
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: -10px;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background-color: var(--secondary-color);
        }
        
        .mission-vision {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }
        
        .card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-10px);
        }
        
        .card-content {
            padding: 1.5rem;
        }
        
        .card h3 {
            color: var(--primary-color);
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }
        
        .story {
            background-color: var(--secondary-color);
            padding: 3rem;
            border-radius: 10px;
            margin-bottom: 3rem;
            color: var(--dark-color);
        }
        
        .story-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .story h3 {
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            color: var(--dark-color);
        }
        
        .team {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 2rem;
        }
        
        .team-member {
            text-align: center;
        }
        
        .team-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 1rem;
            border: 5px solid var(--secondary-color);
        }
        
        .team-member h3 {
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        
        .position {
            color: var(--dark-color);
            font-style: italic;
            margin-bottom: 1rem;
        }
        
        .featured-section {
            background-color: white;
        }
        
        .featured-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .featured-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px 10px 0 0;
        }
        
        .event-card {
            display: flex;
            margin-bottom: 1.5rem;
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }
        
        .event-date {
            background-color: var(--primary-color);
            color: white;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-width: 100px;
        }
        
        .event-date .day {
            font-size: 1.8rem;
            font-weight: bold;
        }
        
        .event-details {
            padding: 1rem;
            flex-grow: 1;
        }
        
        .event-details h4 {
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        
        .event-location {
            font-style: italic;
            color: #777;
            margin-bottom: 0.5rem;
        }
        
        footer {
            background-color: var(--dark-color);
            color: white;
            padding: 3rem 0 1rem;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .footer-column h3 {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            color: var(--accent-color);
        }
        
        .footer-links {
            list-style: none;
        }
        
        .footer-links li {
            margin-bottom: 0.8rem;
        }
        
        .footer-links a {
            color: #ddd;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-links a:hover {
            color: var(--accent-color);
        }
        
        .social-links {
            display: flex;
            gap: 1rem;
        }
        
        .social-links a {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            background-color: var(--primary-color);
            transform: translateY(-3px);
        }
        
        .copyright {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Responsive styles */
        @media screen and (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .story {
                padding: 2rem;
            }
            
            .event-card {
                flex-direction: column;
            }
            
            .event-date {
                padding: 0.5rem;
                flex-direction: row;
                min-width: 100%;
            }
            
            .event-date .day {
                margin-right: 0.5rem;
            }
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animated {
            animation: fadeIn 1s ease forwards;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo">Heritage Hub</a>
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php" class="active">About</a></li>
                    <li><a href="attractions.php">Attractions</a></li>
                    <li><a href="cuisines.php">Cuisines</a></li>
                    <li><a href="games.php">Traditional Games</a></li>
                    <li><a href="events.php">Cultural Events</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="hero">
        <div class="hero-content animated">
            <h1>About Heritage Hub</h1>
            <p>Preserving cultural heritage and celebrating diversity through attractions, cuisines, traditional games, and cultural events.</p>
            <a href="contact.php" class="btn">Connect With Us</a>
        </div>
    </div>

    <section class="container">
        <h2 class="section-title">Our Purpose</h2>
        <div class="mission-vision">
            <div class="card animated">
                <div class="card-content">
                    <h3>Our Mission</h3>
                    <p><?php echo $aboutInfo['mission']; ?></p>
                </div>
            </div>
            <div class="card animated">
                <div class="card-content">
                    <h3>Our Vision</h3>
                    <p><?php echo $aboutInfo['vision']; ?></p>
                </div>
            </div>
        </div>

        <div class="story animated">
            <div class="story-content">
                <h3>Our Story</h3>
                <p><?php echo $aboutInfo['story']; ?></p>
            </div>
        </div>

        <h2 class="section-title">Meet Our Team</h2>
        <div class="team">
            <?php
            if ($teamResult->num_rows > 0) {
                while($team = $teamResult->fetch_assoc()) {
                    echo '<div class="team-member animated">';
                    echo '<img src="' . $team['image_url'] . '" alt="' . $team['name'] . '" class="team-img">';
                    echo '<h3>' . $team['name'] . '</h3>';
                    echo '<p class="position">' . $team['position'] . '</p>';
                    echo '<p>' . $team['bio'] . '</p>';
                    echo '</div>';
                }
            } else {
                echo '<p>Our team information is being updated.</p>';
            }
            ?>
        </div>
    </section>

    <section class="featured-section">
        <div class="container">
            <h2 class="section-title">Featured Cultural Attractions</h2>
            <div class="featured-grid">
                <?php
                if ($attractionsResult->num_rows > 0) {
                    while($attraction = $attractionsResult->fetch_assoc()) {
                        echo '<div class="card featured-item animated">';
                        echo '<img src="' . $attraction['image_url'] . '" alt="' . $attraction['name'] . '">';
                        echo '<div class="card-content">';
                        echo '<h3>' . $attraction['name'] . '</h3>';
                        echo '<p><strong>Region:</strong> ' . $attraction['region'] . '</p>';
                        echo '<p>' . substr($attraction['description'], 0, 150) . '...</p>';
                        echo '<a href="attraction-details.php?id=' . $attraction['id'] . '" class="btn">Learn More</a>';
                        echo '</div></div>';
                    }
                } else {
                    echo '<p>No attractions found.</p>';
                }
                ?>
            </div>
        </div>
    </section>

    <section class="container">
        <h2 class="section-title">Upcoming Cultural Events</h2>
        <div class="events-list">
            <?php
            if ($eventsResult->num_rows > 0) {
                while($event = $eventsResult->fetch_assoc()) {
                    $date = new DateTime($event['event_date']);
                    
                    echo '<div class="event-card animated">';
                    echo '<div class="event-date">';
                    echo '<span class="day">' . $date->format('d') . '</span>';
                    echo '<span class="month">' . $date->format('M') . '</span>';
                    echo '</div>';
                    echo '<div class="event-details">';
                    echo '<h4>' . $event['event_name'] . '</h4>';
                    echo '<p class="event-location"><i class="fas fa-map-marker-alt"></i> ' . $event['location'] . '</p>';
                    echo '<p>' . substr($event['description'], 0, 100) . '...</p>';
                    echo '<a href="event-details.php?id=' . $event['id'] . '">View Details</a>';
                    echo '</div></div>';
                }
            } else {
                echo '<p>No upcoming events found.</p>';
            }
            ?>
        </div>
    </section>

    <footer>
        <div class="container footer-content">
            <div class="footer-column">
                <h3>Heritage Hub</h3>
                <p>Celebrating and preserving cultural heritage from around the India.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="footer-column">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="attractions.php">Attractions</a></li>
                    <li><a href="cuisines.php">Cuisines</a></li>
                    <li><a href="games.php">Traditional Games</a></li>
                    <li><a href="events.php">Cultural Events</a></li>
                    <li><a href="about.php">About us</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Useful Links</h3>
                <ul class="footer-links">
                <li><a href="blog.php"><i class="fas fa-chevron-right"></i> Cultural Blog</a></li>
                        <li><a href="gallery.php"><i class="fas fa-chevron-right"></i> Photo Gallery</a></li>
                        <li><a href="resources.php"><i class="fas fa-chevron-right"></i> Educational Resources</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Contact Us</h3>
                <ul class="footer-links">
                    <li><i class="fas fa-envelope"></i> info@heritagehub.com</li>
                    <li><i class="fas fa-phone"></i> +91 9876543210</li>
                    <li><i class="fas fa-map-marker-alt"></i> 123 Heritage St, Cultural ,Raigad , India</li>
                </ul>
            </div>
        </div>
        <div class="container copyright">
            <p>&copy; <?php echo date("Y"); ?> Heritage Hub. All rights reserved.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animation for elements when they come into view
            const animatedElements = document.querySelectorAll('.animated');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = 1;
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, {
                threshold: 0.1
            });
            
            animatedElements.forEach(element => {
                element.style.opacity = 0;
                element.style.transform = 'translateY(20px)';
                element.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
                observer.observe(element);
            });
            
            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });
        });
    </script>
</body>
</html>

<?php
// Close connection
$conn->close();
?>