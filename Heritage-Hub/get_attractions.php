<?php
// $included = true;
// get_attractions.php - Fetches attraction data from database
include 'config.php';

// Function to get all attractions or featured attractions
function getAttractions($featured = false) {
    global $conn;
    
    $sql = "SELECT * FROM attractions";
    if ($featured) {
        $sql .= " WHERE featured = TRUE";
    }
    
    $result = mysqli_query($conn, $sql);
    
    $attractions = [];
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $attractions[] = $row;
        }
    }
    
    return $attractions;
}

// Function to get a single attraction by ID
function getAttractionById($id) {
    global $conn;
    
    $sql = "SELECT * FROM attractions WHERE id = ?";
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
    $featured = isset($_GET['featured']) ? filter_var($_GET['featured'], FILTER_VALIDATE_BOOLEAN) : false;
    $id = isset($_GET['id']) ? intval($_GET['id']) : null;
    
    header('Content-Type: application/json');
    
    if ($id !== null) {
        echo json_encode(getAttractionById($id));
    } else {
        echo json_encode(getAttractions($featured));
    }
}
?>