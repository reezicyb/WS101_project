<?php
// actions/delete_event.php
include '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id']) && isset($_GET['event_id'])) {
    $event_id = intval($_GET['event_id']);
    $user_id  = intval($_SESSION['user_id']);
    $is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

    // 1. Verify owner or admin
    $stmt = $conn->prepare("SELECT organizer_id FROM event WHERE event_id = ?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $event = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($event && ($is_admin || intval($event['organizer_id']) === $user_id)) {
        // 2. DELETE Operation (Cascades to ticket_type, registration, and payment)
        $del = $conn->prepare("DELETE FROM event WHERE event_id = ?");
        $del->bind_param("i", $event_id);
        $del->execute();
        $del->close();
    }
}

$redirect = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin')
    ? '../admin_dashboard.php'
    : '../my_hosted_events.php';

header("Location: {$redirect}");
exit;