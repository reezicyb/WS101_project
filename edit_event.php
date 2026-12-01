<?php
// edit_event.php — Controller
include __DIR__ . '/config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?show_login=1");
    exit;
}

$event_id = isset($_GET['event_id']) ? intval($_GET['event_id']) : 0;
$user_id  = intval($_SESSION['user_id']);
$is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

// 1. READ Event to verify owner or admin
$stmt = $conn->prepare("SELECT * FROM event WHERE event_id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();

if (!$event || (!$is_admin && intval($event['organizer_id']) !== $user_id)) {
    $viewData = [
        'page_title'   => 'Unauthorized — EventPulse',
        'unauthorized' => true,
    ];
    $page_title = $viewData['page_title'];
    include __DIR__ . '/views/edit_event_view.php';
    exit;
}

// 2. FETCH all associated ticket types for this event
$t_stmt = $conn->prepare("SELECT * FROM ticket_type WHERE event_id = ? ORDER BY ticket_type_id ASC");
$t_stmt->bind_param("i", $event_id);
$t_stmt->execute();
$ticket_result = $t_stmt->get_result();

$tickets = [];
while ($row = $ticket_result->fetch_assoc()) {
    $tickets[$row['name']] = $row;
}

$feedback = null;

// 3. UPDATE Event Operation (with Active Venue Check + First-Come, First-Served Same-Day Conflict Check)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $date_time   = trim($_POST['date_time'] ?? '');
    $venue_id    = intval($_POST['venue_id'] ?? 0);
    $capacity    = max(1, intval($_POST['capacity'] ?? 1));

    // A. Verify chosen venue is ACTIVE (or unchanged from the event's existing venue)
    $vCheck = $conn->prepare("SELECT is_active, name, capacity FROM venue WHERE venue_id = ?");
    $vCheck->bind_param("i", $venue_id);
    $vCheck->execute();
    $venueRow = $vCheck->get_result()->fetch_assoc();
    $vCheck->close();

    if (!$venueRow || (intval($venueRow['is_active']) !== 1 && $venue_id !== intval($event['venue_id']))) {
        $feedback = [
            'type'    => 'error',
            'message' => 'The selected venue is currently inactive or under maintenance. Please select an active venue.'
        ];
    } else {
        // B. First-Come, First-Served Same-Day Conflict Check (excluding current event_id)
        $dupCheck = $conn->prepare("
            SELECT e.event_id, e.title
            FROM event e
            WHERE e.venue_id = ? AND DATE(e.date_time) = DATE(?) AND e.event_id != ?
            LIMIT 1
        ");
        $dupCheck->bind_param("isi", $venue_id, $date_time, $event_id);
        $dupCheck->execute();
        $conflict = $dupCheck->get_result()->fetch_assoc();
        $dupCheck->close();

        if ($conflict) {
            $bookedDateLabel = date('F j, Y', strtotime($date_time));
            $feedback = [
                'type'    => 'error',
                'message' => "Booking Conflict: \"{$venueRow['name']}\" is already booked on {$bookedDateLabel} for \"{$conflict['title']}\" (first-come, first-served). Choose another date or venue."
            ];
        } else {
            $update_event = $conn->prepare("UPDATE event SET title = ?, description = ?, date_time = ?, venue_id = ?, capacity = ? WHERE event_id = ?");
            $update_event->bind_param("sssiii", $title, $description, $date_time, $venue_id, $capacity, $event_id);

            if ($update_event->execute()) {
                // Update Free Admission Tier if exists
                if (isset($tickets['Free Admission']) && isset($_POST['free_qty'])) {
                    $free_qty  = intval($_POST['free_qty']);
                    $sold      = $tickets['Free Admission']['total_quantity'] - $tickets['Free Admission']['available_quantity'];
                    $new_avail = max(0, $free_qty - $sold);

                    $u_t = $conn->prepare("UPDATE ticket_type SET total_quantity = ?, available_quantity = ? WHERE ticket_type_id = ?");
                    $u_t->bind_param("iii", $free_qty, $new_avail, $tickets['Free Admission']['ticket_type_id']);
                    $u_t->execute();
                    $u_t->close();
                }

                // Update Standard General / General Admission Tier if exists
                $stdKey = isset($tickets['Standard General']) ? 'Standard General' : (isset($tickets['General Admission']) ? 'General Admission' : null);
                if ($stdKey && isset($_POST['ga_price'])) {
                    $ga_price  = floatval($_POST['ga_price']);
                    $ga_qty    = intval($_POST['ga_qty']);
                    $sold      = $tickets[$stdKey]['total_quantity'] - $tickets[$stdKey]['available_quantity'];
                    $new_avail = max(0, $ga_qty - $sold);

                    $u_t = $conn->prepare("UPDATE ticket_type SET price = ?, total_quantity = ?, available_quantity = ? WHERE ticket_type_id = ?");
                    $u_t->bind_param("diii", $ga_price, $ga_qty, $new_avail, $tickets[$stdKey]['ticket_type_id']);
                    $u_t->execute();
                    $u_t->close();
                }

                // Update VIP / VIP Pass Tier if exists
                $vipKey = isset($tickets['VIP']) ? 'VIP' : (isset($tickets['VIP Pass']) ? 'VIP Pass' : null);
                if ($vipKey && isset($_POST['vip_price'])) {
                    $vip_price = floatval($_POST['vip_price']);
                    $vip_qty   = intval($_POST['vip_qty']);
                    $sold      = $tickets[$vipKey]['total_quantity'] - $tickets[$vipKey]['available_quantity'];
                    $new_avail = max(0, $vip_qty - $sold);

                    $u_t = $conn->prepare("UPDATE ticket_type SET price = ?, total_quantity = ?, available_quantity = ? WHERE ticket_type_id = ?");
                    $u_t->bind_param("diii", $vip_price, $vip_qty, $new_avail, $tickets[$vipKey]['ticket_type_id']);
                    $u_t->execute();
                    $u_t->close();
                }

                $feedback = [
                    'type'    => 'success',
                    'message' => 'Event updated successfully!'
                ];

                // Refresh event data & ticket list
                $stmt->execute();
                $event = $stmt->get_result()->fetch_assoc();

                $t_stmt->execute();
                $ticket_result = $t_stmt->get_result();
                $tickets = [];
                while ($row = $ticket_result->fetch_assoc()) {
                    $tickets[$row['name']] = $row;
                }
            } else {
                $feedback = [
                    'type'    => 'error',
                    'message' => 'Failed to update event details. Please try again.'
                ];
            }
            $update_event->close();
        }
    }
}

// 4. Fetch Active Venues + currently assigned venue (in case it was later set to Maintenance)
$v_stmt = $conn->prepare("SELECT * FROM venue WHERE is_active = 1 OR venue_id = ? ORDER BY name ASC");
$v_stmt->bind_param("i", $event['venue_id']);
$v_stmt->execute();
$venues_list = $v_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$v_stmt->close();

// 5. Fetch all other bookings for live frontend date-conflict checking (excluding this event_id)
$booked_map = [];
$b_stmt = $conn->prepare("SELECT venue_id, DATE(date_time) AS booked_date, title FROM event WHERE event_id != ?");
$b_stmt->bind_param("i", $event_id);
$b_stmt->execute();
$b_res = $b_stmt->get_result();
while ($b = $b_res->fetch_assoc()) {
    $vid = intval($b['venue_id']);
    $booked_map[$vid][] = [
        'date'  => $b['booked_date'],
        'title' => $b['title'],
    ];
}
$b_stmt->close();

$viewData = [
    'page_title'   => 'Edit Event — EventPulse',
    'unauthorized' => false,
    'event'        => $event,
    'tickets'      => $tickets,
    'venues'       => $venues_list,
    'booked_map'   => $booked_map,
    'feedback'     => $feedback,
    'back_url'     => $is_admin ? 'admin_dashboard.php' : 'my_hosted_events.php',
];

$page_title = $viewData['page_title'];
include __DIR__ . '/views/edit_event_view.php';