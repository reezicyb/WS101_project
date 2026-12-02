<?php
// views/index_view.php — UI Template
$viewData     = $viewData ?? [];
$is_logged_in = isset($_SESSION['user_id']);

include 'includes/header.php';
?>

<!-- MAIN HERO & EVENT DISCOVERY CONTAINER -->
<div class="relative overflow-x-clip bg-slate-950 text-slate-100 min-h-screen pb-16">
    
    <!-- FULL-PAGE ARCHITECTURAL BACKGROUND DESIGN -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <!-- Subtle Architectural Grid Pattern -->
        <div class="absolute inset-0 opacity-[0.18]"
             style="background-image: linear-gradient(to right, rgba(56, 189, 248, 0.16) 1px, transparent 1px), linear-gradient(to bottom, rgba(56, 189, 248, 0.16) 1px, transparent 1px); background-size: 52px 52px; mask-image: radial-gradient(ellipse 85% 80% at 50% 35%, #000 35%, transparent 100%);"></div>

        <!-- Micro Dot-Matrix Texture -->
        <div class="absolute inset-0 opacity-25"
             style="background-image: radial-gradient(rgba(148, 163, 184, 0.28) 1px, transparent 1px); background-size: 24px 24px;"></div>

        <!-- Multi-Layer Ambient Depth Glows -->
        <div class="absolute -top-32 left-[12%] w-[34rem] h-[34rem] bg-sky-500/12 rounded-full blur-3xl"></div>
        <div class="absolute top-[28%] right-[8%] w-[30rem] h-[30rem] bg-indigo-600/12 rounded-full blur-3xl"></div>
        <div class="absolute bottom-[-8rem] left-[32%] w-[36rem] h-[36rem] bg-blue-600/10 rounded-full blur-3xl"></div>
    </div>

    <?php if (!$is_logged_in): ?>
        <!-- FULL-VIEWPORT 3D HERO LANDING SECTION (GUESTS ONLY) -->
        <?php include 'includes/hero_landing.php'; ?>
    <?php endif; ?>

    <!-- EVENT DISCOVERY SECTION -->
    <section id="discoverEventsSection" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 <?php echo $is_logged_in ? 'pt-10' : 'pt-8'; ?> relative z-10 scroll-mt-20 transition-all duration-700 ease-out">
        
        <!-- SECTION HEADER & ACTIVE EVENTS COUNTER BADGE -->
        <div class="mb-7 text-center sm:text-left flex flex-col sm:flex-row justify-between items-start sm:items-end gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-400 text-[11px] font-bold uppercase tracking-widest mb-3">
                    <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                    Live Academic &amp; Tech Events
                </div>
                <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight leading-[1.12]">
                    Discover &amp; Reserve
                    <span class="block text-transparent bg-clip-text bg-gradient-to-r from-sky-400 via-blue-500 to-indigo-400">
                        Upcoming Experiences
                    </span>
                </h2>
                <p class="text-sm text-slate-400 mt-2.5 max-w-2xl font-normal leading-relaxed">
                    Secure your seats for university symposiums, industry summits, and workshops with instant digital ticket confirmation.
                </p>
            </div>

            <!-- ACTIVE EVENTS COUNTER BADGE -->
            <div class="flex items-center gap-3.5 bg-slate-900/90 border border-slate-800 px-4 py-3 rounded-2xl shadow-xl self-center sm:self-end backdrop-blur-md">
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
                       placeholder="Search events by title or location..." 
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

    </section>
</div>

<?php if (!$is_logged_in): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('a[href*="#"]').forEach(link => {
        link.addEventListener('click', (e) => {
            const hash = link.getAttribute('href').split('#')[1];
            const target = hash ? document.getElementById(hash) : null;
            if (!target) return;
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            history.replaceState(null, '', '#' + hash);
            if (typeof syncGuestNavPill === 'function') syncGuestNavPill('#' + hash);
        });
    });

    const discover = document.getElementById('discoverEventsSection');
    if (discover && 'IntersectionObserver' in window) {
        const io = new IntersectionObserver(([entry]) => {
            if (typeof syncGuestNavPill === 'function') {
                syncGuestNavPill(entry.isIntersecting ? '#discoverEventsSection' : '#top');
            }
        }, { threshold: 0.2 });
        io.observe(discover);
    }
});
</script>
<?php endif; ?>
<script src="assets/js/index.js?v=2"></script>

<?php include 'includes/footer.php'; ?>