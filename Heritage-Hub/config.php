<?php
// config.php - Database configuration
if (!defined('DB_SERVER')) define("DB_SERVER", "localhost");
if (!defined('DB_USERNAME')) define("DB_USERNAME", "root");
if (!defined('DB_PASSWORD')) define("DB_PASSWORD", "");
if (!defined('DB_NAME')) define("DB_NAME", "heritage_hub");

// Attempt to connect to MySQL database
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if($conn === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

// Set charset to ensure proper display of non-Latin characters
mysqli_set_charset($conn, "utf8mb4");
?>

