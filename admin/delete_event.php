<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

require_once '../db.php';

$event_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($event_id === 0) {
    header('Location: dashboard.php');
    exit();
}

// Fetch event details
$stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: dashboard.php');
    exit();
}

$event = $result->fetch_assoc();
$stmt->close();

// Delete event
$delete_stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
$delete_stmt->bind_param("i", $event_id);

if ($delete_stmt->execute()) {
    // Delete image file if it's not a default one
    if ($event['image'] !== 'event1.jpg' && file_exists('../assets/img/events/' . $event['image'])) {
        unlink('../assets/img/events/' . $event['image']);
    }
    
    $_SESSION['delete_success'] = 'Event deleted successfully!';
} else {
    $_SESSION['delete_error'] = 'Failed to delete event.';
}

$delete_stmt->close();

// Redirect back to dashboard
header('Location: dashboard.php');
exit();
?>

