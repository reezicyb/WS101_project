<?php
// my_registration.php — Controller
include 'config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('formatRefCode')) {
    function formatRefCode(string $prefix, int $id): string
    {
        return strtoupper($prefix) . '-' . str_pad((string)max(0, $id), 6, '0', STR_PAD_LEFT);
    }
}

// Access Control Guard
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?show_login=1");
    exit;
}

$user_id = intval($_SESSION['user_id']);

// Detect whether `event` uses `date_time` or `event_date` + `event_time`
$eventDateSelect = "NULL AS event_date_time";
$colCheck = $conn->query("SHOW COLUMNS FROM `event` LIKE 'date_time'");
if ($colCheck && $colCheck->num_rows > 0) {
    $eventDateSelect = "e.date_time AS event_date_time";
} else {
    $dateColCheck = $conn->query("SHOW COLUMNS FROM `event` LIKE 'event_date'");
    if ($dateColCheck && $dateColCheck->num_rows > 0) {
        $eventDateSelect = "CONCAT(e.event_date, ' ', COALESCE(e.event_time, '00:00:00')) AS event_date_time";
    }
}

// Fetch User Registrations with Event, Venue & Payment Details
$sql = "
    SELECT 
        r.registration_id,
        r.registration_date,
        r.status,
        r.total_amount,
        t.name AS ticket_name,
        e.event_id,
        e.title AS event_title,
        {$eventDateSelect},
        v.name AS venue_name,
        p.payment_method,
        p.payment_status
    FROM registration r
    JOIN ticket_type t ON r.ticket_type_id = t.ticket_type_id
    JOIN event e ON t.event_id = e.event_id
    LEFT JOIN venue v ON e.venue_id = v.venue_id
    LEFT JOIN payment p ON r.registration_id = p.registration_id
    WHERE r.user_id = ?
    ORDER BY r.registration_date DESC
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Query preparation failed: " . $conn->error);
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$bookings_list   = [];
$confirmed_count = 0;
$cancelled_count = 0;

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $isConfirmed = (strtolower($row['status'] ?? '') === 'confirmed');
        if ($isConfirmed) {
            $confirmed_count++;
        } else {
            $cancelled_count++;
        }

        // Normalize to official ticket categories
        $rawTicket = strtolower(trim($row['ticket_name'] ?? ''));
        if (strpos($rawTicket, 'vip') !== false) {
            $row['ticket_name'] = 'VIP';
        } elseif (strpos($rawTicket, 'standard') !== false || strpos($rawTicket, 'general') !== false) {
            $row['ticket_name'] = 'Standard General';
        } else {
            $row['ticket_name'] = 'Free Admission';
        }

        $method = $row['payment_method'] ?? 'Free Claim';
        if ($method === 'FREE_CLAIM' || $method === 'Free Claim') {
            $paymentLabel = 'Free Claim';
            $paymentType  = 'free';
        } elseif (strpos($method, 'GCash') !== false) {
            $paymentLabel = 'GCash';
            $paymentType  = 'gcash';
        } else {
            $paymentLabel = $method;
            $paymentType  = 'other';
        }

        $row['is_confirmed']     = $isConfirmed;
        $row['payment_label']    = $paymentLabel;
        $row['payment_type']     = $paymentType;
        $row['formatted_reg_id'] = formatRefCode('REG', intval($row['registration_id']));
        $row['formatted_date']   = date('M d, Y', strtotime($row['registration_date']));
        $row['formatted_time']   = date('h:i A', strtotime($row['registration_date']));
        $row['event_date_label'] = !empty($row['event_date_time']) ? date('M d, Y · h:i A', strtotime($row['event_date_time'])) : '';
        $bookings_list[]         = $row;
    }
}
$stmt->close();

$viewData = [
    'page_title'      => 'My Registrations — EventPulse',
    'bookings'        => $bookings_list,
    'total_bookings'  => count($bookings_list),
    'confirmed_count' => $confirmed_count,
    'cancelled_count' => $cancelled_count,
];

$page_title = $viewData['page_title'];
include 'views/my_registration_view.php';