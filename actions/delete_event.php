<?php
// actions/delete_event.php
include __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id']) && isset($_GET['event_id'])) {
    $event_id = intval($_GET['event_id']);
    $user_id  = intval($_SESSION['user_id']);
    $is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

    // 1. Verify owner or admin
    $stmt = $conn->prepare("SELECT organizer_id, title FROM event WHERE event_id = ?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $event = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($event && ($is_admin || intval($event['organizer_id']) === $user_id)) {
        $conn->begin_transaction();
        try {
            // Check confirmed tickets via ticket_type -> registration
            $chk = $conn->prepare("
                SELECT COUNT(r.registration_id) AS cnt, COALESCE(SUM(r.total_amount), 0) AS total
                FROM registration r
                JOIN ticket_type tt ON r.ticket_type_id = tt.ticket_type_id
                WHERE tt.event_id = ? AND r.status = 'confirmed'
            ");
            $chk->bind_param("i", $event_id);
            $chk->execute();
            $stats = $chk->get_result()->fetch_assoc();
            $chk->close();

            $refundCount  = intval($stats['cnt'] ?? 0);
            $refundAmount = floatval($stats['total'] ?? 0);

            // Mark confirmed registrations as refunded before cascade delete
            if ($refundCount > 0) {
                $ref = $conn->prepare("
                    UPDATE registration r
                    JOIN ticket_type tt ON r.ticket_type_id = tt.ticket_type_id
                    SET r.status = 'refunded'
                    WHERE tt.event_id = ? AND r.status = 'confirmed'
                ");
                if ($ref) {
                    $ref->bind_param("i", $event_id);
                    $ref->execute();
                    $ref->close();
                }
            }

            // 2. DELETE Operation (Cascades to ticket_type, registration, and payment)
            $del = $conn->prepare("DELETE FROM event WHERE event_id = ?");
            $del->bind_param("i", $event_id);
            $del->execute();
            $del->close();

            $conn->commit();

            if ($refundCount > 0) {
                $_SESSION['flash_success'] = "Event \"{$event['title']}\" deleted and {$refundCount} ticket(s) (₱" . number_format($refundAmount, 2) . ") queued for refund.";
            } else {
                $_SESSION['flash_success'] = "Event \"{$event['title']}\" deleted successfully.";
            }
        } catch (Throwable $e) {
            $conn->rollback();
            $_SESSION['flash_error'] = "Unable to delete event. Please try again.";
        }
    }
}

$redirect = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin')
    ? '../admin_dashboard.php'
    : '../my_hosted_events.php';

header("Location: {$redirect}");
exit;