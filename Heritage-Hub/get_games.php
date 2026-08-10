<?php
// get_attires.php - Fetches traditional attire data from database
require_once 'config.php';

// Function to get all traditional attires
function getTraditionalAttires() {
    global $conn;
    
    $sql = "SELECT * FROM traditional_attires";
    $result = mysqli_query($conn, $sql);
    
    $attires = [];
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $attires[] = $row;
        }
    }
    
    return $attires;
}

// Function to get an attire by ID
function getAttireById($id) {
    global $conn;
    
    $sql = "SELECT * FROM traditional_attires WHERE id = ?";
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
        echo json_encode(getAttireById($id));
    } else {
        echo json_encode(getTraditionalAttires());
    }
}
?>
