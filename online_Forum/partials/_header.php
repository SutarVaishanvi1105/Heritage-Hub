<?php
session_start();
include "partials/db_connect.php"; // Ensure this file contains the $conn connection
$current_page = basename($_SERVER['PHP_SELF']); // Get current page name
echo '
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Heritage-Hub</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    .navbar-brand {
      font-size: 1.8rem;
      font-weight: bold;
      color: #C0C0C0 !important;
      text-shadow: 2px 2px 5px rgba(150, 150, 150, 0.6);
      font-family: "Georgia", serif;
      letter-spacing: 1px;
      transition: 0.3s ease-in-out;
    }
    .navbar-brand:hover {
      color: #FFA500 !important;
      text-shadow: 4px 4px 10px rgba(255, 165, 0, 0.8);
    }
    .nav-link {
      color: #f8f9fa !important;
      font-weight: 500;
      transition: color 0.3s ease-in-out, transform 0.2s;
    }
    .nav-link:hover {
      color: #FFD700 !important;
      transform: scale(1.1);
    }
    .nav-link.active {
      color: #FFA500 !important;
      font-weight: bold;
    }
    .dropdown-menu {
      background-color: #222;
      border: 1px solid #FFD700;
    }
    .dropdown-item {
      color: #f8f9fa;
      transition: background 0.3s ease-in-out, color 0.3s;
    }
    .dropdown-item:hover {
      background-color: #FFD700 !important;
      color: #222 !important;
    }
    #profileDropdown {
      background-color: transparent;
      border: none;
    }
    .dropdown-menu {
      min-width: 200px;
    }
    .dropdown-menu a {
      display: flex;
      align-items: center;
      gap: 10px;
    }

</style>


</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary" data-bs-theme="dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="OForum.php">Heritage-Hub</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" href="OForum.php">Home</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Categories</a>
          <div class="dropdown-menu">';

$sql = "SELECT category_name, category_id FROM categories";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    echo '<a class="dropdown-item" href="threadlist.php?category_id=' . $row['category_id'] . '">' . $row['category_name'] . '</a>';
}

echo '</div>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="gallery.php">Gallery</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="videos.php">Videos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="indiatourism-main/index.php">Tourism</a>
        </li>
      </ul>

      <div class="d-flex align-items-center mx-2">';

      if ($current_page == "gallery.php") {
        echo'
        <a href="upload_image.php" class="btn btn-warning mx-2" title="Upload Image">
          <i class="fas fa-upload"></i>
        </a>';
    }
    elseif ($current_page == "videos.php") {
      echo'
      <a href="upload_videos.php" class="btn btn-warning mx-2" title="Upload Video">
        <i class="fas fa-upload"></i>
      </a>';
  }
  

if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] == true) {
    // Get the first letter of the email
    $initial = strtoupper(substr($_SESSION["useremail"], 0, 1));

    echo '
    <form class="d-flex" role="search" action="search.php" method="get">
      <input class="form-control me-2" type="search" name="search" placeholder="Search">
      <button class="btn btn-success" type="submit">Search</button>
    </form>';

    echo'

    <div class="dropdown ms-3">
      <button class="btn btn-outline-light dropdown-toggle d-flex align-items-center" type="button" id="profileDropdown" data-bs-toggle="dropdown">
        <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px; background-color: #FFA500; color: white; font-weight: bold; font-size: 18px;">
          ' . $initial . '
        </div>
      </button>
      <ul class="dropdown-menu dropdown-menu-end">
        <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
        <li><a class="dropdown-item" href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-danger" href="partials/logoutmodal.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
      </ul>
    </div>';
} else {
    echo '
    <form class="d-flex" role="search" action="search.php" method="get">
      <input class="form-control me-2" type="search" name="search" placeholder="Search">
      <button class="btn btn-success" type="submit">Search</button>
    </form>
    <button class="btn btn-outline-success mx-2" data-bs-toggle="modal" data-bs-target="#loginmodal">
    login
    </button>';
}

echo '</div>
    </div>
  </div>
</nav>';

include "partials/login_modal.php";
include "partials/signup_modal.php";

// Signup success message
if (isset($_GET["signupsuccess"]) && $_GET["signupsuccess"] == "true") {
    echo '<div class="alert alert-success alert-dismissible fade show my-0" role="alert">
      <strong>Success!</strong> You can now login.
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>';
}

echo '
<script>

</script>
</body>
</html>';
?>


<!-- 
 Add this after the login button in the header:    
     <button class="btn btn-outline-success mx-2" data-bs-toggle="modal" data-bs-target="#signupmodal">
      <i class="fas fa-user-plus"></i>
      this is for login icon
            <i class="fas fa-user-lock"></i>
    </button>'; -->