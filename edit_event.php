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
    echo "<div class='max-w-4xl mx-auto my-12 p-6 bg-red-500/10 border border-red-500/30 text-red-400 rounded-2xl text-sm font-semibold text-center'>Unauthorized access or event listing not found.</div>";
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

        $message = "<div class='text-emerald-400 bg-emerald-500/10 border border-emerald-500/30 p-4 rounded-xl text-sm mb-6 flex items-center justify-between shadow-lg shadow-emerald-500/5'><span>Event updated successfully!</span> <a href='my_hosted_events.php' class='font-bold underline hover:text-emerald-300 ml-2'>Back to Hosted Events &rarr;</a></div>";
        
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
        $message = "<div class='text-red-400 bg-red-500/10 border border-red-500/30 p-4 rounded-xl text-sm mb-6 shadow-lg shadow-red-500/5'>Failed to update event details. Please try again.</div>";
    }
}
?>

<!-- MAIN EDIT EVENT SECTION -->
<div class="relative min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 py-12 px-4 sm:px-6 lg:px-8 overflow-hidden">
    
    <!-- BACKGROUND AMBIENT GLOW EFFECTS -->
    <div class="absolute top-1/4 left-1/3 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-4xl mx-auto relative z-10">
        
        <!-- PAGE HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end pb-8 mb-8 border-b border-slate-800/80 gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-xs font-bold uppercase tracking-widest mb-3">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    Listing Management
                </div>
                <h1 class="text-3xl sm:text-4xl font-black text-white tracking-tight">
                    Edit Event <span class="text-slate-500 font-mono">#<?php echo sprintf('%04d', $event['event_id']); ?></span>
                </h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-1 max-w-xl">
                    Modify schedule information, venue locations, overall capacity limits, and custom ticket tiers.
                </p>
            </div>

            <div class="bg-slate-900/90 border border-slate-800 px-4 py-2.5 rounded-2xl shadow-xl flex items-center gap-2 text-xs">
                <span class="text-slate-400 font-semibold uppercase tracking-wider">Organizer ID:</span>
                <span class="font-bold text-sky-400 font-mono">#<?php echo sprintf('%04d', $event['organizer_id']); ?></span>
            </div>
        </div>

        <?php echo $message; ?>

        <!-- FORM CONTAINER -->
        <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-6 sm:p-8 shadow-2xl shadow-black/50 backdrop-blur-xl">
            <form method="POST" action="" class="space-y-6">
                
                <!-- EVENT TITLE -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Event Title</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($event['title']); ?>" required placeholder="e.g., National Tech & AI Summit 2027" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition font-semibold">
                </div>

                <!-- EVENT DESCRIPTION -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Event Description</label>
                    <textarea name="description" rows="4" required placeholder="Provide a detailed overview of agenda, keynote speakers, and topics..." class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition leading-relaxed"><?php echo htmlspecialchars($event['description']); ?></textarea>
                </div>

                <!-- DATE/TIME & VENUE GRID -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Date & Time Schedule</label>
                        <input type="datetime-local" name="date_time" value="<?php echo date('Y-m-d\TH:i', strtotime($event['date_time'])); ?>" required class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition font-medium">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Venue / Hosted Location</label>
                        <select name="venue_id" required class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition font-medium">
                            <?php while($v = $venues->fetch_assoc()): ?>
                                <option value="<?php echo $v['venue_id']; ?>" <?php echo $v['venue_id'] == $event['venue_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($v['name']) . " — " . htmlspecialchars($v['address']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>

                <!-- CAPACITY -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Total Event Capacity (Total Max Seats)</label>
                    <input type="number" name="capacity" value="<?php echo $event['capacity']; ?>" required min="1" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition font-bold font-mono">
                </div>

                <div class="h-[1px] bg-slate-800 my-6"></div>

                <!-- TICKET TIERS SECTION -->
                <div>
                    <div class="mb-6">
                        <span class="text-[10px] font-bold text-amber-400 uppercase tracking-widest block mb-0.5">Seat Allocation & Pricing</span>
                        <h3 class="text-lg font-black text-white tracking-tight">Configured Ticket Tiers</h3>
                        <p class="text-xs text-slate-400 mt-1">Adjust pricing rates and total availability caps for each enabled tier in Philippine Pesos (₱).</p>
                    </div>

                    <!-- Free Admission Tier -->
                    <?php if (isset($tickets['Free Admission'])): ?>
                        <div class="bg-slate-950/80 border border-slate-800 rounded-xl p-5 mb-4 relative overflow-hidden">
                            <div class="flex justify-between items-center mb-4">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                    <h4 class="text-sm font-extrabold text-white">Free Admission Tier</h4>
                                </div>
                                <span class="px-2.5 py-1 text-[10px] font-black rounded-lg bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 uppercase tracking-wider">₱0.00 FREE</span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Ticket Price (₱)</label>
                                    <input type="text" value="₱0.00 (COMPLIMENTARY)" disabled class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-xs text-slate-500 font-bold cursor-not-allowed select-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">Max Seat Allocation</label>
                                    <input type="number" name="free_qty" value="<?php echo $tickets['Free Admission']['total_quantity']; ?>" required min="0" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white font-bold font-mono focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition">
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- General Admission Tier -->
                    <?php if (isset($tickets['General Admission'])): ?>
                        <div class="bg-slate-950/80 border border-slate-800 rounded-xl p-5 mb-4 relative overflow-hidden">
                            <div class="flex justify-between items-center mb-4">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                                    <h4 class="text-sm font-extrabold text-white">General Admission Tier</h4>
                                </div>
                                <span class="px-2.5 py-1 text-[10px] font-black rounded-lg bg-sky-500/10 text-sky-400 border border-sky-500/30 uppercase tracking-wider">STANDARD TIER</span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">Price Rate (₱)</label>
                                    <input type="number" step="0.01" name="ga_price" value="<?php echo $tickets['General Admission']['price']; ?>" required min="0" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white font-bold font-mono focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">Max Seat Allocation</label>
                                    <input type="number" name="ga_qty" value="<?php echo $tickets['General Admission']['total_quantity']; ?>" required min="0" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white font-bold font-mono focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition">
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- VIP Pass Tier -->
                    <?php if (isset($tickets['VIP Pass'])): ?>
                        <div class="bg-slate-950/80 border border-slate-800 rounded-xl p-5 mb-5 relative overflow-hidden">
                            <div class="flex justify-between items-center mb-4">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                    <h4 class="text-sm font-extrabold text-white">VIP Pass Tier</h4>
                                </div>
                                <span class="px-2.5 py-1 text-[10px] font-black rounded-lg bg-amber-500/10 text-amber-400 border border-amber-500/30 uppercase tracking-wider">PREMIUM TIER</span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">Price Rate (₱)</label>
                                    <input type="number" step="0.01" name="vip_price" value="<?php echo $tickets['VIP Pass']['price']; ?>" required min="0" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white font-bold font-mono focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">Max Seat Allocation</label>
                                    <input type="number" name="vip_qty" value="<?php echo $tickets['VIP Pass']['total_quantity']; ?>" required min="0" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white font-bold font-mono focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition">
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- ACTION BUTTONS -->
                <div class="flex items-center gap-4 pt-4 border-t border-slate-800">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 font-black py-3 px-6 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-amber-500/20 transition-all duration-200">
                        Save Event Changes
                    </button>
                    <a href="my_hosted_events.php" class="px-6 py-3 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold rounded-xl text-xs uppercase tracking-wider transition duration-200 text-center">
                        Cancel
                    </a>
                </div>
            </form>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>