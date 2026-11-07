<?php
include 'config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check Authentication BEFORE any HTML headers are sent
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?show_login=1");
    exit;
}

$message = "";
// Filter dropdown to list ONLY active venues
$venues = $conn->query("SELECT * FROM venue WHERE is_active = 1 ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $date_time = $_POST['date_time'];
    $capacity = intval($_POST['capacity']);
    $organizer_id = $_SESSION['user_id'];
    $venue_id = 0;

    // Handle venue selection (existing vs custom)
    if (isset($_POST['venue_type']) && $_POST['venue_type'] === 'new') {
        $venue_name = trim($_POST['new_venue_name']);
        $venue_address = trim($_POST['new_venue_address']);
        $venue_contact = trim($_POST['new_venue_contact']);

        $v_stmt = $conn->prepare("INSERT INTO venue (name, address, capacity, contact_number, is_active) VALUES (?, ?, ?, ?, 1)");
        $v_stmt->bind_param("ssis", $venue_name, $venue_address, $capacity, $venue_contact);
        $v_stmt->execute();
        $venue_id = $conn->insert_id;
    } else {
        $venue_id = intval($_POST['venue_id']);
    }

    // Ticket Toggles Check (GA, VIP, and Free)
    $ga_enabled = isset($_POST['ga_enabled']);
    $vip_enabled = isset($_POST['vip_enabled']);
    $free_enabled = isset($_POST['free_enabled']);

    if (!$ga_enabled && !$vip_enabled && !$free_enabled) {
        $message = "<div style='color:#b91c1c; padding:12px 16px; margin-bottom:20px; border:1px solid #fecaca; background:#fef2f2; border-radius:6px; font-size:0.9rem;'>Please enable at least one ticket tier (Free Admission, General Admission, or VIP Pass)!</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO event (organizer_id, venue_id, title, description, date_time, capacity, is_archived) VALUES (?, ?, ?, ?, ?, ?, 0)");
        $stmt->bind_param("iisssi", $organizer_id, $venue_id, $title, $description, $date_time, $capacity);
        
        if ($stmt->execute()) {
            $event_id = $conn->insert_id;
            
            // Insert Free Admission Tier if enabled
            if ($free_enabled) {
                $free_qty = intval($_POST['free_qty']);
                $t_stmt = $conn->prepare("INSERT INTO ticket_type (event_id, name, price, total_quantity, available_quantity) VALUES (?, 'Free Admission', 0.00, ?, ?)");
                $t_stmt->bind_param("iii", $event_id, $free_qty, $free_qty);
                $t_stmt->execute();
            }

            // Insert General Admission Tier if enabled
            if ($ga_enabled) {
                $ga_price = floatval($_POST['ga_price']);
                $ga_qty = intval($_POST['ga_qty']);
                $t_stmt = $conn->prepare("INSERT INTO ticket_type (event_id, name, price, total_quantity, available_quantity) VALUES (?, 'General Admission', ?, ?, ?)");
                $t_stmt->bind_param("idii", $event_id, $ga_price, $ga_qty, $ga_qty);
                $t_stmt->execute();
            }

            // Insert VIP Pass Tier if enabled
            if ($vip_enabled) {
                $vip_price = floatval($_POST['vip_price']);
                $vip_qty = intval($_POST['vip_qty']);
                $t_stmt = $conn->prepare("INSERT INTO ticket_type (event_id, name, price, total_quantity, available_quantity) VALUES (?, 'VIP Pass', ?, ?, ?)");
                $t_stmt->bind_param("idii", $event_id, $vip_price, $vip_qty, $vip_qty);
                $t_stmt->execute();
            }

            $message = "<div style='color:#15803d; padding:12px 16px; margin-bottom:20px; border:1px solid #bbf7d0; background:#f0fdf4; border-radius:6px; font-size:0.9rem;'>Event published successfully with configured ticket tiers! <a href='my_hosted_events.php' style='color:#15803d; font-weight:600;'>View your hosted events &rarr;</a></div>";
        } else {
            $message = "<div style='color:#b91c1c; padding:12px 16px; margin-bottom:20px; border:1px solid #fecaca; background:#fef2f2; border-radius:6px; font-size:0.9rem;'>Error publishing event. Please try again.</div>";
        }
    }
}

include 'includes/header.php';
?>

<div class="container" style="max-width: 850px; margin: 40px auto; padding: 32px;">
    
    <!-- PAGE HEADER -->
    <div style="margin-bottom: 28px; border-bottom: 1px solid #e2e8f0; padding-bottom: 18px;">
        <h2 style="color: #0f172a; font-size: 1.5rem; font-weight: 700; letter-spacing: -0.02em;">Host a New Event</h2>
        <p style="color: #64748b; font-size: 0.875rem; margin-top: 4px;">Publish an upcoming academic conference, seminar, or workshop.</p>
    </div>

    <?php echo $message; ?>

    <form method="POST" action="">
        
        <!-- SECTION 1: EVENT DETAILS -->
        <h3 style="font-size: 1.05rem; font-weight: 700; color: #1e293b; margin-bottom: 16px;">1. Event Overview</h3>

        <div class="form-group">
            <label>Event Title:</label>
            <input type="text" name="title" placeholder="e.g. Philippine AI & Cybersecurity Symposium 2027" required>
        </div>

        <div class="form-group">
            <label>Description:</label>
            <textarea name="description" rows="4" placeholder="Provide a detailed summary of agenda, speakers, and topics..." required></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Date & Time:</label>
                <input type="datetime-local" name="date_time" required>
            </div>

            <div class="form-group">
                <label>Total Event Capacity (Seats):</label>
                <input type="number" name="capacity" value="200" min="1" required>
            </div>
        </div>

        <!-- SECTION 2: VENUE SELECTION -->
        <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 30px 0;">
        <h3 style="font-size: 1.05rem; font-weight: 700; color: #1e293b; margin-bottom: 16px;">2. Venue & Location</h3>

        <div class="form-group" style="display: flex; gap: 24px; margin-bottom: 18px;">
            <label style="display: inline-flex; align-items: center; gap: 8px; font-weight: 500; cursor: pointer; color: #0f172a;">
                <input type="radio" name="venue_type" value="existing" checked onclick="toggleVenueFields(false)" style="width: auto;"> Select Existing Venue
            </label>
            <label style="display: inline-flex; align-items: center; gap: 8px; font-weight: 500; cursor: pointer; color: #0f172a;">
                <input type="radio" name="venue_type" value="new" onclick="toggleVenueFields(true)" style="width: auto;"> Add Custom / Rented Venue
            </label>
        </div>

        <div class="form-group" id="existing_venue_box">
            <label>Choose Approved Venue:</label>
            <select name="venue_id">
                <?php while($v = $venues->fetch_assoc()): ?>
                    <option value="<?php echo $v['venue_id']; ?>">
                        <?php echo htmlspecialchars($v['name']) . " — " . htmlspecialchars($v['address']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div id="new_venue_box" style="display: none; background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px dashed #cbd5e1; margin-bottom: 20px;">
            <div class="form-group">
                <label>Venue / Building Name:</label>
                <input type="text" name="new_venue_name" placeholder="e.g. SMX Convention Center Davao">
            </div>
            <div class="form-group">
                <label>Full Address:</label>
                <input type="text" name="new_venue_address" placeholder="e.g. J.P. Laurel Ave, Lanang, Davao City">
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label>Venue Contact Number (Optional):</label>
                <input type="text" name="new_venue_contact" placeholder="e.g. (082) 285-1000">
            </div>
        </div>

        <!-- SECTION 3: TICKET TIERS -->
        <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 30px 0;">
        <h3 style="font-size: 1.05rem; font-weight: 700; color: #1e293b; margin-bottom: 4px;">3. Ticket Tier Settings</h3>
        <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 20px;">Configure pricing and inventory allocation for attendees in Philippine Pesos (₱).</p>

        <!-- Free Admission Option -->
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px; margin-bottom: 16px;">
            <label style="font-size: 0.95rem; font-weight: 600; color: #0f172a; display: flex; align-items: center; gap: 10px; cursor: pointer;">
                <input type="checkbox" name="free_enabled" id="free_enabled" onclick="toggleTicketBox('free')" style="width: auto;"><span>Free Admission Tier</span>
                <span class="badge" style="background: #ecfdf5; color: #047857; border-color: #a7f3d0; margin-left: auto;">₱0.00</span>
            </label>
            
            <div id="free_details" style="display: none; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 16px; padding-top: 16px; border-top: 1px solid #f1f5f9;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label>Price (₱):</label>
                    <input type="text" value="₱0.00 (FREE)" disabled>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label>Quantity Limit (Seats):</label>
                    <input type="number" name="free_qty" value="100" min="1">
                </div>
            </div>
        </div>

        <!-- General Admission Option -->
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px; margin-bottom: 16px;">
            <label style="font-size: 0.95rem; font-weight: 600; color: #0f172a; display: flex; align-items: center; gap: 10px; cursor: pointer;">
                <input type="checkbox" name="ga_enabled" id="ga_enabled" checked onclick="toggleTicketBox('ga')" style="width: auto;"><span>General Admission Tier</span>
                <span class="badge" style="margin-left: auto;">Standard</span>
            </label>
            
            <div id="ga_details" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 16px; padding-top: 16px; border-top: 1px solid #f1f5f9;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label>Price (₱):</label>
                    <input type="number" step="0.01" name="ga_price" value="750.00" min="0">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label>Quantity Limit (Seats):</label>
                    <input type="number" name="ga_qty" value="150" min="1">
                </div>
            </div>
        </div>

        <!-- VIP Pass Option -->
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px; margin-bottom: 24px;">
            <label style="font-size: 0.95rem; font-weight: 600; color: #0f172a; display: flex; align-items: center; gap: 10px; cursor: pointer;">
                <input type="checkbox" name="vip_enabled" id="vip_enabled" onclick="toggleTicketBox('vip')" style="width: auto;"><span>VIP Pass Tier</span>
                <span class="badge" style="background: #fdf3d1; color: #ffc400; border-color: #f5e394; margin-left: auto;">VIP</span>
            </label>
            
            <div id="vip_details" style="display: none; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 16px; padding-top: 16px; border-top: 1px solid #f1f5f9;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label>Price (₱):</label>
                    <input type="number" step="0.01" name="vip_price" value="2500.00" min="0">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label>Quantity Limit (Seats):</label>
                    <input type="number" name="vip_qty" value="50" min="1">
                </div>
            </div>
        </div>

        <button type="submit" class="btn" style="width: 100%; padding: 12px; font-size: 0.95rem;">
            Publish Event
        </button>
    </form>
</div>

<script>
function toggleVenueFields(isNew) {
    document.getElementById('existing_venue_box').style.display = isNew ? 'none' : 'block';
    document.getElementById('new_venue_box').style.display = isNew ? 'block' : 'none';
}

function toggleTicketBox(type) {
    const isChecked = document.getElementById(type + '_enabled').checked;
    document.getElementById(type + '_details').style.display = isChecked ? 'grid' : 'none';
}
</script>

<?php include 'includes/footer.php'; ?>