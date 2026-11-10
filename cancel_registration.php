<?php
include 'config/db.php';
session_start();

if (isset($_SESSION['user_id']) && isset($_GET['registration_id'])) {
    $registration_id = intval($_GET['registration_id']);
    $user_id = $_SESSION['user_id'];

    // READ registration to get ticket_type_id
    $stmt = $conn->prepare("SELECT ticket_type_id FROM registration WHERE registration_id = ? AND user_id = ? AND status = 'confirmed'");
    $stmt->bind_param("ii", $registration_id, $user_id);
    $stmt->execute();
    $reg = $stmt->get_result()->fetch_assoc();

    if ($reg) {
        $ticket_type_id = $reg['ticket_type_id'];

        // 1. UPDATE registration status to cancelled
        $update = $conn->prepare("UPDATE registration SET status = 'cancelled' WHERE registration_id = ?");
        $update->bind_param("i", $registration_id);
        $update->execute();

        // 2. UPDATE payment status to cancelled in payment table
        $update_payment = $conn->prepare("UPDATE payment SET payment_status = 'cancelled' WHERE registration_id = ?");
        $update_payment->bind_param("i", $registration_id);
        $update_payment->execute();

        // 3. RESTORE available ticket quantity
        $restore = $conn->prepare("UPDATE ticket_type SET available_quantity = available_quantity + 1 WHERE ticket_type_id = ?");
        $restore->bind_param("i", $ticket_type_id);
        $restore->execute();
    }
}

header("Location: my_registrations.php");
exit;
?>