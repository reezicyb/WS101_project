<?php
// manage_venues.php — Controller
include 'config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Access Control Check before HTML output
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// 1. TOGGLE VENUE SOFT STATUS (Quick Toggle)
if (isset($_GET['toggle_status'])) {
    $venue_id = intval($_GET['toggle_status']);

    $stmt =$conn->prepare("UPDATE venue SET is_active = IF(is_active = 1, 0, 1) WHERE venue_id = ?");
    $stmt->bind_param("i", $venue_id);
    $stmt->execute();$stmt->close();

    header("Location: manage_venues.php");
    exit;
}

$feedback = null;

// 2. CREATE Official Venue
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) &&$_POST['action'] === 'create') {
    $name           = trim($_POST['name'] ?? '');
    $address        = trim($_POST['address'] ?? '');
    $capacity       = max(1, intval($_POST['capacity'] ?? 300));
    $contact_number = trim($_POST['contact_number'] ?? '');

    $lat = trim($_POST['latitude'] ?? '');
    $lng = trim($_POST['longitude'] ?? '');
    if ($lat !== '' && $lng !== '') {$address .= " ({$lat}, {$lng})";
    }

    if ($name === '' || $address === '') {$feedback = [
            'type'    => 'error',
            'message' => 'Venue name and address are required.'
        ];
    } else {
        $stmt =$conn->prepare("INSERT INTO venue (name, address, capacity, contact_number, is_active) VALUES (?, ?, ?, ?, 1)");
        $stmt->bind_param("ssis", $name,$address, $capacity,$contact_number);
        if ($stmt->execute()) {$feedback = [
                'type'    => 'success',
                'message' => 'Official Venue created successfully and set to active.'
            ];
        } else {
            $feedback = [
                'type'    => 'error',
                'message' => 'Error creating venue. Please try again.'
            ];
        }
        $stmt->close();
    }
}

// 3. UPDATE Venue (Status, Capacity, Contact, and Exact GPS Coordinates — Name & Base Address Locked)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {$venue_id       = intval($_POST['venue_id'] ?? 0);$capacity       = max(1, intval($_POST['capacity'] ?? 300));$contact_number = trim($_POST['contact_number'] ?? '');$is_active      = (isset($_POST['is_active']) && intval($_POST['is_active']) === 1) ? 1 : 0;
    $lat            = trim($_POST['latitude'] ?? '');
    $lng            = trim($_POST['longitude'] ?? '');

    $fetch =$conn->prepare("SELECT address FROM venue WHERE venue_id = ?");
    $fetch->bind_param("i", $venue_id);
    $fetch->execute();$existing = $fetch->get_result()->fetch_assoc();$fetch->close();

    if ($existing) {$base_address  = trim(preg_replace('/\s*\([-+]?\d+\.\d+,\s*[-+]?\d+\.\d+\)\s*$/', '', $existing['address']));$final_address = ($lat !== '' &&$lng !== '')
            ? "{$base_address} ({$lat}, {$lng})"
            : $base_address;

        $upd =$conn->prepare("UPDATE venue SET address = ?, capacity = ?, contact_number = ?, is_active = ? WHERE venue_id = ?");
        $upd->bind_param("sisii", $final_address, $capacity,$contact_number, $is_active,$venue_id);

        if ($upd->execute()) {$feedback = [
                'type'    => 'success',
                'message' => 'Venue status updated successfully.'
            ];
        } else {
            $feedback = [
                'type'    => 'error',
                'message' => 'Failed to update venue. Please try again.'
            ];
        }
        $upd->close();
    } else {
        $feedback = [
            'type'    => 'error',
            'message' => 'Venue record not found.'
        ];
    }
}

// 4. DELETE Venue (Safely blocks deletion if linked to existing events)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) &&$_POST['action'] === 'delete') {
    $venue_id = intval($_POST['venue_id'] ?? 0);

    $chk =$conn->prepare("SELECT COUNT(*) AS total FROM event WHERE venue_id = ?");
    $chk->bind_param("i", $venue_id);
    $chk->execute();$linked_events = intval($chk->get_result()->fetch_assoc()['total'] ?? 0);$chk->close();

    if ($linked_events > 0) {$feedback = [
            'type'    => 'error',
            'message' => "Cannot delete this venue because it is currently assigned to {$linked_events} event(s). Set its status to Under Maintenance / Inactive instead."
        ];
    } else {
        $del =$conn->prepare("DELETE FROM venue WHERE venue_id = ?");
        $del->bind_param("i", $venue_id);
        if ($del->execute() && $del->affected_rows > 0) {$feedback = [
                'type'    => 'success',
                'message' => 'Venue permanently deleted from the system.'
            ];
        } else {
            $feedback = [
                'type'    => 'error',
                'message' => 'Could not delete venue. It may have already been removed.'
            ];
        }
        $del->close();
    }
}

// 5. READ All Venues with linked event count
$venues_result =$conn->query("
    SELECT v.*, COUNT(e.event_id) AS event_count
    FROM venue v
    LEFT JOIN event e ON e.venue_id = v.venue_id
    GROUP BY v.venue_id
    ORDER BY v.venue_id DESC
");
$venues_list = [];

if ($venues_result &&$venues_result->num_rows > 0) {
    while ($row =$venues_result->fetch_assoc()) {
        $lat = '';$lng = '';
        if (preg_match('/\(([-+]?\d+\.\d+),\s*([-+]?\d+\.\d+)\)\s*$/',$row['address'], $m)) {$lat = trim($m[1]);$lng = trim($m[2]); }$row['clean_address'] = trim(preg_replace('/\s*\([-+]?\d+\.\d+,\s*[-+]?\d+\.\d+\)\s*$/', '',$row['address']));
        $row['lat']           =$lat;
        $row['lng']           =$lng;
        $row['event_count']   = intval($row['event_count']);
        $venues_list[]        =$row;
    }
}

$viewData = [
    'page_title'      => 'Venue Management — EventPulse',
    'feedback'        => $feedback,
    'venues'          => $venues_list,
    'default_map_url' => 'https://maps.google.com/maps?q=' . urlencode('Davao City, Philippines') . '&z=14&output=embed',
];

$page_title =$viewData['page_title'];
include 'views/manage_venues_view.php';