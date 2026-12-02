<?php
// views/admin_dashboard_view.php — UI Template
/** @var array $viewData */
$viewData = $viewData ?? [];

include __DIR__ . '/../includes/header.php';
?>

<div class="flex flex-col lg:flex-row min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 relative overflow-x-clip">

    <!-- AMBIENT BACKGROUND GLOWS -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <!-- REUSABLE STICKY ADMIN SIDEBAR -->
    <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>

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
                <p class="text-3xl font-black text-white mt-2 font-mono tracking-tight"><?php echo number_format($viewData['total_users'] ?? 0); ?></p>
            </div>

            <!-- TOTAL EVENTS CARD -->
            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 shadow-xl shadow-black/40 backdrop-blur-xl relative overflow-hidden group hover:border-emerald-500/40 transition-all duration-300">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-emerald-500"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Events</p>
                <p class="text-3xl font-black text-white mt-2 font-mono tracking-tight"><?php echo number_format($viewData['total_events'] ?? 0); ?></p>
            </div>

            <!-- REGISTRATIONS CARD -->
            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 shadow-xl shadow-black/40 backdrop-blur-xl relative overflow-hidden group hover:border-amber-500/40 transition-all duration-300">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-amber-500"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Registrations</p>
                <p class="text-3xl font-black text-white mt-2 font-mono tracking-tight"><?php echo number_format($viewData['total_registrations'] ?? 0); ?></p>
            </div>

            <!-- TOTAL REVENUE CARD -->
            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 shadow-xl shadow-black/40 backdrop-blur-xl relative overflow-hidden group hover:border-purple-500/40 transition-all duration-300">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-purple-500"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Revenue</p>
                <p class="text-3xl font-black text-sky-400 mt-2 font-mono tracking-tight">₱<?php echo number_format($viewData['total_revenue'] ?? 0, 2); ?></p>
            </div>
        </div>

        <!-- SYSTEM EVENTS TABLE -->
        <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-6 shadow-2xl shadow-black/50 backdrop-blur-xl">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <div class="flex items-center gap-2.5">
                    <h2 class="text-lg font-black text-white tracking-tight">System Events</h2>
                    <span id="dashboardRecordCount" class="text-xs font-bold text-slate-400 bg-slate-950 border border-slate-800 px-3 py-1 rounded-xl">
                        <?php echo count($viewData['events'] ?? []); ?> Records
                    </span>
                </div>

                <!-- SEARCH & STATUS FILTER CONTROLS -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative">
                        <input type="text" id="dashboardEventSearch" placeholder="Search event, organizer, venue..."
                               class="w-56 sm:w-64 pl-9 pr-3.5 py-2 bg-slate-950 border border-slate-800 focus:border-sky-500 rounded-xl text-xs text-white placeholder-slate-500 outline-none transition">
                        <svg class="w-4 h-4 text-slate-500 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>

                    <div id="dashboardStatusFilters" class="inline-flex rounded-xl bg-slate-950 p-1 border border-slate-800 text-[11px] font-bold">
                        <button type="button" data-filter="all" class="dash-filter-btn px-3 py-1 rounded-lg bg-sky-500/20 text-sky-300 border border-sky-500/30 transition">All</button>
                        <button type="button" data-filter="upcoming" class="dash-filter-btn px-3 py-1 rounded-lg text-slate-400 hover:text-white transition">Upcoming</button>
                        <button type="button" data-filter="archived" class="dash-filter-btn px-3 py-1 rounded-lg text-slate-400 hover:text-white transition">Archived</button>
                    </div>
                </div>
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
                        <?php if (!empty($viewData['events'])): ?>
                            <?php foreach ($viewData['events'] as $e): ?>
                                <?php
                                $isArchived = ($e['is_past'] || (int)$e['is_archived'] === 1);
                                $searchKey  = strtolower(($e['title'] ?? '') . ' ' . ($e['organizer_name'] ?? '') . ' ' . ($e['venue_name'] ?? ''));
                                ?>
                                <tr class="dashboard-event-row hover:bg-slate-800/40 transition-colors"
                                    data-search="<?php echo htmlspecialchars($searchKey, ENT_QUOTES, 'UTF-8'); ?>"
                                    data-status="<?php echo $isArchived ? 'archived' : 'upcoming'; ?>">
                                    <td class="p-4 font-mono font-bold text-slate-500">#<?php echo intval($e['event_id']); ?></td>
                                    <td class="p-4 font-extrabold text-white text-sm"><?php echo htmlspecialchars($e['title']); ?></td>
                                    <td class="p-4 text-slate-300 font-medium"><?php echo htmlspecialchars($e['organizer_name']); ?></td>
                                    <td class="p-4 text-slate-400"><?php echo htmlspecialchars($e['venue_name']); ?></td>
                                    <td class="p-4 text-slate-300 font-semibold"><?php echo htmlspecialchars($e['formatted_date']); ?></td>
                                    <td class="p-4">
                                        <?php if ($isArchived): ?>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-black bg-red-500/10 text-red-400 border border-red-500/30 uppercase tracking-wider">ARCHIVED</span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-black bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 uppercase tracking-wider">UPCOMING</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 text-center space-x-2 whitespace-nowrap">
                                        <a href="edit_event.php?event_id=<?php echo intval($e['event_id']); ?>" class="inline-flex items-center bg-amber-500/10 hover:bg-amber-500/20 text-amber-400 border border-amber-500/30 px-3 py-1.5 rounded-xl text-xs font-bold transition">Edit</a>
                                        <button type="button"
                                                onclick="openDashboardDeleteModal(
                                                    'actions/delete_event.php?event_id=<?php echo intval($e['event_id']); ?>',
                                                    <?php echo htmlspecialchars(json_encode($e['title']), ENT_QUOTES, 'UTF-8'); ?>,
                                                    <?php echo intval($e['confirmed_tickets'] ?? 0); ?>,
                                                    <?php echo floatval($e['refundable_amount'] ?? 0); ?>
                                                )"
                                                class="inline-flex items-center bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/30 px-3 py-1.5 rounded-xl text-xs font-bold transition">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <tr id="dashboardNoResultsRow" style="display: none;">
                                <td colspan="7" class="p-8 text-center text-slate-500 font-semibold">No matching events found.</td>
                            </tr>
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
<?php include __DIR__ . '/../includes/delete_event_modal.php'; ?>
<script src="assets/js/delete_event_modal.js?v=1"></script>
<script src="assets/js/admin_dashboard.js?v=7"></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>