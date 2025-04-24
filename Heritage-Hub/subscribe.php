<?php
// subscribe.php - Handles newsletter subscription
require_once 'config.php';

// Function to add a new subscriber
function addSubscriber($email) {
    global $conn;
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Invalid email format'];
    }
    
    // Check if email already exists
    $sql = "SELECT id FROM subscribers WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        return ['success' => false, 'message' => 'Email already subscribed'];
    }
    
    // Insert new subscriber
    $sql = "INSERT INTO subscribers (email) VALUES (?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    
    if (mysqli_stmt_execute($stmt)) {
        return ['success' => true, 'message' => 'Subscription successful! Thank you for subscribing.'];
    } else {
        return ['success' => false, 'message' => 'Something went wrong. Please try again later.'];
    }
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    
    $result = addSubscriber($email);
    
    header('Content-Type: application/json');
    echo json_encode($result);
}
?>