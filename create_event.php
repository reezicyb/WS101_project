<?php
include 'config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Access Control: Require login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?show_login=1");
    exit;
}

$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$message = "";

// Fetch Active Venues for Dropdown Selection
$venues_result = $conn->query("SELECT venue_id, name, address, capacity FROM venue WHERE is_active = 1 ORDER BY name ASC");

// Handle Event Creation Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $organizer_id = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $date_time = $_POST['date_time'];
    $event_capacity = intval($_POST['event_capacity'] ?? 1000);
    $venue_selection = $_POST['venue_selection']; // 'existing' or 'new'

    $conn->begin_transaction();

    try {
        // Handle Venue Assignment
        if ($venue_selection === 'new') {
            $new_venue_name = trim($_POST['new_venue_name']);
            $new_venue_address = trim($_POST['new_venue_address']);
            $new_venue_capacity = intval($_POST['new_venue_capacity']);

            // Append GPS Coordinates to Address if specified for precise map embeds
            $lat = trim($_POST['latitude'] ?? '');
            $lng = trim($_POST['longitude'] ?? '');
            if (!empty($lat) && !empty($lng)) {
                $new_venue_address .= " (" . $lat . ", " . $lng . ")";
            }

            $stmt_v = $conn->prepare("INSERT INTO venue (name, address, capacity, is_active) VALUES (?, ?, ?, 1)");
            $stmt_v->bind_param("ssi", $new_venue_name, $new_venue_address, $new_venue_capacity);
            $stmt_v->execute();
            $venue_id = $conn->insert_id;
        } else {
            $venue_id = intval($_POST['existing_venue_id']);
        }

        // Insert Event Record (Matches EXACT columns: organizer_id, venue_id, title, description, date_time, capacity, is_archived)
        $stmt_e = $conn->prepare("INSERT INTO event (organizer_id, venue_id, title, description, date_time, capacity, is_archived) VALUES (?, ?, ?, ?, ?, ?, 0)");
        $stmt_e->bind_param("iisssi", $organizer_id, $venue_id, $title, $description, $date_time, $event_capacity);
        $stmt_e->execute();
        $event_id = $conn->insert_id;

        // Insert Ticket Tiers (Free Pass, Standard Pass, VIP Pass)
        $ticket_tiers = ['free', 'standard', 'vip'];
        foreach ($ticket_tiers as $tier) {
            if (isset($_POST[$tier . '_enabled'])) {
                $name = ($tier === 'free') ? "Free Admission Pass" : ucfirst(str_replace('_', ' ', $tier)) . " Pass";
                $price = ($tier === 'free') ? 0.00 : floatval($_POST[$tier . '_price']);
                $quantity = intval($_POST[$tier . '_quantity']);

                // Matches EXACT ticket_type columns: event_id, name, price, total_quantity, available_quantity
                $stmt_t = $conn->prepare("INSERT INTO ticket_type (event_id, name, price, total_quantity, available_quantity) VALUES (?, ?, ?, ?, ?)");
                $stmt_t->bind_param("isdii", $event_id, $name, $price, $quantity, $quantity);
                $stmt_t->execute();
            }
        }

        $conn->commit();
        
        // Redirect based on role
        if ($is_admin) {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: my_hosted_events.php");
        }
        exit;

    } catch (Exception $e) {
        $conn->rollback();
        $message = "<div class='text-red-400 bg-red-500/10 border border-red-500/30 p-4 rounded-xl text-sm mb-6 shadow-lg shadow-red-500/5'>Error creating event: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}

include 'includes/header.php';
?>

<div class="flex min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 relative overflow-hidden">

    <!-- AMBIENT BACKGROUND GLOWS -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <!-- RENDER ADMIN SIDEBAR IF LOGGED IN USER IS ADMIN -->
    <?php if ($is_admin): ?>
        <?php include 'includes/admin_sidebar.php'; ?>
    <?php endif; ?>

    <!-- MAIN CONTENT CONTAINER -->
    <main class="flex-1 p-6 sm:p-10 <?php echo $is_admin ? 'max-w-7xl' : 'max-w-5xl'; ?> mx-auto relative z-10 w-full overflow-x-hidden">
        
        <!-- PAGE HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 mb-8 border-b border-slate-800/80 gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-400 text-xs font-bold uppercase tracking-widest mb-2">
                    <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                    Event Publishing Engine
                </div>
                <h1 class="text-3xl font-black text-white tracking-tight">Host New Event</h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">Configure event metadata, venue allocation, map location data, and ticketing structures.</p>
            </div>
            <div>
                <a href="<?php echo $is_admin ? 'admin_dashboard.php' : 'my_hosted_events.php'; ?>" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-slate-300 border border-slate-800 font-bold px-4 py-2.5 rounded-xl text-xs transition">
                    ← Back to Dashboard
                </a>
            </div>
        </div>

        <?php echo $message; ?>

        <!-- CREATE EVENT FORM CARD -->
        <form method="POST" action="" class="space-y-8">
            
            <!-- SECTION 1: PRIMARY EVENT DETAILS -->
            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-6 sm:p-8 shadow-2xl shadow-black/50 backdrop-blur-xl">
                <h2 class="text-base font-black text-white tracking-tight border-b border-slate-800 pb-4 mb-6">1. Primary Event Details</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-2">Event Title</label>
                        <input type="text" name="title" required placeholder="e.g. TechnoFair 2027" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition font-semibold">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-2">Max Event Capacity</label>
                        <input type="number" name="event_capacity" value="1000" required class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white font-mono focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition font-semibold">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-2">Schedule Date & Time</label>
                        <input type="datetime-local" name="date_time" required class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white font-mono focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-2">Event Overview & Landmark Directions</label>
                        <textarea name="description" rows="4" required placeholder="Detail key topics, agenda, or landmark directions for attendees..." class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition"></textarea>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: VENUE SELECTION & MAP DATA -->
            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-6 sm:p-8 shadow-2xl shadow-black/50 backdrop-blur-xl">
                <h2 class="text-base font-black text-white tracking-tight border-b border-slate-800 pb-4 mb-6">2. Venue & Google Maps Location Setup</h2>

                <div class="flex gap-6 mb-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="venue_selection" value="existing" checked onclick="toggleVenueFields(false)" class="text-sky-500 focus:ring-sky-500 bg-slate-950 border-slate-700">
                        <span class="text-xs font-bold text-slate-200">Select Existing System Venue</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="venue_selection" value="new" onclick="toggleVenueFields(true)" class="text-sky-500 focus:ring-sky-500 bg-slate-950 border-slate-700">
                        <span class="text-xs font-bold text-slate-200">+ Register New Custom Venue</span>
                    </label>
                </div>

                <!-- EXISTING VENUE DROPDOWN -->
                <div id="existing_venue_box">
                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-2">Available Venues</label>
                    <select name="existing_venue_id" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                        <?php if ($venues_result && $venues_result->num_rows > 0): ?>
                            <?php while($v = $venues_result->fetch_assoc()): ?>
                                <option value="<?php echo $v['venue_id']; ?>"><?php echo htmlspecialchars($v['name']); ?> — <?php echo htmlspecialchars($v['address']); ?> (Capacity: <?php echo number_format($v['capacity']); ?> seats)</option>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- NEW VENUE INPUTS -->
                <div id="new_venue_box" class="hidden space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-2">Venue Name</label>
                            <input type="text" name="new_venue_name" placeholder="e.g. Holy Cross of Davao College" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-sky-400">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-2">Street Address or City</label>
                            <input type="text" name="new_venue_address" placeholder="e.g. Sta. Ana Ave, Cor. C. De Guzman St, Poblacion, Davao City" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-sky-400">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-2">Capacity (Seats)</label>
                            <input type="number" name="new_venue_capacity" value="1000" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white font-mono focus:outline-none focus:border-sky-400">
                        </div>
                    </div>

                    <!-- GPS COORDINATES FOR UNMAPPED LOCATIONS -->
                    <div class="p-4 bg-slate-950/80 border border-slate-800 rounded-xl">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-sky-400">📍 Precise GPS Pin Coordinates (Optional)</span>
                            <span class="text-[10px] text-slate-500">For Google Maps embeds</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Latitude</label>
                                <input type="text" name="latitude" placeholder="e.g. 7.0768" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white font-mono focus:outline-none focus:border-sky-400">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Longitude</label>
                                <input type="text" name="longitude" placeholder="e.g. 125.6133" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white font-mono focus:outline-none focus:border-sky-400">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: TICKET TIERS CONFIGURATION -->
            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-6 sm:p-8 shadow-2xl shadow-black/50 backdrop-blur-xl">
                <h2 class="text-base font-black text-white tracking-tight border-b border-slate-800 pb-4 mb-6">3. Ticket Tiers & Inventory</h2>

                <div class="space-y-6">
                    <!-- FREE ADMISSION PASS -->
                    <div class="p-4 bg-slate-950 border border-slate-800 rounded-xl">
                        <label class="flex items-center justify-between cursor-pointer mb-3">
                            <span class="text-xs font-black text-emerald-400 uppercase tracking-wider">Free Admission Ticket</span>
                            <input type="checkbox" id="free_enabled" name="free_enabled" checked onclick="toggleTicketBox('free')" class="w-4 h-4 text-emerald-500 rounded border-slate-700 bg-slate-900 focus:ring-emerald-400">
                        </label>
                        <div id="free_details" class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Price (₱)</label>
                                <input type="text" value="0.00 (FREE)" disabled class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-xs text-emerald-400 font-mono font-bold cursor-not-allowed">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Seats Available</label>
                                <input type="number" name="free_quantity" value="1000" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white font-mono">
                            </div>
                        </div>
                    </div>

                    <!-- STANDARD GENERAL PASS -->
                    <div class="p-4 bg-slate-950 border border-slate-800 rounded-xl">
                        <label class="flex items-center justify-between cursor-pointer mb-3">
                            <span class="text-xs font-black text-white uppercase tracking-wider">Standard Paid Pass</span>
                            <input type="checkbox" id="standard_enabled" name="standard_enabled" onclick="toggleTicketBox('standard')" class="w-4 h-4 text-sky-500 rounded border-slate-700 bg-slate-900 focus:ring-sky-400">
                        </label>
                        <div id="standard_details" class="hidden grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Price (₱)</label>
                                <input type="number" step="0.01" name="standard_price" value="250.00" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white font-mono">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Seats Available</label>
                                <input type="number" name="standard_quantity" value="50" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white font-mono">
                            </div>
                        </div>
                    </div>

                    <!-- VIP PASS -->
                    <div class="p-4 bg-slate-950 border border-slate-800 rounded-xl">
                        <label class="flex items-center justify-between cursor-pointer mb-3">
                            <span class="text-xs font-black text-amber-400 uppercase tracking-wider">VIP Priority Pass</span>
                            <input type="checkbox" id="vip_enabled" name="vip_enabled" onclick="toggleTicketBox('vip')" class="w-4 h-4 text-amber-500 rounded border-slate-700 bg-slate-900 focus:ring-amber-400">
                        </label>
                        <div id="vip_details" class="hidden grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Price (₱)</label>
                                <input type="number" step="0.01" name="vip_price" value="500.00" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white font-mono">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Seats Available</label>
                                <input type="number" name="vip_quantity" value="25" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white font-mono">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SUBMIT BUTTON -->
            <div class="pt-4">
                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-black py-4 rounded-2xl text-xs uppercase tracking-widest shadow-xl shadow-blue-600/25 transition-all duration-200 transform hover:-translate-y-0.5">
                    Publish Event Live
                </button>
            </div>
        </form>

    </main>
</div>

<?php include 'includes/footer.php'; ?>