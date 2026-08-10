<?php
session_start();
require_once 'config.php'; // Include database configuration

// Get state with their cuisines from database
function getStatesWithCuisines() {
    global $conn;
    
    // First query to get all state
    $stateSql = "SELECT DISTINCT state_id, state_name FROM state ORDER BY state_name";
    $stateResult = $conn->query($stateSql);
    
    if (!$stateResult) {
        die("States Query Failed: " . $conn->error);
    }
    
    $state = array();
    
    if ($stateResult->num_rows > 0) {
        while($stateRow = $stateResult->fetch_assoc()) {
            // For each state, get its cuisines
            $cuisinesSql = "SELECT c.* FROM cuisines c 
                           WHERE c.state_id = ? 
                           ORDER BY c.name";
            
            $stmt = $conn->prepare($cuisinesSql);
            $stmt->bind_param("i", $stateRow['state_id']);
            $stmt->execute();
            $cuisinesResult = $stmt->get_result();
            
            $cuisines = array();
            if ($cuisinesResult->num_rows > 0) {
                while($cuisineRow = $cuisinesResult->fetch_assoc()) {
                    $cuisines[] = $cuisineRow;
                }
            }
            
            $state[] = array(
                'id' => $stateRow['state_id'],
                'name' => $stateRow['state_name'],
                'cuisines' => $cuisines
            );
            
            $stmt->close();
        }
    }
    
    return $state;
}

// Get dishes by cuisine ID - unchanged
function getDishesByCuisine($cuisineId) {
    global $conn;
    $sql = "SELECT * FROM dishes WHERE cuisine_id = ? ORDER BY dish_name";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $cuisineId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $dishes = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $dishes[] = $row;
        }
    }
    return $dishes;
}

// Get cuisine details by ID
function getCuisineById($cuisineId) {
    global $conn;
    $sql = "SELECT * FROM cuisines WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $cuisineId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

// Handle AJAX request for dishes
if(isset($_GET['cuisine_id'])) {
    $cuisineId = $_GET['cuisine_id'];
    $dishes = getDishesByCuisine($cuisineId);
    echo json_encode($dishes);
    exit();
}

// Handle AJAX request for cuisine details
if(isset($_GET['id'])) {
    $cuisineId = $_GET['id'];
    $cuisine = getCuisineById($cuisineId);
    if ($cuisine) {
        $dishes = getDishesByCuisine($cuisineId);
        $response = [
            'cuisine' => $cuisine,
            'dishes' => $dishes
        ];
        echo json_encode($response);
    } else {
        echo json_encode(['error' => 'Cuisine not found']);
    }
    exit();
}

// Get all state with their cuisines
$stateWithCuisines = getStatesWithCuisines();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indian Cuisines by State</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary-color: rgb(162, 7, 7);
            --secondary-color: #4ecdc4;
            --dark-color: #1a1a2e;
            --light-color: #f7f7f7;
            --gray-color: #6c757d;
            --success-color: #4ecdc4;
            --warning-color: #ffe66d;
            --danger-color: #ff6b6b;
            --font-main: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: var(--font-main);
            line-height: 1.6;
            background-color: var(--light-color);
            color: var(--dark-color);
            overflow-x: hidden;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .back-to-home{
            position: fixed;
            left: 20px;
            background-color: var(--primary-color);
            color: white;
            padding: 10px 20px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        /* Header Styles */
        header {
            background-color: var(--dark-color);
            color: white;
            padding: 30px 0;
            position: relative;
            overflow: hidden;
        }
        
        header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #1d3557;
            z-index: 1;
        }
        
        .header-content {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 40px 0;
        }
        
        h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            letter-spacing: 1px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .header-subtitle {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto 30px;
            opacity: 0.9;
        }
        
        .search-container {
            width: 100%;
            max-width: 600px;
            position: relative;
            margin-top: 20px;
        }
        
        .search-input {
            width: 100%;
            padding: 16px 24px;
            font-size: 1rem;
            border: none;
            border-radius: 50px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            outline: none;
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
        }
        
        .search-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-color);
            font-size: 1.2rem;
        }
        
        /* Main Content */
        .main-content {
            padding: 60px 0;
        }
        
        .section-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 40px;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--primary-color);
            border-radius: 2px;
        }

        /* State Section Styles */
        .state-section {
            margin-bottom: 60px;
        }
        
        .state-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(0,0,0,0.08);
        }
        
        .state-name {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark-color);
            display: flex;
            align-items: center;
        }
        
        .state-icon {
            margin-right: 12px;
            color: var(--primary-color);
        }
        
        .state-cuisine-count {
            background-color: var(--secondary-color);
            color: white;
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        /* Cuisine Grid - modified for state sections */
        .cuisine-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
            margin-bottom: 20px;
        }
        
        .cuisine-card {
            background-color: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }
        
        .cuisine-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }
        
        .cuisine-image {
            height: 220px;
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        .cuisine-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color: var(--primary-color);
            color: white;
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .cuisine-content {
            padding: 30px;
        }
        
        .cuisine-name {
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--dark-color);
        }
        
        .cuisine-description {
            color: var(--gray-color);
            margin-bottom: 20px;
            line-height: 1.7;
            font-size: 0.95rem;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2; /* Limit to 2 lines */
            -webkit-box-orient: vertical;
            max-height: 3.4em; /* 2 lines * 1.7 line-height */
        }
        
        .cuisine-meta {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .meta-item {
            margin-right: 15px;
            display: flex;
            align-items: center;
            color: var(--gray-color);
            font-size: 0.9rem;
        }
        
        .meta-item i {
            margin-right: 5px;
            color: var(--secondary-color);
        }
        
        .cuisine-button {
            background-color: #1d3557;
            color: white;
            border: none;
            border-radius: 50px;
            padding: 12px 28px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .cuisine-button:hover {
            background-color: #3db8b0;
            transform: translateY(-2px);
        }
        
        .cuisine-button i {
            margin-left: 8px;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background-color: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        
        .empty-state i {
            font-size: 3rem;
            color: var(--gray-color);
            margin-bottom: 20px;
        }
        
        .empty-state h2 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            color: var(--dark-color);
        }
        
        .empty-state p {
            color: var(--gray-color);
            max-width: 500px;
            margin: 0 auto;
        }
        
        /* India Map Section */
        .india-map-section {
            margin-bottom: 60px;
            text-align: center;
        }
        
        .india-map-container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        
        .india-map-title {
            font-size: 1.8rem;
            margin-bottom: 20px;
            color: var(--dark-color);
        }
        
        .india-map {
            width: 100%;
            height: auto;
            max-width: 600px;
            margin: 0 auto;
        }
        
        /* Jump to state navigation */
        .state-navigation {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            padding: 20px;
            margin-bottom: 40px;
            overflow-x: auto;
        }
        
        .state-nav-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--dark-color);
        }
        
        .state-nav-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .state-nav-item {
            padding: 8px 16px;
            background-color: var(--light-color);
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            color: var(--dark-color);
            text-decoration: none;
        }
        
        .state-nav-item:hover {
            background-color: var(--secondary-color);
            color: white;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            h1 {
                font-size: 2.5rem;
            }
            
            .cuisine-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            }
            
            .dishes-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
            
            .modal-header {
                padding: 20px 30px;
            }
            
            .modal-body {
                padding: 30px;
            }
            
            .state-name {
                font-size: 1.5rem;
            }
        }
        
        @media (max-width: 576px) {
            .header-content {
                padding: 30px 0;
            }
            
            h1 {
                font-size: 2rem;
            }
            
            .cuisine-grid {
                grid-template-columns: 1fr;
            }
            
            .dishes-grid {
                grid-template-columns: 1fr;
            }
            
            .modal-container {
                margin: 20px;
            }
            
            .search-input {
                padding: 12px 20px;
            }
            
            .state-nav-list {
                flex-wrap: nowrap;
                overflow-x: auto;
                padding-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <h1>Discover Indian Cuisines by State</h1>
                <p class="header-subtitle">Explore culinary traditions from different state of India and find your new favorite dishes</p>
                <div class="search-container">
                    <input type="text" class="search-input" id="cuisine-search" placeholder="Search cuisines or state...">
                    <i class="fas fa-search search-icon"></i>
                </div>
            </div>
        </div>
    </header>

    <a href="homePage.php" class="back-to-home"><i class="fas fa-arrow-left"></i> Back to Home</a>

    <div class="main-content">
        <div class="container">
            <?php if (count($stateWithCuisines) > 0): ?>
                <!-- State Navigation -->
                <div class="state-navigation">
                    <h3 class="state-nav-title">Jump to a State:</h3>
                    <div class="state-nav-list">
                        <?php foreach ($stateWithCuisines as $state): ?>
                            <a href="#state-<?php echo $state['id']; ?>" class="state-nav-item">
                                <?php echo htmlspecialchars($state['name']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- State Sections -->
                <?php foreach ($stateWithCuisines as $state): ?>
                    <div id="state-<?php echo $state['id']; ?>" class="state-section">
                        <div class="state-header">
                            <h2 class="state-name">
                                <i class="fas fa-map-marker-alt state-icon"></i>
                                <?php echo htmlspecialchars($state['name']); ?>
                            </h2>
                            <span class="state-cuisine-count"><?php echo count($state['cuisines']); ?> Cuisines</span>
                        </div>
                        
                        <?php if (count($state['cuisines']) > 0): ?>
                            <div class="cuisine-grid">
                                <?php foreach ($state['cuisines'] as $cuisine): ?>
                                    <div class="cuisine-card" data-id="<?php echo $cuisine['id']; ?>">
                                        <div class="cuisine-image" style="background-image: url('<?php echo htmlspecialchars($cuisine['image_path']); ?>')">
                                            <?php if (isset($cuisine['is_popular']) && $cuisine['is_popular']): ?>
                                                <span class="cuisine-badge">Popular</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="cuisine-content">
                                            <h3 class="cuisine-name"><?php echo htmlspecialchars($cuisine['name']); ?></h3>
                                            <p class="cuisine-description" data-full-description="<?php echo htmlspecialchars($cuisine['description']); ?>">
                                                <?php echo htmlspecialchars($cuisine['description']); ?>
                                            </p>
                                            <div class="cuisine-meta">
                                                <span class="meta-item"><i class="fas fa-utensils"></i> Traditional</span>
                                                <span class="meta-item"><i class="fas fa-star"></i> 4.5/5</span>
                                            </div>
                                            <a href="cuisine-details.php?id=<?php echo $cuisine['id']; ?>" class="cuisine-button">
                                                Explore Dishes <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-utensils"></i>
                                <h2>No Cuisines Found for <?php echo htmlspecialchars($state['name']); ?></h2>
                                <p>We're currently updating our cuisine collection for this state. Please check back soon for exciting culinary experiences!</p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-map-marked-alt"></i>
                    <h2>No States or Cuisines Found</h2>
                    <p>We're currently updating our cuisine collection. Please check back soon for exciting culinary experiences across different Indian state!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('cuisine-search');
            
            // Search functionality - enhanced to search by state and cuisine
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                
                // Get all state sections
                const stateSections = document.querySelectorAll('.state-section');
                
                stateSections.forEach(stateSection => {
                    const stateName = stateSection.querySelector('.state-name').textContent.toLowerCase();
                    const cuisineCards = stateSection.querySelectorAll('.cuisine-card');
                    
                    let stateHasVisibleCuisine = false;
                    
                    // Check each cuisine card within this state
                    cuisineCards.forEach(card => {
                        const cuisineName = card.querySelector('.cuisine-name').textContent.toLowerCase();
                        const cuisineDesc = card.querySelector('.cuisine-description').getAttribute('data-full-description').toLowerCase();
                        
                        if (cuisineName.includes(searchTerm) || cuisineDesc.includes(searchTerm) || stateName.includes(searchTerm)) {
                            card.style.display = 'block';
                            stateHasVisibleCuisine = true;
                        } else {
                            card.style.display = 'none';
                        }
                    });
                    
                    // Show/hide the entire state section based on matches
                    if (stateHasVisibleCuisine || stateName.includes(searchTerm)) {
                        stateSection.style.display = 'block';
                    } else {
                        stateSection.style.display = 'none';
                    }
                });
            });
            
            // Make the cuisine card clickable but exclude the button
            document.querySelectorAll('.cuisine-card').forEach(card => {
                card.addEventListener('click', function(e) {
                    // Check if the click is not on the "Explore Dishes" button or its children
                    if (!e.target.closest('.cuisine-button')) {
                        const cuisineId = this.getAttribute('data-id');
                        window.location.href = 'cuisine-details.php?id=' + cuisineId;
                    }
                });
            });
            
            // Smooth scroll for state navigation
            document.querySelectorAll('.state-nav-item').forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    const targetElement = document.querySelector(targetId);
                    
                    if (targetElement) {
                        // Scroll with offset for header
                        const offset = 100;
                        const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - offset;
                        
                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                    }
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