<?php
// get-event-notifications.php
// This file handles retrieving pending notifications for the current user

session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$userId = $_SESSION['user_id'];

// Get all pending notifications for today or before
$sql = "SELECT en.id, en.event_id, en.notification_type, ce.name as event_name
        FROM event_notifications en
        JOIN cultural_events ce ON en.event_id = ce.id
        WHERE en.user_id = ? 
        AND en.status = 'pending'
        AND DATE(en.notification_date) <= CURDATE()
        ORDER BY en.notification_date ASC
        LIMIT 5"; // Limit to prevent overwhelming the user

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
    exit;
}

$stmt->bind_param("i", $userId);
$executed = $stmt->execute();

if (!$executed) {
    echo json_encode(['success' => false, 'message' => 'Query execution failed']);
    exit;
}

$result = $stmt->get_result();
$notifications = [];

while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}

echo json_encode([
    'success' => true,
    'notifications' => $notifications
]);

// No need to automatically mark as read - we'll do that when the user dismisses them
?>

<?php
// mark-notification-read.php
// This file handles marking a notification as read

session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$userId = $_SESSION['user_id'];

// Check if notification ID was provided
if (!isset($_POST['notification_id']) || !is_numeric($_POST['notification_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid notification ID']);
    exit;
}

$notificationId = intval($_POST['notification_id']);

// Update notification status
$sql = "UPDATE event_notifications 
        SET status = 'read' 
        WHERE id = ? AND user_id = ?";

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
    exit;
}

$stmt->bind_param("ii", $notificationId, $userId);
$executed = $stmt->execute();

if (!$executed) {
    echo json_encode(['success' => false, 'message' => 'Could not update notification']);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Notification marked as read'
]);
?>

<?php
// You should also create a cron job or scheduled task to process notifications
// Save this as process-notifications.php and set up a cron job to run it daily

require_once 'config.php';

// This script should be run daily by a cron job to check for notifications that should be sent
// It could send emails or create in-app notifications

// Get all pending notifications for today
$sql = "SELECT en.id, en.user_id, en.event_id, en.notification_type, 
        ce.name as event_name, ce.start_date, ce.location,
        u.email, u.name as user_name
        FROM event_notifications en
        JOIN cultural_events ce ON en.event_id = ce.id
        JOIN users u ON en.user_id = u.id
        WHERE en.status = 'pending'
        AND DATE(en.notification_date) = CURDATE()";

$result = $conn->query($sql);

if ($result === false) {
    error_log("Database error in process-notifications.php: " . $conn->error);
    exit;
}

while ($notification = $result->fetch_assoc()) {
    // For each notification, you could send an email
    sendNotificationEmail($notification);
    
    // Mark as processed
    $updateSql = "UPDATE event_notifications SET status = 'processed' WHERE id = ?";
    $stmt = $conn->prepare($updateSql);
    $stmt->bind_param("i", $notification['id']);
    $stmt->execute();
}

function sendNotificationEmail($notification) {
    // Get message based on notification type
    $subject = "Event Reminder: " . $notification['event_name'];
    
    switch($notification['notification_type']) {
        case '5_days_before':
            $message = "Hello " . $notification['user_name'] . ",\n\n";
            $message .= "This is a reminder that the event '" . $notification['event_name'] . "' is happening in 5 days on " . date("F j, Y", strtotime($notification['start_date'])) . " at " . $notification['location'] . ".\n\n";
            $message .= "We hope to see you there!\n\n";
            $message .= "Regards,\nHeritage Hub Team";
            break;
        case '2_days_before':
            $message = "Hello " . $notification['user_name'] . ",\n\n";
            $message .= "This is a reminder that the event '" . $notification['event_name'] . "' is happening in 2 days on " . date("F j, Y", strtotime($notification['start_date'])) . " at " . $notification['location'] . ".\n\n";
            $message .= "We hope to see you there!\n\n";
            $message .= "Regards,\nHeritage Hub Team";
            break;
        case '1_day_before':
            $message = "Hello " . $notification['user_name'] . ",\n\n";
            $message .= "This is a reminder that the event '" . $notification['event_name'] . "' is happening tomorrow on " . date("F j, Y", strtotime($notification['start_date'])) . " at " . $notification['location'] . ".\n\n";
            $message .= "We hope to see you there!\n\n";
            $message .= "Regards,\nHeritage Hub Team";
            break;
        case 'event_day':
            $message = "Hello " . $notification['user_name'] . ",\n\n";
            $message .= "This is a reminder that the event '" . $notification['event_name'] . "' is happening today at " . $notification['location'] . ".\n\n";
            $message .= "We hope to see you there!\n\n";
            $message .= "Regards,\nHeritage Hub Team";
            break;
        default:
            $message = "Hello " . $notification['user_name'] . ",\n\n";
            $message .= "This is a reminder about the event '" . $notification['event_name'] . "' on " . date("F j, Y", strtotime($notification['start_date'])) . " at " . $notification['location'] . ".\n\n";
            $message .= "We hope to see you there!\n\n";
            $message .= "Regards,\nHeritage Hub Team";
    }
    
    // Send email - in a real application, use PHPMailer or similar library
    // For demonstration purposes, we're just logging it
    error_log("Sending notification email to: " . $notification['email'] . " Subject: " . $subject);
    
    // Uncomment this code in a real application
    
    $headers = "From: noreply@heritagehub.com\r\n";
    $headers .= "Reply-To: info@heritagehub.com\r\n";
    mail($notification['email'], $subject, $message, $headers);
    
}