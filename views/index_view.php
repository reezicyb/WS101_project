<?php
// views/index_view.php — UI Template
/** @var array $viewData */
$viewData = $viewData ?? [];

include 'includes/header.php';
?>

<!-- MAIN HERO & EVENT DISCOVERY CONTAINER -->
<div class="relative overflow-x-clip bg-slate-950 text-slate-100 min-h-screen pb-16">
    
    <!-- BACKGROUND AMBIENT GLOW EFFECTS -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/3 right-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 relative z-10">
        
        <!-- COMPACT HERO BANNER SECTION -->
        <div class="mb-7 text-center sm:text-left flex flex-col sm:flex-row justify-between items-start sm:items-end gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-400 text-[11px] font-bold uppercase tracking-widest mb-3">
                    <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                    Live Academic &amp; Tech Events
                </div>
                <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight">
                    Discover &amp; Reserve <br class="hidden sm:inline"/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 via-blue-500 to-indigo-400">
                        Upcoming Experiences
                    </span>
                </h1>
                <p class="text-sm text-slate-400 mt-2.5 max-w-2xl font-normal leading-relaxed">
                    Secure your seats for university symposiums, industry summits, and workshops with instant digital ticket confirmation.
                </p>
            </div>

            <!-- ACTIVE EVENTS COUNTER BADGE -->
            <div class="flex items-center gap-3.5 bg-slate-900/90 border border-slate-800 px-4 py-3 rounded-2xl shadow-xl self-center sm:self-end">
                <div class="w-11 h-11 rounded-xl bg-blue-600/20 text-blue-400 border border-blue-500/30 flex items-center justify-center font-mono font-black text-lg">
                    <span id="visibleEventCount"><?php echo intval($viewData['active_count'] ?? 0); ?></span>
                </div>
                <div class="text-left pr-1">
                    <span class="block text-xs font-bold text-white uppercase tracking-wider">Active Events</span>
                    <span class="block text-[11px] text-emerald-400 font-medium">Open for Booking</span>
                </div>
            </div>
        </div>

        <!-- INTERACTIVE SEARCH, FILTER & SORT TOOLBAR -->
        <div class="mb-8 bg-slate-900/80 border border-slate-800/90 rounded-2xl p-3.5 backdrop-blur-xl shadow-lg flex flex-col xl:flex-row items-stretch xl:items-center justify-between gap-3">
            <!-- Live Search Input -->
            <div class="relative flex-1">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" 
                       id="eventSearchInput" 
                       placeholder="Search events by title, venue, or city (e.g., Davao, Manila, AI)..." 
                       class="w-full pl-10 pr-4 py-2.5 bg-slate-950/90 border border-slate-800 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 transition">
            </div>

            <!-- Filter Pills + Sort Dropdown -->
            <div class="flex flex-wrap items-center justify-between sm:justify-end gap-2">
                <div class="flex flex-wrap items-center gap-2" id="filterPillsContainer">
                    <span role="button" tabindex="0" data-ep-tier="all" style="display: inline-flex !important;" class="ep-tier-tab cursor-pointer select-none items-center px-3.5 py-2 rounded-xl text-xs font-bold bg-sky-500/20 text-sky-300 border border-sky-500/40 transition">
                        All Events
                    </span>
                    <span role="button" tabindex="0" data-ep-tier="free" style="display: inline-flex !important;" class="ep-tier-tab cursor-pointer select-none items-center px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-950/80 text-slate-400 border border-slate-800 hover:text-white hover:border-slate-700 transition">
                        Free Admission
                    </span>
                    <span role="button" tabindex="0" data-ep-tier="standard" style="display: inline-flex !important;" class="ep-tier-tab cursor-pointer select-none items-center px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-950/80 text-slate-400 border border-slate-800 hover:text-white hover:border-slate-700 transition">
                        Standard General
                    </span>
                    <span role="button" tabindex="0" data-ep-tier="vip" style="display: inline-flex !important;" class="ep-tier-tab cursor-pointer select-none items-center px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-950/80 text-slate-400 border border-slate-800 hover:text-white hover:border-slate-700 transition">
                        VIP
                    </span>
                </div>

                <!-- Sort Selector -->
                <div class="relative">
                    <select id="eventSortSelect" aria-label="Sort events" class="appearance-none pl-3.5 pr-8 py-2 bg-slate-950/90 border border-slate-800 hover:border-slate-700 rounded-xl text-xs font-bold text-slate-200 focus:outline-none focus:border-sky-500 transition cursor-pointer">
                        <option value="date-asc">Sort: Soonest First</option>
                        <option value="price-asc">Sort: Lowest Price</option>
                        <option value="seats-desc">Sort: Most Seats Left</option>
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- EVENT CARDS GRID -->
        <div id="eventCardsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7 items-stretch">
            <?php if (!empty($viewData['events'])): ?>
                <?php foreach ($viewData['events'] as $card): ?>
                    <?php include 'includes/event_card.php'; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full p-16 text-center bg-slate-900/50 border border-slate-800 rounded-2xl">
                    <p class="text-slate-400 font-semibold text-sm">No upcoming events scheduled at this time.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- NO FILTER MATCHES MESSAGE (HIDDEN BY DEFAULT) -->
        <div id="noFilterMatches" class="hidden p-12 text-center bg-slate-900/60 border border-slate-800 rounded-2xl mt-4">
            <p class="text-white font-bold text-sm mb-1">No matching events found</p>
            <p class="text-slate-400 text-xs mb-4">Try clearing your search keyword or switching back to All Events.</p>
            <button type="button" id="resetFiltersBtn" class="px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold transition">
                Reset Filters
            </button>
        </div>

        <!-- PLATFORM HIGHLIGHTS / TRUST STRIP -->
        <div class="mt-14 grid grid-cols-1 sm:grid-cols-3 gap-4 pt-8 border-t border-slate-800/70">
            <div class="bg-slate-900/50 border border-slate-800/80 rounded-2xl p-4 flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-sky-500/10 border border-sky-500/20 text-sky-400 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                </div>
                <div>
                    <h4 class="text-xs font-extrabold text-white uppercase tracking-wide">Instant Digital Passes</h4>
                    <p class="text-[11px] text-slate-400 mt-0.5">Immediate booking confirmation &amp; e-ticket access.</p>
                </div>
            </div>

            <div class="bg-slate-900/50 border border-slate-800/80 rounded-2xl p-4 flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div>
                    <h4 class="text-xs font-extrabold text-white uppercase tracking-wide">Verified Venues &amp; Hosts</h4>
                    <p class="text-[11px] text-slate-400 mt-0.5">Curated academic symposiums &amp; tech conferences.</p>
                </div>
            </div>

            <div class="bg-slate-900/50 border border-slate-800/80 rounded-2xl p-4 flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div>
                    <h4 class="text-xs font-extrabold text-white uppercase tracking-wide">Real-Time Seat Tracking</h4>
                    <p class="text-[11px] text-slate-400 mt-0.5">Live inventory updates across every ticket tier.</p>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="assets/js/index.js?v=2"></script>

<?php include 'includes/footer.php'; ?>