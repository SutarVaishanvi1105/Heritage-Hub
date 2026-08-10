<?php
require_once 'config.php';
session_start();

// Redirect if logged in
if (isset($_SESSION['user_id'])) {
    header('Location: homePage.php');
    exit;
}

$message = '';
$showResetForm = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Step 1: User submits email to request reset
    if (isset($_POST['request_reset'])) {
        $email = trim($_POST['email']);
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows === 1) {
                $_SESSION['reset_email'] = $email;
                $showResetForm = true;  // show password fields
            } else {
                $message = '<div class="alert alert-warning">Email not found.</div>';
            }
        } else {
            $message = '<div class="alert alert-warning">Enter a valid email.</div>';
        }
    }
    // Step 2: User submits new password
    elseif (isset($_POST['submit_new_password'])) {
        $email = $_SESSION['reset_email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';
        if ($password && $password === $confirm) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
            $stmt->bind_param('ss', $hash, $email);
            if ($stmt->execute()) {
                unset($_SESSION['reset_email']);
                $message = '<div class="alert alert-success">Your password has been reset. <a href="login.php">Login now</a></div>';
            } else {
                $message = '<div class="alert alert-danger">Could not update password. Try again later.</div>';
            }
        } else {
            $message = '<div class="alert alert-warning">Passwords do not match.</div>';
            $showResetForm = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password | Heritage Hub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root { --primary: #e63946; --light: #f1faee; --dark: #1d3557; }
    body { background: var(--light); color: var(--dark); padding-top:80px; font-family:Poppins; }
    .auth-box { max-width:400px; margin:auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
    .form-control { margin-bottom:15px; border-radius:50px; padding:10px 20px; }
    .btn-primary { background:var(--primary); border:none; border-radius:50px; padding:10px 20px; }
  </style>
</head>
<body>
  <div class="auth-box">
    <h2 class="text-center mb-4">Reset Password</h2>
    <?php if ($message) echo $message; ?>

    <?php if (!$showResetForm): ?>
      <form method="post">
        <input type="hidden" name="request_reset" value="1">
        <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
        <button type="submit" class="btn btn-primary w-100">Next</button>
      </form>
    <?php else: ?>
      <form method="post">
        <input type="hidden" name="submit_new_password" value="1">
        <input type="password" name="password" class="form-control" placeholder="New Password" required>
        <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>
        <button type="submit" class="btn btn-primary w-100">Reset Password</button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
