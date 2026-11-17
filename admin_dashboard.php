<?php
include 'config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Access Control Guard
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// AUTO-ARCHIVE past events dynamically
$conn->query("UPDATE event SET is_archived = 1 WHERE date_time < NOW() AND is_archived = 0");

// Metric Queries
$total_users = $conn->query("SELECT COUNT(*) AS total FROM user")->fetch_assoc()['total'];
$total_events = $conn->query("SELECT COUNT(*) AS total FROM event")->fetch_assoc()['total'];
$total_registrations = $conn->query("SELECT COUNT(*) AS total FROM registration")->fetch_assoc()['total'];
$total_revenue = $conn->query("SELECT SUM(total_amount) AS total FROM registration WHERE status='confirmed'")->fetch_assoc()['total'];

// List Query for Events
$events_result = $conn->query("SELECT e.event_id, e.title, e.date_time, e.is_archived, u.first_name, u.last_name, v.name AS venue_name 
                               FROM event e 
                               JOIN user u ON e.organizer_id = u.user_id 
                               JOIN venue v ON e.venue_id = v.venue_id 
                               ORDER BY e.date_time DESC");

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
        
        <!-- DASHBOARD HEADER & CREATE EVENT BUTTON -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 mb-8 border-b border-slate-800/80 gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-400 text-xs font-bold uppercase tracking-widest mb-2">
                    <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                    Management Portal
                </div>
                <h1 class="text-3xl font-black text-white tracking-tight">Admin Control Center</h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">System-wide statistics, event moderation, and database control.</p>
            </div>
            <div>
                <a href="create_event.php" class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-black px-5 py-2.5 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/25 transition-all duration-200 transform hover:-translate-y-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    <span>Create Event</span>
                </a>
            </div>
        </div>

        <!-- METRICS GRID -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            
            <!-- TOTAL USERS CARD -->
            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 shadow-xl shadow-black/40 backdrop-blur-xl relative overflow-hidden group hover:border-blue-500/40 transition-all duration-300">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-blue-500"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Users</p>
                <p class="text-3xl font-black text-white mt-2 font-mono tracking-tight"><?php echo number_format($total_users); ?></p>
            </div>

            <!-- TOTAL EVENTS CARD -->
            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 shadow-xl shadow-black/40 backdrop-blur-xl relative overflow-hidden group hover:border-emerald-500/40 transition-all duration-300">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-emerald-500"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Events</p>
                <p class="text-3xl font-black text-white mt-2 font-mono tracking-tight"><?php echo number_format($total_events); ?></p>
            </div>

            <!-- REGISTRATIONS CARD -->
            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 shadow-xl shadow-black/40 backdrop-blur-xl relative overflow-hidden group hover:border-amber-500/40 transition-all duration-300">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-amber-500"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Registrations</p>
                <p class="text-3xl font-black text-white mt-2 font-mono tracking-tight"><?php echo number_format($total_registrations); ?></p>
            </div>

            <!-- TOTAL REVENUE CARD -->
            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 shadow-xl shadow-black/40 backdrop-blur-xl relative overflow-hidden group hover:border-purple-500/40 transition-all duration-300">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-purple-500"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Revenue</p>
                <p class="text-3xl font-black text-sky-400 mt-2 font-mono tracking-tight">₱<?php echo number_format($total_revenue ?? 0, 2); ?></p>
            </div>
        </div>

        <!-- SYSTEM EVENTS TABLE -->
        <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-6 shadow-2xl shadow-black/50 backdrop-blur-xl">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-black text-white tracking-tight">System Events</h2>
                <span class="text-xs font-bold text-slate-400 bg-slate-950 border border-slate-800 px-3 py-1 rounded-xl">
                    <?php echo $events_result ? $events_result->num_rows : 0; ?> Records
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-950/80 border-b border-slate-800 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">
                            <th class="p-4 rounded-l-xl">ID</th>
                            <th class="p-4">Title</th>
                            <th class="p-4">Organizer</th>
                            <th class="p-4">Venue</th>
                            <th class="p-4">Date</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-center rounded-r-xl">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-xs">
                        <?php if ($events_result && $events_result->num_rows > 0): ?>
                            <?php while($e = $events_result->fetch_assoc()): ?>
                                <?php $is_past = strtotime($e['date_time']) < time(); ?>
                                <tr class="hover:bg-slate-800/40 transition-colors">
                                    <td class="p-4 font-mono font-bold text-slate-500">#<?php echo $e['event_id']; ?></td>
                                    <td class="p-4 font-extrabold text-white text-sm"><?php echo htmlspecialchars($e['title']); ?></td>
                                    <td class="p-4 text-slate-300 font-medium"><?php echo htmlspecialchars($e['first_name'] . ' ' . $e['last_name']); ?></td>
                                    <td class="p-4 text-slate-400"><?php echo htmlspecialchars($e['venue_name']); ?></td>
                                    <td class="p-4 text-slate-300 font-semibold"><?php echo date('M d, Y', strtotime($e['date_time'])); ?></td>
                                    <td class="p-4">
                                        <?php if ($is_past || $e['is_archived'] == 1): ?>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-black bg-red-500/10 text-red-400 border border-red-500/30 uppercase tracking-wider">ARCHIVED</span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-black bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 uppercase tracking-wider">UPCOMING</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 text-center space-x-2 whitespace-nowrap">
                                        <a href="edit_event.php?event_id=<?php echo $e['event_id']; ?>" class="inline-flex items-center bg-amber-500/10 hover:bg-amber-500/20 text-amber-400 border border-amber-500/30 px-3 py-1.5 rounded-xl text-xs font-bold transition">Edit</a>
                                        <button type="button" onclick="confirmDeletion('delete_event.php?event_id=<?php echo $e['event_id']; ?>')" class="inline-flex items-center bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/30 px-3 py-1.5 rounded-xl text-xs font-bold transition">Delete</button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="p-8 text-center text-slate-500 font-semibold">No events recorded in system.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

<!-- DELETE CONFIRMATION MODAL -->
<div id="deleteModal" class="hidden fixed inset-0 bg-slate-950/80 backdrop-blur-md z-50 flex items-center justify-center p-4">
    <div class="bg-slate-900 border border-slate-800 w-full max-w-sm p-6 rounded-2xl shadow-2xl shadow-black relative text-center">
        <div class="w-12 h-12 rounded-xl bg-red-500/10 text-red-400 border border-red-500/20 flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        </div>
        <h3 class="text-lg font-black text-white mb-1">Delete Event</h3>
        <p class="text-xs text-slate-400 mb-6">Are you sure you want to permanently delete this event record?</p>
        <div class="flex gap-3">
            <button type="button" onclick="closeDeleteModal()" class="w-1/2 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold py-2.5 rounded-xl text-xs transition">Cancel</button>
            <a id="confirmDeleteBtn" href="#" class="w-1/2 bg-red-600 hover:bg-red-500 text-white font-bold py-2.5 rounded-xl text-xs shadow-lg shadow-red-600/25 transition flex items-center justify-center">Delete</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>