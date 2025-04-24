<?php
// get_events.php - Fetches cultural events data from database
require_once 'config.php';

// Function to get today's cultural event (featured)
function getTodaysEvent() {
    global $conn;
    
    $today = date('Y-m-d');
    
    $sql = "SELECT * FROM cultural_events 
            WHERE start_date <= ? AND end_date >= ? AND featured = TRUE 
            ORDER BY start_date ASC LIMIT 1";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $today, $today);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    
    // If no event found for today, get the nearest upcoming featured event
    $sql = "SELECT * FROM cultural_events 
            WHERE start_date > ? AND featured = TRUE 
            ORDER BY start_date ASC LIMIT 1";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $today);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    
    return null;
}

// Function to get upcoming events
function getUpcomingEvents($limit = 3) {
    global $conn;
    
    $today = date('Y-m-d');
    
    $sql = "SELECT * FROM cultural_events 
            WHERE end_date >= ? 
            ORDER BY start_date ASC LIMIT ?";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $today, $limit);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $events = [];
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $events[] = $row;
        }
    }
    
    return $events;
}

// If called directly via AJAX, return JSON data
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !isset($included)) {
    $action = isset($_GET['action']) ? $_GET['action'] : 'upcoming';
    
    header('Content-Type: application/json');
    
    if ($action === 'today') {
        echo json_encode(getTodaysEvent());
    } else {
        $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 3;
        echo json_encode(getUpcomingEvents($limit));
    }
}
?>