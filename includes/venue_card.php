<?php
// includes/venue_card.php
/** @var array $v */
$v = $v ?? [];

$lat        = $v['latitude'] ?? $v['lat'] ?? '';
$lng        = $v['longitude'] ?? $v['lng'] ?? '';
$address    = $v['clean_address'] ?? $v['address'] ?? '';
$isActive   = ((int)($v['is_active'] ?? 0) === 1);
$hasCoords  = ($lat !== '' && $lng !== '');
$eventCount = intval($v['event_count'] ?? 0);

$venuePayload = htmlspecialchars(json_encode([
    'venue_id'       => intval($v['venue_id'] ?? 0),
    'name'           => $v['name'] ?? '',
    'clean_address'  => $address,
    'capacity'       => intval($v['capacity'] ?? 0),
    'contact_number' => $v['contact_number'] ?? '',
    'is_active'      => intval($v['is_active'] ?? 0),
    'lat'            => $lat,
    'lng'            => $lng,
    'event_count'    => $eventCount,
]), ENT_QUOTES, 'UTF-8');
?>
<div onclick='openEditVenueModal(<?php echo $venuePayload; ?>)'
     data-search="<?php echo htmlspecialchars(strtolower(($v['name'] ?? '') . ' ' . $address), ENT_QUOTES, 'UTF-8'); ?>"
     data-status="<?php echo $isActive ? 'active' : 'inactive'; ?>"
     class="venue-card group cursor-pointer relative overflow-hidden flex flex-col justify-between rounded-2xl bg-[#070c17] border border-slate-800/90 hover:border-sky-500/50 shadow-[0_14px_34px_rgba(0,0,0,0.75)] hover:shadow-sky-500/15 transition-all duration-200 hover:-translate-y-0.5">

    <!-- INNER TOP GLOSS EDGE (CLIPPED INSIDE CARD) -->
    <div class="h-[2px] w-full <?php echo $isActive ? 'bg-gradient-to-r from-emerald-500/70 via-sky-500/80 to-blue-600/70' : 'bg-gradient-to-r from-amber-500/80 to-rose-500/80'; ?>"></div>

    <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
            <!-- HEADER: DARK ID BADGE + STATUS PILL -->
            <div class="flex items-center justify-between gap-2 mb-3.5">
                <span class="px-2.5 py-0.5 rounded-md bg-black/60 border border-slate-800/90 text-[11px] font-mono font-bold text-slate-400">
                    #<?php echo intval($v['venue_id'] ?? 0); ?>
                </span>
                <?php if ($isActive): ?>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-950/80 text-emerald-400 border border-emerald-500/30 uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        Active
                    </span>
                <?php else: ?>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-950/80 text-amber-400 border border-amber-500/30 uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                        Maintenance
                    </span>
                <?php endif; ?>
            </div>

            <!-- VENUE TITLE & ADDRESS -->
            <h3 class="text-base font-extrabold text-white group-hover:text-sky-300 transition line-clamp-1">
                <?php echo htmlspecialchars($v['name'] ?? ''); ?>
            </h3>
            <p class="text-xs text-slate-400 mt-1 line-clamp-2 min-h-[2rem]">
                <?php echo htmlspecialchars($address); ?>
            </p>
        </div>

        <!-- JET-BLACK METADATA WELL -->
        <div class="mt-4 p-3.5 rounded-xl bg-black/50 border border-slate-800/80 space-y-2 text-[11px]">
            <div class="flex items-center justify-between">
                <span class="text-slate-500 font-semibold">Capacity</span>
                <span class="font-mono font-bold text-slate-100"><?php echo number_format(intval($v['capacity'] ?? 0)); ?> seats</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-slate-500 font-semibold">Contact</span>
                <span class="font-mono text-slate-300"><?php echo htmlspecialchars(($v['contact_number'] ?? '') ?: 'N/A'); ?></span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-slate-500 font-semibold">GPS Pin</span>
                <?php if ($hasCoords): ?>
                    <span class="font-mono text-sky-400 font-semibold"><?php echo htmlspecialchars($lat . ', ' . $lng); ?></span>
                <?php else: ?>
                    <span class="text-slate-500 italic">Address Geocoded</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- DARK FOOTER BAR -->
    <div onclick="event.stopPropagation()" class="px-5 py-3.5 bg-black/45 border-t border-slate-800/80 flex items-center gap-2">
        <button type="button"
                onclick='openEditVenueModal(<?php echo $venuePayload; ?>)'
                class="flex-1 inline-flex items-center justify-center gap-1.5 bg-sky-500/10 hover:bg-sky-500/20 text-sky-300 border border-sky-500/30 px-3 py-2 rounded-xl text-[11px] font-bold transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Edit Pin / Status
        </button>

        <a href="manage_venues.php?toggle_status=<?php echo intval($v['venue_id'] ?? 0); ?>"
           title="Quick Toggle Active / Maintenance"
           class="action-toggle-btn inline-flex items-center justify-center bg-slate-950 hover:bg-slate-900 text-slate-300 border border-slate-800 px-3 py-2 rounded-xl text-[11px] font-bold transition">
            Toggle
        </a>

        <button type="button"
                onclick='openDeleteVenueModal(<?php echo $venuePayload; ?>)'
                title="Delete Venue"
                class="inline-flex items-center justify-center bg-rose-950/50 hover:bg-rose-500/20 text-rose-400 border border-rose-500/30 p-2 rounded-xl transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        </button>
    </div>
</div>