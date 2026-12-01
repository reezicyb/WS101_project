<?php
// my_hosted_events.php — Controller
include 'config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Access Control Guard
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?show_login=1");
    exit;
}

$user_id = intval($_SESSION['user_id']);

// 1. AUTO-ARCHIVE past events before rendering
$conn->query("UPDATE event SET is_archived = 1 WHERE date_time < NOW() AND is_archived = 0");

// 2. Fetch Organizer's Hosted Events + Sold Ticket Counts + Confirmed Revenue
$sql = "
    SELECT 
        e.event_id,
        e.title,
        e.description,
        e.date_time,
        e.capacity,
        e.is_archived,
        v.name AS venue_name,
        v.address AS venue_address,
        COALESCE(tt_stats.tickets_sold, 0) AS tickets_sold,
        COALESCE(rev_stats.total_revenue, 0) AS total_revenue
    FROM event e
    JOIN venue v ON e.venue_id = v.venue_id
    LEFT JOIN (
        SELECT event_id, SUM(total_quantity - available_quantity) AS tickets_sold
        FROM ticket_type
        GROUP BY event_id
    ) tt_stats ON e.event_id = tt_stats.event_id
    LEFT JOIN (
        SELECT t.event_id, SUM(r.total_amount) AS total_revenue
        FROM registration r
        JOIN ticket_type t ON r.ticket_type_id = t.ticket_type_id
        WHERE LOWER(r.status) = 'confirmed'
        GROUP BY t.event_id
    ) rev_stats ON e.event_id = rev_stats.event_id
    WHERE e.organizer_id = ?
    ORDER BY e.date_time DESC
";

$stmt =$conn->prepare($sql);$stmt->bind_param("i", $user_id);$stmt->execute();
$result =$stmt->get_result();

$events_list    = [];
$event_ids      = [];$upcoming_count = 0;
$archived_count = 0;
$total_revenue  = 0.0;

if ($result &&$result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {$eid        = intval($row['event_id']);$isArchived = (strtotime($row['date_time']) < time() or intval($row['is_archived']) === 1);
        if ($isArchived) {$archived_count++;
        } else {
            $upcoming_count++;
        }

        $rev = floatval($row['total_revenue']);
        $total_revenue +=$rev;

        $sold    = intval($row['tickets_sold']);$cap     = max(1, intval($row['capacity']));$fillPct = min(100, round(($sold / $cap) * 100, 1));

        $row['ref_code']       = formatRefCode('EVT', $eid);$row['clean_address']  = trim(preg_replace('/\s*\([-+]?\d+\.\d+,\s*[-+]?\d+\.\d+\)\s*$/', '',$row['venue_address'] ?? ''));
        $row['is_past']        =$isArchived;
        $row['formatted_date'] = date('M d, Y', strtotime($row['date_time']));
        $row['formatted_time'] = date('h:i A', strtotime($row['date_time']));
        $row['tickets_sold']   =$sold;
        $row['fill_pct']       =$fillPct;
        $row['total_revenue']  =$rev;
        $row['attendees']      = [];

        $events_list[$eid] =$row;
        $event_ids[]       =$eid;
    }
}
$stmt->close();

// 3. Fetch All Ticket Buyers for This Organizer's Events in One Query
if (!empty($event_ids)) {
    $placeholders = implode(',', array_fill(0, count($event_ids), '?'));
    $types        = str_repeat('i', count($event_ids));

    $att_sql = "
        SELECT 
            t.event_id,
            r.registration_id,
            r.registration_date,
            r.status,
            r.total_amount,
            t.name AS ticket_name,
            u.first_name,
            u.last_name,
            u.email,
            u.phone_number,
            p.payment_method
        FROM registration r
        JOIN ticket_type t ON r.ticket_type_id = t.ticket_type_id
        JOIN user u ON r.user_id = u.user_id
        LEFT JOIN payment p ON r.registration_id = p.registration_id
        WHERE t.event_id IN ($placeholders)
        ORDER BY r.registration_date DESC
    ";

    $att_stmt = $conn->prepare($att_sql);
    $att_stmt->bind_param($types, ...$event_ids);$att_stmt->execute();
    $att_res =$att_stmt->get_result();

    while ($a =$att_res->fetch_assoc()) {
        $eid = intval($a['event_id']);
        if (!isset($events_list[$eid])) {
            continue;
        }

        // Normalize official ticket category label
        $rawTicket = strtolower(trim($a['ticket_name'] ?? ''));
        if (strpos($rawTicket, 'vip') !== false) {$tierLabel = 'VIP';
        } elseif (strpos($rawTicket, 'standard') !== false or strpos($rawTicket, 'general') !== false) {$tierLabel = 'Standard General';
        } else {
            $tierLabel = 'Free Admission';
        }

        $method =$a['payment_method'] ?? 'Free Claim';
        if ($method === 'FREE_CLAIM' or $method === 'Free Claim') {$method = 'Free Claim';
        }

        $fullName = trim(($a['first_name'] ?? '') . ' ' . ($a['last_name'] ?? ''));
        $events_list[$eid]['attendees'][] = [
            'ref_id'         => formatRefCode('REG', intval($a['registration_id'])),
            'name'           => $fullName !== '' ?$fullName : 'Guest User',
            'email'          => $a['email'] ?? '',
            'phone'          => $a['phone_number'] ?? 'N/A',
            'ticket_tier'    => $tierLabel,
            'amount'         => floatval($a['total_amount']),
            'payment_method' => $method,
            'status'         => strtolower($a['status'] ?? 'confirmed'),
            'booked_at'      => date('M d, Y · h:i A', strtotime($a['registration_date'])),
        ];
    }
    $att_stmt->close();
}

$viewData = [
    'page_title'     => 'My Hosted Events — EventPulse',
    'events'         => array_values($events_list),
    'total_events'   => count($events_list),
    'upcoming_count' => $upcoming_count,
    'archived_count' => $archived_count,
    'total_revenue'  => $total_revenue,
];

$page_title =$viewData['page_title'];
include 'views/my_hosted_events_view.php';