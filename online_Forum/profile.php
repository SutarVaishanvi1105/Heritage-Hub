<?php

include "partials/db_connect.php"; // Database connection
include 'partials/_header.php';

if (!isset($_SESSION['useremail'])) {
  echo "<p class='text-danger text-center'>Error: You are not logged in.</p>";
  exit;
}

$useremail = $_SESSION['useremail'];
// Fetch user details securely
$useremail = $_SESSION['useremail'];
$sql = "SELECT * FROM `iforum_login` WHERE user_email = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $useremail);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
    .profile-container {
        max-width: 600px;
        margin: 50px auto;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    }

    .profile-picture {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
    }

    .profile-header {
        text-align: center;
        margin-bottom: 20px;
    }

    .profile-picture-initial {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background-color: #007bff; 
    color: white;
    font-size: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    text-transform: uppercase;
    margin: 0 auto 10px;
  }

    </style>
</head>

<body>

    <div class="container">
        <div class="profile-container">
            <div class="profile-header">
                <?php
                  $initial = strtoupper(substr($user['user_Email'], 0, 1)); // Get first letter of username
                ?>
                <div class="profile-picture-initial"><?php echo $initial; ?></div>                
                <p class="text-muted"><?php echo htmlspecialchars($user['user_Email']); ?></p>
            </div>

            <hr>

            <div>
                <p><strong>Username:</strong> <?php echo htmlspecialchars($user['user_Email']); ?></p>
                <p><strong>Registered on:</strong> <?php echo date("F j, Y", strtotime($user['timestamp'])); ?></p>
            </div>

            <hr>

            <div class="text-center">
                <a href="edit_profile.php" class="btn btn-primary"><i class="fas fa-edit"></i> Edit Profile</a>
                <a href="partials/logoutmodal.php" class="btn btn-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>

    <?php include 'partials/_footer.php'; ?>

</body>

</html>