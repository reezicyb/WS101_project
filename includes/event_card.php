<?php
// includes/event_card.php — Pure UI Component
if (empty($card) || !is_array($card)) return;

$eventId     = intval($card['event_id'] ?? 0);
$isOrganizer = !empty($card['is_organizer'])
    || (isset($_SESSION['user_id'],$card['organizer_id']) && (int)$_SESSION['user_id'] === (int)$card['organizer_id']);

// Harmonize any green/emerald price badge classes to match the EventPulse sky/blue palette
$priceClass = str_replace(
    ['emerald', 'green'],
    ['sky', 'sky'],
    $card['price_class'] ?? 'bg-sky-500/15 text-sky-300 border-sky-500/35'
);
?>

<article data-event-id="<?php echo $eventId; ?>"
         data-is-organizer="<?php echo $isOrganizer ? '1' : '0'; ?>"
         data-reserve-url="<?php echo $isOrganizer ? 'my_hosted_events.php' : 'register_event.php?event_id=' . $eventId; ?>"
         data-modal="<?php echo htmlspecialchars($card['modal_json'], ENT_QUOTES, 'UTF-8'); ?>"
         data-search="<?php echo htmlspecialchars($card['search_blob'], ENT_QUOTES, 'UTF-8'); ?>"
         data-tiers="<?php echo htmlspecialchars($card['data_tiers'], ENT_QUOTES, 'UTF-8'); ?>"
         data-date="<?php echo intval($card['event_ts']); ?>"
         data-price="<?php echo floatval($card['min_price']); ?>"
         data-seats="<?php echo intval($card['total_avail']); ?>"
         class="event-card-item group cursor-pointer bg-slate-900 border border-slate-800 border-t-white/15 hover:border-sky-500/50 rounded-2xl flex flex-col justify-between shadow-[0_14px_30px_rgba(0,0,0,0.6),inset_0_1px_0_rgba(255,255,255,0.06)] hover:shadow-2xl hover:shadow-sky-950/30 transition-all duration-300 hover:-translate-y-1.5 relative overflow-hidden">

    <!-- TOP VISUAL BANNER HEADER -->
    <div class="relative h-32 bg-gradient-to-br from-slate-900 via-blue-950/60 to-sky-950/50 border-b border-slate-800/80 p-5 flex flex-col justify-between overflow-hidden select-none">
        <img src="<?php echo htmlspecialchars($card['banner_url'], ENT_QUOTES, 'UTF-8'); ?>"
             alt="<?php echo htmlspecialchars($card['title'], ENT_QUOTES, 'UTF-8'); ?>"
             loading="lazy"
             class="event-card-banner-img absolute inset-0 w-full h-full object-cover opacity-35 group-hover:scale-105 group-hover:opacity-45 transition-all duration-500 pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/55 to-slate-950/70 pointer-events-none"></div>
        <div class="absolute -right-6 -top-6 w-28 h-28 bg-sky-500/15 rounded-full blur-2xl group-hover:bg-sky-400/25 transition duration-500 pointer-events-none"></div>
        <div class="absolute inset-0 opacity-15 pointer-events-none" style="background-image: radial-gradient(#38bdf8 0.75px, transparent 0.75px); background-size: 14px 14px;"></div>

        <!-- Top Row: Price & Urgency Pill -->
        <div class="relative z-10 flex justify-between items-center gap-2">
            <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-mono font-extrabold rounded-lg border tracking-wide backdrop-blur-md <?php echo htmlspecialchars($priceClass, ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo htmlspecialchars($card['price_badge']); ?>
            </span>

            <?php if ($isOrganizer): ?>
                <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-lg border backdrop-blur-md bg-indigo-500/20 text-indigo-300 border-indigo-400/35">
                    Your Event
                </span>
            <?php else: ?>
                <span class="text-[11px] font-bold px-2.5 py-1 rounded-lg border backdrop-blur-md <?php echo $card['urgency_class']; ?>">
                    <?php echo htmlspecialchars($card['urgency_label']); ?>
                </span>
            <?php endif; ?>
        </div>

        <!-- Bottom Row: Category Tag & Seats Left Pill -->
        <div class="relative z-10 flex items-center justify-between gap-2">
            <span class="inline-flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-widest text-sky-300/90">
                <span class="w-1.5 h-1.5 rounded-full bg-sky-400"></span>
                <?php echo htmlspecialchars($card['category_label']); ?>
            </span>
            <span class="text-[11px] font-mono font-bold <?php echo $card['is_sold_out'] ? 'text-rose-400' : ($card['is_low_stock'] ? 'text-amber-300' : 'text-slate-300'); ?>">
                <?php echo $card['is_sold_out'] ? 'SOLD OUT' : number_format($card['total_avail']) . ' seats left'; ?>
            </span>
        </div>
    </div>

    <!-- CARD CONTENT & FOOTER WRAPPER -->
    <div class="p-6 flex-1 flex flex-col justify-between">
        <!-- TITLE & DESCRIPTION -->
        <div class="mb-6">
            <h3 class="text-lg font-extrabold text-white mb-2 leading-snug line-clamp-2 group-hover:text-sky-400 transition duration-200">
                <?php echo htmlspecialchars($card['title']); ?>
            </h3>

            <p class="text-xs text-slate-400 line-clamp-3 leading-relaxed">
                <?php echo htmlspecialchars($card['description']); ?>
            </p>
        </div>

        <!-- ALIGNED BOTTOM SECTION -->
        <div>
            <!-- SEAT INVENTORY PROGRESS BAR -->
            <div class="mb-4 select-none">
                <div class="flex justify-between text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">
                    <span>Capacity Status</span>
                    <span class="font-mono <?php echo $card['is_sold_out'] ? 'text-rose-400 font-extrabold' : ($card['is_low_stock'] ? 'text-amber-400 font-extrabold' : 'text-slate-300'); ?>">
                        <?php echo htmlspecialchars($card['pct_display']); ?>% Available
                    </span>
                </div>
                <div class="w-full h-1.5 bg-slate-950 rounded-full overflow-hidden border border-slate-800 shadow-inner">
                    <div class="h-full rounded-full bg-gradient-to-r <?php echo $card['bar_gradient']; ?> transition-all duration-500"
                         style="width: <?php echo floatval($card['pct_left']); ?>%;"></div>
                </div>
            </div>

            <!-- SCHEDULE & VENUE DETAILS -->
            <div class="bg-slate-950 border border-slate-800 border-b-slate-700/50 rounded-xl p-3.5 mb-5 space-y-2 text-xs shadow-[inset_0_2px_5px_rgba(0,0,0,0.7)]">
                <div class="flex items-center gap-2.5 text-slate-300">
                    <svg class="w-4 h-4 text-sky-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="font-semibold text-white"><?php echo htmlspecialchars($card['formatted_date']); ?></span>
                </div>
                <div class="flex items-center gap-2.5 text-slate-400">
                    <svg class="w-4 h-4 text-sky-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="truncate"><?php echo htmlspecialchars($card['venue_name']); ?></span>
                </div>
            </div>

            <!-- BOOKING ACTION BUTTON -->
            <?php if ($isOrganizer): ?>
                <a href="my_hosted_events.php"
                   onclick="event.stopPropagation();"
                   class="flex items-center justify-center gap-2 w-full bg-slate-800/95 hover:bg-slate-800 border border-slate-700 border-t-white/15 text-sky-300 hover:text-white py-3 rounded-xl font-bold text-xs uppercase tracking-wider shadow-[0_3px_0_#0f172a,0_6px_14px_rgba(0,0,0,0.4)] active:translate-y-[1px] transition-all duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Manage Your Event</span>
                </a>
            <?php elseif ($card['is_sold_out']): ?>
                <button type="button"
                        disabled
                        class="flex items-center justify-center gap-2 w-full bg-slate-800/80 border border-slate-700/80 text-slate-400 py-3 rounded-xl font-bold text-xs uppercase tracking-wider cursor-not-allowed">
                    <span>Sold Out</span>
                </button>
            <?php elseif (!empty($card['is_logged_in'])): ?>
                <a href="register_event.php?event_id=<?php echo $eventId; ?>"
                   onclick="event.stopPropagation();"
                   class="card-reserve-action flex items-center justify-center gap-2 w-full bg-gradient-to-b from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 border-t border-white/25 text-white py-3 rounded-xl font-bold text-xs uppercase tracking-wider shadow-[0_4px_0_#1e40af,0_10px_20px_rgba(37,99,235,0.3)] active:translate-y-[2px] active:shadow-[0_2px_0_#1e40af] transition-all duration-150">
                    <span>Reserve Tickets</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            <?php else: ?>
                <button type="button"
                        onclick="event.stopPropagation(); const m = document.getElementById('loginModal'); if (m) { m.classList.remove('hidden'); } else { document.querySelector('[data-open-login], #openLoginModalBtn')?.click(); }"
                        class="card-reserve-action card-login-trigger flex items-center justify-center gap-2 w-full bg-gradient-to-b from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 border-t border-white/25 text-white py-3 rounded-xl font-bold text-xs uppercase tracking-wider shadow-[0_4px_0_#1e40af,0_10px_20px_rgba(37,99,235,0.3)] active:translate-y-[2px] active:shadow-[0_2px_0_#1e40af] transition-all duration-150">
                    <span>Reserve Tickets</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            <?php endif; ?>
        </div>
    </div>

</article>