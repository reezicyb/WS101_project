<?php
// actions/cancel_registration.php
include '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id']) && isset($_GET['registration_id'])) {
    $registration_id = intval($_GET['registration_id']);
    $user_id         = intval($_SESSION['user_id']);

    // 1. READ registration to get ticket_type_id
    $stmt =$conn->prepare("SELECT ticket_type_id FROM registration WHERE registration_id = ? AND user_id = ? AND status = 'confirmed'");
    $stmt->bind_param("ii", $registration_id,$user_id);
    $stmt->execute();$reg = $stmt->get_result()->fetch_assoc();$stmt->close();

    if ($reg) {
        $ticket_type_id = intval($reg['ticket_type_id']);

        // 2. UPDATE registration status to cancelled
        $update =$conn->prepare("UPDATE registration SET status = 'cancelled' WHERE registration_id = ?");
        $update->bind_param("i", $registration_id);
        $update->execute();$update->close();

        // 3. UPDATE payment status to cancelled in payment table
        $update_payment =$conn->prepare("UPDATE payment SET payment_status = 'cancelled' WHERE registration_id = ?");
        $update_payment->bind_param("i", $registration_id);
        $update_payment->execute();$update_payment->close();

        // 4. RESTORE available ticket quantity
        $restore =$conn->prepare("UPDATE ticket_type SET available_quantity = available_quantity + 1 WHERE ticket_type_id = ?");
        $restore->bind_param("i", $ticket_type_id);
        $restore->execute();$restore->close();
    }
}

header("Location: ../my_registration.php");
exit;