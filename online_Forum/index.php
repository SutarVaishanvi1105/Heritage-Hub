<?php
// Include database connection
require_once 'config.php';

// Get current page for active menu highlighting
$currentPage = basename($_SERVER['PHP_SELF']);

// Fetch featured attractions
$attractions_query = "SELECT * FROM attractions WHERE featured = TRUE ORDER BY attraction_id LIMIT 3";
$featured_attractions = db_select($attractions_query);

// Fetch featured cuisines
$cuisines_query = "SELECT * FROM cuisines WHERE featured = TRUE ORDER BY cuisine_id LIMIT 4";
$featured_cuisines = db_select($cuisines_query);

// Fetch featured games
$games_query = "SELECT * FROM traditional_games WHERE featured = TRUE ORDER BY game_id LIMIT 4";
$featured_games = db_select($games_query);

// Fetch upcoming events (next 30 days)
$today = date('Y-m-d');
$thirty_days_later = date('Y-m-d', strtotime('+30 days'));
$events_query = "SELECT * FROM events WHERE start_date BETWEEN '$today' AND '$thirty_days_later' ORDER BY start_date LIMIT 3";
$upcoming_events = db_select($events_query);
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
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">Heritage Hub</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>" href="index.php#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($currentPage == 'attractions.php') ? 'active' : ''; ?>" href="index.php#attractions">Attractions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($currentPage == 'cuisines.php') ? 'active' : ''; ?>" href="index.php#cuisines">Cuisines</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($currentPage == 'games.php') ? 'active' : ''; ?>" href="index.php#games">Traditional Games</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($currentPage == 'about.php') ? 'active' : ''; ?>" href="about.php">About</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Language Selector -->
    <div class="lang-selector">
        <select id="languageDropdown">
            <option value="en">English</option>
            <option value="hi">हिंदी</option>
            <option value="te">తెలుగు</option>
            <option value="mr">मराठी</option>
            <option value="gu">ગુજરાતી</option>
            <option value="bn">বাংলা</option>
            <option value="kn">ಕನ್ನಡ</option>
            <option value="ml">മലയാളം</option>
            <option value="pa">ਪੰਜਾਬੀ</option>
            <option value="as">অসমীয়া</option>
            <option value="or">ଓଡ଼ିଆ</option>
        </select>
    </div>
    <div id="google_translate_element" style="display: none;"></div>
    
    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <video class="video-bg" autoplay muted loop>
            <source src="assets/videos/india-culture.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="hero-content">
            <h1 class="hero-title">Discover India's Rich Heritage</h1>
            <p class="hero-subtitle">Explore the diversity of traditions, cuisines, and cultural landmarks across India</p>
            <a href="#upcoming-events" class="event-btn">Upcoming Festivals <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
    </section>
    
    <!-- Attractions Section -->
    <section class="section" id="attractions">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title">Cultural Attractions</h2>
                <p class="section-subtitle">Explore India's most magnificent cultural and historical landmarks</p>
            </div>
            
            <div class="row g-4">
                <?php if($featured_attractions): ?>
                    <?php foreach($featured_attractions as $attraction): ?>
                        <div class="col-md-4">
                            <div class="attraction-card">
                                <div class="attraction-img">
                                    <img src="<?php echo htmlspecialchars($attraction['image_path']); ?>" alt="<?php echo htmlspecialchars($attraction['name']); ?>" class="img-fluid">
                                    <div class="attraction-location"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($attraction['location']); ?>, <?php echo htmlspecialchars($attraction['state']); ?></div>
                                </div>
                                <div class="attraction-content">
                                    <h3><?php echo htmlspecialchars($attraction['name']); ?></h3>
                                    <p><?php echo htmlspecialchars($attraction['description']); ?></p>
                                    <a href="attractions.php?id=<?php echo $attraction['attraction_id']; ?>" class="heritage-btn">Explore More</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p>No attractions found.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="text-center mt-4">
                <a href="attractions.php" class="view-all-btn">View All Attractions <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        </div>
    </section>
    
    <!-- Cuisines Section -->
    <section class="section bg-light" id="cuisines">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title">Regional Cuisines</h2>
                <p class="section-subtitle">Taste the diversity of flavors from different regions of India</p>
            </div>
            
            <div class="row g-4">
                <?php if($featured_cuisines): ?>
                    <?php foreach($featured_cuisines as $cuisine): ?>
                        <div class="col-lg-3 col-md-6">
                            <div class="cuisine-card">
                                <div class="cuisine-img">
                                    <img src="<?php echo htmlspecialchars($cuisine['image_path']); ?>" alt="<?php echo htmlspecialchars($cuisine['name']); ?> Cuisine" class="img-fluid">
                                </div>
                                <div class="cuisine-content">
                                    <h3><?php echo htmlspecialchars($cuisine['name']); ?></h3>
                                    <p><?php echo htmlspecialchars($cuisine['description']); ?></p>
                                    <span class="cuisine-tag"><?php echo htmlspecialchars($cuisine['region']); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p>No cuisines found.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="text-center mt-4">
                <a href="cuisines.php" class="view-all-btn">Explore All Cuisines <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        </div>
    </section>
    
    <!-- Traditional Games Section -->
    <section class="section" id="games">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title">Traditional Games</h2>
                <p class="section-subtitle">Discover ancient recreational activities that have been passed down through generations</p>
            </div>
            
            <div class="row g-4">
                <?php if($featured_games): ?>
                    <?php foreach($featured_games as $game): ?>
                        <div class="col-md-6">
                            <div class="game-card">
                                <div class="row g-0">
                                    <div class="col-md-5">
                                        <img src="<?php echo htmlspecialchars($game['image_path']); ?>" alt="<?php echo htmlspecialchars($game['name']); ?>" class="img-fluid game-img">
                                    </div>
                                    <div class="col-md-7">
                                        <div class="game-content">
                                            <h3><?php echo htmlspecialchars($game['name']); ?></h3>
                                            <p><?php echo htmlspecialchars($game['description']); ?></p>
                                            <div class="game-details">
                                                <span><i class="fas fa-users"></i> <?php echo htmlspecialchars($game['type']); ?></span>
                                                <span><i class="fas fa-map"></i> Origin: <?php echo htmlspecialchars($game['origin']); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p>No traditional games found.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="text-center mt-4">
                <a href="games.php" class="view-all-btn">Discover All Games <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        </div>
    </section>
    
    <!-- Upcoming Events Section -->
    <?php if($upcoming_events): ?>
    <section class="section bg-light" id="upcoming-events">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title">Upcoming Festivals & Events</h2>
                <p class="section-subtitle">Experience India's vibrant cultural celebrations</p>
            </div>
            
            <div class="row g-4">
                <?php foreach($upcoming_events as $event): ?>
                    <div class="col-md-4">
                        <div class="event-card">
                            <div class="event-img">
                                <img src="<?php echo htmlspecialchars($event['image_path']); ?>" alt="<?php echo htmlspecialchars($event['name']); ?>" class="img-fluid">
                                <?php 
                                    $start_date = new DateTime($event['start_date']);
                                    $formattedDate = $start_date->format('M d');
                                    
                                    if(!empty($event['end_date'])) {
                                        $end_date = new DateTime($event['end_date']);
                                        $formattedDate .= ' - ' . $end_date->format('M d');
                                    }
                                ?>
                                <div class="event-date"><?php echo $formattedDate; ?></div>
                            </div>
                            <div class="event-content">
                                <h3><?php echo htmlspecialchars($event['name']); ?></h3>
                                <p><?php echo htmlspecialchars($event['description']); ?></p>
                                <?php if(!empty($event['location'])): ?>
                                    <div class="event-location">
                                        <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['location']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center mt-4">
                <a href="events.php" class="view-all-btn">View All Events <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        </div>
    </section>
    <?php endif; ?>
    
    <!-- Newsletter Section -->
    <section class="section newsletter-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <h2>Stay Updated with Cultural Events</h2>
                    <p class="mb-4">Subscribe to our newsletter to receive updates on upcoming festivals, new cultural attractions, and more.</p>
                    
                    <form id="newsletterForm" action="subscribe.php" method="post" class="newsletter-form">
                        <div class="input-group mb-3">
                            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="input-group mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                            <button class="btn subscribe-btn" type="submit">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h4>Heritage Hub</h4>
                    <p>Celebrating and preserving the rich cultural heritage of India through digital exploration.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 mb-4 mb-md-0">
                    <h5>Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="attractions.php">Attractions</a></li>
                        <li><a href="cuisines.php">Cuisines</a></li>
                        <li><a href="games.php">Traditional Games</a></li>
                        <li><a href="about.php">About Us</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4 mb-4 mb-md-0">
                    <h5>Heritage Categories</h5>
                    <ul class="footer-links">
                        <li><a href="attractions.php?category=monuments">Monuments</a></li>
                        <li><a href="attractions.php?category=temples">Temples</a></li>
                        <li><a href="attractions.php?category=palaces">Palaces</a></li>
                        <li><a href="attractions.php?category=natural">Natural Heritage</a></li>
                        <li><a href="attractions.php?category=museums">Museums</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4">
                    <h5>Contact Us</h5>
                    <ul class="footer-contact">
                        <li><i class="fas fa-map-marker-alt"></i> 123 Heritage Street, New Delhi, India</li>
                        <li><i class="fas fa-envelope"></i> info@heritagehub.com</li>
                        <li><i class="fas fa-phone"></i> +91 98765 43210</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom mt-4 pt-4 border-top">
                <div class="row">
                    <div class="col-md-6">
                        <p>&copy; <?php echo date('Y'); ?> Heritage Hub. All rights reserved.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p>
                            <a href="privacy-policy.php">Privacy Policy</a> | 
                            <a href="terms-of-service.php">Terms of Service</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="js/script.js"></script>
    
    <!-- Google Translate Implementation -->
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            const languageDropdown = document.getElementById('languageDropdown');
            
            // Language selector functionality
            languageDropdown.addEventListener('change', function() {
                const selectedLanguage = this.value;
                if (selectedLanguage !== 'en') {
                    // Load Google Translate if not already loaded
                    if (!window.googleTranslateElementInit) {
                        window.googleTranslateElementInit = function() {
                            new google.translate.TranslateElement({
                                pageLanguage: 'en',
                                includedLanguages: 'hi,te,mr,gu,bn,kn,ml,pa,as,or',
                                layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
                                autoDisplay: false
                            }, 'google_translate_element');
                        };
                        
                        const script = document.createElement('script');
                        script.src = '//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
                        document.body.appendChild(script);
                    }
                    
                    // Wait for Google Translate to load and select the language
                    setTimeout(function() {
                        const selectElement = document.querySelector('.goog-te-combo');
                        if (selectElement) {
                            selectElement.value = selectedLanguage;
                            selectElement.dispatchEvent(new Event('change'));
                        }
                    }, 1000);
                } else {
                    // If English is selected, reload the page to remove translation
                    window.location.reload();
                }
            });
        });
    </script>
</body>
</html>