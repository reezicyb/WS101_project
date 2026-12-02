<!-- includes/delete_event_modal.php -->
<div id="deleteModal" onclick="closeDeleteModal()" class="hidden fixed inset-0 z-50 bg-slate-950/75 backdrop-blur-sm flex items-center justify-center p-4">
    <div onclick="event.stopPropagation()" class="relative w-full max-w-md rounded-2xl bg-slate-900 border border-slate-700/80 shadow-2xl shadow-black/60 overflow-hidden">

        <div class="h-1 w-full bg-gradient-to-r from-rose-500 via-red-500 to-amber-500"></div>

        <div class="p-6 space-y-4">
            <div class="flex items-start gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-rose-500/15 text-rose-400 border border-rose-500/30 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-black text-white tracking-tight">Delete Event Record?</h3>
                    <p class="text-xs text-slate-300 mt-1 leading-relaxed">
                        You are about to permanently remove <span id="deleteEventTitle" class="text-white font-bold">this event record</span>. This action cannot be undone.
                    </p>
                </div>
            </div>

            <!-- SOLD TICKETS & REFUND WARNING BANNER (Shown dynamically if tickets > 0) -->
            <div id="deleteEventTicketWarning" class="hidden rounded-xl bg-amber-500/15 border border-amber-500/35 p-3.5 space-y-2">
                <div class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-amber-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div class="text-xs text-amber-200 leading-relaxed">
                        <p class="font-extrabold text-amber-300">Active Ticket Purchases Detected</p>
                        <p id="deleteEventTicketSummary" class="mt-0.5"></p>
                    </div>
                </div>
                <label class="flex items-center gap-2 pt-1.5 border-t border-amber-500/20 text-[11px] font-semibold text-amber-100 cursor-pointer select-none">
                    <input type="checkbox" id="acknowledgeRefundCheckbox" class="rounded border-amber-400/50 bg-slate-900 text-rose-500 focus:ring-rose-500">
                    <span>I understand all confirmed registrations will be cancelled &amp; queued for refund.</span>
                </label>
            </div>
        </div>

        <div class="px-6 py-4 bg-slate-800/60 border-t border-slate-700/70 flex items-center justify-end gap-2.5">
            <button type="button" onclick="closeDeleteModal()" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-600/70 font-bold text-xs transition">
                Cancel
            </button>
            <a id="confirmDeleteBtn" href="#" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-gradient-to-r from-rose-600 to-red-600 hover:from-rose-500 hover:to-red-500 text-white font-bold text-xs shadow-lg shadow-rose-600/25 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                <span id="confirmDeleteBtnLabel">Delete Event</span>
            </a>
        </div>
    </div>
</div>