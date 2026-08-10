<?php
// First, let's add a new database table structure to save user calendar events

/*
SQL to create the user_calendar_events table:

CREATE TABLE `user_calendar_events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `event_id` int(11) NOT NULL,
  `calendar_type` varchar(50) NOT NULL,
  `reminder_status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `event_id` (`event_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `fk_user_calendar_events_event` FOREIGN KEY (`event_id`) REFERENCES `cultural_events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `event_notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `event_id` int(11) NOT NULL,
  `notification_type` varchar(50) NOT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `notification_date` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `event_id` (`event_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `fk_event_notifications_event` FOREIGN KEY (`event_id`) REFERENCES `cultural_events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
*/

// Add a new file: save-calendar-event.php
// This will handle AJAX requests to save events to the calendar

session_start();
require_once 'config.php';

// Set response header to JSON
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Please log in to add events to your calendar'
    ]);
    exit;
}

$user_id = $_SESSION['user_id'];
$event_id = isset($_POST['event_id']) ? (int)$_POST['event_id'] : 0;
$calendar_type = isset($_POST['calendar_type']) ? $_POST['calendar_type'] : '';

// Validate inputs
if ($event_id <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid event ID'
    ]);
    exit;
}

if (empty($calendar_type)) {
    echo json_encode([
        'success' => false,
        'message' => 'Calendar type is required'
    ]);
    exit;
}

// Validate that event exists
$check_event = $conn->prepare("SELECT id, name FROM cultural_events WHERE id = ?");
if (!$check_event) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error'
    ]);
    exit;
}

$check_event->bind_param("i", $event_id);
$check_event->execute();
$event_result = $check_event->get_result();

if ($event_result->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Event not found'
    ]);
    exit;
}

$event_data = $event_result->fetch_assoc();
$check_event->close();

// Check if already in calendar
$check_calendar = $conn->prepare("SELECT id FROM user_calendar_events WHERE user_id = ? AND event_id = ?");
if (!$check_calendar) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error'
    ]);
    exit;
}

$check_calendar->bind_param("ii", $user_id, $event_id);
$check_calendar->execute();
$calendar_result = $check_calendar->get_result();
$already_added = $calendar_result->num_rows > 0;
$check_calendar->close();

if ($already_added) {
    // Update existing calendar entry
    $update_stmt = $conn->prepare("
        UPDATE user_calendar_events 
        SET calendar_type = ?, updated_at = NOW() 
        WHERE user_id = ? AND event_id = ?
    ");
    
    if (!$update_stmt) {
        echo json_encode([
            'success' => false,
            'message' => 'Database error'
        ]);
        exit;
    }
    
    $update_stmt->bind_param("sii", $calendar_type, $user_id, $event_id);
    $success = $update_stmt->execute();
    $update_stmt->close();
    
    if ($success) {
        echo json_encode([
            'success' => true,
            'message' => 'Event updated in your calendar'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update event in calendar'
        ]);
    }
} else {
    // Add new calendar entry
    $add_stmt = $conn->prepare("
        INSERT INTO user_calendar_events (user_id, event_id, calendar_type, added_at) 
        VALUES (?, ?, ?, NOW())
    ");
    
    if (!$add_stmt) {
        echo json_encode([
            'success' => false,
            'message' => 'Database error'
        ]);
        exit;
    }
    
    $add_stmt->bind_param("iis", $user_id, $event_id, $calendar_type);
    $success = $add_stmt->execute();
    $add_stmt->close();
    
    if ($success) {
        echo json_encode([
            'success' => true,
            'message' => 'Event added to your calendar'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to add event to calendar'
        ]);
    }
}
?>