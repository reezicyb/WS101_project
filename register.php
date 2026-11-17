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

$user_id = $_SESSION['user_id'];
$event_id = isset($_GET['event_id']) ? intval($_GET['event_id']) : 0;

// SERVER-SIDE DUPLICATE TICKET CHECK (JOIN ticket_type to access event_id)
$check_existing = $conn->prepare("
    SELECT r.registration_id 
    FROM registration r 
    JOIN ticket_type t ON r.ticket_type_id = t.ticket_type_id 
    WHERE r.user_id = ? AND t.event_id = ? AND r.status != 'cancelled' 
    LIMIT 1
");
$check_existing->bind_param("ii", $user_id, $event_id);
$check_existing->execute();
$existing_result = $check_existing->get_result();

if ($existing_result && $existing_result->num_rows > 0) {
    // User already holds an active ticket for this event
    include 'includes/header.php';
    ?>
    <div class="relative min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 py-12 px-4 sm:px-6 lg:px-8 flex items-center justify-center">
        <!-- BACKGROUND GLOW EFFECT -->
        <div class="absolute top-1/4 left-1/3 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl shadow-black relative z-10 text-center">
            <div class="w-16 h-16 rounded-2xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 flex items-center justify-center mx-auto mb-5 shadow-lg shadow-emerald-500/10">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h2 class="text-2xl font-black text-white mb-2">Ticket Already Reserved</h2>
            <p class="text-xs text-slate-400 mb-6 leading-relaxed">
                You already hold a confirmed ticket reservation for this event. Each user account is restricted to one ticket per event.
            </p>
            <a href="my_registrations.php" class="inline-flex items-center justify-center gap-2 w-full bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-bold py-3.5 rounded-xl text-xs uppercase tracking-wider transition-all duration-200 shadow-lg shadow-blue-600/25">
                <span>View My Tickets</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    </div>
    <?php
    include 'includes/footer.php';
    exit;
}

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
$user_stmt = $conn->prepare("SELECT first_name, last_name FROM user WHERE user_id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_data = $user_stmt->get_result()->fetch_assoc();

// Ensure session holds last_name for global header usage
if (!empty($user_data['last_name'])) {
    $_SESSION['last_name'] = $user_data['last_name'];
}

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

        $message = "<div class='text-emerald-400 bg-emerald-500/10 border border-emerald-500/30 p-4 rounded-xl text-sm mb-6 flex items-center justify-between shadow-lg shadow-emerald-500/5'><span>Registration Successful! Confirmation ID: <strong class='text-white'>#$registration_id</strong></span> <a href='my_registrations.php' class='font-bold underline hover:text-emerald-300 ml-2'>View My Tickets &rarr;</a></div>";
    } else {
        $message = "<div class='text-red-400 bg-red-500/10 border border-red-500/30 p-4 rounded-xl text-sm mb-6 shadow-lg shadow-red-500/5'>Selected ticket category is sold out!</div>";
    }
}

// Include header AFTER output redirection logic completes
include 'includes/header.php';
?>

<!-- MAIN REGISTRATION SECTION -->
<div class="relative min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 py-12 px-4 sm:px-6 lg:px-8 flex items-center justify-center">
    
    <!-- BACKGROUND GLOW EFFECT -->
    <div class="absolute top-1/4 left-1/3 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-2xl bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl shadow-black relative z-10 overflow-hidden">
        
        <!-- HEADER -->
        <div class="mb-8 pb-6 border-b border-slate-800">
            <span class="text-[10px] font-bold text-sky-400 uppercase tracking-widest block mb-1">Ticket Reservation</span>
            <h2 class="text-2xl font-black text-white tracking-tight">Register for <?php echo htmlspecialchars($event['title']); ?></h2>
            <p class="text-xs text-slate-400 mt-2 flex items-center gap-1.5">
                <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span><strong>Venue:</strong> <?php echo htmlspecialchars($event['venue_name']); ?></span>
            </p>
        </div>

        <?php echo $message; ?>

        <!-- FORM -->
        <form method="POST" action="" class="space-y-5">
            <div>
                <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Attendee Name</label>
                <input type="text" value="<?php echo htmlspecialchars($full_name); ?>" disabled class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-sm text-slate-300 font-semibold cursor-not-allowed select-none">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Select Ticket Category</label>
                <select name="ticket_type_id" id="ticket_type_id" onchange="checkFreeTicket()" required class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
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

            <div id="payment_method_box">
                <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Payment Method</label>
                <select name="payment_method" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                    <option value="GCash">GCash</option>
                    <option value="Credit Card">Credit Card</option>
                    <option value="PayPal">PayPal</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-bold py-3 px-4 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/25 transition-all duration-200 mt-4">
                Confirm & Complete Registration
            </button>
        </form>
    </div>
</div>

<script src="assets/js/main.js"></script>

<?php include 'includes/footer.php'; ?>