<?php 
require_once 'config.php';

// Query to fetch all images from the tables
$query = "
    SELECT image_path, name, 'Attraction' AS source FROM attractions WHERE image_path IS NOT NULL
    UNION
    SELECT image_path, caption, 'Attraction Gallery' AS source FROM attraction_gallery WHERE image_path IS NOT NULL
    UNION
    SELECT image_path, name, 'Cuisines' AS source FROM cuisines WHERE image_path IS NOT NULL
    UNION
    SELECT image_path, name, 'Cultural Events' AS source FROM cultural_events WHERE image_path IS NOT NULL
    UNION
    SELECT image_path, name, 'Traditional Attires' AS source FROM traditional_attires WHERE image_path IS NOT NULL
";

// Execute the query
$result = mysqli_query($conn, $query);

// Collect all the image paths
$gallery = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $gallery[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Heritage Hub</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
    /* Updated Color Scheme and Gallery Design */
    :root {
        --primary-color: #1d3557;
        --secondary-color: #457b9d;
        --accent-color: #e63946;
        --light-bg: #f1faee;
        --white: #ffffff;
        --card-shadow: 0 4px 8px rgba(29, 53, 87, 0.15);
        --hover-transform: scale(1.05);
        --transition-speed: 0.3s;
    }

    body {
        font-family: 'Times New Roman', 'Poppins', sans-serif;
        /* font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; */
        background-color: var(--light-bg);
        color: var(--primary-color);
    }

    .hero-header {
        background-color: #1f3352;
        color: var(--white);
        padding: 3rem 0;
        text-align: center;
        width: 100%;
    }

    .hero-title {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        line-height: 1.2;
    }

    .hero-subtitle {
        font-size: 1.25rem;
        max-width: 800px;
        margin: 0 auto 2rem;
        line-height: 1.5;
        opacity: 0.9;
    }

    .search-container {
        max-width: 600px;
        margin: 0 auto;
        position: relative;
    }

    .search-input {
        width: 100%;
        padding: 0.75rem 1rem 0.75rem 3rem;
        border: none;
        border-radius: 30px;
        font-size: 1rem;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    }

    .search-icon {
        position: absolute;
        left: 1.2rem;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
    }

    .search-button {
        position: absolute;
        right: 0.5rem;
        top: 50%;
        transform: translateY(-50%);
        background-color: var(--accent-color);
        color: white;
        border: none;
        border-radius: 50%;
        width: 2.5rem;
        height: 2.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .search-button:hover {
        background-color: #d62839;
    }

    /* Responsive Adjustments */
    @media (max-width: 767px) {
        .hero-title {
            font-size: 2.5rem;
        }

        .hero-subtitle {
            font-size: 1rem;
            padding: 0 1rem;
        }

        .search-container {
            width: 90%;
        }
    }

    .gallery-header {
        text-align: center;
        margin: 2rem 0;
        color: var(--primary-color);
        position: relative;
        padding-bottom: 0.5rem;
    }

    .gallery-header:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background-color: var(--accent-color);
    }

    .gallery-container {
        padding: 1.5rem 0;
    }

    .gallery-card {
        border: none;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: var(--card-shadow);
        transition: transform var(--transition-speed), box-shadow var(--transition-speed);
        margin-bottom: 1rem;
        background-color: var(--white);
        height: 100%;
        position: relative;
    }

    .gallery-card:hover {
        transform: var(--hover-transform);
        box-shadow: 0 8px 16px rgba(29, 53, 87, 0.25);
    }

    .gallery-img-container {
        position: relative;
        overflow: hidden;
        height: 250px;
        width: 100%;
        border-radius: 8px;
    }

    .gallery-img {
        height: 100%;
        width: 100%;
        object-fit: cover;
        transition: transform var(--transition-speed);
    }

    .gallery-card:hover .gallery-img {
        transform: scale(1.1);
    }

    /* Image overlay with name and download button */
    .img-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0) 40%, rgba(0, 0, 0, 0) 60%, rgba(0, 0, 0, 0.6) 100%);
        transition: background var(--transition-speed);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 15px;
        border-radius: 8px;
    }

    .gallery-card:hover .img-overlay {
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.7) 0%, rgba(0, 0, 0, 0.2) 40%, rgba(0, 0, 0, 0.2) 60%, rgba(0, 0, 0, 0.7) 100%);
    }

    .card-title {
        font-weight: 600;
        color: white;
        font-size: 1.2rem;
        max-width: 80%;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7);
        margin: 0;
        align-self: flex-start;
        position: absolute;
        bottom: 15px;
        left: 15px;
        padding-bottom: 20px;
    }


    .source-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        font-size: 0.75rem;
        font-weight: 500;
        border-radius: 20px;
        background-color: var(--secondary-color);
        color: var(--white);
        margin-bottom: 0.5rem;
        position: absolute;
        top: 15px;
        left: 15px;
    }

    .download-btn {
        position: absolute;
        top: 15px;
        right: 15px;
        width: 40px;
        height: 40px;
        background-color: var(--primary-color);
        color: var(--white);
        border: none;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color var(--transition-speed);
        text-decoration: none;
        font-size: 1rem;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        z-index: 2;
    }

    .download-btn:hover {
        background-color: var(--accent-color);
        color: var(--white);
        text-decoration: none;
    }

    .no-images {
        text-align: center;
        padding: 3rem;
        background-color: var(--white);
        border-radius: 8px;
        box-shadow: var(--card-shadow);
    }

    .quick-view {
        background-color: var(--white);
        color: var(--primary-color);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all var(--transition-speed);
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        opacity: 0;
        z-index: 2;
    }

    .gallery-card:hover .quick-view {
        opacity: 1;
    }

    .quick-view:hover {
        background-color: var(--accent-color);
        color: var(--white);
    }

    /* Filter buttons */
    .filter-buttons {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 1.5rem;
    }

    .filter-btn {
        padding: 0.4rem 0.8rem;
        border: 1px solid var(--primary-color);
        border-radius: 20px;
        background-color: transparent;
        color: var(--primary-color);
        transition: all var(--transition-speed);
        cursor: pointer;
        font-weight: 500;
        font-size: 0.8rem;
    }

    .filter-btn:hover,
    .filter-btn.active {
        background-color: var(--primary-color);
        color: var(--white);
    }

    /* Search bar styles */
    .search-container {
        margin-bottom: 1.5rem;
    }

    .search-box {
        position: relative;
        max-width: 500px;
        margin: 0 auto;
    }

    .search-input {
        width: 100%;
        padding: 0.75rem 1rem 0.75rem 3rem;
        border: 1px solid var(--secondary-color);
        border-radius: 30px;
        font-size: 0.95rem;
        color: var(--primary-color);
        transition: all var(--transition-speed);
        box-shadow: 0 2px 5px rgba(29, 53, 87, 0.1);
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 2px 10px rgba(29, 53, 87, 0.2);
    }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--secondary-color);
    }

    /* Animation for loading cards */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in {
        animation: fadeIn 0.5s ease forwards;
    }

    /* Set up the grid for 4 items per row */
    .row {
        display: flex;
        flex-wrap: wrap;
        margin-right: -10px;
        margin-left: -10px;
    }

    .col-gallery {
        flex: 0 0 25%;
        max-width: 25%;
        padding: 0 10px;
        box-sizing: border-box;
    }

    /* Responsive adjustments */
    @media (max-width: 1199px) {
        .col-gallery {
            flex: 0 0 25%;
            max-width: 25%;
        }
    }

    @media (max-width: 991px) {
        .col-gallery {
            flex: 0 0 33.333%;
            max-width: 33.333%;
        }
    }

    @media (max-width: 767px) {
        .col-gallery {
            flex: 0 0 50%;
            max-width: 50%;
        }
    }

    @media (max-width: 575px) {
        .col-gallery {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }

    /* No results message */
    .no-results {
        text-align: center;
        padding: 2rem;
        background-color: var(--white);
        border-radius: 8px;
        box-shadow: var(--card-shadow);
        margin: 1rem auto;
        max-width: 500px;
    }
    </style>
</head>

<body>
    <!-- Hero Header Section -->
    <header class="hero-header">
        <div class="container">
            <h1 class="hero-title">Heritage Hub Gallery</h1>
            <p class="hero-subtitle">Explore cultural artifacts and traditional imagery from different regions and find
                your new favorite cultural treasures</p>
            <!-- Search bar -->
            <div class="search-container">
                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="gallery-search" class="search-input"
                        placeholder="Search images by name or category...">
                </div>
            </div>

        </div>
    </header>



    <div class="row" id="gallery-grid">
        <?php if (count($gallery) > 0): ?>
        <?php 
                $delay = 0.05;
                foreach ($gallery as $index => $item): 
                    $fileName = basename($item['image_path']);
                ?>
        <div class="col-gallery gallery-item fade-in" data-category="<?php echo htmlspecialchars($item['source']); ?>"
            data-name="<?php echo htmlspecialchars($item['name']); ?>"
            style="animation-delay: <?php echo $delay * ($index % 8); ?>s">
            <div class="gallery-card">
                <div class="gallery-img-container">
                    <img src="<?php echo htmlspecialchars($item['image_path']); ?>" class="gallery-img"
                        alt="<?php echo htmlspecialchars($item['name']); ?>">
                    <div class="img-overlay">
                        <a href="<?php echo htmlspecialchars($item['image_path']); ?>" class="quick-view"
                            title="Quick View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <h5 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                    </div>
                    <a href="<?php echo htmlspecialchars($item['image_path']); ?>" class="download-btn"
                        download="<?php echo htmlspecialchars($fileName); ?>" title="Download">
                        <i class="fas fa-download"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <div id="no-results" class="no-results" style="display: none;">
            <i class="fas fa-search fa-3x mb-3" style="color: var(--primary-color);"></i>
            <h3>No Matching Images</h3>
            <p>No images match your search criteria. Try different keywords or clear the search.</p>
        </div>
        <?php else: ?>
        <div class="col-12">
            <div class="no-images">
                <i class="fas fa-images fa-3x mb-3" style="color: var(--primary-color);"></i>
                <h3>No Gallery Images Found</h3>
                <p>There are currently no images available in the Heritage Hub gallery collection.</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
    </div>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const galleryItems = document.querySelectorAll('.gallery-item');
        const searchInput = document.getElementById('gallery-search');
        const noResults = document.getElementById('no-results');

        let activeFilter = 'all';
        let searchTerm = '';

        // Filter functionality
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all buttons
                filterButtons.forEach(btn => btn.classList.remove('active'));

                // Add active class to clicked button
                this.classList.add('active');

                activeFilter = this.getAttribute('data-filter');

                applyFilters();
            });
        });

        // Search functionality
        searchInput.addEventListener('input', function() {
            searchTerm = this.value.toLowerCase().trim();
            applyFilters();
        });

        // Apply both filters and search
        function applyFilters() {
            let visibleCount = 0;

            galleryItems.forEach(item => {
                const category = item.getAttribute('data-category');
                const name = item.getAttribute('data-name').toLowerCase();

                // Check if item matches both filter and search criteria
                const matchesFilter = activeFilter === 'all' || category === activeFilter;
                const matchesSearch = searchTerm === '' ||
                    name.includes(searchTerm) ||
                    category.toLowerCase().includes(searchTerm);

                if (matchesFilter && matchesSearch) {
                    item.style.display = 'block';
                    visibleCount++;

                    // Re-apply animation
                    item.classList.remove('fade-in');
                    void item.offsetWidth; // Trigger reflow
                    item.classList.add('fade-in');
                } else {
                    item.style.display = 'none';
                }
            });

            // Show/hide no results message
            if (visibleCount === 0) {
                noResults.style.display = 'block';
            } else {
                noResults.style.display = 'none';
            }
        }

        // Enable image preview functionality
        const quickViewLinks = document.querySelectorAll('.quick-view');
        quickViewLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const imgSrc = this.getAttribute('href');

                // Create modal for image preview
                const modal = document.createElement('div');
                modal.style.position = 'fixed';
                modal.style.top = '0';
                modal.style.left = '0';
                modal.style.width = '100%';
                modal.style.height = '100%';
                modal.style.backgroundColor = 'rgba(0,0,0,0.9)';
                modal.style.display = 'flex';
                modal.style.alignItems = 'center';
                modal.style.justifyContent = 'center';
                modal.style.zIndex = '9999';
                modal.style.cursor = 'pointer';

                const img = document.createElement('img');
                img.src = imgSrc;
                img.style.maxWidth = '90%';
                img.style.maxHeight = '90%';
                img.style.objectFit = 'contain';

                modal.appendChild(img);
                document.body.appendChild(modal);

                modal.addEventListener('click', function() {
                    document.body.removeChild(modal);
                });
            });
        });
    });
    </script>
</body>

</html>