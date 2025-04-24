<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];
$successMessage = '';
$errorMessage = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Fetch current password hash from database
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $stmt->bind_result($hashedPassword);
    $stmt->fetch();
    $stmt->close();

    // Validate current password
    if (!password_verify($currentPassword, $hashedPassword)) {
        $errorMessage = "Current password is incorrect.";
    } elseif (strlen($newPassword) < 6) {
        $errorMessage = "New password must be at least 6 characters.";
    } elseif ($newPassword !== $confirmPassword) {
        $errorMessage = "New passwords do not match.";
    } else {
        // Update password
        $newHashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $updateStmt->bind_param("si", $newHashedPassword, $userId);

        if ($updateStmt->execute()) {
            $successMessage = "Password changed successfully!";
        } else {
            $errorMessage = "Failed to update password. Please try again.";
        }

        $updateStmt->close();
    }
}
?>

<!-- HTML Form for Password Change -->
<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <style>
        form { max-width: 400px; margin: auto; padding: 20px; background: #f4f4f4; border-radius: 8px; }
        input[type="password"] { width: 100%; padding: 10px; margin: 10px 0; }
        .message { text-align: center; margin-bottom: 15px; color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Change Password</h2>

    <?php if ($errorMessage): ?>
        <p class="message"><?= htmlspecialchars($errorMessage) ?></p>
    <?php elseif ($successMessage): ?>
        <p class="message success"><?= htmlspecialchars($successMessage) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Current Password</label><br>
        <input type="password" name="current_password" required><br>

        <label>New Password</label><br>
        <input type="password" name="new_password" required><br>

        <label>Confirm New Password</label><br>
        <input type="password" name="confirm_password" required><br>

        <input type="submit" value="Change Password" style="padding: 10px 20px;">
    </form>
</body>
</html>
