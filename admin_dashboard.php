<?php
include 'config/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// AUTO-ARCHIVE past events dynamically
$conn->query("UPDATE event SET is_archived = 1 WHERE date_time < NOW() AND is_archived = 0");

// Metric Queries
$total_users = $conn->query("SELECT COUNT(*) AS total FROM user")->fetch_assoc()['total'];
$total_events = $conn->query("SELECT COUNT(*) AS total FROM event")->fetch_assoc()['total'];
$total_registrations = $conn->query("SELECT COUNT(*) AS total FROM registration")->fetch_assoc()['total'];
$total_revenue = $conn->query("SELECT SUM(total_amount) AS total FROM registration WHERE status='confirmed'")->fetch_assoc()['total'];

// List Queries
$users_result = $conn->query("SELECT user_id, first_name, last_name, email, role, create_at FROM user ORDER BY create_at DESC");
$events_result = $conn->query("SELECT e.event_id, e.title, e.date_time, e.is_archived, u.first_name, u.last_name, v.name AS venue_name 
                               FROM event e 
                               JOIN user u ON e.organizer_id = u.user_id 
                               JOIN venue v ON e.venue_id = v.venue_id 
                               ORDER BY e.date_time DESC");
?>

<div class="container" style="max-width: 1100px; margin: 30px auto; padding: 25px; background: #ffffff; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
    
    <div style="margin-bottom: 25px; border-bottom: 1px solid #e2e8f0; padding-bottom: 15px;">
        <h2 style="color: #0f172a; font-size: 1.6rem;">Admin Control Center</h2>
        <p style="color: #64748b; font-size: 0.95rem; margin-top: 5px;">System-wide overview, user analytics, and event moderation panel.</p>
    </div>

    <!-- METRICS GRID -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-bottom: 35px;">
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #2563eb; border-radius: 6px; padding: 18px;">
            <p style="color: #64748b; font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">Total Users</p>
            <p style="font-size: 1.8rem; font-weight: 700; color: #0f172a; margin-top: 5px;"><?php echo number_format($total_users); ?></p>
        </div>

        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #059669; border-radius: 6px; padding: 18px;">
            <p style="color: #64748b; font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">Total Events</p>
            <p style="font-size: 1.8rem; font-weight: 700; color: #0f172a; margin-top: 5px;"><?php echo number_format($total_events); ?></p>
        </div>

        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #d97706; border-radius: 6px; padding: 18px;">
            <p style="color: #64748b; font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">Registrations</p>
            <p style="font-size: 1.8rem; font-weight: 700; color: #0f172a; margin-top: 5px;"><?php echo number_format($total_registrations); ?></p>
        </div>

        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #7c3aed; border-radius: 6px; padding: 18px;">
            <p style="color: #64748b; font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">Total Revenue</p>
            <p style="font-size: 1.8rem; font-weight: 700; color: #0f172a; margin-top: 5px;">₱<?php echo number_format($total_revenue ?? 0, 2); ?></p>
        </div>
    </div>

    <!-- SYSTEM EVENTS TABLE -->
    <div style="margin-bottom: 40px;">
        <h3 style="color: #0f172a; font-size: 1.2rem; margin-bottom: 15px;">All System Events</h3>
        <div style="overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 6px;">
            <table style="width: 100%; border-collapse: collapse; background: #ffffff; text-align: left;">
                <thead>
                    <tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 12px 16px; color: #475569; font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">ID</th>
                        <th style="padding: 12px 16px; color: #475569; font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Title</th>
                        <th style="padding: 12px 16px; color: #475569; font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Organizer</th>
                        <th style="padding: 12px 16px; color: #475569; font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Venue</th>
                        <th style="padding: 12px 16px; color: #475569; font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Date</th>
                        <th style="padding: 12px 16px; color: #475569; font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Status</th>
                        <th style="padding: 12px 16px; color: #475569; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($events_result && $events_result->num_rows > 0): ?>
                        <?php while($e = $events_result->fetch_assoc()): ?>
                            <?php $is_past = strtotime($e['date_time']) < time(); ?>
                            <tr style="border-bottom: 1px solid #f1f5f9;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='#ffffff'">
                                <td style="padding: 12px 16px; color: #64748b; font-weight: 500;">#<?php echo $e['event_id']; ?></td>
                                <td style="padding: 12px 16px;"><strong style="color: #0f172a; font-size: 0.9rem;"><?php echo htmlspecialchars($e['title']); ?></strong></td>
                                <td style="padding: 12px 16px; color: #334155; font-size: 0.9rem;"><?php echo htmlspecialchars($e['first_name'] . ' ' . $e['last_name']); ?></td>
                                <td style="padding: 12px 16px; color: #334155; font-size: 0.9rem;"><?php echo htmlspecialchars($e['venue_name']); ?></td>
                                <td style="padding: 12px 16px; color: #334155; font-size: 0.85rem;"><?php echo date('M d, Y', strtotime($e['date_time'])); ?></td>
                                <td style="padding: 12px 16px;">
                                    <?php if ($is_past || $e['is_archived'] == 1): ?>
                                        <span style="display: inline-block; padding: 2px 7px; font-size: 0.75rem; font-weight: 600; border-radius: 4px; background: #e2e8f0; color: #64748b;">ARCHIVED</span>
                                    <?php else: ?>
                                        <span style="display: inline-block; padding: 2px 7px; font-size: 0.75rem; font-weight: 600; border-radius: 4px; background: #dcfce7; color: #15803d;">UPCOMING</span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 12px 16px; text-align: center; white-space: nowrap;">
                                    <a href="edit_event.php?event_id=<?php echo $e['event_id']; ?>" 
                                       style="display: inline-block; background: #d97706; color: #ffffff; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 0.8rem; font-weight: 500; margin-right: 4px;">
                                       Edit
                                    </a>
                                    <a href="delete_event.php?event_id=<?php echo $e['event_id']; ?>" 
                                       onclick="return confirm('Are you sure you want to delete this event?');" 
                                       style="display: inline-block; background: #dc2626; color: #ffffff; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 0.8rem; font-weight: 500;">
                                       Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" style="padding: 20px; text-align: center; color: #64748b;">No events recorded in system.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- REGISTERED ACCOUNTS TABLE -->
    <div>
        <h3 style="color: #0f172a; font-size: 1.2rem; margin-bottom: 15px;">Registered User Accounts</h3>
        <div style="overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 6px;">
            <table style="width: 100%; border-collapse: collapse; background: #ffffff; text-align: left;">
                <thead>
                    <tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 12px 16px; color: #475569; font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">User ID</th>
                        <th style="padding: 12px 16px; color: #475569; font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Full Name</th>
                        <th style="padding: 12px 16px; color: #475569; font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Email Address</th>
                        <th style="padding: 12px 16px; color: #475569; font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Role</th>
                        <th style="padding: 12px 16px; color: #475569; font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Registered On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($users_result && $users_result->num_rows > 0): ?>
                        <?php while($u = $users_result->fetch_assoc()): ?>
                            <tr style="border-bottom: 1px solid #f1f5f9;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='#ffffff'">
                                <td style="padding: 12px 16px; color: #64748b; font-weight: 500;">#<?php echo $u['user_id']; ?></td>
                                <td style="padding: 12px 16px;"><strong style="color: #0f172a; font-size: 0.9rem;"><?php echo htmlspecialchars($u['first_name'] . ' ' . $u['last_name']); ?></strong></td>
                                <td style="padding: 12px 16px; color: #334155; font-size: 0.9rem;"><?php echo htmlspecialchars($u['email']); ?></td>
                                <td style="padding: 12px 16px;">
                                    <?php if ($u['role'] === 'admin'): ?>
                                        <span style="display: inline-block; padding: 2px 7px; font-size: 0.75rem; font-weight: 600; border-radius: 4px; background: #e0e7ff; color: #3730a3;">ADMIN</span>
                                    <?php else: ?>
                                        <span style="display: inline-block; padding: 2px 7px; font-size: 0.75rem; font-weight: 600; border-radius: 4px; background: #f1f5f9; color: #475569;">USER</span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 12px 16px; color: #64748b; font-size: 0.85rem;"><?php echo date('M d, Y', strtotime($u['create_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>