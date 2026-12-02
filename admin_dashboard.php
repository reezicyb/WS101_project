<?php
// admin_dashboard.php — Controller
include __DIR__ . '/config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Access Control Guard
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// 1. AUTO-ARCHIVE past events dynamically
$conn->query("UPDATE event SET is_archived = 1 WHERE date_time < NOW() AND is_archived = 0");

// 2. Fetch System Metrics
$total_users         = intval($conn->query("SELECT COUNT(*) AS total FROM user")->fetch_assoc()['total'] ?? 0);
$total_events        = intval($conn->query("SELECT COUNT(*) AS total FROM event")->fetch_assoc()['total'] ?? 0);
$total_registrations = intval($conn->query("SELECT COUNT(*) AS total FROM registration")->fetch_assoc()['total'] ?? 0);
$total_revenue       = floatval($conn->query("SELECT SUM(total_amount) AS total FROM registration WHERE status = 'confirmed'")->fetch_assoc()['total'] ?? 0);

// 3. Fetch System Events List + Confirmed Ticket & Refund Totals
$events_result = $conn->query("
    SELECT e.event_id, e.title, e.date_time, e.is_archived,
           u.first_name, u.last_name,
           v.name AS venue_name,
           COUNT(r.registration_id) AS confirmed_tickets,
           COALESCE(SUM(r.total_amount), 0) AS refundable_amount
    FROM event e
    JOIN user u ON e.organizer_id = u.user_id
    LEFT JOIN venue v ON e.venue_id = v.venue_id
    LEFT JOIN ticket_type tt ON tt.event_id = e.event_id
    LEFT JOIN registration r ON r.ticket_type_id = tt.ticket_type_id AND r.status = 'confirmed'
    GROUP BY e.event_id
    ORDER BY e.date_time DESC
");

$events_list = [];
if ($events_result &&$events_result->num_rows > 0) {
    while ($row = $events_result->fetch_assoc()) {$row['is_past']        = strtotime($row['date_time']) < time();$row['organizer_name'] = trim($row['first_name'] . ' ' .$row['last_name']);
        $row['formatted_date'] = date('M d, Y', strtotime($row['date_time']));
        $events_list[]         =$row;
    }
}

$viewData = [
    'page_title'          => 'Admin Control Center — EventPulse',
    'total_users'         => $total_users,
    'total_events'        => $total_events,
    'total_registrations' => $total_registrations,
    'total_revenue'       => $total_revenue,
    'events'              => $events_list,
];

$page_title =$viewData['page_title'];
include __DIR__ . '/views/admin_dashboard_view.php';