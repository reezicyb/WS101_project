<?php
// views/edit_event_view.php — UI Template
/** @var array $viewData */
$viewData = $viewData ?? [];

include 'includes/header.php';

if (!empty($viewData['unauthorized'])) {
    echo "<div class='max-w-4xl mx-auto my-12 p-6 bg-red-500/10 border border-red-500/30 text-red-400 rounded-2xl text-sm font-semibold text-center'>Unauthorized access or event listing not found.</div>";
    include 'includes/footer.php';
    exit;
}

$event   = $viewData['event'];
$tickets = $viewData['tickets'];
?>

<!-- MAIN EDIT EVENT SECTION -->
<div class="relative min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 py-12 px-4 sm:px-6 lg:px-8 overflow-x-clip">
    
    <!-- BACKGROUND AMBIENT GLOW EFFECTS -->
    <div class="absolute top-1/4 left-1/3 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-4xl mx-auto relative z-10">
        
        <!-- PAGE HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end pb-8 mb-8 border-b border-slate-800/80 gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-400 text-xs font-bold uppercase tracking-widest mb-3">
                    <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                    Listing Management
                </div>
                <h1 class="text-3xl sm:text-4xl font-black text-white tracking-tight">
                    Edit Event <span class="text-slate-500 font-mono">#<?php echo sprintf('%04d', $event['event_id']); ?></span>
                </h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-1 max-w-xl">
                    Modify schedule information, venue locations, overall capacity limits, and custom ticket tiers.
                </p>
            </div>

            <div class="bg-slate-900/90 border border-slate-800 px-4 py-2.5 rounded-2xl shadow-xl flex items-center gap-2 text-xs">
                <span class="text-slate-400 font-semibold uppercase tracking-wider">Organizer ID:</span>
                <span class="font-bold text-sky-400 font-mono">#<?php echo sprintf('%04d', $event['organizer_id']); ?></span>
            </div>
        </div>

        <!-- FEEDBACK ALERT -->
        <?php if (!empty($viewData['feedback'])): ?>
            <?php if ($viewData['feedback']['type'] === 'success'): ?>
                <div class="text-emerald-400 bg-emerald-500/10 border border-emerald-500/30 p-4 rounded-xl text-sm mb-6 flex items-center justify-between shadow-lg shadow-emerald-500/5">
                    <span><?php echo htmlspecialchars($viewData['feedback']['message']); ?></span>
                    <a href="<?php echo htmlspecialchars($viewData['back_url']); ?>" class="font-bold underline hover:text-emerald-300 ml-2">Back &rarr;</a>
                </div>
            <?php else: ?>
                <div class="text-red-400 bg-red-500/10 border border-red-500/30 p-4 rounded-xl text-sm mb-6 shadow-lg shadow-red-500/5 font-semibold">
                    <?php echo htmlspecialchars($viewData['feedback']['message']); ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- FORM CONTAINER -->
        <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-6 sm:p-8 shadow-2xl shadow-black/50 backdrop-blur-xl">
            <form method="POST" action="" class="space-y-6">
                
                <!-- EVENT TITLE -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Event Title</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($event['title']); ?>" required placeholder="e.g., National Tech & AI Summit 2027" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition font-semibold">
                </div>

                <!-- EVENT DESCRIPTION -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Event Description</label>
                    <textarea name="description" rows="4" required placeholder="Provide a detailed overview of agenda, keynote speakers, and topics..." class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition leading-relaxed"><?php echo htmlspecialchars($event['description']); ?></textarea>
                </div>

                <!-- DATE/TIME & VENUE GRID -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Date &amp; Time Schedule</label>
                        <input type="datetime-local" id="editEventDateTime" name="date_time" value="<?php echo date('Y-m-d\TH:i', strtotime($event['date_time'])); ?>" required style="color-scheme: dark;" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition font-medium">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Venue / Hosted Location</label>
                        <select id="editVenueSelect" name="venue_id" required
                                data-booked='<?php echo htmlspecialchars(json_encode($viewData['booked_map'] ?? []), ENT_QUOTES, 'UTF-8'); ?>'
                                class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition font-medium">
                            <?php foreach ($viewData['venues'] as $v): ?>
                                <?php
                                $cleanAddr = trim(preg_replace('/\s*\([-+]?\d+\.\d+,\s*[-+]?\d+\.\d+\)\s*$/', '', $v['address']));
                                $isMaint   = (intval($v['is_active']) !== 1);
                                $baseLabel = $v['name'] . ' — ' . $cleanAddr . ($isMaint ? ' [UNDER MAINTENANCE]' : '');
                                ?>
                                <option value="<?php echo intval($v['venue_id']); ?>"
                                        data-base-label="<?php echo htmlspecialchars($baseLabel, ENT_QUOTES, 'UTF-8'); ?>"
                                        <?php echo intval($v['venue_id']) === intval($event['venue_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($baseLabel); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- CAPACITY -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Total Event Capacity (Total Max Seats)</label>
                    <input type="number" name="capacity" value="<?php echo intval($event['capacity']); ?>" required min="1" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition font-bold font-mono">
                </div>

                <div class="h-[1px] bg-slate-800 my-6"></div>

                <!-- TICKET TIERS SECTION -->
                <div>
                    <div class="mb-6">
                        <span class="text-[10px] font-bold text-sky-400 uppercase tracking-widest block mb-0.5">Seat Allocation &amp; Pricing</span>
                        <h3 class="text-lg font-black text-white tracking-tight">Configured Ticket Tiers</h3>
                        <p class="text-xs text-slate-400 mt-1">Adjust pricing rates and total availability caps for each enabled tier in Philippine Pesos (₱).</p>
                    </div>

                    <?php if (isset($tickets['Free Admission'])): ?>
                        <div class="bg-slate-950/80 border border-slate-800 rounded-xl p-5 mb-4 relative overflow-hidden">
                            <div class="flex justify-between items-center mb-4">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                    <h4 class="text-sm font-extrabold text-white">Free Admission Tier</h4>
                                </div>
                                <span class="px-2.5 py-1 text-[10px] font-black rounded-lg bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 uppercase tracking-wider">₱0.00 FREE</span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Ticket Price (₱)</label>
                                    <input type="text" value="₱0.00 (COMPLIMENTARY)" disabled class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-xs text-slate-500 font-bold cursor-not-allowed select-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">Max Seat Allocation</label>
                                    <input type="number" name="free_qty" value="<?php echo intval($tickets['Free Admission']['total_quantity']); ?>" required min="0" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white font-bold font-mono focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php
                    $stdTicket = $tickets['Standard General'] ?? $tickets['General Admission'] ?? null;
                    if ($stdTicket):
                    ?>
                        <div class="bg-slate-950/80 border border-slate-800 rounded-xl p-5 mb-4 relative overflow-hidden">
                            <div class="flex justify-between items-center mb-4">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                                    <h4 class="text-sm font-extrabold text-white">Standard General Tier</h4>
                                </div>
                                <span class="px-2.5 py-1 text-[10px] font-black rounded-lg bg-sky-500/10 text-sky-400 border border-sky-500/30 uppercase tracking-wider">STANDARD TIER</span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">Price Rate (₱)</label>
                                    <input type="number" step="0.01" name="ga_price" value="<?php echo htmlspecialchars($stdTicket['price']); ?>" required min="0" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white font-bold font-mono focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">Max Seat Allocation</label>
                                    <input type="number" name="ga_qty" value="<?php echo intval($stdTicket['total_quantity']); ?>" required min="0" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white font-bold font-mono focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php
                    $vipTicket = $tickets['VIP'] ?? $tickets['VIP Pass'] ?? null;
                    if ($vipTicket):
                    ?>
                        <div class="bg-slate-950/80 border border-slate-800 rounded-xl p-5 mb-5 relative overflow-hidden">
                            <div class="flex justify-between items-center mb-4">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                    <h4 class="text-sm font-extrabold text-white">VIP Tier</h4>
                                </div>
                                <span class="px-2.5 py-1 text-[10px] font-black rounded-lg bg-amber-500/10 text-amber-400 border border-amber-500/30 uppercase tracking-wider">PREMIUM TIER</span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">Price Rate (₱)</label>
                                    <input type="number" step="0.01" name="vip_price" value="<?php echo htmlspecialchars($vipTicket['price']); ?>" required min="0" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white font-bold font-mono focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">Max Seat Allocation</label>
                                    <input type="number" name="vip_qty" value="<?php echo intval($vipTicket['total_quantity']); ?>" required min="0" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white font-bold font-mono focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- ACTION BUTTONS -->
                <div class="flex items-center gap-4 pt-4 border-t border-slate-800">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-black py-3 px-6 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/25 transition-all duration-200 transform hover:-translate-y-0.5">
                        Save Event Changes
                    </button>
                    <a href="<?php echo htmlspecialchars($viewData['back_url']); ?>" class="px-6 py-3 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold rounded-xl text-xs uppercase tracking-wider transition duration-200 text-center">
                        Cancel
                    </a>
                </div>
            </form>
        </div>

    </div>
</div>

<script src="assets/js/edit_event.js?v=1"></script>
<?php include 'includes/footer.php'; ?>