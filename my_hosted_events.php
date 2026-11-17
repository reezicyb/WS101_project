<?php
include 'config/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// AUTO-ARCHIVE check before rendering table
$conn->query("UPDATE event SET is_archived = 1 WHERE date_time < NOW() AND is_archived = 0");

$sql = "SELECT e.*, v.name AS venue_name 
        FROM event e 
        JOIN venue v ON e.venue_id = v.venue_id 
        WHERE e.organizer_id = ? 
        ORDER BY e.date_time DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- MAIN HOSTED EVENTS SECTION -->
<div class="relative min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 py-12 px-4 sm:px-6 lg:px-8 overflow-hidden">
    
    <!-- BACKGROUND AMBIENT GLOW EFFECTS -->
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-indigo-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/2 right-1/4 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto relative z-10">
        
        <!-- HEADER TITLE & METRICS -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end pb-8 mb-8 border-b border-slate-800/80 gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-400 text-xs font-bold uppercase tracking-widest mb-3">
                    <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                    Organizer Control Panel
                </div>
                <h1 class="text-3xl sm:text-4xl font-black text-white tracking-tight">
                    Events You Are Hosting
                </h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-1 max-w-xl">
                    Manage your published event listings, venue details, capacity control, and active schedules.
                </p>
            </div>

            <div class="flex items-center gap-3 bg-slate-900/90 border border-slate-800 p-3 rounded-2xl shadow-xl">
                <div class="w-10 h-10 rounded-xl bg-blue-600/20 text-blue-400 border border-blue-500/30 flex items-center justify-center font-black text-lg">
                    <?php echo $result ? $result->num_rows : 0; ?>
                </div>
                <div class="text-left pr-2">
                    <span class="block text-xs font-bold text-white uppercase tracking-wider">Total Listings</span>
                    <span class="block text-[10px] text-slate-400 font-medium">Hosted Events</span>
                </div>
            </div>
        </div>

        <!-- TABLE CONTAINER -->
        <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl overflow-hidden shadow-2xl shadow-black/50 backdrop-blur-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-950 border-b border-slate-800/90 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                            <th class="p-4 pl-6">Event ID</th>
                            <th class="p-4">Title</th>
                            <th class="p-4">Venue</th>
                            <th class="p-4">Date & Schedule</th>
                            <th class="p-4">Capacity</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-center pr-6">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-xs">
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <?php $is_past = strtotime($row['date_time']) < time(); ?>
                                <tr class="hover:bg-slate-800/40 transition-colors duration-150">
                                    <td class="p-4 pl-6 text-slate-400 font-bold font-mono">
                                        #<?php echo sprintf('%04d', $row['event_id']); ?>
                                    </td>
                                    <td class="p-4">
                                        <div class="font-extrabold text-white text-sm hover:text-sky-400 transition-colors">
                                            <?php echo htmlspecialchars($row['title']); ?>
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <div class="flex items-center gap-1.5 text-slate-300 font-medium">
                                            <svg class="w-3.5 h-3.5 text-sky-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span><?php echo htmlspecialchars($row['venue_name']); ?></span>
                                        </div>
                                    </td>
                                    <td class="p-4 text-slate-300 font-medium">
                                        <div><?php echo date('M d, Y', strtotime($row['date_time'])); ?></div>
                                        <span class="block text-[10px] text-slate-500 font-normal mt-0.5"><?php echo date('h:i A', strtotime($row['date_time'])); ?></span>
                                    </td>
                                    <td class="p-4">
                                        <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-lg bg-slate-950 text-slate-300 border border-slate-800">
                                            <?php echo number_format($row['capacity']); ?> seats
                                        </span>
                                    </td>
                                    <td class="p-4">
                                        <?php if ($is_past || $row['is_archived'] == 1): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-[10px] font-extrabold rounded-xl bg-slate-800 text-slate-400 border border-slate-700 uppercase tracking-wider">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>
                                                ARCHIVED
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-[10px] font-extrabold rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 uppercase tracking-wider">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                                UPCOMING
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 text-center pr-6 whitespace-nowrap space-x-2">
                                        <a href="edit_event.php?event_id=<?php echo $row['event_id']; ?>" 
                                           class="inline-flex items-center gap-1 bg-amber-500/10 hover:bg-amber-500 text-amber-400 hover:text-slate-950 border border-amber-500/30 text-xs font-bold px-3 py-1.5 rounded-xl transition-all duration-200 shadow-sm">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            <span>Edit</span>
                                        </a>
                                        <button onclick="confirmDeletion('delete_event.php?event_id=<?php echo $row['event_id']; ?>')" 
                                                class="inline-flex items-center gap-1 bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white border border-red-500/20 text-xs font-bold px-3 py-1.5 rounded-xl transition-all duration-200 shadow-sm">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>Delete</span>
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="p-16 text-center text-slate-400 text-xs">
                                    <div class="w-12 h-12 rounded-2xl bg-slate-950 text-slate-600 border border-slate-800 flex items-center justify-center mx-auto mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                    <p class="font-bold text-white text-sm mb-1">No Events Hosted Yet</p>
                                    <p class="text-slate-500 mb-4">You haven't created or published any event listings.</p>
                                    <a href="create_event.php" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-bold px-4 py-2.5 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/20 transition-all duration-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        <span>Host New Event</span>
                                    </a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- EVENT DELETION CONFIRMATION MODAL -->
<div id="deleteModal" class="hidden fixed inset-0 bg-slate-950/80 backdrop-blur-md z-50 flex items-center justify-center p-4 transition-all duration-300">
    <div class="bg-slate-900 border border-slate-800 w-full max-w-sm p-6 rounded-2xl shadow-2xl shadow-black relative text-center">
        <div class="w-12 h-12 rounded-xl bg-red-500/10 text-red-400 border border-red-500/20 flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        </div>
        <h3 class="text-lg font-black text-white mb-1">Delete Event Listing?</h3>
        <p class="text-xs text-slate-400 mb-6">Are you sure you want to remove this event listing? All associated registration and ticket data will be permanently affected.</p>
        
        <div class="flex gap-3">
            <button onclick="closeDeleteModal()" class="w-1/2 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold py-2.5 rounded-xl text-xs transition">
                Keep Event
            </button>
            <a id="confirmDeleteBtn" href="#" class="w-1/2 bg-red-600 hover:bg-red-500 text-white font-bold py-2.5 rounded-xl text-xs shadow-lg shadow-red-600/25 transition flex items-center justify-center">
                Yes, Delete
            </a>
        </div>
    </div>
</div>

<script src="assets/js/main.js"></script>

<?php include 'includes/footer.php'; ?>