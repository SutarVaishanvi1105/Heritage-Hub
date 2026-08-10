<?php
require_once 'config.php';
session_start();

// Redirect if user is already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: homePage.php');
    exit;
}

$error_message = '';
$success_message = '';
// Admin code should be stored in config.php or database in a secure way
// For demonstration we're using a hardcoded value, but you should replace this
$admin_code = "@dmin!@#"; // You should store this securely in your database or config file

// Process the registration form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = isset($_POST['role']) ? $_POST['role'] : 'user';
    $admin_code_input = isset($_POST['admin_code']) ? trim($_POST['admin_code']) : '';
    
    // Basic validation
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error_message = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error_message = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirm_password) {
        $error_message = 'Passwords do not match.';
    } elseif ($role === 'admin' && $admin_code_input !== $admin_code) {
        $error_message = 'Invalid admin code. Please enter the correct code or select the user role.';
    } else {
        try {
            // Connect to database
            $pdo = new PDO("mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Check if username or email already exists
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            $existing_user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($existing_user) {
                if ($existing_user['email'] === $email) {
                    $error_message = 'Email already exists. Please use a different email or login.';
                } else {
                    $error_message = 'Username already taken. Please choose a different username.';
                }
            } else {
                // Hash the password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert the new user with role
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role, created_at, last_login, profile_image) 
                                      VALUES (?, ?, ?, ?, NOW(), NOW(), 'assets/images/users/default-avatar.png')");
                $stmt->execute([$username, $email, $hashed_password, $role]);
                
                // Redirect to login page with success message
                header('Location: login.php?registered=1');
                exit;
            }
        } catch (PDOException $e) {
            $error_message = 'Database error: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Heritage Hub</title>

    <!-- Fonts & Icons -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700;900&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
    :root {
        --primary: #e63946;
        --secondary: #457b9d;
        --dark: #1d3557;
        --light: #f1faee;
        --accent: #a8dadc;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--light);
        color: var(--dark);
    }

    h1, h2, h3, h4, h5, h6 {
        font-family: 'Playfair Display', serif;
    }

    .navbar {
        background-color: rgba(255, 255, 255, 0.95);
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        padding: 1rem 2rem;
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

    .page-header {
        background-color: var(--dark);
        color: white;
        padding: 100px 0 50px;
        position: relative;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url('assets/images/pattern.png');
        opacity: 0.1;
    }

    .page-title {
        font-size: 2.5rem;
        position: relative;
        margin-bottom: 10px;
    }

    .breadcrumb {
        background-color: transparent;
        margin: 0;
        padding: 0;
    }

    .breadcrumb-item a {
        color: var(--accent);
        text-decoration: none;
    }

    .breadcrumb-item.active {
        color: white;
    }

    .auth-container {
        padding: 80px 0;
    }

    .auth-box {
        background-color: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        padding: 50px;
        margin-bottom: 30px;
    }

    .auth-title {
        font-size: 2rem;
        margin-bottom: 30px;
        position: relative;
        padding-bottom: 15px;
    }

    .auth-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 3px;
        background-color: var(--primary);
    }

    .form-control {
        border-radius: 50px;
        padding: 12px 20px;
        border: 1px solid #ddd;
        margin-bottom: 20px;
    }

    .form-control:focus {
        border-color: var(--secondary);
        box-shadow: 0 0 0 0.2rem rgba(69, 123, 157, 0.25);
    }

    .input-group {
        position: relative;
    }

    .input-icon {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        right: 20px;
        color: #aaa;
        z-index: 10;
    }

    .btn-primary {
        background-color: var(--primary);
        border-color: var(--primary);
        border-radius: 50px;
        padding: 12px 30px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #d62f3c;
        border-color: #d62f3c;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(230, 57, 70, 0.3);
    }

    .btn-outline-secondary {
        border-color: var(--secondary);
        color: var(--secondary);
        border-radius: 50px;
        padding: 12px 30px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-outline-secondary:hover {
        background-color: var(--secondary);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(69, 123, 157, 0.3);
    }

    .alert {
        border-radius: 10px;
        padding: 15px 20px;
        margin-bottom: 25px;
    }

    .toggle-password {
        cursor: pointer;
    }

    .auth-footer {
        margin-top: 30px;
        text-align: center;
        color: #666;
    }

    .auth-footer a {
        color: var(--secondary);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s ease;
    }

    .auth-footer a:hover {
        color: var(--primary);
    }

    .auth-features {
        margin-top: 60px;
    }

    .feature-icon {
        font-size: 2rem;
        color: var(--primary);
        margin-bottom: 15px;
    }

    .feature-title {
        font-size: 1.2rem;
        margin-bottom: 10px;
    }

    .feature-text {
        color: #666;
    }

    .form-check-input:checked {
        background-color: var(--primary);
        border-color: var(--primary);
    }

    .admin-code-container {
        display: none;
        margin-top: -10px;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }

    @media (max-width: 767px) {
        .auth-box {
            padding: 30px;
        }
    }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="homePage.php">Heritage Hub</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="homePage.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="login.php">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <header class="page-header">
        <div class="container">
            <h1 class="page-title" data-aos="fade-up">Create an Account</h1>
            <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="100">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="homePage.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Register</li>
                </ol>
            </nav>
        </div>
    </header>

    <!-- Register Section -->
    <section class="auth-container">
        <div class="container">
            <div class="row">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="auth-box">
                        <h2 class="auth-title">Join Our Community</h2>

                        <?php if ($error_message): ?>
                        <div class="alert alert-danger" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error_message; ?>
                        </div>
                        <?php endif; ?>

                        <form action="register.php" method="post">
                            <div class="input-group">
                                <input type="text" class="form-control" name="username" placeholder="Username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                                <div class="input-icon">
                                    <i class="fas fa-user"></i>
                                </div>
                            </div>

                            <div class="input-group">
                                <input type="email" class="form-control" name="email" placeholder="Email Address" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                                <div class="input-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                            </div>

                            <div class="input-group">
                                <input type="password" class="form-control" name="password" id="password" placeholder="Password">
                                <div class="input-icon toggle-password" data-target="password">
                                    <i class="fas fa-eye-slash"></i>
                                </div>
                            </div>

                            <div class="input-group">
                                <input type="password" class="form-control" name="confirm_password" id="confirm_password" placeholder="Confirm Password">
                                <div class="input-icon toggle-password" data-target="confirm_password">
                                    <i class="fas fa-eye-slash"></i>
                                </div>
                            </div>

                            <!-- Role Selection
                            <div class="mb-4">
                                <label class="form-label">Choose your role:</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="role" id="roleUser" value="user" checked>
                                    <label class="form-check-label" for="roleUser">
                                        User
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="role" id="roleAdmin" value="admin">
                                    <label class="form-check-label" for="roleAdmin">
                                        Admin
                                    </label>
                                </div>
                            </div> -->

                            <!-- Admin Code (shown only when Admin role is selected) -->
                            <!-- <div id="adminCodeContainer" class="admin-code-container">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="admin_code" id="adminCode" placeholder="Enter Admin Access Code">
                                    <div class="input-icon">
                                        <i class="fas fa-key"></i>
                                    </div>
                                </div>
                                <small class="text-muted">An admin code is required to register as an administrator.</small>
                            </div> -->

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">Register</button>
                            </div>

                            <div class="auth-footer">
                                Already have an account? <a href="login.php">Login here</a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-left">
                    <div class="auth-features">
                        <div class="row">
                            <div class="col-md-6 text-center mb-4">
                                <div class="feature-icon">
                                    <i class="fas fa-search"></i>
                                </div>
                                <h3 class="feature-title">Discover Artifacts</h3>
                                <p class="feature-text">Explore a vast collection of historical artifacts from around the world.</p>
                            </div>
                            <div class="col-md-6 text-center mb-4">
                                <div class="feature-icon">
                                    <i class="fas fa-bookmark"></i>
                                </div>
                                <h3 class="feature-title">Save Favorites</h3>
                                <p class="feature-text">Create your own collection of favorite artifacts and historical items.</p>
                            </div>
                            <div class="col-md-6 text-center mb-4">
                                <div class="feature-icon">
                                    <i class="fas fa-user-edit"></i>
                                </div>
                                <h3 class="feature-title">Contribute</h3>
                                <p class="feature-text">Share your knowledge and contribute to our growing database.</p>
                            </div>
                            <div class="col-md-6 text-center mb-4">
                                <div class="feature-icon">
                                    <i class="fas fa-comments"></i>
                                </div>
                                <h3 class="feature-title">Join Discussions</h3>
                                <p class="feature-text">Participate in discussions about historical artifacts and events.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="text-uppercase mb-4">Heritage Hub</h5>
                    <p>Preserving our collective history through digital archiving and community engagement.</p>
                    <div class="social-icons mt-4">
                        <a href="#" class="text-light me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-md-2 mb-4 mb-md-0">
                    <h5 class="text-uppercase mb-4">Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="homePage.php" class="text-light text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="about.php" class="text-light text-decoration-none">About</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4 mb-md-0">
                    <h5 class="text-uppercase mb-4">Contact</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> 123 Heritage Street, Raigad, India</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i> +91 9876543210</li>
                        <li><i class="fas fa-envelope me-2"></i> info@heritagehub.com</li>
                    </ul>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12 text-center">
                    <p class="mb-0">© 2025 Heritage Hub. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true
        });

        // Toggle password visibility
        document.querySelectorAll('.toggle-password').forEach(function(toggle) {
            toggle.addEventListener('click', function() {
                const target = this.getAttribute('data-target');
                const input = document.getElementById(target);
                const icon = this.querySelector('i');
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                }
            });
        });

        // Show/hide admin code field based on role selection
        document.getElementById('roleUser').addEventListener('change', function() {
            document.getElementById('adminCodeContainer').style.display = 'none';
        });

        document.getElementById('roleAdmin').addEventListener('change', function() {
            document.getElementById('adminCodeContainer').style.display = 'block';
        });
    </script>
</body>

</html>