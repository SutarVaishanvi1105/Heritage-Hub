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
$attractionsSql = "SELECT id, `name`, `state`, `description`, image_path FROM attractions  LIMIT 3";
$attractionsResult = $conn->query($attractionsSql);

// Query to get upcoming festivals
$eventsSql = "SELECT id, `name`, `start_date`, `location`, `description` FROM cultural_events WHERE start_date >= CURDATE() ORDER BY `start_date` ASC LIMIT 4";
$eventsResult = $conn->query($eventsSql);

// Setup About Page content
$aboutInfo = [
    'mission' => 'To preserve and promote India\'s rich cultural heritage by creating an informative digital platform that showcases the diverse attractions, cuisines, traditional attires, and cultural festivals of different states across India.',
    
    'vision' => 'To become the leading online resource for exploring India\'s cultural diversity, helping both Indian citizens and global visitors discover and appreciate the remarkable heritage of each state while encouraging cultural tourism and awareness.'
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Heritage Hub - Celebrating India's Cultural Diversity</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    :root {
        --primary-color:  #1d3557;
        --secondary-color: #d2b48c;
        --accent-color: #f0e68c;
        --text-color: #333;
        --light-color: #f9f6f0;
        --dark-color:rgb(78, 108, 153);
        --india-orange: #FF9933;
        --india-green: #138808;
        --india-blue: #000080;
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
        background-color: white;
        color: var(--primary-color);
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
        color: var(--primary-color);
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
        color:var(--primary-color);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }

    .nav-links a:hover {
        color: var(--accent-color);
    }

    .hero {
        background:var(--dark-color);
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

    .focus-areas {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 2rem;
        margin-bottom: 4rem;
    }

    .focus-item {
        text-align: center;
        padding: 2rem;
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .focus-icon {
        font-size: 3rem;
        margin-bottom: 1.5rem;
    }

    .attractions-icon {
        color: var(--india-orange);
    }

    .cuisines-icon {
        color: var(--primary-color);
    }

    .attire-icon {
        color: var(--india-green);
    }

    .festivals-icon {
        color: var(--india-blue);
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

    .india-map {
        text-align: center;
        margin: 3rem 0;
    }

    .india-map img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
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
        color:var(--primary-color);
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

    .tricolor-border {
        position: relative;
        padding-top: 10px;
    }

    .tricolor-border::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 50%;
        height: 6px;
        background: linear-gradient(to right,
                var(--india-orange) 0%, var(--india-orange) 33.33%,
                white 33.33%, white 66.66%,
                var(--india-green) 66.66%, var(--india-green) 100%);
        border-radius: 3px;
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
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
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
                <a href="homePage.php" class="logo">Heritage Hub</a>
                <ul class="nav-links">
                    <li><a href="homePage.php">Home</a></li>
                    <li><a href="about.php" class="active">About</a></li>
                    <li><a href="attractions.php">Attractions</a></li>
                    <li><a href="cuisines.php">Cuisines</a></li>
                    <li><a href="attires.php">Traditional Attire</a></li>
                    <li><a href="events.php">Cultural Festivals</a></li>
                    <li><a href="videos.php">Videos</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="hero">
        <div class="hero-content animated">
            <h1>About Heritage Hub</h1>
            <p>Celebrating India's diverse cultural heritage through attractions, cuisines, traditional attires, and
                cultural festivals across all states.</p>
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


    </section>

    <section class="container">
        <h2 class="section-title tricolor-border">What We Offer</h2>
        <div class="focus-areas">
            <div class="focus-item animated">
                <div class="focus-icon attractions-icon">
                    <i class="fas fa-landmark"></i>
                </div>
                <h3>Cultural Attractions</h3>
                <p>Discover India's magnificent heritage sites, monuments, temples, museums, and natural wonders. Our
                    comprehensive guides cover attractions from every state, featuring history, cultural significance,
                    visiting information, and local insights.</p>
            </div>
            <div class="focus-item animated">
                <div class="focus-icon cuisines-icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <h3>Regional Cuisines</h3>
                <p>Explore the diverse culinary traditions of India with state-by-state guides to authentic dishes,
                    ingredients, cooking techniques, and food history. From Kashmir's Wazwan to Kerala's Sadya,
                    experience India's flavors through detailed recipes and culinary stories.</p>
            </div>
            <div class="focus-item animated">
                <div class="focus-icon attire-icon">
                    <i class="fas fa-tshirt"></i>
                </div>
                <h3>Traditional Attires</h3>
                <p>Learn about India's rich textile heritage and traditional clothing from each state. Our collection
                    features detailed information on traditional garments, fabrics, weaving techniques, and the cultural
                    significance behind regional attires.</p>
            </div>
            <div class="focus-item animated">
                <div class="focus-icon festivals-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h3>Cultural Festivals</h3>
                <p>Experience the vibrancy of India's cultural calendar through our comprehensive guide to festivals
                    across all states. Discover the rituals, traditions, and celebrations that make each festival unique
                    to its region.</p>
            </div>
        </div>

        <div class="india-map animated">
            <h3 class="tricolor-border">Exploring India's Cultural Diversity</h3>
            <p>Our content is organized state by state, allowing you to explore the unique cultural heritage of all 28
                states of India.</p>
            <img src="images/india-cultural-map.jpg" alt="India Cultural Map" />
        </div>
    </section>


    <section class="featured-section">
        <div class="container">
            <h2 class="section-title">Featured Cultural Attractions</h2>
            <div class="featured-grid">
                <?php
                if ($attractionsResult && $attractionsResult->num_rows > 0) {
                    // Display attractions from database
                    while($attractions = $attractionsResult->fetch_assoc()) {
                        echo '<div class="card featured-item animated">';
                        echo '<img src="' . htmlspecialchars($attractions['image_path']) . '" alt="' . htmlspecialchars($attractions['name']) . '">';
                        echo '<div class="card-content">';
                        echo '<h3>' . htmlspecialchars($attractions['name']) . '</h3>';
                        echo '<p><strong>Region:</strong> ' . htmlspecialchars($attractions['state']) . '</p>';
                        echo '<p>' . htmlspecialchars(substr($attractions['description'], 0, 150)) . '...</p>';
                        echo '<a href="attraction-details.php?id=' . (int)$attractions['id'] . '" class="btn">Learn More</a>';
                        echo '</div></div>';
                    }
                }else {
                    echo '<div class="card featured-item animated">';
                    echo '<img src="images/attractions/taj-mahal.jpg" alt="Taj Mahal">';
                    echo '<div class="card-content">';
                    echo '<h3>Taj Mahal</h3>';
                    echo '<p><strong>Region:</strong> Uttar Pradesh</p>';
                    echo '<p>An ivory-white marble mausoleum on the right bank of the river Yamuna in Agra, built by Mughal emperor Shah Jahan for his wife Mumtaz Mahal...</p>';
                    echo '<a href="attraction-details.php?id=1" class="btn">Learn More</a>';
                    echo '</div></div>';
                    
                    echo '<div class="card featured-item animated">';
                    echo '<img src="images/attractions/hampi.jpg" alt="Hampi">';
                    echo '<div class="card-content">';
                    echo '<h3>Hampi</h3>';
                    echo '<p><strong>Region:</strong> Karnataka</p>';
                    echo '<p>Once the capital of the Vijayanagara Empire, Hampi is a UNESCO World Heritage Site known for its stunning ruins, temples, and stone monuments...</p>';
                    echo '<a href="attraction-details.php?id=2" class="btn">Learn More</a>';
                    echo '</div></div>';
                    
                    echo '<div class="card featured-item animated">';
                    echo '<img src="images/attractions/golden-temple.jpg" alt="Golden Temple">';
                    echo '<div class="card-content">';
                    echo '<h3>Golden Temple</h3>';
                    echo '<p><strong>Region:</strong> Punjab</p>';
                    echo '<p>Also known as Sri Harmandir Sahib, this magnificent golden temple is the holiest shrine in Sikhism, located in the city of Amritsar...</p>';
                    echo '<a href="attraction-details.php?id=3" class="btn">Learn More</a>';
                    echo '</div></div>';
                }
                ?>
            </div>
        </div>
    </section>

    <section class="container">
        <h2 class="section-title">Upcoming Cultural Festivals</h2>
        <div class="events-list">
            <?php
           if ($eventsResult === false) {
            // Query failed, show error
            echo 'Database query failed: ' . $conn->error;
        } elseif ($eventsResult->num_rows > 0) {
            while($cultural_events = $eventsResult->fetch_assoc()) {
                $date = new DateTime($cultural_events['start_date']);
                    echo '<div class="event-card animated">';
                    echo '<div class="event-date">';
                    echo '<span class="day">' . $date->format('d') . '</span>';
                    echo '<span class="month">' . $date->format('M') . '</span>';
                    echo '</div>';
                    echo '<div class="event-details">';
                    echo '<h4>' . $cultural_events['name'] . '</h4>';
                    echo '<p class="event-location"><i class="fas fa-map-marker-alt"></i> ' . $cultural_events['location'] . '</p>';
                    echo '<p>' . substr($cultural_events['description'], 0, 100) . '...</p>';
                    echo '<a href="event-details.php?id=' . $cultural_events['id'] . '">View Details</a>';
                    echo '</div></div>';
                }
            } else {
                $sampleEvents = [
                    [
                        'name' => 'Diwali Festival',
                        'date' => '2025-11-12',
                        'location' => 'Pan India',
                        'description' => 'The festival of lights celebrated across India with illuminated homes, fireworks, family gatherings, and cultural performances.'
                    ],
                    [
                        'name' => 'Durga Puja',
                        'date' => '2025-10-10',
                        'location' => 'West Bengal',
                        'description' => 'A major festival in West Bengal celebrating goddess Durga with elaborate pandals, cultural performances, and community festivities.'
                    ],
                    [
                        'name' => 'Onam',
                        'date' => '2025-09-06',
                        'location' => 'Kerala',
                        'description' => 'Kerala\'s harvest festival featuring beautiful flower carpets (pookalams), traditional feast (Onam Sadya), boat races, and cultural programs.'
                    ],
                    [
                        'name' => 'Bihu',
                        'date' => '2026-01-15',
                        'location' => 'Assam',
                        'description' => 'Assam\'s major festival marking the agricultural cycle with traditional dance, music, and community celebrations.'
                    ]
                ];
                
                foreach($sampleEvents as $index => $event) {
                    $date = new DateTime($event['date']);
                    
                    echo '<div class="event-card animated">';
                    echo '<div class="event-date">';
                    echo '<span class="day">' . $date->format('d') . '</span>';
                    echo '<span class="month">' . $date->format('M') . '</span>';
                    echo '</div>';
                    echo '<div class="event-details">';
                    echo '<h4>' . $cultural_event['name'] . '</h4>';
                    echo '<p class="event-location"><i class="fas fa-map-marker-alt"></i> ' . $cultural_event['location'] . '</p>';
                    echo '<p>' . substr($cultural_event['description'], 0, 100) . '...</p>';
                    echo '<a href="event-details.php?id=' . ($index + 1) . '">View Details</a>';
                    echo '</div></div>';
                }
            }
            ?>
        </div>
    </section>

    <footer>
        <div class="container footer-content">
            <div class="footer-column">
                <h3>Heritage Hub</h3>
                <p>Celebrating and preserving cultural heritage from across India.</p>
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
                    <li><a href="attractions.php">Attractions</a></li>
                    <li><a href="cuisines.php">Cuisines</a></li>
                    <li><a href="attires.php">Traditional Attire</a></li>
                    <li><a href="events.php">Cultural Events</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Useful Links</h3>
                <ul class="footer-links">
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="gallery.php"><i class="fas fa-chevron-right"></i> Photo Gallery</a></li>
                   
                </ul>
            </div>
            <div class="footer-column">
                <h3>Contact Us</h3>
                <ul class="footer-links">
                    <li><i class="fas fa-envelope"></i> info@heritagehub.com</li>
                    <li><i class="fas fa-phone"></i> +91 9876543210</li>
                    <li><i class="fas fa-map-marker-alt"></i> 123 Heritage Street, Raigad, India</li>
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