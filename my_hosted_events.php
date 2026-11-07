<?php
include 'config/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// AUTO-ARCHIVE check before rendering table
$conn->query("UPDATE event SET is_archived = 1 WHERE date_time < NOW() AND is_archived = 0");

$sql = "SELECT e.*, v.name AS venue_name 
        FROM event e 
        JOIN venue v ON e.venue_id = v.venue_id 
        WHERE e.organizer_id = ? 
        ORDER BY e.date_time DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container" style="max-width: 1100px; margin: 40px auto; padding: 30px; background: #ffffff; border-radius: 10px; border: 1px solid #e2e8f0; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04), 0 4px 6px -2px rgba(0, 0, 0, 0.02);">
    
    <!-- HEADER TITLE & METRICS -->
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 25px; border-bottom: 1px solid #f1f5f9; padding-bottom: 20px;">
        <div>
            <h2 style="color: #0f172a; font-size: 1.5rem; font-weight: 700; letter-spacing: -0.02em;">Events You Are Hosting</h2>
            <p style="color: #64748b; font-size: 0.875rem; margin-top: 4px;">Manage your published event listings, venue details, and capacity control.</p>
        </div>
        <div>
            <span style="background: #f1f5f9; color: #475569; padding: 6px 14px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">
                Total Listings: <?php echo $result ? $result->num_rows : 0; ?>
            </span>
        </div>
    </div>

    <!-- TABLE CONTAINER -->
    <div style="overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 8px;">
        <table style="width: 100%; border-collapse: collapse; background: #ffffff; text-align: left;">
            <thead>
                <tr style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                    <th style="padding: 14px 18px; color: #475569; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Event ID</th>
                    <th style="padding: 14px 18px; color: #475569; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Title</th>
                    <th style="padding: 14px 18px; color: #475569; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Venue</th>
                    <th style="padding: 14px 18px; color: #475569; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Date & Schedule</th>
                    <th style="padding: 14px 18px; color: #475569; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Capacity</th>
                    <th style="padding: 14px 18px; color: #475569; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Status</th>
                    <th style="padding: 14px 18px; color: #475569; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <?php $is_past = strtotime($row['date_time']) < time(); ?>
                        <tr style="border-bottom: 1px solid #f1f5f9; transition: background-color 0.15s ease;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='#ffffff'">
                            <td style="padding: 16px 18px; color: #64748b; font-weight: 500; font-size: 0.85rem;">#<?php echo $row['event_id']; ?></td>
                            <td style="padding: 16px 18px;">
                                <div style="color: #0f172a; font-weight: 600; font-size: 0.9rem;"><?php echo htmlspecialchars($row['title']); ?></div>
                            </td>
                            <td style="padding: 16px 18px; color: #334155; font-size: 0.875rem;"><?php echo htmlspecialchars($row['venue_name']); ?></td>
                            <td style="padding: 16px 18px; color: #334155; font-size: 0.85rem; font-weight: 500;">
                                <?php echo date('M d, Y', strtotime($row['date_time'])); ?>
                                <span style="color: #94a3b8; font-size: 0.8rem; display: block; font-weight: 400;"><?php echo date('h:i A', strtotime($row['date_time'])); ?></span>
                            </td>
                            <td style="padding: 16px 18px; color: #334155; font-size: 0.875rem; font-weight: 500;"><?php echo number_format($row['capacity']); ?> seats</td>
                            <td style="padding: 16px 18px;">
                                <?php if ($is_past || $row['is_archived'] == 1): ?>
                                    <span style="display: inline-flex; align-items: center; padding: 3px 9px; font-size: 0.725rem; font-weight: 600; border-radius: 12px; background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1;">ARCHIVED</span>
                                <?php else: ?>
                                    <span style="display: inline-flex; align-items: center; padding: 3px 9px; font-size: 0.725rem; font-weight: 600; border-radius: 12px; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">UPCOMING</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 16px 18px; text-align: center; white-space: nowrap;">
                                <a href="edit_event.php?event_id=<?php echo $row['event_id']; ?>" 
                                   style="display: inline-block; background: #f59e0b; color: #ffffff; padding: 6px 14px; border-radius: 5px; text-decoration: none; font-size: 0.8rem; font-weight: 600; margin-right: 4px; transition: background 0.2s;" onmouseover="this.style.background='#d97706'" onmouseout="this.style.background='#f59e0b'">
                                   Edit
                                </a>
                                <a href="delete_event.php?event_id=<?php echo $row['event_id']; ?>" 
                                   onclick="return confirm('Are you sure you want to delete this event?');" 
                                   style="display: inline-block; background: #ef4444; color: #ffffff; padding: 6px 14px; border-radius: 5px; text-decoration: none; font-size: 0.8rem; font-weight: 600; transition: background 0.2s;" onmouseover="this.style.background='#dc2626'" onmouseout="this.style.background='#ef4444'">
                                   Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="padding: 40px; text-align: center; color: #64748b; font-size: 0.9rem;">
                            No events currently hosted. Click <strong>+ Host Event</strong> in the navigation header to publish your first listing.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>