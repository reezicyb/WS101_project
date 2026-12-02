<!-- includes/delete_venue_modal.php -->
<div id="deleteVenueModal" onclick="closeModal('deleteVenueModal')" class="hidden fixed inset-0 z-50 bg-slate-950/75 backdrop-blur-sm flex items-center justify-center p-4">
    <div onclick="event.stopPropagation()" class="relative w-full max-w-md rounded-2xl bg-slate-900 border border-slate-700/80 shadow-2xl shadow-black/60 overflow-hidden">

        <div class="h-1 w-full bg-gradient-to-r from-rose-500 via-red-500 to-amber-500"></div>

        <div class="p-6 space-y-4">
            <div class="flex items-start gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-400 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-black text-white tracking-tight">Delete This Venue?</h3>
                    <p class="text-xs text-slate-300 mt-1 leading-relaxed">
                        You are about to permanently remove <span id="deleteVenueTitle" class="text-white font-bold"></span>. This action cannot be undone.
                    </p>
                </div>
            </div>

            <div id="deleteVenueWarningBox" class="hidden text-xs font-semibold px-3.5 py-3 rounded-xl border bg-amber-500/15 border-amber-500/35 text-amber-200"></div>
        </div>

        <form method="POST" action="manage_venues.php" class="px-6 py-4 bg-slate-800/60 border-t border-slate-700/70 flex items-center justify-end gap-2.5">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" id="deleteVenueId" name="venue_id" value="">

            <button type="button" onclick="closeModal('deleteVenueModal')" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-600/70 text-xs font-bold text-slate-200 transition">
                Cancel
            </button>
            <button type="submit" id="confirmDeleteVenueBtn" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-gradient-to-r from-rose-600 to-red-600 hover:from-rose-500 hover:to-red-500 text-xs font-bold text-white shadow-lg shadow-rose-600/25 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                <span>Confirm Delete</span>
            </button>
        </form>
    </div>
</div>