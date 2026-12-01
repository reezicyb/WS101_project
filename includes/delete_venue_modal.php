<!-- includes/delete_venue_modal.php -->
<div id="deleteVenueModal" class="hidden fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-md flex items-center justify-center p-4">
    <div onclick="event.stopPropagation()" class="relative w-full max-w-md rounded-2xl bg-slate-900/95 border border-slate-800 shadow-2xl shadow-black/80 overflow-hidden">
        
        <div class="h-1 bg-gradient-to-r from-rose-500 via-red-600 to-amber-500"></div>

        <div class="p-6 space-y-4">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-400 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-white">Delete System Venue?</h3>
                    <p class="text-xs text-slate-400 mt-1">
                        You are about to permanently remove <span id="deleteVenueTitle" class="text-white font-bold"></span>. This action cannot be undone.
                    </p>
                </div>
            </div>

            <div id="deleteVenueWarningBox" class="hidden text-xs font-semibold px-3.5 py-2.5 rounded-xl border bg-amber-500/15 border-amber-500/30 text-amber-300"></div>

            <form method="POST" action="manage_venues.php" class="pt-2 flex items-center justify-end gap-2.5">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" id="deleteVenueId" name="venue_id" value="">

                <button type="button" onclick="closeModal('deleteVenueModal')" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-bold text-slate-300 transition">
                    Cancel
                </button>
                <button type="submit" id="confirmDeleteVenueBtn" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-rose-600 to-red-600 hover:from-rose-500 hover:to-red-500 text-xs font-bold text-white shadow-lg shadow-rose-600/25 transition">
                    Confirm Delete
                </button>
            </form>
        </div>
    </div>
</div>