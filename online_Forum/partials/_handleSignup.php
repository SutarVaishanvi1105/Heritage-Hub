<?php
session_start(); // Start session at the beginning

$showError = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include "db_connect.php";

    $user_email = trim($_POST['SignupUserName']); 
    $user_password = trim($_POST['signupPassword']);
    $user_confirmPassword = trim($_POST['signupConfirmPassword']);

    // Check if email already exists
    $existsql = "SELECT * FROM `iforum_login` WHERE user_email='$user_email'";
    $result = mysqli_query($conn, $existsql);
    $numRows = mysqli_num_rows($result);

    if ($numRows > 0) {
        $_SESSION['error'] = "Email already in use";  // Store error in session
    } else {
        if ($user_password === $user_confirmPassword) {
            $hash = password_hash($user_password, PASSWORD_BCRYPT);
            $sql = "INSERT INTO `iforum_login` (`user_email`, `user_password`, `timestamp`) 
                    VALUES ('$user_email', '$hash', current_timestamp())";
            $result = mysqli_query($conn, $sql);

            if ($result) {
                $_SESSION['success'] = "Signup successful! You can now log in.";
                header("Location: /php_practice/online_Forum/OForum.php?signupsuccess=true");
                exit();
            } else {
                $_SESSION['error'] = "Database error: " . mysqli_error($conn);
            }
        } else {
            $_SESSION['error'] = "Passwords do not match";
        }
    }
    header("Location: /php_practice/online_Forum/OForum.php?signupsuccess=false&error=$showError");
    exit();
}
?>
