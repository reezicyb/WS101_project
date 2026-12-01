<?php
// views/manage_venues_view.php — UI Template
/** @var array $viewData */
$viewData = $viewData ?? [];

include __DIR__ . '/../includes/header.php';
?>

<div class="flex flex-col lg:flex-row min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 relative overflow-x-clip">

    <!-- AMBIENT BACKGROUND GLOWS -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <!-- REUSABLE ADMIN SIDEBAR -->
    <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>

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
                <p class="text-xs sm:text-sm text-slate-400 mt-1">Register official system venues, toggle maintenance availability, and refine exact GPS pin coordinates.</p>
            </div>
            <div>
                <a href="create_event.php" class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-black px-5 py-2.5 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/25 transition-all duration-200 transform hover:-translate-y-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    <span>Create Event</span>
                </a>
            </div>
        </div>

        <!-- SERVER FEEDBACK ALERT -->
        <?php if (!empty($viewData['feedback'])): ?>
            <?php
            $alertClass = ($viewData['feedback']['type'] === 'success')
                ? 'text-emerald-400 bg-emerald-500/10 border-emerald-500/30 shadow-emerald-500/5'
                : 'text-rose-300 bg-rose-500/10 border-rose-500/30 shadow-rose-500/5';
            ?>
            <div class="<?php echo $alertClass; ?> border p-4 rounded-xl text-xs sm:text-sm font-semibold mb-6 shadow-lg">
                <?php echo htmlspecialchars($viewData['feedback']['message']); ?>
            </div>
        <?php endif; ?>

        <!-- ADD NEW VENUE FORM -->
        <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-6 sm:p-8 mb-8 shadow-2xl shadow-black/50 backdrop-blur-xl">
            <div class="flex items-center gap-2 border-b border-slate-800 pb-4 mb-6">
                <span class="w-6 h-6 rounded-lg bg-blue-600/20 text-blue-400 border border-blue-500/30 flex items-center justify-center font-black text-xs">+</span>
                <h2 class="text-base font-black text-white tracking-tight">Add Official System Venue</h2>
            </div>
            
            <form method="POST" action="" id="addVenueForm" class="space-y-6">
                <input type="hidden" name="action" value="create">
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Venue Name</label>
                        <input type="text" id="adminVenueName" name="name" required placeholder="e.g. Grand City Hall" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition font-semibold">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Full Address / City</label>
                        <input type="text" id="adminVenueAddress" name="address" required placeholder="e.g. 123 Main St, Metro Center" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Total Capacity (Seats)</label>
                        <input type="number" name="capacity" value="300" min="1" required class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white font-bold font-mono focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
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
                            <input type="text" id="adminVenueLat" name="latitude" placeholder="e.g. 7.07706" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white font-mono focus:outline-none focus:border-sky-400">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Longitude</label>
                            <input type="text" id="adminVenueLng" name="longitude" placeholder="e.g. 125.61619" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white font-mono focus:outline-none focus:border-sky-400">
                        </div>
                    </div>
                </div>

                <!-- LIVE VENUE PIN PREVIEW -->
                <div class="pt-2">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Live Pin Verification</span>
                        <span id="adminVenueMapLabel" class="text-[11px] font-bold text-sky-400 truncate max-w-xs">Davao City, Philippines</span>
                    </div>
                    <div class="w-full h-40 rounded-xl overflow-hidden border border-slate-800 bg-slate-950">
                        <iframe id="adminVenueMapPreview"
                                class="w-full h-full border-0"
                                style="filter: invert(90%) hue-rotate(180deg) contrast(95%);"
                                loading="lazy"
                                src="<?php echo htmlspecialchars($viewData['default_map_url'], ENT_QUOTES, 'UTF-8'); ?>"></iframe>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-black px-6 py-3 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/20 transition-all duration-200 transform hover:-translate-y-0.5">
                        Save Official Venue
                    </button>
                </div>
            </form>
        </div>

        <!-- SYSTEM VENUES CARD GRID -->
        <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-6 sm:p-8 shadow-2xl shadow-black/50 backdrop-blur-xl">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 mb-6 border-b border-slate-800/80">
                <div>
                    <div class="flex items-center gap-2.5">
                        <h2 class="text-lg font-black text-white tracking-tight">System Venues</h2>
                        <span class="text-xs font-bold text-sky-400 bg-sky-500/10 border border-sky-500/25 px-2.5 py-0.5 rounded-lg">
                            <?php echo count($viewData['venues']); ?> Locations
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-1">Click any venue card to edit its maintenance status or fine-tune its Google Maps pin.</p>
                </div>

                <!-- SEARCH & STATUS FILTER CONTROLS -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative">
                        <input type="text" id="venueSearchInput" placeholder="Search venue or address..."
                               class="w-56 sm:w-64 pl-9 pr-3.5 py-2 bg-slate-950 border border-slate-800 focus:border-sky-500 rounded-xl text-xs text-white placeholder-slate-500 outline-none transition">
                        <svg class="w-4 h-4 text-slate-500 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>

                    <div class="inline-flex rounded-xl bg-slate-950 p-1 border border-slate-800 text-[11px] font-bold">
                        <button type="button" onclick="filterVenueCards('all', this)" class="venue-filter-btn px-3 py-1 rounded-lg bg-sky-500/20 text-sky-300 border border-sky-500/30 transition">All</button>
                        <button type="button" onclick="filterVenueCards('active', this)" class="venue-filter-btn px-3 py-1 rounded-lg text-slate-400 hover:text-white transition">Active</button>
                        <button type="button" onclick="filterVenueCards('inactive', this)" class="venue-filter-btn px-3 py-1 rounded-lg text-slate-400 hover:text-white transition">Maintenance</button>
                    </div>
                </div>
            </div>

            <?php if (!empty($viewData['venues'])): ?>
                <div id="venuesCardGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <?php foreach ($viewData['venues'] as $v): ?>
                        <?php include __DIR__ . '/../includes/venue_card.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="p-10 text-center text-slate-500 font-semibold border border-dashed border-slate-800 rounded-2xl">
                    No venues found. Add an official system venue above to get started.
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<!-- MODALS -->
<?php include __DIR__ . '/../includes/edit_venue_modal.php'; ?>
<?php include __DIR__ . '/../includes/delete_venue_modal.php'; ?>

<script src="assets/js/manage_venues.js?v=3"></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>