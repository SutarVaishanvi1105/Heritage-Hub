<?php
// get_cuisines.php - Fetches cuisine data from database
require_once 'config.php';

// Function to get all cuisines
function getCuisines() {
    global $conn;
    
    $sql = "SELECT * FROM cuisines";
    $result = mysqli_query($conn, $sql);
    
    $cuisines = [];
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $cuisines[] = $row;
        }
    }
    
    return $cuisines;
}

// Function to get a cuisine by ID
function getCuisineById($id) {
    global $conn;
    
    $sql = "SELECT * FROM cuisines WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    
    return null;
}

// If called directly via AJAX, return JSON data
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !isset($included)) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : null;
    
    header('Content-Type: application/json');
    
    if ($id !== null) {
        echo json_encode(getCuisineById($id));
    } else {
        echo json_encode(getCuisines());
    }
}
?>