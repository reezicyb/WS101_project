<?php
// views/create_event_view.php — UI Template
/** @var array $viewData */
$viewData = $viewData ?? [];

include 'includes/header.php';
?>

<div class="flex min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 relative overflow-hidden">

    <!-- AMBIENT BACKGROUND GLOWS -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <!-- RENDER ADMIN SIDEBAR IF LOGGED IN USER IS ADMIN -->
    <?php if (!empty($viewData['is_admin'])): ?>
        <?php include 'includes/admin_sidebar.php'; ?>
    <?php endif; ?>

    <!-- MAIN CONTENT CONTAINER -->
    <main class="flex-1 p-6 sm:p-10 <?php echo !empty($viewData['is_admin']) ? 'max-w-7xl' : 'max-w-5xl'; ?> mx-auto relative z-10 w-full overflow-x-hidden">
        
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
                <a href="<?php echo htmlspecialchars($viewData['back_url'] ?? 'my_hosted_events.php'); ?>" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-slate-300 border border-slate-800 font-bold px-4 py-2.5 rounded-xl text-xs transition">
                    &larr; Back to Dashboard
                </a>
            </div>
        </div>

        <!-- VALIDATION / SERVER FEEDBACK ALERT -->
        <?php if (!empty($viewData['feedback'])): ?>
            <?php
            $alertClass = ($viewData['feedback']['type'] === 'warning')
                ? 'text-amber-300 bg-amber-500/10 border-amber-500/30'
                : 'text-rose-300 bg-rose-500/10 border-rose-500/30 shadow-lg shadow-rose-500/5';
            ?>
            <div class="<?php echo $alertClass; ?> border p-4 rounded-xl text-xs font-semibold mb-6">
                <?php echo htmlspecialchars($viewData['feedback']['message']); ?>
            </div>
        <?php endif; ?>

        <!-- CREATE EVENT FORM -->
        <form method="POST" action="" id="createEventForm" class="space-y-8">
            
            <!-- SECTION 1: PRIMARY EVENT DETAILS -->
            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-6 sm:p-8 shadow-2xl shadow-black/50 backdrop-blur-xl">
                <h2 class="text-base font-black text-white tracking-tight border-b border-slate-800 pb-4 mb-6">1. Primary Event Details</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-2">Event Title</label>
                        <input type="text" id="inputTitle" name="title" required placeholder="e.g. National Tech &amp; AI Summit 2027" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition font-semibold">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-2">Max Event Capacity</label>
                        <input type="number" id="inputCapacity" name="event_capacity" value="1000" min="1" required class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white font-mono focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition font-semibold">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-2">Schedule Date &amp; Time</label>
                        <input type="datetime-local" id="inputDateTime" name="date_time" min="<?php echo htmlspecialchars($viewData['min_datetime'] ?? ''); ?>" required style="color-scheme: dark;" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white font-mono focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-2">Event Overview &amp; Landmark Directions</label>
                        <textarea id="inputDescription" name="description" rows="4" required placeholder="Detail key topics, agenda, or landmark directions for attendees..." class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition"></textarea>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: VENUE SELECTION & MAP DATA -->
            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-6 sm:p-8 shadow-2xl shadow-black/50 backdrop-blur-xl">
                <h2 class="text-base font-black text-white tracking-tight border-b border-slate-800 pb-4 mb-6">2. Venue &amp; Google Maps Location Setup</h2>

                <div class="flex flex-wrap gap-6 mb-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="venue_selection" value="existing" checked onclick="handleVenueModeChange(false)" class="text-sky-500 focus:ring-sky-500 bg-slate-950 border-slate-700">
                        <span class="text-xs font-bold text-slate-200">Select Existing System Venue</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="venue_selection" value="new" onclick="handleVenueModeChange(true)" class="text-sky-500 focus:ring-sky-500 bg-slate-950 border-slate-700">
                        <span class="text-xs font-bold text-slate-200">+ Register New Custom Venue</span>
                    </label>
                </div>

                <!-- EXISTING VENUE DROPDOWN -->
                <div id="existing_venue_box">
                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-2">Available Venues</label>
                    <select id="existingVenueSelect" name="existing_venue_id"
                            data-booked='<?php echo htmlspecialchars(json_encode($viewData['booked_map'] ?? []), ENT_QUOTES, 'UTF-8'); ?>'
                            class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                        <?php foreach (($viewData['venues_list'] ?? []) as $v): ?>
                            <option value="<?php echo intval($v['venue_id']); ?>" 
                                    data-name="<?php echo htmlspecialchars($v['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-address="<?php echo htmlspecialchars($v['clean_address'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-coords="<?php echo htmlspecialchars($v['coords'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-capacity="<?php echo intval($v['capacity']); ?>">
                                <?php echo htmlspecialchars($v['name']); ?> — <?php echo htmlspecialchars($v['clean_address']); ?> (Capacity: <?php echo number_format($v['capacity']); ?> seats)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- NEW VENUE INPUTS -->
                <div id="new_venue_box" class="hidden space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-2">Venue Name</label>
                            <input type="text" id="newVenueName" name="new_venue_name" placeholder="e.g. SMX Convention Center Manila" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-sky-400">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-2">Street Address or City</label>
                            <input type="text" id="newVenueAddress" name="new_venue_address" placeholder="e.g. Seashell Lane, MOA Complex, Pasay City" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-sky-400">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-2">Capacity (Seats)</label>
                            <input type="number" name="new_venue_capacity" value="1000" min="1" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white font-mono focus:outline-none focus:border-sky-400">
                        </div>
                    </div>

                    <!-- GPS COORDINATES FOR UNMAPPED LOCATIONS -->
                    <div class="p-4 bg-slate-950/80 border border-slate-800 rounded-xl">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-sky-400">Precise GPS Pin Coordinates (Optional)</span>
                            <span class="text-[10px] text-slate-500">Overrides text address in Google Maps</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Latitude</label>
                                <input type="text" id="newVenueLat" name="latitude" placeholder="e.g. 14.5352" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white font-mono focus:outline-none focus:border-sky-400">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Longitude</label>
                                <input type="text" id="newVenueLng" name="longitude" placeholder="e.g. 120.9838" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white font-mono focus:outline-none focus:border-sky-400">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- LIVE VENUE MAP PIN PREVIEW -->
                <div class="mt-5 pt-5 border-t border-slate-800/80">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Live Venue Map Verification</span>
                        <span id="venueMapLabel" class="text-[11px] font-bold text-sky-400 truncate max-w-xs"><?php echo htmlspecialchars($viewData['default_venue_name'] ?? ''); ?></span>
                    </div>
                    <div class="w-full h-44 rounded-xl overflow-hidden border border-slate-800 bg-slate-950 relative">
                        <iframe id="createVenueMapPreview"
                                class="w-full h-full border-0"
                                style="filter: invert(90%) hue-rotate(180deg) contrast(95%);"
                                loading="lazy"
                                src="<?php echo htmlspecialchars($viewData['default_map_url'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"></iframe>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: TICKET TIERS CONFIGURATION -->
            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-6 sm:p-8 shadow-2xl shadow-black/50 backdrop-blur-xl">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-800 pb-4 mb-6">
                    <h2 class="text-base font-black text-white tracking-tight">3. Ticket Tiers &amp; Inventory</h2>
                    <div id="allocationBadge" class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-[11px] font-bold">
                        Allocated: <span id="allocatedSeatsText">1,000</span> / <span id="maxCapText">1,000</span> seats
                    </div>
                </div>

                <div class="space-y-6">
                    <!-- FREE ADMISSION PASS -->
                    <div class="p-4 bg-slate-950 border border-slate-800 rounded-xl">
                        <label class="flex items-center justify-between cursor-pointer mb-3">
                            <span class="text-xs font-black text-emerald-400 uppercase tracking-wider">Free Admission Ticket</span>
                            <input type="checkbox" id="free_enabled" name="free_enabled" checked onclick="toggleTicketBox('free'); updateSeatAllocation();" class="w-4 h-4 text-emerald-500 rounded border-slate-700 bg-slate-900 focus:ring-emerald-400">
                        </label>
                        <div id="free_details" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Price (&#8369;)</label>
                                <input type="text" value="0.00 (FREE)" data-locked="1" disabled class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-xs text-emerald-400 font-mono font-bold cursor-not-allowed">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Seats Available</label>
                                <input type="number" id="free_quantity" name="free_quantity" value="1000" min="0" class="tier-qty-input w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white font-mono">
                            </div>
                        </div>
                    </div>

                    <!-- STANDARD GENERAL PASS -->
                    <div class="p-4 bg-slate-950 border border-slate-800 rounded-xl">
                        <label class="flex items-center justify-between cursor-pointer mb-3">
                            <span class="text-xs font-black text-sky-400 uppercase tracking-wider">Standard General Ticket</span>
                            <input type="checkbox" id="standard_enabled" name="standard_enabled" onclick="toggleTicketBox('standard'); updateSeatAllocation();" class="w-4 h-4 text-sky-500 rounded border-slate-700 bg-slate-900 focus:ring-sky-400">
                        </label>
                        <div id="standard_details" class="hidden grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Price (&#8369;)</label>
                                <input type="number" step="0.01" min="0" id="standard_price" name="standard_price" value="750.00" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 focus:border-sky-400 rounded-lg text-xs text-white font-mono outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Seats Available</label>
                                <input type="number" id="standard_quantity" name="standard_quantity" value="100" min="0" class="tier-qty-input w-full px-3 py-2 bg-slate-900 border border-slate-700 focus:border-sky-400 rounded-lg text-xs text-white font-mono outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- VIP PASS -->
                    <div class="p-4 bg-slate-950 border border-slate-800 rounded-xl">
                        <label class="flex items-center justify-between cursor-pointer mb-3">
                            <span class="text-xs font-black text-amber-400 uppercase tracking-wider">VIP Ticket</span>
                            <input type="checkbox" id="vip_enabled" name="vip_enabled" onclick="toggleTicketBox('vip'); updateSeatAllocation();" class="w-4 h-4 text-amber-500 rounded border-slate-700 bg-slate-900 focus:ring-amber-400">
                        </label>
                        <div id="vip_details" class="hidden grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Price (&#8369;)</label>
                                <input type="number" step="0.01" min="0" id="vip_price" name="vip_price" value="2500.00" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 focus:border-amber-400 rounded-lg text-xs text-white font-mono outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Seats Available</label>
                                <input type="number" id="vip_quantity" name="vip_quantity" value="50" min="0" class="tier-qty-input w-full px-3 py-2 bg-slate-900 border border-slate-700 focus:border-amber-400 rounded-lg text-xs text-white font-mono outline-none">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SUBMIT BUTTON -->
            <div class="pt-4">
                <button type="submit" id="publishEventBtn" class="w-full bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-black py-4 rounded-2xl text-xs uppercase tracking-widest shadow-xl shadow-blue-600/25 transition-all duration-200 transform hover:-translate-y-0.5">
                    Publish Event Live
                </button>
            </div>
        </form>

    </main>
</div>

<script src="assets/js/create_event.js?v=2"></script>
<?php include 'includes/footer.php'; ?>