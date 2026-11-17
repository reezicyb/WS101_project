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

// 1. TOGGLE VENUE SOFT STATUS
if (isset($_GET['toggle_status'])) {
    $venue_id = intval($_GET['toggle_status']);
    
    $stmt = $conn->prepare("UPDATE venue SET is_active = IF(is_active = 1, 0, 1) WHERE venue_id = ?");
    $stmt->bind_param("i", $venue_id);
    $stmt->execute();
    
    header("Location: manage_venues.php");
    exit;
}

$message = "";

// 2. CREATE Official Venue
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $capacity = intval($_POST['capacity']);
    $contact_number = trim($_POST['contact_number']);

    // Append GPS Coordinates if provided by Admin
    $lat = trim($_POST['latitude'] ?? '');
    $lng = trim($_POST['longitude'] ?? '');
    if (!empty($lat) && !empty($lng)) {
        $address .= " (" . $lat . ", " . $lng . ")";
    }

    $stmt = $conn->prepare("INSERT INTO venue (name, address, capacity, contact_number, is_active) VALUES (?, ?, ?, ?, 1)");
    $stmt->bind_param("ssis", $name, $address, $capacity, $contact_number);
    if ($stmt->execute()) {
        $message = "<div class='text-emerald-400 bg-emerald-500/10 border border-emerald-500/30 p-4 rounded-xl text-sm mb-6 shadow-lg shadow-emerald-500/5'>Official Venue created successfully and set to active.</div>";
    } else {
        $message = "<div class='text-red-400 bg-red-500/10 border border-red-500/30 p-4 rounded-xl text-sm mb-6 shadow-lg shadow-red-500/5'>Error creating venue. Please try again.</div>";
    }
}

// 3. READ All Venues
$venues = $conn->query("SELECT * FROM venue ORDER BY venue_id DESC");

include 'includes/header.php';
?>

<div class="flex min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 relative overflow-hidden">

    <!-- AMBIENT BACKGROUND GLOWS -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <!-- REUSABLE ADMIN SIDEBAR -->
    <?php include 'includes/admin_sidebar.php'; ?>

    <!-- MAIN CONTENT AREA -->
    <main class="flex-1 p-6 sm:p-10 max-w-7xl mx-auto relative z-10 w-full overflow-x-hidden">
        
        <!-- PAGE HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 mb-8 border-b border-slate-800/80 gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-400 text-xs font-bold uppercase tracking-widest mb-2">
                    <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                    Resource Management
                </div>
                <h1 class="text-3xl font-black text-white tracking-tight">Venue Management</h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">Register official system venues and manage active status for event booking selection.</p>
            </div>
            <div>
                <a href="create_event.php" class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-black px-5 py-2.5 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/25 transition-all duration-200 transform hover:-translate-y-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    <span>Create Event</span>
                </a>
            </div>
        </div>

        <?php echo $message; ?>

        <!-- ADD NEW VENUE FORM -->
        <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-6 sm:p-8 mb-8 shadow-2xl shadow-black/50 backdrop-blur-xl">
            <div class="flex items-center gap-2 border-b border-slate-800 pb-4 mb-6">
                <span class="w-6 h-6 rounded-lg bg-blue-600/20 text-blue-400 border border-blue-500/30 flex items-center justify-center font-black text-xs">+</span>
                <h2 class="text-base font-black text-white tracking-tight">Add Official System Venue</h2>
            </div>
            
            <form method="POST" action="" class="space-y-6">
                <input type="hidden" name="action" value="create">
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Venue Name</label>
                        <input type="text" name="name" required placeholder="e.g. Grand City Hall" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition font-semibold">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Full Address / City</label>
                        <input type="text" name="address" required placeholder="e.g. 123 Main St, Metro Center" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Total Capacity (Seats)</label>
                        <input type="number" name="capacity" value="300" required class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white font-bold font-mono focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Contact Number (Optional)</label>
                        <input type="text" name="contact_number" placeholder="e.g. (082) 285-1000" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                    </div>
                </div>

                <!-- GPS COORDINATES PIN HELPER FOR MAP EMBEDS -->
                <div class="p-4 bg-slate-950/80 border border-slate-800 rounded-xl">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-bold text-sky-400">📍 Google Maps GPS Pin Coordinates (Optional)</span>
                        <span class="text-[10px] text-slate-500">Helps pin unmapped or newly built venues</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Latitude</label>
                            <input type="text" name="latitude" placeholder="e.g. 7.0736" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white font-mono focus:outline-none focus:border-sky-400">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Longitude</label>
                            <input type="text" name="longitude" placeholder="e.g. 125.6110" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white font-mono focus:outline-none focus:border-sky-400">
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-black px-6 py-3 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/20 transition-all duration-200 transform hover:-translate-y-0.5">
                        Save Official Venue
                    </button>
                </div>
            </form>
        </div>

        <!-- VENUES TABLE -->
        <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-6 shadow-2xl shadow-black/50 backdrop-blur-xl">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-black text-white tracking-tight">System Venues</h2>
                <span class="text-xs font-bold text-slate-400 bg-slate-950 border border-slate-800 px-3 py-1 rounded-xl">
                    <?php echo $venues ? $venues->num_rows : 0; ?> Locations
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-950/80 border-b border-slate-800 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">
                            <th class="p-4 rounded-l-xl">ID</th>
                            <th class="p-4">Venue Name</th>
                            <th class="p-4">Address / Coordinates</th>
                            <th class="p-4">Contact</th>
                            <th class="p-4">Capacity</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-center rounded-r-xl">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-xs">
                        <?php if ($venues && $venues->num_rows > 0): ?>
                            <?php while($v = $venues->fetch_assoc()): ?>
                                <tr class="hover:bg-slate-800/40 transition-colors">
                                    <td class="p-4 font-mono font-bold text-slate-500">#<?php echo $v['venue_id']; ?></td>
                                    <td class="p-4 font-extrabold text-white text-sm"><?php echo htmlspecialchars($v['name']); ?></td>
                                    <td class="p-4 text-slate-300 font-medium max-w-xs truncate"><?php echo htmlspecialchars($v['address']); ?></td>
                                    <td class="p-4 text-slate-400 font-mono"><?php echo htmlspecialchars($v['contact_number'] ?: 'N/A'); ?></td>
                                    <td class="p-4 text-slate-300 font-mono font-bold"><?php echo number_format($v['capacity']); ?> seats</td>
                                    <td class="p-4">
                                        <?php if ($v['is_active'] == 1): ?>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-black bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 uppercase tracking-wider">ACTIVE</span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-black bg-red-500/10 text-red-400 border border-red-500/30 uppercase tracking-wider">INACTIVE</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 text-center whitespace-nowrap">
                                        <a href="manage_venues.php?toggle_status=<?php echo $v['venue_id']; ?>" class="action-toggle-btn inline-flex items-center bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 px-3 py-1.5 rounded-xl text-xs font-bold transition">
                                            Toggle Status
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="p-8 text-center text-slate-500 font-semibold">No venues found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>