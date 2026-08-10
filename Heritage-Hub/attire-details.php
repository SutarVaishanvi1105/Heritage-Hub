<?php
// Include database connection
require_once 'config.php';

// Check if id parameter exists
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: attires.php");
    exit();
}

$attire_id = intval($_GET['id']);

// Prepare a select statement to get attire details
$query = "SELECT id, name, description, image_path, region, created_at FROM traditional_attires WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $attire_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Check if attire exists
if (mysqli_num_rows($result) == 0) {
    header("Location: attires.php");
    exit();
}

$attire = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($attire['name']); ?> - Cultural Attire</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <style>
        /* Enhanced Modern CSS with Animations for Traditional Attire Website */

/* Google Fonts Import */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap');

/* Global Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    color: #2d3436;
    background-color: #ffffff; /* ✅ Pure white background */
    background-attachment: fixed;
    line-height: 1.7;
    min-height: 100vh;
    position: relative;
    overflow-x: hidden;
}


/* Animated background particles */
body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: 
        radial-gradient(circle at 20% 50%, rgba(102, 126, 234, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(118, 75, 162, 0.1) 0%, transparent 50%);
    animation: float 20s ease-in-out infinite;
    pointer-events: none;
    z-index: 0;
}


@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

.container {
    max-width: 1200px;
    padding: 2rem 15px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

/* Enhanced Breadcrumb with glass morphism */
.breadcrumb {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 1rem 1.5rem;
    border-radius: 15px;
    margin-bottom: 2rem;
    box-shadow: 
        0 8px 32px rgba(0, 0, 0, 0.1),
        0 2px 8px rgba(0, 0, 0, 0.05);
    display: flex;
    align-items: center;
    justify-content: flex-start;
    flex-wrap: wrap;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    animation: slideDown 0.6s ease-out;
    border: 1px solid rgba(255, 255, 255, 0.8);
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.breadcrumb:hover {
    box-shadow: 
        0 12px 40px rgba(0, 0, 0, 0.15),
        0 4px 12px rgba(0, 0, 0, 0.08);
    transform: translateY(-2px);
}

.breadcrumb-item {
    display: flex;
    align-items: center;
}

.breadcrumb-item a {
    color: #1e4954;
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    font-weight: 500;
    font-size: 1rem;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    position: relative;
    overflow: hidden;
}

.breadcrumb-item a::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.2), transparent);
    transition: left 0.5s;
}

.breadcrumb-item a:hover::before {
    left: 100%;
}

.breadcrumb-item a:hover {
    color: #ffffff;
    background: linear-gradient(135deg, #1e4954 0%, #3ba1b0 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.breadcrumb-item.active {
    color: #7f8c8d;
    font-weight: 500;
    padding: 0.5rem 1rem;
}

.breadcrumb-item+.breadcrumb-item::before {
    content: "›";
    color: #bdc3c7;
    font-size: 1.4rem;
    font-weight: 600;
    line-height: 1;
    padding: 0 0.5rem;
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

/* Attire Details Content Card */
.row {
    display: flex;
    flex-wrap: wrap;
    margin: 2rem 0;
    gap: 2rem;
    animation: fadeInUp 0.8s ease-out 0.2s both;
    align-items: flex-start;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.col-md-6 {
    flex: 1;
    min-width: 300px;
    max-width: 50%;
}

@media (max-width: 991px) {
    .col-md-6 {
        max-width: 100%;
    }
}

/* Enhanced Image Container */
.image-container {
    position: relative;
    overflow: hidden;
    border-radius: 20px;
    box-shadow: 
        0 20px 60px rgba(0, 0, 0, 0.3),
        0 10px 30px rgba(0, 0, 0, 0.2);
    animation: scaleIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) 0.3s both;
}

@keyframes scaleIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.image-container::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(
        45deg,
        transparent,
        rgba(255, 255, 255, 0.1),
        transparent
    );
    transform: rotate(45deg);
    animation: shine 3s infinite;
}

@keyframes shine {
    0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
    100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
}

.img-fluid.rounded {
    border-radius: 20px;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    max-height: 700px;
    min-height: 500px;
    object-fit: cover;
    width: 100%;
    display: block;
}

.image-container:hover .img-fluid.rounded {
    transform: scale(1.05) rotate(1deg);
}

/* Content Section with Glass Effect */
.content-section {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 2rem;
    border-radius: 20px;
    box-shadow: 
        0 20px 60px rgba(0, 0, 0, 0.2),
        0 10px 30px rgba(0, 0, 0, 0.1);
    animation: fadeInRight 0.8s ease-out 0.4s both;
    border: 1px solid rgba(255, 255, 255, 0.8);
}

@keyframes fadeInRight {
    from {
        opacity: 0;
        transform: translateX(40px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

h1 {
    font-family: 'Playfair Display', serif;
    color: #2d3436;
    margin-bottom: 1.5rem;
    font-weight: 700;
    font-size: 2.5rem;
    position: relative;
    padding-bottom: 1rem;
    background: linear-gradient(135deg, #1e4954 0%, #3ba1b0);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: titleGlow 2s ease-in-out infinite;
}

@keyframes titleGlow {
    0%, 100% { filter: brightness(1); }
    50% { filter: brightness(1.2); }
}

h1:after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, #1e4954, #3ba1b0);
    border-radius: 3px;
    animation: expandWidth 1s ease-out 0.5s both;
}

@keyframes expandWidth {
    from { width: 0; }
    to { width: 80px; }
}

.lead {
    font-size: 1.1rem;
    margin-bottom: 1rem;
    font-weight: 400;
    animation: fadeIn 0.8s ease-out 0.6s both;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.lead strong {
    display: inline-block;
    background: linear-gradient(135deg, #1e4954 0%, #3ba1b0 100%);
    color: white;
    padding: 0.3rem 1rem;
    border-radius: 25px;
    font-size: 0.9rem;
    font-weight: 500;
    margin-right: 0.5rem;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    animation: bounceIn 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55) 0.8s both;
}

@keyframes bounceIn {
    0% {
        opacity: 0;
        transform: scale(0.3);
    }
    50% {
        transform: scale(1.05);
    }
    70% {
        transform: scale(0.9);
    }
    100% {
        opacity: 1;
        transform: scale(1);
    }
}

h3 {
    color: #2d3436;
    margin-top: 2rem;
    margin-bottom: 1rem;
    font-weight: 600;
    font-size: 1.5rem;
    position: relative;
    padding-left: 1rem;
}

h3::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 4px;
    height: 70%;
    background: linear-gradient(180deg, #1e4954, #3ba1b0);
    border-radius: 2px;
    animation: slideInLeft 0.5s ease-out;
}

@keyframes slideInLeft {
    from {
        width: 0;
        opacity: 0;
    }
    to {
        width: 4px;
        opacity: 1;
    }
}

p {
    color: #636e72;
    line-height: 1.9;
    font-weight: 400;
}

.mt-4 p {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    padding: 1.5rem;
    border-radius: 15px;
    box-shadow: 
        inset 0 2px 10px rgba(0, 0, 0, 0.05),
        0 5px 15px rgba(0, 0, 0, 0.05);
    border: 1px solid rgba(102, 126, 234, 0.1);
    transition: all 0.3s ease;
}

.mt-4 p:hover {
    transform: translateX(5px);
    box-shadow: 
        inset 0 2px 10px rgba(0, 0, 0, 0.05),
        0 8px 25px rgba(0, 0, 0, 0.1);
}

/* Enhanced Button */
.btn-secondary {
   background: linear-gradient(135deg, #1e4954 0%, #3ba1b0 100%);
    border: none;
    padding: 1rem 2rem;
    font-weight: 600;
    border-radius: 50px;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    color: white;
    text-decoration: none;
    display: inline-block;
    font-size: 1rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.btn-secondary::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.btn-secondary:hover::before {
    width: 300px;
    height: 300px;
}

.btn-secondary:hover {
    transform: translateY(-3px);
    box-shadow: 
        0 12px 35px rgba(102, 126, 234, 0.4),
        0 6px 15px rgba(118, 75, 162, 0.3);
}

.btn-secondary:active {
    transform: translateY(-1px);
}

/* Floating decoration elements */
.decoration-circle {
    position: fixed;
    border-radius: 50%;
    pointer-events: none;
    opacity: 0.1;
    z-index: 0;
}

.decoration-circle-1 {
    width: 300px;
    height: 300px;
    background: linear-gradient(135deg, #1e4954 0%, #3ba1b0 100%);
    top: -150px;
    right: -150px;
    animation: rotate 20s linear infinite;
}

.decoration-circle-2 {
    width: 200px;
    height: 200px;
    background: linear-gradient(135deg, #1e4954 0%, #3ba1b0 100%);
    bottom: -100px;
    left: -100px;
    animation: rotate 15s linear infinite reverse;
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .row {
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .col-md-6 {
        width: 100%;
    }
    
    h1 {
        font-size: 2rem;
    }
    
    .img-fluid.rounded {
        max-height: 400px;
    }
    
    .breadcrumb {
        padding: 0.75rem 1rem;
    }
    
    .content-section {
        padding: 1.5rem;
    }
    
    .btn-secondary {
        width: 100%;
        text-align: center;
    }
}

/* Scrollbar Styling */
::-webkit-scrollbar {
    width: 10px;
}

::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.1);
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #1e4954 0%, #3ba1b0 100%);
    border-radius: 5px;
}

::-webkit-scrollbar-thumb:hover {
   background: linear-gradient(135deg, #1e4954 0%, #3ba1b0 100%);
}

/* Selection styling */
::selection {
    background: #1e4954;
    color: white;
}

.mt-4 {
    margin-top: 2rem !important;
}
</style>
</head>
<body>
    <!-- Decorative elements -->
    <div class="decoration-circle decoration-circle-1"></div>
    <div class="decoration-circle decoration-circle-2"></div>

    <div class="container mt-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
                <li class="breadcrumb-item"><a href="attires.php">Attires</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($attire['name']); ?></li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-md-6">
                <div class="image-container">
                    <img src="<?php echo htmlspecialchars($attire['image_path']); ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($attire['name']); ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="content-section">
                    <h1><?php echo htmlspecialchars($attire['name']); ?></h1>
                    <p class="lead"><strong>Region:</strong> <?php echo htmlspecialchars($attire['region']); ?></p>                
                    <div class="mt-4">
                        <h3>Description</h3>
                        <p><?php echo nl2br(htmlspecialchars($attire['description'])); ?></p>
                    </div>
                    
                    <div class="mt-4">
                        <a href="attires.php" class="btn btn-secondary">Back to All Attires</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>