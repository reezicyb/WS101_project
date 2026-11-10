<?php
include 'config/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT r.registration_id, r.registration_date, r.status, r.total_amount,
               t.name AS ticket_name, e.title AS event_title, p.payment_method, p.payment_status
        FROM registration r
        JOIN ticket_type t ON r.ticket_type_id = t.ticket_type_id
        JOIN event e ON t.event_id = e.event_id
        LEFT JOIN payment p ON r.registration_id = p.registration_id
        WHERE r.user_id = ?
        ORDER BY r.registration_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container" style="max-width: 1100px; margin: 40px auto; padding: 30px; background: #ffffff; border-radius: 10px; border: 1px solid #e2e8f0; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04), 0 4px 6px -2px rgba(0, 0, 0, 0.02);">
    
    <!-- HEADER TITLE & SUMMARY BADGE -->
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 25px; border-bottom: 1px solid #f1f5f9; padding-bottom: 20px;">
        <div>
            <h2 style="color: #0f172a; font-size: 1.5rem; font-weight: 700; letter-spacing: -0.02em;">My Ticket Bookings</h2>
            <p style="color: #64748b; font-size: 0.875rem; margin-top: 4px;">View your active event registrations, ticket receipts, and booking status.</p>
        </div>
        <div>
            <span style="background: #f1f5f9; color: #475569; padding: 6px 14px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">
                Total Bookings: <?php echo $result ? $result->num_rows : 0; ?>
            </span>
        </div>
    </div>

    <!-- TABLE CONTAINER -->
    <div style="overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 8px;">
        <table style="width: 100%; border-collapse: collapse; background: #ffffff; text-align: left;">
            <thead>
                <tr style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                    <th style="padding: 14px 18px; color: #475569; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Reg ID</th>
                    <th style="padding: 14px 18px; color: #475569; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Event Title</th>
                    <th style="padding: 14px 18px; color: #475569; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Ticket Category</th>
                    <th style="padding: 14px 18px; color: #475569; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Amount Paid</th>
                    <th style="padding: 14px 18px; color: #475569; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Payment Method</th>
                    <th style="padding: 14px 18px; color: #475569; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Status</th>
                    <th style="padding: 14px 18px; color: #475569; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Booking Date</th>
                    <th style="padding: 14px 18px; color: #475569; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; text-align: center;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid #f1f5f9; transition: background-color 0.15s ease;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='#ffffff'">
                            <td style="padding: 16px 18px; color: #64748b; font-weight: 500; font-size: 0.85rem;">#<?php echo $row['registration_id']; ?></td>
                            <td style="padding: 16px 18px;">
                                <div style="color: #0f172a; font-weight: 600; font-size: 0.9rem;"><?php echo htmlspecialchars($row['event_title']); ?></div>
                            </td>
                            <td style="padding: 16px 18px; color: #334155; font-size: 0.875rem;"><?php echo htmlspecialchars($row['ticket_name']); ?></td>
                            <td style="padding: 16px 18px; color: #0f172a; font-size: 0.875rem; font-weight: 600;">
                                <?php echo ($row['total_amount'] == 0) ? 'FREE' : '₱' . number_format($row['total_amount'], 2); ?>
                            </td>
                            <td style="padding: 16px 18px; color: #475569; font-size: 0.85rem;">
                                <?php 
                                    $method = $row['payment_method'] ?? 'Free Claim';
                                    if ($method === 'FREE_CLAIM') {
                                        echo 'Free Claim';
                                    } elseif (strpos($method, 'GCash') !== false) {
                                        echo 'GCash';
                                    } else {
                                        echo htmlspecialchars($method);
                                    }
                                ?>
                            </td>
                            <td style="padding: 16px 18px;">
                                <?php if (strtolower($row['status']) === 'confirmed'): ?>
                                    <span style="display: inline-flex; align-items: center; padding: 3px 9px; font-size: 0.725rem; font-weight: 600; border-radius: 12px; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">CONFIRMED</span>
                                <?php else: ?>
                                    <span style="display: inline-flex; align-items: center; padding: 3px 9px; font-size: 0.725rem; font-weight: 600; border-radius: 12px; background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1;">CANCELLED</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 16px 18px; color: #334155; font-size: 0.85rem; font-weight: 500;">
                                <?php echo date('M d, Y', strtotime($row['registration_date'])); ?>
                                <span style="color: #94a3b8; font-size: 0.8rem; display: block; font-weight: 400;"><?php echo date('h:i A', strtotime($row['registration_date'])); ?></span>
                            </td>
                            <td style="padding: 16px 18px; text-align: center; white-space: nowrap;">
                                <?php if (strtolower($row['status']) === 'confirmed'): ?>
                                    <a href="cancel_registration.php?registration_id=<?php echo $row['registration_id']; ?>" 
                                       onclick="return confirm('Are you sure you want to cancel this registration?');" 
                                       style="display: inline-block; background: #ef4444; color: #ffffff; padding: 6px 14px; border-radius: 5px; text-decoration: none; font-size: 0.8rem; font-weight: 600; transition: background 0.2s;" onmouseover="this.style.background='#dc2626'" onmouseout="this.style.background='#ef4444'">
                                        Cancel Booking
                                    </a>
                                <?php else: ?>
                                    <span style="color: #94a3b8; font-size: 0.85rem; font-weight: 500;">N/A</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="padding: 40px; text-align: center; color: #64748b; font-size: 0.9rem;">
                            You haven't booked any tickets yet. <a href="index.php" style="color: #2563eb; font-weight: 600; text-decoration: none;">Browse upcoming events here</a>.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>