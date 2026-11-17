<?php
// includes/event_card.php
// Expects $row (event record) and $conn (database connection) to be defined in parent scope

if (!isset($row) || !isset($conn)) return;

$event_id = $row['event_id'];

// Query ticket pricing and capacity stats
$t_query = $conn->query("SELECT MIN(price) AS min_price, MAX(price) AS max_price, SUM(available_quantity) AS total_avail, SUM(total_quantity) AS total_cap FROM ticket_type WHERE event_id = $event_id");
$t_data = $t_query->fetch_assoc();

$min_p = floatval($t_data['min_price'] ?? 0);
$max_p = floatval($t_data['max_price'] ?? 0);
$total_avail = intval($t_data['total_avail'] ?? 0);
$total_cap = intval($t_data['total_cap'] ?? $row['capacity']);

$pct_left = ($total_cap > 0) ? min(100, max(0, round(($total_avail / $total_cap) * 100))) : 0;

// Format venue address for Google Maps embed
$venue_address = $row['address'] ?? ($row['venue_name'] . ', Philippines');
$maps_url = "https://www.google.com/maps?q=" . urlencode($venue_address) . "&output=embed";

// Build JSON payload for JS Modal Trigger
$modal_data = [
    'id' => $row['event_id'],
    'title' => $row['title'],
    'category' => $row['category'] ?? 'General Event',
    'date' => date('M d, Y • h:i A', strtotime($row['date_time'])),
    'organizer' => trim(($row['first_name'] ?? 'System') . ' ' . ($row['last_name'] ?? 'Organizer')),
    'description' => $row['description'],
    'venue_name' => $row['venue_name'],
    'venue_address' => $venue_address,
    'maps_url' => $maps_url
];
?>

<!-- HIGH-IMPACT CLICKABLE GLASS CARD COMPONENT -->
<div onclick="openEventDetailsModal(<?php echo htmlspecialchars(json_encode($modal_data), ENT_QUOTES, 'UTF-8'); ?>)" 
     class="group cursor-pointer bg-slate-900/90 border border-slate-800/90 hover:border-sky-500/50 rounded-2xl p-6 flex flex-col justify-between shadow-xl shadow-black/40 hover:shadow-sky-500/10 transition-all duration-300 hover:-translate-y-1 relative overflow-hidden">
    
    <!-- CARD TOP SECTION -->
    <div>
        <!-- PRICE & SEAT BADGES -->
        <div class="flex justify-between items-center mb-5 gap-2 select-none pointer-events-none">
            <div>
                <?php if ($min_p == 0 && $max_p == 0): ?>
                    <span class="inline-flex items-center px-3 py-1 text-xs font-extrabold rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 tracking-wide">
                        FREE ADMISSION
                    </span>
                <?php elseif ($min_p == 0): ?>
                    <span class="inline-flex items-center px-3 py-1 text-xs font-extrabold rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 tracking-wide">
                        FREE – ₱<?php echo number_format($max_p, 2); ?>
                    </span>
                <?php elseif ($min_p == $max_p): ?>
                    <span class="inline-flex items-center px-3 py-1 text-xs font-extrabold rounded-xl bg-sky-500/10 text-sky-400 border border-sky-500/30 tracking-wide">
                        ₱<?php echo number_format($min_p, 2); ?>
                    </span>
                <?php else: ?>
                    <span class="inline-flex items-center px-3 py-1 text-xs font-extrabold rounded-xl bg-sky-500/10 text-sky-400 border border-sky-500/30 tracking-wide">
                        ₱<?php echo number_format($min_p, 2); ?> – ₱<?php echo number_format($max_p, 2); ?>
                    </span>
                <?php endif; ?>
            </div>

            <!-- SEATS LEFT BADGE -->
            <span class="text-xs font-bold text-slate-300 bg-slate-950 border border-slate-800 px-3 py-1 rounded-xl shadow-inner select-none cursor-default">
                <?php echo number_format($total_avail); ?> seats left
            </span>
        </div>

        <!-- EVENT TITLE -->
        <h3 class="text-xl font-extrabold text-white mb-2 leading-snug group-hover:text-sky-400 transition duration-200">
            <?php echo htmlspecialchars($row['title']); ?>
        </h3>

        <!-- DESCRIPTION -->
        <p class="text-xs text-slate-400 line-clamp-3 mb-6 leading-relaxed">
            <?php echo htmlspecialchars($row['description']); ?>
        </p>
    </div>

    <!-- CARD BOTTOM SECTION -->
    <div>
        <!-- SEAT INVENTORY PROGRESS BAR -->
        <div class="mb-5 select-none">
            <div class="flex justify-between text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">
                <span>Capacity Status</span>
                <span class="<?php echo ($total_avail < 10) ? 'text-amber-400 font-extrabold' : 'text-slate-300'; ?>">
                    <?php echo $pct_left; ?>% Available
                </span>
            </div>
            <div class="w-full h-2 bg-slate-950 rounded-full overflow-hidden p-0.5 border border-slate-800">
                <div class="h-full rounded-full bg-gradient-to-r from-blue-500 to-sky-400 transition-all duration-500" 
                     style="width: <?php echo $pct_left; ?>%;"></div>
            </div>
        </div>

        <!-- SCHEDULE & VENUE DETAILS -->
        <div class="bg-slate-950/60 border border-slate-800/80 rounded-xl p-3.5 mb-5 space-y-2 text-xs">
            <div class="flex items-center gap-2.5 text-slate-300">
                <svg class="w-4 h-4 text-sky-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="font-semibold text-white"><?php echo date('M d, Y • h:i A', strtotime($row['date_time'])); ?></span>
            </div>
            <div class="flex items-center gap-2.5 text-slate-400">
                <svg class="w-4 h-4 text-sky-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="truncate"><?php echo htmlspecialchars($row['venue_name']); ?></span>
            </div>
        </div>

        <!-- BOOKING ACTION BUTTON (WITH STOP PROPAGATION) -->
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="register.php?event_id=<?php echo $row['event_id']; ?>" 
               onclick="event.stopPropagation();" 
               class="flex items-center justify-center gap-2 w-full bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white py-3 rounded-xl font-bold text-xs uppercase tracking-wider transition-all duration-200 shadow-lg shadow-blue-600/20">
                <span>Reserve Tickets</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        <?php else: ?>
            <button type="button" 
                    onclick="event.stopPropagation(); triggerLoginModal();" 
                    class="flex items-center justify-center gap-2 w-full bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white py-3 rounded-xl font-bold text-xs uppercase tracking-wider transition-all duration-200 shadow-lg shadow-blue-600/20">
                <span>Reserve Tickets</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>
        <?php endif; ?>
    </div>

</div>