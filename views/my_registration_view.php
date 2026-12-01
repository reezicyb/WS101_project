<?php
// views/my_registration_view.php — UI Template
/** @var array $viewData */
$viewData = $viewData ?? [];

include 'includes/header.php';
?>

<!-- MAIN MY REGISTRATIONS SECTION -->
<div class="relative min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 py-12 px-4 sm:px-6 lg:px-8 overflow-x-clip">
    
    <!-- BACKGROUND AMBIENT GLOW EFFECTS -->
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/2 right-1/4 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto relative z-10">
        
        <!-- HEADER TITLE & BROWSE CTA -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end pb-8 mb-8 border-b border-slate-800/80 gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-400 text-xs font-bold uppercase tracking-widest mb-3">
                    <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                    Personal Dashboard
                </div>
                <h1 class="text-3xl sm:text-4xl font-black text-white tracking-tight">
                    My Ticket Registrations
                </h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-1 max-w-xl">
                    View active event registrations, ticket categories, payment records, and manage your bookings.
                </p>
            </div>

            <a href="index.php" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-black px-5 py-3 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/25 transition-all duration-200 transform hover:-translate-y-0.5">
                <span>Browse More Events</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <!-- SUMMARY METRIC CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 shadow-xl shadow-black/40 backdrop-blur-xl relative overflow-hidden hover:border-blue-500/40 transition-all duration-300">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-blue-500"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Registrations</p>
                <p class="text-3xl font-black text-white mt-2 font-mono tracking-tight"><?php echo number_format($viewData['total_bookings'] ?? 0); ?></p>
            </div>

            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 shadow-xl shadow-black/40 backdrop-blur-xl relative overflow-hidden hover:border-emerald-500/40 transition-all duration-300">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-emerald-500"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Confirmed Passes</p>
                <p class="text-3xl font-black text-emerald-400 mt-2 font-mono tracking-tight"><?php echo number_format($viewData['confirmed_count'] ?? 0); ?></p>
            </div>

            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 shadow-xl shadow-black/40 backdrop-blur-xl relative overflow-hidden hover:border-rose-500/40 transition-all duration-300">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-rose-500"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Cancelled</p>
                <p class="text-3xl font-black text-rose-400 mt-2 font-mono tracking-tight"><?php echo number_format($viewData['cancelled_count'] ?? 0); ?></p>
            </div>
        </div>

        <!-- TABLE CONTAINER -->
        <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl overflow-hidden shadow-2xl shadow-black/50 backdrop-blur-xl">
            
            <!-- SEARCH & FILTER TOOLBAR -->
            <div class="p-5 sm:p-6 border-b border-slate-800/80 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center gap-2.5">
                    <h2 class="text-base sm:text-lg font-black text-white tracking-tight">Registration History</h2>
                    <span id="visibleTicketCount" class="text-xs font-bold text-sky-400 bg-sky-500/10 border border-sky-500/20 px-2.5 py-0.5 rounded-lg">
                        <?php echo intval($viewData['total_bookings'] ?? 0); ?> Registrations
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative">
                        <input type="text" id="ticketSearchInput" placeholder="Search event, tier, or #Ref..."
                               class="w-56 sm:w-64 pl-9 pr-3.5 py-2 bg-slate-950 border border-slate-800 focus:border-sky-500 rounded-xl text-xs text-white placeholder-slate-500 outline-none transition">
                        <svg class="w-4 h-4 text-slate-500 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>

                    <div class="inline-flex rounded-xl bg-slate-950 p-1 border border-slate-800 text-[11px] font-bold">
                        <button type="button" onclick="filterTicketRows('all', this)" class="ticket-filter-btn px-3 py-1 rounded-lg bg-sky-500/20 text-sky-300 border border-sky-500/30 transition">All</button>
                        <button type="button" onclick="filterTicketRows('confirmed', this)" class="ticket-filter-btn px-3 py-1 rounded-lg text-slate-400 hover:text-white transition">Confirmed</button>
                        <button type="button" onclick="filterTicketRows('cancelled', this)" class="ticket-filter-btn px-3 py-1 rounded-lg text-slate-400 hover:text-white transition">Cancelled</button>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-950 border-b border-slate-800/90 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                            <th class="p-4 pl-6 whitespace-nowrap">Reg Ref</th>
                            <th class="p-4 whitespace-nowrap">Event Details</th>
                            <th class="p-4 whitespace-nowrap">Ticket Category</th>
                            <th class="p-4 whitespace-nowrap">Amount Paid</th>
                            <th class="p-4 whitespace-nowrap">Payment Method</th>
                            <th class="p-4 whitespace-nowrap">Status</th>
                            <th class="p-4 whitespace-nowrap">Booking Date</th>
                            <th class="p-4 text-center pr-6 whitespace-nowrap">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-xs">
                        <?php if (!empty($viewData['bookings'])): ?>
                            <?php foreach ($viewData['bookings'] as $row): ?>
                                <?php
                                $statusKey = $row['is_confirmed'] ? 'confirmed' : 'cancelled';
                                $searchKey = strtolower('#' . $row['formatted_reg_id'] . ' ' . $row['event_title'] . ' ' . $row['ticket_name'] . ' ' . ($row['venue_name'] ?? ''));

                                $tierLower = strtolower($row['ticket_name']);
                                if (strpos($tierLower, 'vip') !== false) {
                                    $tierBadgeClass = 'bg-amber-500/10 text-amber-300 border-amber-500/30';
                                } elseif (strpos($tierLower, 'standard') !== false) {
                                    $tierBadgeClass = 'bg-sky-500/10 text-sky-300 border-sky-500/30';
                                } else {
                                    $tierBadgeClass = 'bg-emerald-500/10 text-emerald-300 border-emerald-500/30';
                                }

                                $passPayload = htmlspecialchars(json_encode([
                                    'ref_id'         => $row['formatted_reg_id'],
                                    'event_title'    => $row['event_title'],
                                    'venue_name'     => $row['venue_name'] ?? 'Venue TBA',
                                    'event_date'     => $row['event_date_label'] ?? '',
                                    'ticket_name'    => $row['ticket_name'],
                                    'total_amount'   => floatval($row['total_amount']),
                                    'payment_label'  => $row['payment_label'],
                                    'is_confirmed'   => $row['is_confirmed'],
                                    'booked_at'      => $row['formatted_date'] . ' · ' . $row['formatted_time'],
                                ]), ENT_QUOTES, 'UTF-8');
                                ?>
                                <tr class="ticket-booking-row hover:bg-slate-800/40 transition-colors duration-150"
                                    data-search="<?php echo htmlspecialchars($searchKey, ENT_QUOTES, 'UTF-8'); ?>"
                                    data-status="<?php echo $statusKey; ?>">
                                    <td class="p-4 pl-6 whitespace-nowrap">
                                        <button type="button"
                                                onclick="copyTicketRef('<?php echo htmlspecialchars($row['formatted_reg_id'], ENT_QUOTES, 'UTF-8'); ?>', this)"
                                                title="Click to copy reference code"
                                                class="px-2.5 py-1 rounded-lg bg-slate-950 hover:bg-slate-800 border border-slate-800 text-sky-400 font-bold font-mono transition">
                                            #<?php echo htmlspecialchars($row['formatted_reg_id']); ?>
                                        </button>
                                    </td>
                                    <td class="p-4">
                                        <span class="font-extrabold text-white text-sm block">
                                            <?php echo htmlspecialchars($row['event_title']); ?>
                                        </span>
                                        <?php if (!empty($row['venue_name']) || !empty($row['event_date_label'])): ?>
                                            <span class="block text-[10px] text-slate-400 mt-0.5">
                                                <?php echo htmlspecialchars($row['venue_name'] ?? ''); ?>
                                                <?php if (!empty($row['venue_name']) && !empty($row['event_date_label'])) echo ' · '; ?>
                                                <?php echo htmlspecialchars($row['event_date_label']); ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-lg border <?php echo $tierBadgeClass; ?>">
                                            <?php echo htmlspecialchars($row['ticket_name']); ?>
                                        </span>
                                    </td>
                                    <td class="p-4 font-black text-sm text-white font-mono whitespace-nowrap">
                                        <?php if (floatval($row['total_amount']) == 0): ?>
                                            <span class="text-emerald-400">FREE</span>
                                        <?php else: ?>
                                            &#8369;<?php echo number_format(floatval($row['total_amount']), 2); ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 text-slate-300 font-medium whitespace-nowrap">
                                        <?php if ($row['payment_type'] === 'free'): ?>
                                            <span class="text-emerald-400 font-semibold">Free Claim</span>
                                        <?php elseif ($row['payment_type'] === 'gcash'): ?>
                                            <span class="text-sky-400 font-semibold">GCash</span>
                                        <?php else: ?>
                                            <span class="text-slate-300 font-semibold"><?php echo htmlspecialchars($row['payment_label']); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 whitespace-nowrap">
                                        <?php if ($row['is_confirmed']): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-[10px] font-extrabold rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 uppercase tracking-wider">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                                CONFIRMED
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-[10px] font-extrabold rounded-xl bg-red-500/10 text-red-400 border border-red-500/30 uppercase tracking-wider">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
                                                CANCELLED
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 text-slate-300 font-medium whitespace-nowrap">
                                        <div><?php echo htmlspecialchars($row['formatted_date']); ?></div>
                                        <span class="block text-[10px] text-slate-500 font-normal mt-0.5"><?php echo htmlspecialchars($row['formatted_time']); ?></span>
                                    </td>
                                    <td class="p-4 text-center pr-6 whitespace-nowrap space-x-2">
                                        <button type="button"
                                                data-pass="<?php echo $passPayload; ?>"
                                                onclick="openTicketPassModal(this)"
                                                class="inline-flex items-center gap-1 bg-sky-500/10 hover:bg-sky-500 text-sky-400 hover:text-white border border-sky-500/30 text-xs font-bold px-3 py-1.5 rounded-xl transition-all duration-200">
                                            <span>Pass</span>
                                        </button>

                                        <?php if ($row['is_confirmed']): ?>
                                            <button type="button"
                                                    onclick="openTicketCancelModal('actions/cancel_registration.php?registration_id=<?php echo intval($row['registration_id']); ?>', <?php echo htmlspecialchars(json_encode($row['event_title']), ENT_QUOTES, 'UTF-8'); ?>)" 
                                                    class="inline-flex items-center gap-1.5 bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white border border-red-500/20 text-xs font-bold px-3 py-1.5 rounded-xl transition-all duration-200 shadow-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                <span>Cancel</span>
                                            </button>
                                        <?php else: ?>
                                            <span class="text-[10px] font-extrabold text-slate-600 uppercase tracking-widest">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="p-16 text-center text-slate-400 text-xs">
                                    <div class="w-12 h-12 rounded-2xl bg-slate-950 text-slate-600 border border-slate-800 flex items-center justify-center mx-auto mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                                    </div>
                                    <p class="font-bold text-white text-sm mb-1">No Active Registrations</p>
                                    <p class="text-slate-500 mb-4">You haven't reserved any event tickets yet.</p>
                                    <a href="index.php" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-bold px-4 py-2.5 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/20 transition-all duration-200">
                                        <span>Browse Upcoming Events</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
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

<!-- CANCELLATION CONFIRMATION MODAL -->
<div id="cancelTicketModal" class="hidden fixed inset-0 bg-slate-950/80 backdrop-blur-md z-50 flex items-center justify-center p-4 transition-all duration-300">
    <div class="bg-slate-900 border border-slate-800 w-full max-w-sm p-6 rounded-2xl shadow-2xl shadow-black relative text-center">
        <div class="w-12 h-12 rounded-xl bg-red-500/10 text-red-400 border border-red-500/20 flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <h3 class="text-lg font-black text-white mb-1">Cancel Registration?</h3>
        <p id="cancelTicketEventName" class="text-xs font-bold text-sky-400 mb-2 truncate"></p>
        <p class="text-xs text-slate-400 mb-6">Are you sure you want to cancel this ticket registration? This action cannot be reversed.</p>
        
        <div class="flex gap-3">
            <button type="button" onclick="closeTicketCancelModal()" class="w-1/2 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold py-2.5 rounded-xl text-xs transition">
                Keep Registration
            </button>
            <a id="confirmTicketCancelBtn" href="#" class="w-1/2 bg-red-600 hover:bg-red-500 text-white font-bold py-2.5 rounded-xl text-xs shadow-lg shadow-red-600/25 transition flex items-center justify-center">
                Yes, Cancel
            </a>
        </div>
    </div>
</div>

<?php include 'includes/ticket_pass_modal.php'; ?>

<script src="assets/js/my_registration.js?v=2"></script>
<?php include 'includes/footer.php'; ?>