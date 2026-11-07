<?php
include 'config/db.php';
include 'includes/header.php';

// AUTO-ARCHIVE: Mark past events as archived dynamically
$conn->query("UPDATE event SET is_archived = 1 WHERE date_time < NOW() AND is_archived = 0");

// READ: Select active, upcoming events only
$query = "SELECT e.*, v.name AS venue_name, v.address 
          FROM event e 
          JOIN venue v ON e.venue_id = v.venue_id 
          WHERE e.is_archived = 0 AND e.date_time >= NOW()
          ORDER BY e.date_time ASC";
$result = $conn->query($query);
?>

<div class="container" style="max-width: 1100px; margin: 40px auto; padding: 0 20px;">
    
    <!-- PAGE HEADER & COUNTER -->
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 30px; border-bottom: 1px solid #e2e8f0; padding-bottom: 20px;">
        <div>
            <h2 style="color: #0f172a; font-size: 1.6rem; font-weight: 700; letter-spacing: -0.02em; margin-top: 14px;">Upcoming Events</h2>
            <p style="color: #64748b; font-size: 0.9rem; margin-top: 4px;">Discover academic conferences, workshops, and campus seminars.</p>
        </div>
        <div>
            <span style="background: #f1f5f9; color: #475569; padding: 6px 14px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">
                Available Events: <?php echo $result ? $result->num_rows : 0; ?>
            </span>
        </div>
    </div>

    <!-- EVENT GRID -->
    <div class="event-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px;">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <?php
                    $event_id = $row['event_id'];
                    $t_query = $conn->query("SELECT MIN(price) AS min_price, MAX(price) AS max_price, SUM(available_quantity) AS total_avail FROM ticket_type WHERE event_id = $event_id");
                    $t_data = $t_query->fetch_assoc();
                    
                    $min_p = floatval($t_data['min_price'] ?? 0);
                    $max_p = floatval($t_data['max_price'] ?? 0);
                    $total_avail = intval($t_data['total_avail'] ?? 0);
                ?>
                <div class="card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03), 0 2px 4px -1px rgba(0, 0, 0, 0.02); transition: transform 0.2s ease, box-shadow 0.2s ease; margin-bottom: 14px;">
                    
                    <div>
                        <!-- PRICE & AVAILABILITY BADGES -->
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                            <div>
                                <?php if ($min_p == 0 && $max_p == 0): ?>
                                    <span style="display: inline-block; padding: 3px 9px; font-size: 0.725rem; font-weight: 700; border-radius: 12px; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">FREE</span>
                                <?php elseif ($min_p == 0): ?>
                                    <span style="display: inline-block; padding: 3px 9px; font-size: 0.725rem; font-weight: 700; border-radius: 12px; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">FREE - ₱<?php echo number_format($max_p, 2); ?></span>
                                <?php elseif ($min_p == $max_p): ?>
                                    <span style="display: inline-block; padding: 3px 9px; font-size: 0.725rem; font-weight: 700; border-radius: 12px; background: #f1f5f9; color: #0f172a; border: 1px solid #cbd5e1;">₱<?php echo number_format($min_p, 2); ?></span>
                                <?php else: ?>
                                    <span style="display: inline-block; padding: 3px 9px; font-size: 0.725rem; font-weight: 700; border-radius: 12px; background: #f1f5f9; color: #0f172a; border: 1px solid #cbd5e1;">₱<?php echo number_format($min_p, 2); ?> - ₱<?php echo number_format($max_p, 2); ?></span>
                                <?php endif; ?>
                            </div>

                            <span style="color: #64748b; font-size: 0.8rem; font-weight: 500;">
                                <?php echo number_format($total_avail); ?> seats left
                            </span>
                        </div>

                        <!-- TITLE & DESCRIPTION -->
                        <h3 style="color: #0f172a; font-size: 1.15rem; font-weight: 700; margin-bottom: 8px; line-height: 1.3;"><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p style="color: #475569; font-size: 0.875rem; line-height: 1.5; margin-bottom: 20px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                            <?php echo htmlspecialchars($row['description']); ?>
                        </p>
                    </div>

                    <div>
                        <!-- VENUE & SCHEDULE INFO -->
                        <div style="border-top: 1px solid #f1f5f9; padding-top: 14px; margin-bottom: 18px; font-size: 0.85rem; color: #334155;">
                            <div style="margin-bottom: 6px;">
                                <strong style="color: #475569;">Date & Time:</strong> 
                                <span style="color: #0f172a; font-weight: 500;"><?php echo date('M d, Y • h:i A', strtotime($row['date_time'])); ?></span>
                            </div>
                            <div>
                                <strong style="color: #475569;">Venue:</strong> 
                                <span><?php echo htmlspecialchars($row['venue_name']); ?></span>
                            </div>
                        </div>

                        <!-- BOOKING BUTTON WITH AUTHENTICATION CHECK -->
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="register.php?event_id=<?php echo $row['event_id']; ?>" 
                               style="display: block; text-align: center; background: #2563eb; color: #ffffff; padding: 10px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 0.875rem; transition: background 0.2s ease;" 
                               onmouseover="this.style.background='#1d4ed8'" 
                               onmouseout="this.style.background='#2563eb'">
                               Book Tickets
                            </a>
                        <?php else: ?>
                            <button type="button" 
                                    onclick="triggerLoginModal()" 
                                    style="display: block; width: 100%; text-align: center; background: #2563eb; color: #ffffff; border: none; padding: 10px; border-radius: 6px; font-weight: 600; font-size: 0.875rem; cursor: pointer; transition: background 0.2s ease;" 
                                    onmouseover="this.style.background='#1d4ed8'" 
                                    onmouseout="this.style.background='#2563eb'">
                               Book Tickets
                            </button>
                        <?php endif; ?>
                    </div>

                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="grid-column: 1 / -1; padding: 50px 20px; text-align: center; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px;">
                <p style="color: #64748b; font-size: 0.95rem;">No upcoming events available at this time. Check back later!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function triggerLoginModal() {
    // 1. Try invoking existing global JS functions if present in header
    if (typeof openLoginModal === "function") {
        openLoginModal();
        return;
    }
    if (typeof toggleLoginModal === "function") {
        toggleLoginModal();
        return;
    }

    // 2. Direct DOM Modal Search
    var modal = document.getElementById('loginModal') 
             || document.getElementById('login-modal') 
             || document.querySelector('.modal') 
             || document.querySelector('.login-modal');

    if (modal) {
        modal.style.display = 'flex';
        modal.classList.add('show', 'active');
    } else {
        // Fallback: Redirect to trigger show_login flag
        window.location.href = 'index.php?show_login=1';
    }
}
</script>

<?php include 'includes/footer.php'; ?>