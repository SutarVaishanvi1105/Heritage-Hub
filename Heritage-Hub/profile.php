<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user info
$userId = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
if (!$stmt) {
    die("Error preparing statement: " . $conn->error);
}
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle password change
$passwordSuccessMessage = '';
$passwordErrorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];
    
    // Validate inputs
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        $passwordErrorMessage = "All password fields are required";
    } else if ($newPassword !== $confirmPassword) {
        $passwordErrorMessage = "New passwords do not match";
    } else if (strlen($newPassword) < 8) {
        $passwordErrorMessage = "New password must be at least 8 characters long";
    } else {
        // Check current password - Fixed bug in verification
        $checkPasswordStmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        if (!$checkPasswordStmt) {
            die("Error preparing statement: " . $conn->error);
        }
        $checkPasswordStmt->bind_param("i", $userId);
        $checkPasswordStmt->execute();
        $passwordResult = $checkPasswordStmt->get_result();
        $userPassword = $passwordResult->fetch_assoc();
        
        if (!$userPassword || !password_verify($currentPassword, $userPassword['password'])) {
            $passwordErrorMessage = "Current password is incorrect";
        } else {
            // Hash new password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            // Update password
            $updatePasswordStmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            if (!$updatePasswordStmt) {
                die("Error preparing statement: " . $conn->error);
            }
            $updatePasswordStmt->bind_param("si", $hashedPassword, $userId);
            
            if ($updatePasswordStmt->execute()) {
                $passwordSuccessMessage = "Password changed successfully!";
            } else {
                $passwordErrorMessage = "Error changing password: " . $conn->error;
            }
        }
    }
}

// Handle profile update
$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $bio = trim($_POST['bio']);
    
    // Validate inputs
    if (empty($username) || empty($email)) {
        $errorMessage = "Username and email are required fields";
    } else {
        // Check if username exists for another user
        $checkUsername = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        if (!$checkUsername) {
            die("Error preparing statement: " . $conn->error);
        }
        $checkUsername->bind_param("si", $username, $userId);
        $checkUsername->execute();
        $existingUsername = $checkUsername->get_result();
        
        // Check if email exists for another user
        $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        if (!$checkEmail) {
            die("Error preparing statement: " . $conn->error);
        }
        $checkEmail->bind_param("si", $email, $userId);
        $checkEmail->execute();
        $existingEmail = $checkEmail->get_result();
        
        if ($existingUsername->num_rows > 0) {
            $errorMessage = "Username already in use by another account";
        } else if ($existingEmail->num_rows > 0) {
            $errorMessage = "Email already in use by another account";
        } else {
            // Update profile
            $updateStmt = $conn->prepare("UPDATE users SET username = ?, email = ?, bio = ? WHERE id = ?");
            if (!$updateStmt) {
                die("Error preparing statement: " . $conn->error);
            }
            $updateStmt->bind_param("sssi", $username, $email, $bio, $userId);
            
            if ($updateStmt->execute()) {
                $successMessage = "Profile updated successfully!";
                // Refresh user data
                $stmt->execute();
                $result = $stmt->get_result();
                $user = $result->fetch_assoc();
            } else {
                $errorMessage = "Error updating profile: " . $conn->error;
            }
        }
    }
}

// Get user's saved attractions
$savedAttractionsStmt = $conn->prepare("SELECT a.* FROM attractions a 
                                      JOIN saved_attractions sa ON a.id = sa.attraction_id 
                                      WHERE sa.user_id = ?");
if (!$savedAttractionsStmt) {
    die("Error preparing statement: " . $conn->error);
}
$savedAttractionsStmt->bind_param("i", $userId);
$savedAttractionsStmt->execute();
$savedAttractionsResult = $savedAttractionsStmt->get_result();
$savedAttractions = [];
while ($row = $savedAttractionsResult->fetch_assoc()) {
    $savedAttractions[] = $row;
}

// Get user's registered events
$registeredEventsStmt = $conn->prepare("SELECT e.* FROM cultural_events e 
                                      JOIN saved_events se ON e.id = se.event_id 
                                      WHERE se.user_id = ?");
if (!$registeredEventsStmt) {
    die("Error preparing statement: " . $conn->error);
}
$registeredEventsStmt->bind_param("i", $userId);
$registeredEventsStmt->execute();
$registeredEventsResult = $registeredEventsStmt->get_result();
$registeredEvents = [];
while ($row = $registeredEventsResult->fetch_assoc()) {
    $registeredEvents[] = $row;
}


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Heritage Hub</title>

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

    body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--light);
        color: var(--dark);
        padding-top: 80px;
    }

    .navbar {
        background-color: rgba(255, 255, 255, 0.95);
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        padding: 1rem 2rem;
        position: fixed;
        width: 100%;
        z-index: 1000;
        top: 0;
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

    .profile-header {
        background-color: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
    }

    .profile-img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid var(--light);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .profile-content h1 {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 10px;
    }

    .profile-content p {
        color: #777;
        margin-bottom: 5px;
    }

    .profile-tabs {
        background-color: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    }

    .nav-tabs {
        border-bottom: 2px solid var(--light);
        margin-bottom: 25px;
    }

    .nav-tabs .nav-link {
        border: none;
        color: #777;
        font-weight: 600;
        padding: 10px 20px;
        margin-right: 10px;
        border-radius: 0;
        transition: all 0.3s ease;
    }

    .nav-tabs .nav-link:hover {
        color: var(--primary);
    }

    .nav-tabs .nav-link.active {
        color: var(--primary);
        background-color: transparent;
        border-bottom: 2px solid var(--primary);
    }

    .tab-pane {
        padding: 10px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-control {
        padding: 12px 15px;
        border-radius: 8px;
        border: 1px solid #ddd;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 0.2rem rgba(230, 57, 70, 0.25);
    }

    .btn-primary {
        background-color: var(--primary);
        border-color: var(--primary);
        padding: 10px 25px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #c1121f;
        border-color: #c1121f;
        transform: translateY(-2px);
    }

    .alert {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .attraction-card,
    .event-card {
        background-color: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }

    .attraction-card:hover,
    .event-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .attraction-img,
    .event-img {
        width: 100%;
        height: 180px;
        object-fit: cover;
    }

    .event-img {
        height: 100%;
        object-fit: cover;
    }

    .attraction-info,
    .event-info {
        padding: 20px;
    }

    .attraction-info h5,
    .event-info h5 {
        font-weight: 600;
        margin-bottom: 10px;
        color: var(--dark);
    }

    .attraction-info p,
    .event-info p {
        color: #777;
        font-size: 0.9rem;
        margin-bottom: 15px;
    }

    .badge {
        padding: 6px 12px;
        border-radius: 30px;
        font-weight: 500;
        font-size: 0.8rem;
    }

    .badge-primary {
        background-color: var(--primary);
        color: white;
    }

    .badge-secondary {
        background-color: var(--secondary);
        color: white;
    }

    .status-indicator {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 30px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .status-active {
        background-color: #4CAF50;
        color: white;
    }

    .status-inactive {
        background-color: #FFC107;
        color: white;
    }

    .status-banned {
        background-color: #F44336;
        color: white;
    }

    .bio-textarea {
        min-height: 120px;
        resize: vertical;
    }

    footer {
        background-color: var(--dark);
        color: white;
        padding: 80px 0 30px;
        margin-top: 50px;
    }

    @media (max-width: 768px) {
        .profile-header {
            text-align: center;
        }

        .profile-img {
            margin-bottom: 20px;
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
                        <a class="nav-link" href="games.php">Traditional Atttires</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="events.php">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="profile.php">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Profile Content -->
    <div class="container mt-5">
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="row align-items-center">
                <div class="col-md-2 text-center">
                    <img src="<?php echo htmlspecialchars($user['profile_image']); ?>" alt="Profile Image"
                        class="profile-img">
                </div>
                <div class="col-md-10 profile-content">
                    <h1><?php echo htmlspecialchars($user['username']); ?></h1>
                    <p><i class="fas fa-envelope me-2"></i> <?php echo htmlspecialchars($user['email']); ?></p>
                    <p><i class="fas fa-calendar me-2"></i> Joined:
                        <?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
                    <p><i class="fas fa-clock me-2"></i> Last Login:
                        <?php echo date('F j, Y H:i', strtotime($user['last_login'])); ?></p>
                    <div class="mt-2">
                        <span class="status-indicator <?php echo 'status-' . $user['status']; ?>">
                            <?php echo ucfirst($user['status']); ?>
                        </span>
                        <?php if(isset($user['role']) && $user['role'] == 'admin'): ?>
                        <span class="badge bg-dark ms-2">Administrator</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Tabs -->
        <div class="profile-tabs">
            <ul class="nav nav-tabs" id="profileTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="edit-tab" data-bs-toggle="tab" data-bs-target="#edit"
                        type="button" role="tab">Edit Profile</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="attractions-tab" data-bs-toggle="tab" data-bs-target="#attractions"
                        type="button" role="tab">Saved Attractions</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="events-tab" data-bs-toggle="tab"
                        data-bs-target="#events" type="button" role="tab">Registered Events</button>
                </li>
            </ul>

            <div class="tab-content" id="profileTabsContent">
                <!-- Edit Profile Tab -->
                <div class="tab-pane fade show active" id="edit" role="tabpanel" aria-labelledby="edit-tab">
                    <?php if(!empty($successMessage)): ?>
                    <div class="alert alert-success" role="alert">
                        <?php echo $successMessage; ?>
                    </div>
                    <?php endif; ?>

                    <?php if(!empty($errorMessage)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $errorMessage; ?>
                    </div>
                    <?php endif; ?>

                    <form method="post" action="profile.php">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="username">Username</label>
                                    <input type="text" class="form-control" id="username" name="username"
                                        value="<?php echo htmlspecialchars($user['username']); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="bio">Bio</label>
                            <textarea class="form-control bio-textarea" id="bio"
                                name="bio"><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                            <small class="form-text text-muted">Tell us about yourself and your interests.</small>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <h5>Change Password</h5>
                    <?php if(!empty($passwordSuccessMessage)): ?>
                    <div class="alert alert-success" role="alert">
                        <i class="fas fa-check-circle me-2"></i> <?php echo $passwordSuccessMessage; ?>
                    </div>
                    <?php endif; ?>

                    <?php if(!empty($passwordErrorMessage)): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> <?php echo $passwordErrorMessage; ?>
                    </div>
                    <?php endif; ?>

                    <form method="post" action="profile.php">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="current_password">Current Password</label>
                                    <input type="password" class="form-control" id="current_password"
                                        name="current_password" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="new_password">New Password</label>
                                    <input type="password" class="form-control" id="new_password" name="new_password"
                                        required>
                                    <small class="form-text text-muted">At least 8 characters</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="confirm_password">Confirm New Password</label>
                                    <input type="password" class="form-control" id="confirm_password"
                                        name="confirm_password" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" name="change_password" class="btn btn-primary">Change
                                Password</button>
                        </div>
                    </form>
                </div>

                <!-- Saved Attractions Tab -->
                <div class="tab-pane fade" id="attractions" role="tabpanel" aria-labelledby="attractions-tab">
                    <div class="row">
                        <?php if (count($savedAttractions) > 0): ?>
                        <?php foreach ($savedAttractions as $attraction): ?>
                        <div class="col-md-4">
                            <div class="attraction-card">
                                <img src="<?php echo !empty($attraction['image_path']) ? htmlspecialchars($attraction['image_path']) : 'images/attractions/default.jpg'; ?>"
                                    alt="<?php echo htmlspecialchars($attraction['name']); ?>" class="attraction-img">
                                <div class="attraction-info">
                                    <h5><?php echo htmlspecialchars($attraction['name']); ?></h5>
                                    <p><i
                                            class="fas fa-map-marker-alt me-2"></i><?php echo htmlspecialchars($attraction['location']); ?>
                                    </p>
                                    <p><?php echo substr(htmlspecialchars($attraction['description']), 0, 100); ?>...
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span
                                            class="badge badge-primary"><?php echo htmlspecialchars($attraction['category']); ?></span>
                                        <a href="attraction-details.php?id=<?php echo $attraction['id']; ?>"
                                            class="btn btn-sm btn-outline-primary">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <div class="col-12 text-center">
                            <p>You haven't saved any attractions yet.</p>
                            <a href="attractions.php" class="btn btn-primary">Explore Attractions</a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Registered Events Tab -->
                <div class="tab-pane fade" id="events" role="tabpanel" aria-labelledby="events-tab">
                    <div class="row">
                        <?php if (isset($registeredEvents) && count($registeredEvents) > 0): ?>
                        <?php foreach ($registeredEvents as $event): ?>
                        <div class="col-md-6">
                            <div class="event-card">
                                <div class="row g-0">
                                    <div class="col-md-4">
                                        <img src="<?php echo !empty($event['image_path']) ? htmlspecialchars($event['image_path']) : 'images/events/default-event.jpg'; ?>"
                                            class="event-img" alt="<?php echo htmlspecialchars($event['name']); ?>">
                                    </div>
                                    <div class="col-md-8">
                                        <div class="event-info">
                                            <h5><?php echo htmlspecialchars($event['name']); ?></h5>
                                            <p><i
                                                    class="far fa-calendar-alt me-2"></i><?php echo date('M j, Y', strtotime($event['start_date'])); ?>
                                            </p>
                                            <p><i
                                                    class="fas fa-map-marker-alt me-2"></i><?php echo htmlspecialchars($event['location']); ?>
                                            </p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span
                                                    class="badge <?php echo strtotime($event['end_date']) < time() ? 'bg-secondary' : 'bg-primary'; ?>">
                                                    <?php echo strtotime($event['end_date']) < time() ? 'Completed' : 'Upcoming'; ?>
                                                </span>
                                                <a href="event-details.php?id=<?php echo $event['id']; ?>"
                                                    class="btn btn-sm btn-outline-primary">View Details</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <div class="col-12 text-center">
                            <p>You haven't registered for any events yet.</p>
                            <a href="events.php" class="btn btn-primary">Explore Events</a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p>&copy; 2025 Heritage Hub. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>