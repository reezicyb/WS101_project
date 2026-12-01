<?php
// create_event.php — Controller
include 'config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Access Control Guard — allow any logged-in user (admin or standard user)
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?show_login=1");
    exit;
}

$user_id  = intval($_SESSION['user_id']);
$is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
$back_url = $is_admin ? 'admin_dashboard.php' : 'my_hosted_events.php';
$feedback = null;

// 1. Fetch ONLY ACTIVE venues (excludes Under Maintenance / Inactive)
$venues_result = $conn->query("SELECT venue_id, name, address, capacity FROM venue WHERE is_active = 1 ORDER BY name ASC");
$active_venues = [];
if ($venues_result && $venues_result->num_rows > 0) {
    while ($row = $venues_result->fetch_assoc()) {
        $lat = '';
        $lng = '';
        if (preg_match('/\(([-+]?\d+\.\d+),\s*([-+]?\d+\.\d+)\)\s*$/', $row['address'], $m)) {
            $lat = trim($m[1]);
            $lng = trim($m[2]);
        }
        $row['clean_address'] = trim(preg_replace('/\s*\([-+]?\d+\.\d+,\s*[-+]?\d+\.\d+\)\s*$/', '', $row['address']));
        $row['coords']        = ($lat !== '' && $lng !== '') ? "{$lat},{$lng}" : '';
        $active_venues[]      = $row;
    }
}

// 2. Fetch existing bookings (venue_id => [['date' => 'YYYY-MM-DD', 'title' => '...'], ...])
$booked_map = [];
$bookings_res = $conn->query("SELECT venue_id, DATE(date_time) AS booked_date, title FROM event");
if ($bookings_res && $bookings_res->num_rows > 0) {
    while ($b = $bookings_res->fetch_assoc()) {
        $vid = intval($b['venue_id']);
        $booked_map[$vid][] = [
            'date'  => $b['booked_date'],
            'title' => $b['title'],
        ];
    }
}

// 3. Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title           = trim($_POST['title'] ?? '');
    $description     = trim($_POST['description'] ?? '');
    $date_time       = trim($_POST['date_time'] ?? '');
    $capacity        = max(1, intval($_POST['event_capacity'] ?? 1000));
    $venue_selection = $_POST['venue_selection'] ?? 'existing';

    if ($title === '' || $date_time === '') {
        $feedback = ['type' => 'error', 'message' => 'Event title and schedule date/time are required.'];
    } else {
        $venue_id   = 0;
        $venue_name = '';
        $venue_cap  = 0;

        // A. Resolve Venue (Existing System Venue vs. Register New Custom Venue)
        if ($venue_selection === 'new') {
            $new_name    = trim($_POST['new_venue_name'] ?? '');
            $new_address = trim($_POST['new_venue_address'] ?? '');
            $new_cap     = max(1, intval($_POST['new_venue_capacity'] ?? $capacity));
            $lat         = trim($_POST['latitude'] ?? '');
            $lng         = trim($_POST['longitude'] ?? '');

            if ($new_name === '' || $new_address === '') {
                $feedback = ['type' => 'error', 'message' => 'Custom venue name and street address are required.'];
            } else {
                $final_address = ($lat !== '' && $lng !== '') ? "{$new_address} ({$lat}, {$lng})" : $new_address;
                $insVenue = $conn->prepare("INSERT INTO venue (name, address, capacity, is_active) VALUES (?, ?, ?, 1)");
                $insVenue->bind_param("ssi", $new_name, $final_address, $new_cap);
                if ($insVenue->execute()) {
                    $venue_id   = intval($insVenue->insert_id);
                    $venue_name = $new_name;
                    $venue_cap  = $new_cap;
                } else {
                    $feedback = ['type' => 'error', 'message' => 'Failed to register custom venue.'];
                }
                $insVenue->close();
            }
        } else {
            $venue_id = intval($_POST['existing_venue_id'] ?? 0);
            if ($venue_id <= 0) {
                $feedback = ['type' => 'error', 'message' => 'Please select an active venue from the list.'];
            } else {
                // Verify venue is ACTIVE (excludes Under Maintenance / Inactive)
                $vCheck = $conn->prepare("SELECT is_active, name, capacity FROM venue WHERE venue_id = ?");
                $vCheck->bind_param("i", $venue_id);
                $vCheck->execute();
                $vRow = $vCheck->get_result()->fetch_assoc();
                $vCheck->close();

                if (!$vRow || intval($vRow['is_active']) !== 1) {
                    $feedback = [
                        'type'    => 'error',
                        'message' => 'The selected venue is currently inactive or under maintenance. Please choose an active venue.'
                    ];
                } else {
                    $venue_name = $vRow['name'];
                    $venue_cap  = intval($vRow['capacity']);
                }
            }
        }

        // B. Enforce Venue Max Seat Capacity
        if ($feedback === null && $venue_id > 0 && $venue_cap > 0 && $capacity > $venue_cap) {
            $feedback = [
                'type'    => 'error',
                'message' => "Event capacity ({$capacity}) cannot exceed \"{$venue_name}\" maximum capacity ({$venue_cap} seats)."
            ];
        }

        // C. First-Come, First-Served Same-Day Double-Booking Check (across all organizers)
        if ($feedback === null && $venue_id > 0) {
            $dupCheck = $conn->prepare("
                SELECT e.event_id, e.title
                FROM event e
                WHERE e.venue_id = ? AND DATE(e.date_time) = DATE(?)
                LIMIT 1
            ");
            $dupCheck->bind_param("is", $venue_id, $date_time);
            $dupCheck->execute();
            $conflict = $dupCheck->get_result()->fetch_assoc();
            $dupCheck->close();

            if ($conflict) {
                $bookedDateLabel = date('F j, Y', strtotime($date_time));
                $feedback = [
                    'type'    => 'error',
                    'message' => "Booking Conflict: \"{$venue_name}\" is already booked on {$bookedDateLabel} for \"{$conflict['title']}\" (first-come, first-served). Please select a different date or venue."
                ];
            }
        }

        // D. Validate Ticket Seat Allocation Before Inserting
        $allocated_total = 0;
        if (isset($_POST['free_enabled'])) {
            $allocated_total += max(0, intval($_POST['free_quantity'] ?? 0));
        }
        if (isset($_POST['standard_enabled'])) {
            $allocated_total += max(0, intval($_POST['standard_quantity'] ?? 0));
        }
        if (isset($_POST['vip_enabled'])) {
            $allocated_total += max(0, intval($_POST['vip_quantity'] ?? 0));
        }

        if ($feedback === null && $allocated_total <= 0) {
            $feedback = ['type' => 'error', 'message' => 'Please enable at least one ticket tier with 1 or more seats.'];
        } elseif ($feedback === null && $allocated_total > $capacity) {
            $feedback = ['type' => 'error', 'message' => "Allocated ticket seats ({$allocated_total}) cannot exceed max event capacity ({$capacity})."];
        }

        // E. Insert Event & Enabled Ticket Tiers (Official Categories)
        if ($feedback === null && $venue_id > 0) {
            $stmt = $conn->prepare("INSERT INTO event (organizer_id, venue_id, title, description, date_time, capacity) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iisssi", $user_id, $venue_id, $title, $description, $date_time, $capacity);

            if ($stmt->execute()) {
                $new_event_id = intval($stmt->insert_id);
                $stmt->close();

                $tierStmt = $conn->prepare("INSERT INTO ticket_type (event_id, name, price, total_quantity, available_quantity) VALUES (?, ?, ?, ?, ?)");

                if (isset($_POST['free_enabled'])) {
                    $tName  = 'Free Admission';
                    $tPrice = 0.00;
                    $tQty   = max(1, intval($_POST['free_quantity'] ?? 0));
                    $tierStmt->bind_param("isdii", $new_event_id, $tName, $tPrice, $tQty, $tQty);
                    $tierStmt->execute();
                }

                if (isset($_POST['standard_enabled'])) {
                    $tName  = 'Standard General';
                    $tPrice = max(0.0, floatval($_POST['standard_price'] ?? 0));
                    $tQty   = max(1, intval($_POST['standard_quantity'] ?? 0));
                    $tierStmt->bind_param("isdii", $new_event_id, $tName, $tPrice, $tQty, $tQty);
                    $tierStmt->execute();
                }

                if (isset($_POST['vip_enabled'])) {
                    $tName  = 'VIP';
                    $tPrice = max(0.0, floatval($_POST['vip_price'] ?? 0));
                    $tQty   = max(1, intval($_POST['vip_quantity'] ?? 0));
                    $tierStmt->bind_param("isdii", $new_event_id, $tName, $tPrice, $tQty, $tQty);
                    $tierStmt->execute();
                }

                $tierStmt->close();

                header("Location: " . $back_url);
                exit;
            } else {
                $feedback = ['type' => 'error', 'message' => 'Failed to publish event. Please try again.'];
                $stmt->close();
            }
        }
    }
}

// 4. Default Map Preview Values (First Active Venue or Davao City Fallback)
$default_venue_name = 'Davao City, Philippines';
$default_map_query  = '7.07706,125.61619';

if (!empty($active_venues)) {
    $first = $active_venues[0];
    $default_venue_name = $first['name'];
    $default_map_query  = !empty($first['coords'])
        ? $first['coords']
        : trim($first['name'] . ', ' . $first['clean_address']);
}

$default_map_url = 'https://maps.google.com/maps?q=' . rawurlencode($default_map_query) . '&z=17&output=embed';

$viewData = [
    'page_title'         => 'Host New Event — EventPulse',
    'is_admin'           => $is_admin,
    'back_url'           => $back_url,
    'min_datetime'       => date('Y-m-d\TH:i'),
    'feedback'           => $feedback,
    'venues_list'        => $active_venues,
    'booked_map'         => $booked_map,
    'default_venue_name' => $default_venue_name,
    'default_map_url'    => $default_map_url,
];

$page_title = $viewData['page_title'];
include 'views/create_event_view.php';