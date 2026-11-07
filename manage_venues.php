<?php
include 'config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Access Control Check before HTML output
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// 1. TOGGLE VENUE SOFT STATUS (Handled BEFORE header.php include to prevent redirect warning)
if (isset($_GET['toggle_status'])) {
    $venue_id = intval($_GET['toggle_status']);
    
    $stmt = $conn->prepare("UPDATE venue SET is_active = IF(is_active = 1, 0, 1) WHERE venue_id = ?");
    $stmt->bind_param("i", $venue_id);
    $stmt->execute();
    
    header("Location: manage_venues.php");
    exit;
}

$message = "";

// 2. CREATE Venue (Handled BEFORE header.php include)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $capacity = intval($_POST['capacity']);
    $contact_number = trim($_POST['contact_number']);

    $stmt = $conn->prepare("INSERT INTO venue (name, address, capacity, contact_number, is_active) VALUES (?, ?, ?, ?, 1)");
    $stmt->bind_param("ssis", $name, $address, $capacity, $contact_number);
    if ($stmt->execute()) {
        $message = "<div style='color:#15803d; padding:12px; margin-bottom:20px; border:1px solid #bbf7d0; background:#f0fdf4; border-radius:6px; font-size:0.9rem;'>Venue created successfully and set to active.</div>";
    } else {
        $message = "<div style='color:#b91c1c; padding:12px; margin-bottom:20px; border:1px solid #fecaca; background:#fef2f2; border-radius:6px; font-size:0.9rem;'>Error creating venue.</div>";
    }
}

// 3. READ All Venues
$venues = $conn->query("SELECT * FROM venue ORDER BY venue_id DESC");

// Include header AFTER all redirect headers logic
include 'includes/header.php';
?>

<div class="container" style="max-width: 1100px; margin: 30px auto; padding: 25px; background: #ffffff; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
    
    <div style="margin-bottom: 25px; border-bottom: 1px solid #e2e8f0; padding-bottom: 15px;">
        <h2 style="color: #0f172a; font-size: 1.6rem;">Venue Management</h2>
        <p style="color: #64748b; font-size: 0.95rem; margin-top: 5px;">Add locations and manage active venue status for event selection.</p>
    </div>

    <?php echo $message; ?>

    <!-- ADD NEW VENUE FORM -->
    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 20px; margin-bottom: 30px;">
        <h3 style="color: #0f172a; font-size: 1.1rem; margin-bottom: 15px;">Add New Venue</h3>
        
        <form method="POST" action="">
            <input type="hidden" name="action" value="create">
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-bottom: 15px;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 5px;">Venue Name</label>
                    <input type="text" name="name" required placeholder="e.g. Grand City Hall" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.9rem;">
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 5px;">Full Address</label>
                    <input type="text" name="address" required placeholder="e.g. 123 Main St, Metro Center" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.9rem;">
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 5px;">Total Capacity (Seats)</label>
                    <input type="number" name="capacity" value="300" required style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.9rem;">
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 5px;">Contact Number (Optional)</label>
                    <input type="text" name="contact_number" placeholder="e.g. 555-0199" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.9rem;">
                </div>
            </div>

            <button type="submit" style="background: #2563eb; color: #ffffff; border: none; padding: 9px 18px; border-radius: 4px; font-weight: 600; font-size: 0.85rem; cursor: pointer;">
                Save Venue
            </button>
        </form>
    </div>

    <!-- VENUES TABLE -->
    <div>
        <h3 style="color: #0f172a; font-size: 1.2rem; margin-bottom: 15px;">System Venues</h3>
        <div style="overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 6px;">
            <table style="width: 100%; border-collapse: collapse; background: #ffffff; text-align: left;">
                <thead>
                    <tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 12px 16px; color: #475569; font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">ID</th>
                        <th style="padding: 12px 16px; color: #475569; font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Venue Name</th>
                        <th style="padding: 12px 16px; color: #475569; font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Address</th>
                        <th style="padding: 12px 16px; color: #475569; font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Capacity</th>
                        <th style="padding: 12px 16px; color: #475569; font-weight: 600; font-size: 0.85rem; text-transform: uppercase;">Status</th>
                        <th style="padding: 12px 16px; color: #475569; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($venues && $venues->num_rows > 0): ?>
                        <?php while($v = $venues->fetch_assoc()): ?>
                            <tr style="border-bottom: 1px solid #f1f5f9;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='#ffffff'">
                                <td style="padding: 12px 16px; color: #64748b; font-weight: 500;">#<?php echo $v['venue_id']; ?></td>
                                <td style="padding: 12px 16px;"><strong style="color: #0f172a; font-size: 0.9rem;"><?php echo htmlspecialchars($v['name']); ?></strong></td>
                                <td style="padding: 12px 16px; color: #334155; font-size: 0.9rem;"><?php echo htmlspecialchars($v['address']); ?></td>
                                <td style="padding: 12px 16px; color: #334155; font-size: 0.9rem;"><?php echo number_format($v['capacity']); ?> seats</td>
                                <td style="padding: 12px 16px;">
                                    <?php if ($v['is_active'] == 1): ?>
                                        <span style="display: inline-block; padding: 2px 7px; font-size: 0.75rem; font-weight: 600; border-radius: 4px; background: #dcfce7; color: #15803d;">ACTIVE</span>
                                    <?php else: ?>
                                        <span style="display: inline-block; padding: 2px 7px; font-size: 0.75rem; font-weight: 600; border-radius: 4px; background: #fee2e2; color: #b91c1c;">INACTIVE</span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 12px 16px; text-align: center;">
                                    <a href="manage_venues.php?toggle_status=<?php echo $v['venue_id']; ?>" 
                                       style="display: inline-block; background: #475569; color: #ffffff; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 0.8rem; font-weight: 500;">
                                       Toggle Status
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="padding: 20px; text-align: center; color: #64748b;">No venues found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>