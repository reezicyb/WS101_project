<?php
// views/my_hosted_events_view.php — UI Template
/** @var array $viewData */
$viewData = $viewData ?? [];

include __DIR__ . '/../includes/header.php';
?>

<!-- MAIN HOSTED EVENTS SECTION -->
<div class="relative min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 py-12 px-4 sm:px-6 lg:px-8 overflow-x-clip">
    
    <!-- BACKGROUND AMBIENT GLOW EFFECTS -->
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/2 right-1/4 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto relative z-10">
        
        <!-- HEADER TITLE & PRIMARY CTA -->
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
                    Click any event card to view ticket buyers, 6-digit reference IDs, tier breakdown, and export your guest list.
                </p>
            </div>

            <a href="create_event.php" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-black px-5 py-3 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/25 transition-all duration-200 transform hover:-translate-y-0.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                <span>Host New Event</span>
            </a>
        </div>

        <!-- SUMMARY METRIC CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 shadow-xl shadow-black/40 backdrop-blur-xl relative overflow-hidden hover:border-blue-500/40 transition-all duration-300">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-blue-500"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Listings</p>
                <p class="text-3xl font-black text-white mt-2 font-mono tracking-tight"><?php echo number_format($viewData['total_events'] ?? 0); ?></p>
            </div>

            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 shadow-xl shadow-black/40 backdrop-blur-xl relative overflow-hidden hover:border-emerald-500/40 transition-all duration-300">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-emerald-500"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Upcoming Events</p>
                <p class="text-3xl font-black text-emerald-400 mt-2 font-mono tracking-tight"><?php echo number_format($viewData['upcoming_count'] ?? 0); ?></p>
            </div>

            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 shadow-xl shadow-black/40 backdrop-blur-xl relative overflow-hidden hover:border-slate-600 transition-all duration-300">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-slate-600"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Archived Events</p>
                <p class="text-3xl font-black text-slate-300 mt-2 font-mono tracking-tight"><?php echo number_format($viewData['archived_count'] ?? 0); ?></p>
            </div>

            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 shadow-xl shadow-black/40 backdrop-blur-xl relative overflow-hidden hover:border-sky-500/40 transition-all duration-300">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-sky-500"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Confirmed Ticket Sales</p>
                <p class="text-3xl font-black text-sky-400 mt-2 font-mono tracking-tight">&#8369;<?php echo number_format(floatval($viewData['total_revenue'] ?? 0), 2); ?></p>
            </div>
        </div>

        <!-- SEARCH & FILTER TOOLBAR -->
        <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 sm:p-6 mb-6 shadow-xl shadow-black/40 backdrop-blur-xl flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <h2 class="text-base sm:text-lg font-black text-white tracking-tight">Hosted Event Cards</h2>
                <span id="visibleHostedCount" class="text-xs font-bold text-sky-400 bg-sky-500/10 border border-sky-500/20 px-2.5 py-0.5 rounded-lg">
                    <?php echo intval($viewData['total_events'] ?? 0); ?> Events
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="relative">
                    <input type="text" id="hostedSearchInput" placeholder="Search title, venue, or #Ref..."
                           class="w-56 sm:w-64 pl-9 pr-3.5 py-2 bg-slate-950 border border-slate-800 focus:border-sky-500 rounded-xl text-xs text-white placeholder-slate-500 outline-none transition">
                    <svg class="w-4 h-4 text-slate-500 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>

                <div class="inline-flex rounded-xl bg-slate-950 p-1 border border-slate-800 text-[11px] font-bold">
                    <button type="button" onclick="filterHostedCards('all', this)" class="hosted-filter-btn px-3 py-1 rounded-lg bg-sky-500/20 text-sky-300 border border-sky-500/30 transition">All</button>
                    <button type="button" onclick="filterHostedCards('upcoming', this)" class="hosted-filter-btn px-3 py-1 rounded-lg text-slate-400 hover:text-white transition">Upcoming</button>
                    <button type="button" onclick="filterHostedCards('archived', this)" class="hosted-filter-btn px-3 py-1 rounded-lg text-slate-400 hover:text-white transition">Archived</button>
                </div>
            </div>
        </div>

        <!-- EVENT CARDS GRID -->
        <?php if (!empty($viewData['events'])): ?>
            <div id="hostedCardsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($viewData['events'] as $row): ?>
                    <?php
                    $statusKey = $row['is_past'] ? 'archived' : 'upcoming';
                    $refCode   = $row['ref_code'];
                    $searchKey = strtolower('#' . $refCode . ' ' . $row['title'] . ' ' . $row['venue_name']);

                    $activeBuyersCount = 0;
                    $activeRefundTotal = 0.0;
                    foreach ($row['attendees'] as $att) {
                        if (($att['status'] ?? 'confirmed') === 'confirmed') {
                            $activeBuyersCount++;
                            $activeRefundTotal += floatval($att['amount'] ?? 0);
                        }
                    }
                    $effectiveTicketCount = max(intval($row['tickets_sold'] ?? 0), $activeBuyersCount);
                    $effectiveRefundTotal = max(floatval($row['total_revenue'] ?? 0), $activeRefundTotal);

                    $modalPayload = htmlspecialchars(json_encode([
                        'event_id'       => intval($row['event_id']),
                        'ref_code'       => $refCode,
                        'title'          => $row['title'],
                        'venue_name'     => $row['venue_name'],
                        'clean_address'  => $row['clean_address'],
                        'formatted_date' => $row['formatted_date'],
                        'formatted_time' => $row['formatted_time'],
                        'tickets_sold'   => intval($row['tickets_sold']),
                        'capacity'       => intval($row['capacity']),
                        'total_revenue'  => floatval($row['total_revenue']),
                        'is_past'        => $row['is_past'],
                        'attendees'      => $row['attendees'],
                    ]), ENT_QUOTES, 'UTF-8');
                    ?>
                    <div onclick="openEventAttendeesModal(this)"
                         data-event="<?php echo $modalPayload; ?>"
                         data-search="<?php echo htmlspecialchars($searchKey, ENT_QUOTES, 'UTF-8'); ?>"
                         data-status="<?php echo $statusKey; ?>"
                         class="hosted-event-card group cursor-pointer bg-slate-900/90 border border-slate-800/90 hover:border-sky-500/60 rounded-2xl p-6 shadow-xl shadow-black/40 backdrop-blur-xl transition-all duration-200 hover:-translate-y-1 flex flex-col justify-between">
                        
                        <div>
                            <!-- TOP BADGES: REF CODE + STATUS -->
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-950 border border-slate-800 text-sky-400 font-mono text-xs font-extrabold">
                                    #<?php echo htmlspecialchars($refCode); ?>
                                </span>

                                <?php if ($row['is_past']): ?>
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
                            </div>

                            <!-- EVENT TITLE -->
                            <h3 class="text-lg font-black text-white group-hover:text-sky-400 transition-colors line-clamp-2 mb-3">
                                <?php echo htmlspecialchars($row['title']); ?>
                            </h3>

                            <!-- VENUE & SCHEDULE -->
                            <div class="space-y-2 text-xs text-slate-400 mb-5">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-sky-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span class="truncate text-slate-300 font-medium"><?php echo htmlspecialchars($row['venue_name']); ?></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-sky-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span class="text-slate-300 font-medium"><?php echo htmlspecialchars($row['formatted_date']); ?> · <?php echo htmlspecialchars($row['formatted_time']); ?></span>
                                </div>
                            </div>

                            <!-- SEAT FILL PROGRESS & REVENUE BOX -->
                            <div class="bg-slate-950/90 border border-slate-800/90 rounded-xl p-3.5 mb-5">
                                <div class="flex items-center justify-between text-[11px] font-bold mb-2">
                                    <span class="text-slate-400">Tickets Sold</span>
                                    <span class="font-mono text-white">
                                        <?php echo number_format($row['tickets_sold']); ?> / <?php echo number_format(intval($row['capacity'])); ?>
                                        <span class="text-sky-400 ml-1">(<?php echo $row['fill_pct']; ?>%)</span>
                                    </span>
                                </div>
                                <div class="w-full h-2 bg-slate-800 rounded-full overflow-hidden mb-3">
                                    <div class="h-full bg-gradient-to-r from-blue-500 to-sky-400 rounded-full" style="width: <?php echo min(100, floatval($row['fill_pct'])); ?>%"></div>
                                </div>
                                <div class="flex items-center justify-between pt-2.5 border-t border-slate-800/80 text-xs">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Confirmed Sales</span>
                                    <span class="font-mono font-black text-emerald-400">&#8369;<?php echo number_format($row['total_revenue'], 2); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- CARD FOOTER ACTIONS -->
                        <div class="pt-4 border-t border-slate-800/80 flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-sky-400 group-hover:translate-x-0.5 transition-transform">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>View Buyers (<?php echo count($row['attendees']); ?>)</span>
                            </span>

                            <div class="flex items-center gap-2" onclick="event.stopPropagation()">
                                <a href="edit_event.php?event_id=<?php echo intval($row['event_id']); ?>"
                                   class="inline-flex items-center gap-1 bg-blue-600/15 hover:bg-blue-600 text-sky-400 hover:text-white border border-sky-500/30 text-xs font-bold px-3 py-1.5 rounded-xl transition">
                                    Edit
                                </a>
                                <button type="button"
                                        onclick="openHostedDeleteModal(
                                            'actions/delete_event.php?event_id=<?php echo intval($row['event_id']); ?>',
                                            <?php echo htmlspecialchars(json_encode($row['title']), ENT_QUOTES, 'UTF-8'); ?>,
                                            <?php echo $effectiveTicketCount; ?>,
                                            <?php echo $effectiveRefundTotal; ?>
                                        )"
                                        class="inline-flex items-center gap-1 bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white border border-red-500/20 text-xs font-bold px-3 py-1.5 rounded-xl transition">
                                    Delete
                                </button>
                            </div>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-16 text-center text-slate-400 text-xs shadow-2xl">
                <div class="w-12 h-12 rounded-2xl bg-slate-950 text-slate-600 border border-slate-800 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <p class="font-bold text-white text-sm mb-1">No Events Hosted Yet</p>
                <p class="text-slate-500 mb-4">You haven't created or published any event listings.</p>
                <a href="create_event.php" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-bold px-4 py-2.5 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/20 transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Host New Event</span>
                </a>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include __DIR__ . '/../includes/event_attendees_modal.php'; ?>
<script src="assets/js/delete_event_modal.js?v=1"></script>
<script src="assets/js/my_hosted_events.js?v=9"></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>