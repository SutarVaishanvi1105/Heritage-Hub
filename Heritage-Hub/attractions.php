<?php
session_start();

$included = true; // Prevent JSON output from get_attractions.php

require_once 'config.php';
require_once 'get_attractions.php';

// Search functionality with enhanced state-based search
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$is_searching = !empty($search_query);

// Get all attractions
$attractions = getAttractions(false);

// Filter attractions if search is active
if ($is_searching) {
    $filtered_attractions = [];
    
    // Convert search query to lowercase for case-insensitive matching
    $search_query_lower = strtolower($search_query);
    
    // Look for key phrases in the search query
    $looking_for_famous = (strpos($search_query_lower, 'famous') !== false);
    $looking_for_places_in = (strpos($search_query_lower, 'places in') !== false || 
                             strpos($search_query_lower, 'attractions in') !== false ||
                             strpos($search_query_lower, 'monuments in') !== false ||
                             strpos($search_query_lower, 'sites in') !== false ||
                             strpos($search_query_lower, 'tourist places in') !== false);
    $looking_for_info = (strpos($search_query_lower, 'information') !== false || 
                        strpos($search_query_lower, 'info') !== false ||
                        strpos($search_query_lower, 'about') !== false ||
                        strpos($search_query_lower, 'tell me about') !== false);
    
    // Direct state search patterns
    $state_patterns = [
        '/\b(attractions|places|monuments|sites|tourism)\s+in\s+([a-z\s]+)/i',
        '/\b([a-z\s]+)\s+(attractions|places|monuments|tourism)\b/i',
        '/\bvisit\s+([a-z\s]+)\b/i',
        '/\b(famous|popular|best)\s+(places|sites|monuments)\s+in\s+([a-z\s]+)/i',
        '/\b([a-z\s]+)\s+(tourist destinations|heritage sites)\b/i'
    ];
    
    // Extract potential state/location from query
    $potential_locations = [];
    
    // Enhanced Indian states list with variations and abbreviations
    $indian_states = [
        'andhra pradesh' => ['andhra', 'andhra pradesh', 'ap'],
        'arunachal pradesh' => ['arunachal', 'arunachal pradesh'],
        'assam' => ['assam'],
        'bihar' => ['bihar'],
        'chhattisgarh' => ['chhattisgarh', 'chattisgarh'],
        'goa' => ['goa'],
        'gujarat' => ['gujarat', 'gujrat'],
        'haryana' => ['haryana'],
        'himachal pradesh' => ['himachal', 'himachal pradesh', 'hp'],
        'jharkhand' => ['jharkhand'],
        'karnataka' => ['karnataka', 'karnatak'],
        'kerala' => ['kerala'],
        'madhya pradesh' => ['madhya pradesh', 'mp'],
        'maharashtra' => ['maharashtra', 'mh'],
        'manipur' => ['manipur'],
        'meghalaya' => ['meghalaya'],
        'mizoram' => ['mizoram'],
        'nagaland' => ['nagaland'],
        'odisha' => ['odisha', 'orissa'],
        'punjab' => ['punjab'],
        'rajasthan' => ['rajasthan', 'raj'],
        'sikkim' => ['sikkim'],
        'tamil nadu' => ['tamil nadu', 'tamilnadu', 'tn'],
        'telangana' => ['telangana'],
        'tripura' => ['tripura'],
        'uttar pradesh' => ['uttar pradesh', 'up', 'uttarpradesh'],
        'uttarakhand' => ['uttarakhand', 'uk'],
        'west bengal' => ['west bengal', 'bengal', 'wb'],
        'delhi' => ['delhi', 'new delhi', 'ncr'],
        'jammu and kashmir' => ['jammu', 'kashmir', 'j&k', 'jammu and kashmir', 'jammu & kashmir'],
        'ladakh' => ['ladakh'],
        'puducherry' => ['puducherry', 'pondicherry'],
        'chandigarh' => ['chandigarh']
    ];
    
    // Check for state mentions
    foreach ($indian_states as $state => $variations) {
        foreach ($variations as $variation) {
            if (strpos($search_query_lower, $variation) !== false) {
                $potential_locations[] = $state;
                break;
            }
        }
    }
    
    // Major cities/locations check with variations
    $major_locations = [
        'agra' => ['agra', 'taj city'],
        'delhi' => ['delhi', 'new delhi', 'old delhi'],
        'mumbai' => ['mumbai', 'bombay'],
        'kolkata' => ['kolkata', 'calcutta'],
        'chennai' => ['chennai', 'madras'],
        'jaipur' => ['jaipur', 'pink city'],
        'varanasi' => ['varanasi', 'banaras', 'kashi'],
        'amritsar' => ['amritsar'],
        'hyderabad' => ['hyderabad'],
        'bengaluru' => ['bengaluru', 'bangalore'],
        'ahmedabad' => ['ahmedabad'],
        'pune' => ['pune']
    ];
    
    foreach ($major_locations as $city => $variations) {
        foreach ($variations as $variation) {
            if (strpos($search_query_lower, $variation) !== false) {
                $potential_locations[] = $city;
                break;
            }
        }
    }
    
    // Additional patterns for state extraction
    foreach ($state_patterns as $pattern) {
        if (preg_match($pattern, $search_query_lower, $matches)) {
            // Extract potential state name from the pattern
            $extracted_location = isset($matches[3]) ? $matches[3] : (isset($matches[2]) ? $matches[2] : $matches[1]);
            $extracted_location = trim($extracted_location);
            
            // See if this matches or partially matches any state
            foreach ($indian_states as $state => $variations) {
                foreach ($variations as $variation) {
                    similar_text($variation, $extracted_location, $percent);
                    if ($percent > 75) {
                        $potential_locations[] = $state;
                        break 2;
                    }
                }
            }
        }
    }
    
    // Check for direct state name in query (without context)
    if (empty($potential_locations)) {
        $query_words = explode(' ', $search_query_lower);
        foreach ($indian_states as $state => $variations) {
            foreach ($variations as $variation) {
                if (in_array($variation, $query_words)) {
                    $potential_locations[] = $state;
                    break;
                }
            }
        }
    }
    
    // Check each attraction against our search criteria
    foreach ($attractions as $attraction) {
        $matched = false;
        
        // Normalize text for comparison
        $name_lower = strtolower($attraction['name']);
        $location_lower = strtolower($attraction['location']);
        $state_lower = strtolower($attraction['state']);
        $description_lower = strtolower($attraction['description']);
        $category_lower = strtolower($attraction['category']);
        
        // Direct name match (highest priority)
        if (strpos($name_lower, $search_query_lower) !== false) {
            $matched = true;
        }
        // Location/state match with context
        elseif (($looking_for_places_in || strpos($search_query_lower, 'in') !== false) && !empty($potential_locations)) {
            foreach ($potential_locations as $loc) {
                if (strpos($location_lower, $loc) !== false || strpos($state_lower, $loc) !== false) {
                    $matched = true;
                    break;
                }
            }
        }
        // Direct state search (without "places in" context)
        elseif (!empty($potential_locations) && !$looking_for_info) {
            foreach ($potential_locations as $loc) {
                if (strpos($location_lower, $loc) !== false || strpos($state_lower, $loc) !== false) {
                    $matched = true;
                    break;
                }
            }
        }
        // Fuzzy match using similar_text
        elseif (!$matched) {
            similar_text($name_lower, $search_query_lower, $percent);
            if ($percent > 85) {
                $matched = true;
            }
        }
        // Information about specific place
        elseif ($looking_for_info) {
            // Extract the potential monument/attraction name
            $potential_name = preg_replace('/\b(information|info|about|on|give me|tell me|famous|speciality of|do you have anything)\b/i', '', $search_query_lower);
            $potential_name = trim($potential_name, " \t\n\r\0\x0B.,"); // Clean extra whitespace and punctuation
            
            if (!empty($potential_name) &&
                (strpos($name_lower, $potential_name) !== false ||
                 strpos($description_lower, $potential_name) !== false)) {
                $matched = true;
            }
        }
        // Generic search in all fields
        elseif (!$looking_for_info && !$looking_for_places_in) {
            if (strpos($name_lower, $search_query_lower) !== false ||
                strpos($location_lower, $search_query_lower) !== false ||
                strpos($state_lower, $search_query_lower) !== false ||
                strpos($description_lower, $search_query_lower) !== false ||
                strpos($category_lower, $search_query_lower) !== false) {
                $matched = true;
            }
        }
        
        // If this attraction matched our criteria, add it to results
        if ($matched) {
            $filtered_attractions[] = $attraction;
        }
    }
    
    $attractions = $filtered_attractions;
}

// Group attractions by state
$attractionsByState = [];
foreach ($attractions as $attraction) {
    $state = $attraction['state'];
    if (!isset($attractionsByState[$state])) {
        $attractionsByState[$state] = [];
    }
    $attractionsByState[$state][] = $attraction;
}

// Sort states alphabetically
ksort($attractionsByState);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heritage Attractions | Heritage Hub</title>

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
        background: linear-gradient(rgba(29, 53, 87, 0.8), rgba(29, 53, 87, 0.8)), url('images/attractions/header-bg.jpg');
        background-size: cover;
        background-position: center;
        padding: 150px 0 80px;
        text-align: center;
        color: white;
    }

    .page-title {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .page-subtitle {
        font-size: 1.2rem;
        max-width: 800px;
        margin: 0 auto;
        opacity: 0.9;
    }

    /* Section */
    .section {
        padding: 80px 0;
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

    /* Filters */
    .filter-container {
        background-color: white;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        margin-bottom: 40px;
    }

    .filter-title {
        font-size: 1.5rem;
        margin-bottom: 20px;
        color: var(--dark);
    }

    .filter-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .filter-btn {
        background-color: #f5f5f5;
        border: none;
        padding: 8px 20px;
        border-radius: 50px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s ease;
        color: var(--dark);
    }

    .filter-btn:hover,
    .filter-btn.active {
        background-color: var(--primary);
        color: white;
    }

    .back-to-home{
        position: fixed;
        background-color:transparent;
        color: black;
        left:100px;
        padding: 10px 20px;
        border-radius: 50px;
        text-decoration: none;
        font-size: 1.1rem;
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        transition: all 0.3s ease;
    }

    /* Attraction Cards */
    .state-section {
        margin-bottom: 60px;
    }

    .state-title {
        font-size: 2.2rem;
        color: var(--dark);
        margin-bottom: 30px;
        padding-bottom: 10px;
        border-bottom: 2px solid var(--accent);
    }

    .attraction-card {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
        transition: all 0.3s ease;
        background: white;
        height: 100%;
    }

    .attraction-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .attraction-img {
        width: 100%;
        height: 220px;
        object-fit: cover;
    }

    .attraction-details {
        padding: 25px;
    }

    .attraction-details h3 {
        font-size: 1.5rem;
        margin-bottom: 10px;
        color: var(--dark);
    }

    .attraction-location {
        margin-bottom: 15px;
        color: var(--primary);
        font-weight: 500;
        display: flex;
        align-items: center;
    }

    .attraction-location i {
        margin-right: 8px;
    }

    .attraction-description {
        color: #666;
        margin-bottom: 20px;
        line-height: 1.6;
    }

    .attraction-link {
        color: var(--primary);
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .attraction-link i {
        margin-left: 5px;
        transition: all 0.3s ease;
    }

    .attraction-link:hover {
        color: var(--dark);
    }

    .attraction-link:hover i {
        transform: translateX(5px);
    }

    .search-form .form-control {
        border-radius: 50px 0 0 50px;
        padding: 12px 20px;
        border: 1px solid #ddd;
    }

    .search-form .btn-primary {
        border-radius: 0 50px 50px 0;
        background-color: var(--primary);
        border-color: var(--primary);
        padding: 0 25px;
    }

    .search-form .btn-outline-secondary {
        border-radius: 50px;
        padding: 0 20px;
    }

    .search-results-info {
        margin-bottom: 30px;
        border-radius: 10px;
        padding: 20px;
    }

    .no-results-section {
        margin: 40px 0;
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
        .page-title {
            font-size: 2.8rem;
        }

        .section {
            padding: 60px 0;
        }
    }

    @media (max-width: 767px) {
        .page-title {
            font-size: 2.2rem;
        }

        .filter-buttons {
            justify-content: center;
        }

        .state-title {
            font-size: 1.8rem;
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
                        <a class="nav-link active" href="attractions.php">Attractions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cuisines.php">Cuisines</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="attires.php">Traditional Attire</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="events.php">Events</a>
                    </li>
                    <li calss="nav-item">
                        <a class="nav-link" href="videos.php">Videos</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1 class="page-title">Heritage Attractions</h1>
            <p class="page-subtitle">Explore India's magnificent monuments, breathtaking landscapes, and cultural
                landmarks that tell the story of our rich heritage.</p>
                <br>
                <!-- <a href=homePage.php class="back-to-home">
                <i class="fas fa-arrow-left"></i>  Back to Home </a> -->
        </div>
    </div>

    <!-- Attractions Section -->
    <section class="section">
        <div class="container">
            <!-- Filters and Search -->
            <div class="filter-container">
                <!-- Search Form -->
                <div class="search-section mb-4">
                    <h3 class="filter-title">Search Attractions</h3>
                    <form action="attractions.php" method="GET" class="search-form">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search"
                                placeholder="Search by name, location, state or description..."
                                value="<?php echo htmlspecialchars($search_query); ?>">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search"></i> Search
                            </button>
                            <?php if ($is_searching): ?>
                            <a href="attractions.php" class="btn btn-outline-secondary ms-2">Clear</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Category Filters -->
                <h3 class="filter-title">Filter by Category</h3>
                <div class="filter-buttons">
                    <button class="filter-btn active" data-filter="all">All</button>
                    <button class="filter-btn" data-filter="monument">Monuments</button>
                    <button class="filter-btn" data-filter="unesco">UNESCO Sites</button>
                    <button class="filter-btn" data-filter="temple">Temples</button>
                    <button class="filter-btn" data-filter="palace">Palaces</button>
                    <button class="filter-btn" data-filter="natural heritage">Natural Heritage</button>
                </div>
            </div>

            <!-- Search Results Info -->
            <?php if ($is_searching): ?>
            <div class="search-results-info alert alert-info">
                <h4>Search Results for: "<?php echo htmlspecialchars($search_query); ?>"</h4>
                <p>Found <?php echo count($attractions); ?> attraction(s) matching your search.</p>
            </div>
            <?php endif; ?>

            <!-- No Results Message -->
            <?php if ($is_searching && count($attractionsByState) === 0): ?>
            <div class="no-results-section text-center py-5">
                <div class="alert alert-warning">
                    <h4><i class="fas fa-exclamation-circle me-2"></i> No Attractions Found</h4>
                    <p>We couldn't find any attractions matching your search for
                        "<?php echo htmlspecialchars($search_query); ?>".</p>
                    <p>Try using different keywords or <a href="attractions.php" class="alert-link">clear your
                            search</a> to see all attractions.</p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Attractions by State -->
            <?php foreach ($attractionsByState as $state => $stateAttractions): ?>
            <div class="state-section">
                <h2 class="state-title"><?php echo $state; ?></h2>
                <div class="row">
                    <?php foreach ($stateAttractions as $attraction): ?>
                    <div class="col-lg-4 col-md-6 mb-4 attraction-item"
                        data-category="<?php echo $attraction['category']; ?>">
                        <div class="attraction-card">
                            <img src="<?php echo $attraction['image_path']; ?>" alt="<?php echo $attraction['name']; ?>"
                                class="attraction-img">
                            <div class="attraction-details">
                                <h3><?php echo $attraction['name']; ?></h3>
                                <div class="attraction-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span><?php echo $attraction['location']; ?></span>
                                </div>
                                <p class="attraction-description">
                                    <?php echo substr($attraction['description'], 0, 150); ?>...</p>
                                <a href="attraction-details.php?id=<?php echo $attraction['id']; ?>"
                                    class="attraction-link">
                                    View Details <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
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
                        <li><a href="attires.php"><i class="fas fa-chevron-right"></i> Traditional Attire</a></li>
                        <li><a href="events.php"><i class="fas fa-chevron-right"></i> Events</a></li>
                        
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-5">
                    <h4 class="footer-title">Explore More</h4>
                    <ul class="footer-links">
                    <li><a href="about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                        <li><a href="gallery.php"><i class="fas fa-chevron-right"></i> Photo Gallery</a></li>
                        <li><a href="videos.php"><i class="fas fa-chevron-right"></i> Videos </a></li>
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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    const filterButtons = document.querySelectorAll('.filter-btn');
    const attractionItems = document.querySelectorAll('.attraction-item');

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const filter = btn.getAttribute('data-filter');

            filterButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            attractionItems.forEach(item => {
                const category = item.getAttribute('data-category');
                if (filter === 'all' || category === filter) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    // Filter functionality
    document.addEventListener('DOMContentLoaded', () => {
        const filterBtns = document.querySelectorAll('.filter-btn');
        const attractionItems = document.querySelectorAll('.attraction-item');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons
                filterBtns.forEach(btn => btn.classList.remove('active'));

                // Add active class to clicked button
                btn.classList.add('active');

                const filter = btn.getAttribute('data-filter');

                // Show/hide attractions based on filter
                attractionItems.forEach(item => {
                    if (filter === 'all' || item.getAttribute('data-category') ===
                        filter) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });

                // Hide empty state sections
                document.querySelectorAll('.state-section').forEach(section => {
                    const visibleItems = Array.from(section.querySelectorAll(
                            '.attraction-item'))
                        .some(item => item.style.display === 'block');
                    section.style.display = visibleItems ? 'block' : 'none';
                });
            });
        });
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
    </script>
</body>

</html>