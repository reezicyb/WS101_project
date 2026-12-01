<?php
include 'config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Check Authentication BEFORE any HTML headers are sent
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?show_login=1");
    exit;
}

$user_id  = intval($_SESSION['user_id']);$event_id = isset($_GET['event_id']) ? intval($_GET['event_id']) : 0;

if ($event_id <= 0) {
    header("Location: index.php");
    exit;
}

// SERVER-SIDE DUPLICATE TICKET CHECK
$check_existing =$conn->prepare("
    SELECT r.registration_id
    FROM registration r
    JOIN ticket_type t ON r.ticket_type_id = t.ticket_type_id
    WHERE r.user_id = ? AND t.event_id = ? AND LOWER(r.status) != 'cancelled'
    LIMIT 1
");
$check_existing->bind_param("ii", $user_id, $event_id);$check_existing->execute();
$existing_result =$check_existing->get_result();
$has_existing_ticket = ($existing_result && $existing_result->num_rows > 0);$check_existing->close();

$event = null;
$tickets_list = [];$full_name = "";
$message = "";

if (!$has_existing_ticket) {
    // Fetch Event Details
    $event_stmt =$conn->prepare("SELECT e.*, v.name AS venue_name FROM event e JOIN venue v ON e.venue_id = v.venue_id WHERE e.event_id = ?");
    $event_stmt->bind_param("i", $event_id);
    $event_stmt->execute();$event = $event_stmt->get_result()->fetch_assoc();$event_stmt->close();

    if (!$event) {
        header("Location: index.php");
        exit;
    }

    // Fetch Full Name (First Name + Last Name) from database or session
    $user_stmt =$conn->prepare("SELECT first_name, last_name FROM user WHERE user_id = ?");
    $user_stmt->bind_param("i", $user_id);
    $user_stmt->execute();$user_data = $user_stmt->get_result()->fetch_assoc();$user_stmt->close();

    if (!empty($user_data['last_name'])) {
        $_SESSION['last_name'] =$user_data['last_name'];
    }

    $full_name = trim(($user_data['first_name'] ?? '') . ' ' . ($user_data['last_name'] ?? ''));
    if (empty($full_name)) {
        $full_name = "User #" . $user_id;
    }

    // 2. Handle Ticket Registration POST Form
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $ticket_type_id = intval($_POST['ticket_type_id'] ?? 0);

        $conn->begin_transaction();
        try {
            $t_stmt =$conn->prepare("SELECT price, available_quantity FROM ticket_type WHERE ticket_type_id = ? AND event_id = ? FOR UPDATE");
            $t_stmt->bind_param("ii", $ticket_type_id,$event_id);
            $t_stmt->execute();$ticket_data = $t_stmt->get_result()->fetch_assoc();$t_stmt->close();

            if ($ticket_data && intval($ticket_data['available_quantity']) > 0) {
                $total_amount = floatval($ticket_data['price']);

                if ($total_amount == 0.0) {$payment_method = 'Free Claim';
                } else {
                    $raw_method = trim($_POST['payment_method'] ?? 'GCash');$allowed = ['GCash', 'Credit Card', 'PayPal'];
                    $payment_method = in_array($raw_method, $allowed, true) ?$raw_method : 'GCash';
                }

                // Insert Registration Record
                $reg_stmt =$conn->prepare("INSERT INTO registration (user_id, ticket_type_id, status, total_amount) VALUES (?, ?, 'confirmed', ?)");
                $reg_stmt->bind_param("iid", $user_id,$ticket_type_id, $total_amount);$reg_stmt->execute();
                $registration_id =$conn->insert_id;
                $reg_stmt->close();

                // Insert Payment Record
                $pay_stmt =$conn->prepare("INSERT INTO payment (registration_id, ticket_type_id, payment_method, payment_status) VALUES (?, ?, ?, 'completed')");
                $pay_stmt->bind_param("iis", $registration_id, $ticket_type_id,$payment_method);
                $pay_stmt->execute();$pay_stmt->close();

                // Update Ticket Stock
                $update_stock =$conn->prepare("UPDATE ticket_type SET available_quantity = available_quantity - 1 WHERE ticket_type_id = ?");
                $update_stock->bind_param("i", $ticket_type_id);
                $update_stock->execute();$update_stock->close();

                $conn->commit();

                $message = "<div class='text-emerald-400 bg-emerald-500/10 border border-emerald-500/30 p-4 rounded-xl text-sm mb-6 flex items-center justify-between shadow-lg shadow-emerald-500/5'><span>Registration Successful! Confirmation ID: <strong class='text-white'>#$registration_id</strong></span> <a href='my_registration.php' class='font-bold underline hover:text-emerald-300 ml-2'>View My Tickets &rarr;</a></div>";
            } else {
                $conn->rollback();$message = "<div class='text-red-400 bg-red-500/10 border border-red-500/30 p-4 rounded-xl text-sm mb-6 shadow-lg shadow-red-500/5'>Selected ticket category is sold out!</div>";
            }
        } catch (Throwable $e) {
            $conn->rollback();$message = "<div class='text-red-400 bg-red-500/10 border border-red-500/30 p-4 rounded-xl text-sm mb-6 shadow-lg shadow-red-500/5'>Unable to process registration right now. Please try again.</div>";
        }
    }

    // Fetch Ticket Tiers
    $tickets_stmt =$conn->prepare("SELECT * FROM ticket_type WHERE event_id = ? ORDER BY price ASC, ticket_type_id ASC");
    $tickets_stmt->bind_param("i", $event_id);$tickets_stmt->execute();
    $tickets_res =$tickets_stmt->get_result();
    while ($row =$tickets_res->fetch_assoc()) {
        $tickets_list[] =$row;
    }
    $tickets_stmt->close();
}

include 'views/register_event_view.php';