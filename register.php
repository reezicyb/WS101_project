<?php
include 'config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Check Authentication BEFORE any HTML headers are sent
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?show_login=1");
    exit;
}

$event_id = isset($_GET['event_id']) ? intval($_GET['event_id']) : 0;

// Fetch Event Details
$event_stmt = $conn->prepare("SELECT e.*, v.name AS venue_name FROM event e JOIN venue v ON e.venue_id = v.venue_id WHERE e.event_id = ?");
$event_stmt->bind_param("i", $event_id);
$event_stmt->execute();
$event = $event_stmt->get_result()->fetch_assoc();

if (!$event) {
    header("Location: index.php");
    exit;
}

// Fetch Ticket Tiers
$tickets_stmt = $conn->prepare("SELECT * FROM ticket_type WHERE event_id = ?");
$tickets_stmt->bind_param("i", $event_id);
$tickets_stmt->execute();
$tickets = $tickets_stmt->get_result();

// Fetch Full Name (First Name + Last Name) from database or session
$user_id = $_SESSION['user_id'];
$user_stmt = $conn->prepare("SELECT first_name, last_name FROM user WHERE user_id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_data = $user_stmt->get_result()->fetch_assoc();

$full_name = trim(($user_data['first_name'] ?? '') . ' ' . ($user_data['last_name'] ?? ''));
if (empty($full_name)) {
    $full_name = "User #" . $user_id;
}

$message = "";

// 2. Handle Ticket Registration POST Form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ticket_type_id = intval($_POST['ticket_type_id']);

    $t_stmt = $conn->prepare("SELECT price, available_quantity FROM ticket_type WHERE ticket_type_id = ?");
    $t_stmt->bind_param("i", $ticket_type_id);
    $t_stmt->execute();
    $ticket_data = $t_stmt->get_result()->fetch_assoc();

    if ($ticket_data && $ticket_data['available_quantity'] > 0) {
        $total_amount = floatval($ticket_data['price']);
        
        // Standardized to 'Free Claim' and clean payment values
        if ($total_amount == 0) {
            $payment_method = 'Free Claim';
        } else {
            $raw_method = $_POST['payment_method'] ?? 'GCash';
            $payment_method = (strpos($raw_method, 'GCash') !== false) ? 'GCash' : $raw_method;
        }

        // Insert Registration Record
        $reg_stmt = $conn->prepare("INSERT INTO registration (user_id, ticket_type_id, status, total_amount) VALUES (?, ?, 'confirmed', ?)");
        $reg_stmt->bind_param("iid", $user_id, $ticket_type_id, $total_amount);
        $reg_stmt->execute();
        $registration_id = $conn->insert_id;

        // Insert Payment Record
        $pay_stmt = $conn->prepare("INSERT INTO payment (registration_id, ticket_type_id, payment_method, payment_status) VALUES (?, ?, ?, 'completed')");
        $pay_stmt->bind_param("iis", $registration_id, $ticket_type_id, $payment_method);
        $pay_stmt->execute();

        // Update Ticket Stock
        $update_stock = $conn->prepare("UPDATE ticket_type SET available_quantity = available_quantity - 1 WHERE ticket_type_id = ?");
        $update_stock->bind_param("i", $ticket_type_id);
        $update_stock->execute();

        $message = "<div style='color:#15803d; padding:12px; margin-bottom:20px; border:1px solid #bbf7d0; background:#f0fdf4; border-radius:6px; font-size:0.9rem;'>Registration Successful! Confirmation ID: #$registration_id</div>";
    } else {
        $message = "<div style='color:#b91c1c; padding:12px; margin-bottom:20px; border:1px solid #fecaca; background:#fef2f2; border-radius:6px; font-size:0.9rem;'>Selected ticket category is sold out!</div>";
    }
}

// Include header AFTER output redirection logic completes
include 'includes/header.php';
?>

<div class="container" style="max-width: 800px; margin: 40px auto; padding: 30px; background: #ffffff; border-radius: 10px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
    
    <div style="margin-bottom: 25px; border-bottom: 1px solid #f1f5f9; padding-bottom: 15px;">
        <h2 style="color: #0f172a; font-size: 1.5rem; font-weight: 700;">Register for <?php echo htmlspecialchars($event['title']); ?></h2>
        <p style="color: #64748b; font-size: 0.9rem; margin-top: 4px;"><strong>Venue:</strong> <?php echo htmlspecialchars($event['venue_name']); ?></p>
    </div>

    <?php echo $message; ?>

    <form method="POST" action="">
        <div style="margin-bottom: 18px;">
            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Attendee Name:</label>
            <input type="text" value="<?php echo htmlspecialchars($full_name); ?>" disabled style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #f8fafc; color: #0f172a; font-weight: 600; font-size: 0.9rem;">
        </div>

        <div style="margin-bottom: 18px;">
            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Select Ticket Category:</label>
            <select name="ticket_type_id" id="ticket_type_id" onchange="checkFreeTicket()" required style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.9rem;">
                <?php while($t = $tickets->fetch_assoc()): ?>
                    <?php 
                        $price_text = ($t['price'] == 0) ? "FREE" : "₱" . number_format($t['price'], 2); 
                    ?>
                    <option value="<?php echo $t['ticket_type_id']; ?>" 
                            data-price="<?php echo $t['price']; ?>"
                            <?php echo $t['available_quantity'] <= 0 ? 'disabled' : ''; ?>>
                        <?php echo htmlspecialchars($t['name']) . " — " . $price_text . " (" . number_format($t['available_quantity']) . " seats left)"; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div style="margin-bottom: 22px;" id="payment_method_box">
            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Payment Method:</label>
            <select name="payment_method" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.9rem;">
                <option value="GCash">GCash</option>
                <option value="Credit Card">Credit Card</option>
                <option value="PayPal">PayPal</option>
            </select>
        </div>

        <button type="submit" style="background: #2563eb; color: #ffffff; border: none; padding: 11px 22px; border-radius: 6px; font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">
            Confirm & Complete Registration
        </button>
    </form>
</div>

<script>
function checkFreeTicket() {
    const select = document.getElementById('ticket_type_id');
    if (!select || select.options.length === 0) return;
    
    const selectedOption = select.options[select.selectedIndex];
    const price = parseFloat(selectedOption.getAttribute('data-price'));
    const paymentBox = document.getElementById('payment_method_box');

    if (price === 0) {
        paymentBox.style.display = 'none';
    } else {
        paymentBox.style.display = 'block';
    }
}
document.addEventListener("DOMContentLoaded", checkFreeTicket);
</script>

<?php include 'includes/footer.php'; ?>