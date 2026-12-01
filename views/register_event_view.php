<?php
$event = $event ?? [];
$tickets_list = $tickets_list ?? [];
$full_name = $full_name ?? '';
$message = $message ?? '';
$has_existing_ticket = $has_existing_ticket ?? false;

include 'includes/header.php';

$TIER_STYLES = [
    'free' => [
        'selected' => 'bg-emerald-950/80 border-emerald-400 ring-2 ring-emerald-400/50',
        'idle'     => 'bg-emerald-950/45 border-emerald-500/60 hover:bg-emerald-950/65 hover:border-emerald-400',
        'badge'    => 'bg-emerald-500/20 text-emerald-300 border-emerald-400/40',
        'tag'      => 'Free',
        'price'    => 'text-emerald-300',
        'summary'  => 'text-emerald-300',
    ],
    'vip' => [
        'selected' => 'bg-amber-950/80 border-amber-300 ring-2 ring-amber-300/50',
        'idle'     => 'bg-amber-950/45 border-amber-400/60 hover:bg-amber-950/65 hover:border-amber-300',
        'badge'    => 'bg-amber-400/20 text-amber-200 border-amber-300/40',
        'tag'      => 'Gold VIP',
        'price'    => 'text-amber-200',
        'summary'  => 'text-amber-200',
    ],
    'silver' => [
        'selected' => 'bg-slate-700/85 border-slate-200 ring-2 ring-slate-200/40',
        'idle'     => 'bg-slate-800/75 border-slate-400/60 hover:bg-slate-700/70 hover:border-slate-200',
        'badge'    => 'bg-slate-300/20 text-slate-200 border-slate-300/40',
        'tag'      => 'Silver',
        'price'    => 'text-slate-100',
        'summary'  => 'text-slate-100',
    ],
    'default' => [
        'selected' => 'bg-sky-950/80 border-sky-400 ring-2 ring-sky-400/50',
        'idle'     => 'bg-sky-950/40 border-sky-500/50 hover:bg-sky-950/60 hover:border-sky-400',
        'badge'    => 'bg-sky-500/20 text-sky-300 border-sky-400/40',
        'tag'      => 'Tier',
        'price'    => 'text-sky-300',
        'summary'  => 'text-sky-300',
    ],
];

$eventDate = !empty($event['event_date']) ? date('F j, Y', strtotime((string)$event['event_date'])) : '';
$eventTime = !empty($event['event_time']) ? date('g:i A', strtotime((string)$event['event_time'])) : '';

$firstAvailableId = '';
foreach ($tickets_list as $tItem) {
    if (intval($tItem['available_quantity']) > 0) {
        $firstAvailableId = (string)intval($tItem['ticket_type_id']);
        break;
    }
}

function resolveTierKey(string $name, float $price): string
{
    $n = strtolower(trim($name));
    if ($price <= 0 || str_contains($n, 'free')) return 'free';
    if (str_contains($n, 'vip')) return 'vip';
    if (str_contains($n, 'standard') || str_contains($n, 'general')) return 'silver';
    return 'default';
}
?>

<?php if (!empty($has_existing_ticket)): ?>
    <div class="relative min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 py-12 px-4 flex items-center justify-center overflow-x-clip">
        <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl p-8 text-center shadow-2xl">
            <h2 class="text-2xl font-black text-white mb-2">Ticket Already Reserved</h2>
            <p class="text-xs text-slate-400 mb-6">You already hold an active ticket for this event.</p>
            <a href="my_registration.php" class="inline-flex items-center justify-center w-full bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-bold py-3.5 px-4 rounded-xl text-xs uppercase tracking-wider transition">
                View My Tickets &rarr;
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="relative min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 py-10 px-4 sm:px-6 lg:px-8 overflow-x-clip">
        <div class="max-w-5xl mx-auto">
            <div class="flex flex-wrap items-center justify-between gap-4 pb-6 mb-8 border-b border-slate-800">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-400 text-[10px] font-black uppercase tracking-widest mb-2">
                        Event Registration
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-black text-white">
                        <?php echo htmlspecialchars($event['title'] ?? 'Event Registration'); ?>
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-400 mt-1">
                        Venue: <strong class="text-sky-400"><?php echo htmlspecialchars($event['venue_name'] ?? 'TBA'); ?></strong>
                    </p>
                </div>

                <div class="flex items-center gap-2.5">
                    <a href="my_registration.php" class="bg-slate-900 hover:bg-slate-800 text-slate-200 border border-slate-800 font-bold px-4 py-2.5 rounded-xl text-xs transition">
                        My Tickets
                    </a>
                    <a href="index.php" class="bg-slate-900 hover:bg-slate-800 text-slate-300 border border-slate-800 font-bold px-4 py-2.5 rounded-xl text-xs transition">
                        &larr; Events
                    </a>
                </div>
            </div>

            <?php if (!empty($message)): ?>
                <div class="mb-6"><?php echo $message; ?></div>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                <div class="space-y-6">
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-3 text-xs">
                        <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                            <h2 class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Event Details</h2>
                            <?php if (!empty($event['category'])): ?>
                                <span class="text-[10px] font-bold text-sky-400 bg-sky-500/10 border border-sky-500/20 px-2.5 py-0.5 rounded-full">
                                    <?php echo htmlspecialchars($event['category']); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-slate-500 uppercase">Title</span>
                            <span class="font-bold text-white"><?php echo htmlspecialchars($event['title'] ?? ''); ?></span>
                        </div>
                        <?php if ($eventDate || $eventTime): ?>
                            <div>
                                <span class="block text-[10px] font-bold text-slate-500 uppercase">Schedule</span>
                                <span class="text-slate-200 font-semibold"><?php echo htmlspecialchars(trim($eventDate . ' ' . $eventTime)); ?></span>
                            </div>
                        <?php endif; ?>
                        <div>
                            <span class="block text-[10px] font-bold text-slate-500 uppercase">Venue</span>
                            <span class="font-bold text-sky-400"><?php echo htmlspecialchars($event['venue_name'] ?? ''); ?></span>
                        </div>
                        <?php if (!empty($event['description'])): ?>
                            <div class="pt-2 border-t border-slate-800">
                                <span class="block text-[10px] font-bold text-slate-500 uppercase mb-1">About This Event</span>
                                <p class="text-slate-400 text-[11px] leading-relaxed"><?php echo htmlspecialchars($event['description']); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
                        <h2 class="text-[11px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-800 pb-3 mb-4">Attendee Profile</h2>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1.5">Full Name</label>
                        <input type="text" value="<?php echo htmlspecialchars($full_name); ?>" disabled class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-sm text-slate-200 font-semibold cursor-not-allowed">
                    </div>
                </div>

                <div class="lg:col-span-2 bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-2xl">
                    <div class="flex items-center justify-between border-b border-slate-800 pb-4 mb-6">
                        <div>
                            <h2 class="text-lg font-black text-white">Select Your Ticket</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Click a ticket card to choose your tier.</p>
                        </div>
                        <span class="text-[10px] font-bold text-slate-400 bg-slate-950 border border-slate-800 px-2.5 py-1 rounded-lg uppercase">
                            1 Ticket Per Event
                        </span>
                    </div>

                    <form method="POST" action="" id="registerEventForm" class="space-y-5">
                        <input type="hidden" name="ticket_type_id" id="ticket_type_id_input" value="<?php echo htmlspecialchars($firstAvailableId); ?>" required>

                        <div id="ticket_buttons_container" class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                            <?php
                            $picked = false;
                            foreach ($tickets_list as $t):
                                $tId = intval($t['ticket_type_id']);
                                $price = floatval($t['price']);
                                $seats = intval($t['available_quantity']);
                                $soldOut = ($seats <= 0);
                                $selected = (!$soldOut && !$picked);
                                if ($selected) $picked = true;

                                $key = resolveTierKey((string)$t['name'], $price);
                                $cfg = $TIER_STYLES[$key] ?? $TIER_STYLES['default'];

                                if ($soldOut) {
                                    $cardClass = 'opacity-50 cursor-not-allowed bg-slate-900 border-2 border-slate-800';
                                    $badgeClass = 'bg-slate-800 text-slate-400 border-slate-700';
                                    $tagText = 'Sold Out';
                                    $priceClass = 'text-slate-500';
                                } else {
                                    $cardClass = ($selected ? 'is-selected ' : '') . 'cursor-pointer border-2 ' . ($selected ? $cfg['selected'] : $cfg['idle']);
                                    $badgeClass = $cfg['badge'];
                                    $tagText = $cfg['tag'];
                                    $priceClass = $cfg['price'];
                                }
                                $priceLabel = ($price <= 0) ? 'FREE' : '₱' . number_format($price, 2);
                            ?>
                                <button type="button"
                                        data-ticket-id="<?php echo $tId; ?>"
                                        data-price="<?php echo $price; ?>"
                                        data-tier-name="<?php echo htmlspecialchars($t['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-selected-classes="<?php echo htmlspecialchars($cfg['selected'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-idle-classes="<?php echo htmlspecialchars($cfg['idle'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-summary-class="<?php echo htmlspecialchars($cfg['summary'], ENT_QUOTES, 'UTF-8'); ?>"
                                        <?php echo $soldOut ? 'disabled' : ''; ?>
                                        class="ticket-choice-btn flex flex-col justify-between p-4 rounded-xl text-left transition-all <?php echo $cardClass; ?>">
                                    <div>
                                        <span class="inline-block text-[9px] font-black uppercase tracking-widest px-2 py-0.5 rounded-full border mb-2 <?php echo $badgeClass; ?>">
                                            <?php echo htmlspecialchars($tagText); ?>
                                        </span>
                                        <span class="block text-sm font-black text-white"><?php echo htmlspecialchars($t['name']); ?></span>
                                        <span class="block text-[11px] text-slate-300/80 mt-1">
                                            <?php echo $soldOut ? 'Sold out' : number_format($seats) . ' seats left'; ?>
                                        </span>
                                    </div>
                                    <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between">
                                        <span class="text-[10px] font-bold uppercase text-slate-400">Price</span>
                                        <span class="font-mono text-sm font-black <?php echo $priceClass; ?>">
                                            <?php echo $priceLabel; ?>
                                        </span>
                                    </div>
                                </button>
                            <?php endforeach; ?>
                        </div>

                        <div id="payment_method_box" class="bg-slate-950/70 border border-slate-800 rounded-xl p-4 space-y-2">
                            <label for="payment_method" class="block text-[10px] font-black text-slate-300 uppercase tracking-widest">Payment Method</label>
                            <select id="payment_method" name="payment_method" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-sky-400">
                                <option value="GCash">GCash</option>
                                <option value="Credit Card">Credit Card</option>
                                <option value="PayPal">PayPal</option>
                            </select>
                        </div>

                        <div id="free_tier_notice" class="hidden bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 rounded-xl px-4 py-3 text-xs font-semibold">
                            Free admission selected — no payment method required.
                        </div>

                        <div class="bg-slate-950/80 border border-slate-800 rounded-xl p-4 flex items-center justify-between gap-4">
                            <div>
                                <span class="block text-[10px] font-bold text-slate-500 uppercase">Selected Tier</span>
                                <span id="summary_tier_name" class="text-sm font-extrabold text-white">—</span>
                            </div>
                            <div class="text-right">
                                <span class="block text-[10px] font-bold text-slate-500 uppercase">Total Due</span>
                                <span id="summary_total_amount" class="font-mono text-xl font-black text-sky-400">₱0.00</span>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-black py-3.5 px-5 rounded-xl text-xs uppercase tracking-widest shadow-lg shadow-blue-600/25 transition cursor-pointer">
                            Confirm &amp; Complete Registration
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<script src="assets/js/main.js"></script>
<script src="assets/js/register_event.js"></script>

<?php include 'includes/footer.php'; ?>