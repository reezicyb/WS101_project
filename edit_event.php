<?php
include 'config/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$event_id = isset($_GET['event_id']) ? intval($_GET['event_id']) : 0;
$user_id = $_SESSION['user_id'];
$is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

// 1. READ Event to verify owner or admin
$stmt = $conn->prepare("SELECT * FROM event WHERE event_id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();

if (!$event || (!$is_admin && $event['organizer_id'] != $user_id)) {
    echo "<div class='container'><p style='color:red;'>Unauthorized or event not found.</p></div>";
    include 'includes/footer.php';
    exit;
}

// 2. FETCH all associated ticket types for this event
$t_stmt = $conn->prepare("SELECT * FROM ticket_type WHERE event_id = ? ORDER BY ticket_type_id ASC");
$t_stmt->bind_param("i", $event_id);
$t_stmt->execute();
$ticket_result = $t_stmt->get_result();

$tickets = [];
while ($row = $ticket_result->fetch_assoc()) {
    $tickets[$row['name']] = $row;
}

$message = "";
// Fetch active venues + currently selected venue even if inactive
$venues = $conn->query("SELECT * FROM venue WHERE is_active = 1 OR venue_id = " . intval($event['venue_id']) . " ORDER BY name ASC");

// 3. UPDATE Event Operation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $date_time = $_POST['date_time'];
    $venue_id = intval($_POST['venue_id']);
    $capacity = intval($_POST['capacity']);

    $update_event = $conn->prepare("UPDATE event SET title = ?, description = ?, date_time = ?, venue_id = ?, capacity = ? WHERE event_id = ?");
    $update_event->bind_param("sssiii", $title, $description, $date_time, $venue_id, $capacity, $event_id);
    
    if ($update_event->execute()) {
        
        // Update Free Admission Tier if exists
        if (isset($tickets['Free Admission']) && isset($_POST['free_qty'])) {
            $free_qty = intval($_POST['free_qty']);
            $sold = $tickets['Free Admission']['total_quantity'] - $tickets['Free Admission']['available_quantity'];
            $new_avail = max(0, $free_qty - $sold);

            $u_t = $conn->prepare("UPDATE ticket_type SET total_quantity = ?, available_quantity = ? WHERE ticket_type_id = ?");
            $u_t->bind_param("iii", $free_qty, $new_avail, $tickets['Free Admission']['ticket_type_id']);
            $u_t->execute();
        }

        // Update General Admission Tier if exists
        if (isset($tickets['General Admission']) && isset($_POST['ga_price'])) {
            $ga_price = floatval($_POST['ga_price']);
            $ga_qty = intval($_POST['ga_qty']);
            $sold = $tickets['General Admission']['total_quantity'] - $tickets['General Admission']['available_quantity'];
            $new_avail = max(0, $ga_qty - $sold);

            $u_t = $conn->prepare("UPDATE ticket_type SET price = ?, total_quantity = ?, available_quantity = ? WHERE ticket_type_id = ?");
            $u_t->bind_param("diii", $ga_price, $ga_qty, $new_avail, $tickets['General Admission']['ticket_type_id']);
            $u_t->execute();
        }

        // Update VIP Pass Tier if exists
        if (isset($tickets['VIP Pass']) && isset($_POST['vip_price'])) {
            $vip_price = floatval($_POST['vip_price']);
            $vip_qty = intval($_POST['vip_qty']);
            $sold = $tickets['VIP Pass']['total_quantity'] - $tickets['VIP Pass']['available_quantity'];
            $new_avail = max(0, $vip_qty - $sold);

            $u_t = $conn->prepare("UPDATE ticket_type SET price = ?, total_quantity = ?, available_quantity = ? WHERE ticket_type_id = ?");
            $u_t->bind_param("diii", $vip_price, $vip_qty, $new_avail, $tickets['VIP Pass']['ticket_type_id']);
            $u_t->execute();
        }

        $message = "<div style='color:green; padding:10px; margin-bottom:15px; border:1px solid green; background:#f0fdf4;'>Event updated successfully! <a href='my_hosted_events.php'>Back to Hosted Events</a></div>";
        
        // Refresh event data & ticket list
        $stmt->execute();
        $event = $stmt->get_result()->fetch_assoc();

        $t_stmt->execute();
        $ticket_result = $t_stmt->get_result();
        $tickets = [];
        while ($row = $ticket_result->fetch_assoc()) {
            $tickets[$row['name']] = $row;
        }
    } else {
        $message = "<div style='color:red; padding:10px; margin-bottom:15px; border:1px solid red; background:#fef2f2;'>Failed to update event.</div>";
    }
}
?>

<div class="container">
    <h2>Edit Event #<?php echo $event['event_id']; ?></h2>
    <br>
    <?php echo $message; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Event Title:</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($event['title']); ?>" required>
        </div>

        <div class="form-group">
            <label>Description:</label>
            <textarea name="description" rows="4" required><?php echo htmlspecialchars($event['description']); ?></textarea>
        </div>

        <div class="form-group">
            <label>Date & Time:</label>
            <input type="datetime-local" name="date_time" value="<?php echo date('Y-m-d\TH:i', strtotime($event['date_time'])); ?>" required>
        </div>

        <div class="form-group">
            <label>Venue / Location:</label>
            <select name="venue_id" required>
                <?php while($v = $venues->fetch_assoc()): ?>
                    <option value="<?php echo $v['venue_id']; ?>" <?php echo $v['venue_id'] == $event['venue_id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($v['name']) . " - " . htmlspecialchars($v['address']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Total Capacity (Seats/Attendees):</label>
            <input type="number" name="capacity" value="<?php echo $event['capacity']; ?>" required>
        </div>

        <hr style="margin: 20px 0;">
        <h3>Configured Ticket Tiers</h3>
        <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 15px;">Update pricing and quantity limits for active ticket tiers.</p>

        <?php if (isset($tickets['Free Admission'])): ?>
            <div class="ticket-box" style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 15px; margin-bottom: 15px;">
                <h4 style="color: #1e293b; margin-bottom: 10px;">Free Admission</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>Price ($):</label>
                        <input type="text" value="0.00 (FREE)" disabled style="background: #e2e8f0;">
                    </div>
                    <div class="form-group">
                        <label>Max Quantity:</label>
                        <input type="number" name="free_qty" value="<?php echo $tickets['Free Admission']['total_quantity']; ?>" required>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if (isset($tickets['General Admission'])): ?>
            <div class="ticket-box" style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 15px; margin-bottom: 15px;">
                <h4 style="color: #1e293b; margin-bottom: 10px;">General Admission</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>Price ($):</label>
                        <input type="number" step="0.01" name="ga_price" value="<?php echo $tickets['General Admission']['price']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Max Quantity:</label>
                        <input type="number" name="ga_qty" value="<?php echo $tickets['General Admission']['total_quantity']; ?>" required>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if (isset($tickets['VIP Pass'])): ?>
            <div class="ticket-box" style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 15px; margin-bottom: 15px;">
                <h4 style="color: #1e293b; margin-bottom: 10px;">VIP Pass</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>Price ($):</label>
                        <input type="number" step="0.01" name="vip_price" value="<?php echo $tickets['VIP Pass']['price']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Max Quantity:</label>
                        <input type="number" name="vip_qty" value="<?php echo $tickets['VIP Pass']['total_quantity']; ?>" required>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <button type="submit" class="btn btn-warning" style="margin-top: 10px;">Save Changes</button>
        <a href="my_hosted_events.php" class="btn" style="background: #64748b; margin-top: 10px;">Cancel</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>