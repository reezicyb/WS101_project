<?php
// includes/ban_user_modal.php — Admin User Ban & Suspension Reason Modal
?>
<div id="banUserModal" onclick="if(event.target === this) closeBanUserModal()" class="hidden fixed inset-0 z-50 bg-slate-950/75 backdrop-blur-sm items-center justify-center p-4">
    <div onclick="event.stopPropagation()" class="relative w-full max-w-md rounded-2xl bg-slate-900 border border-slate-700/80 shadow-2xl shadow-black/60 overflow-hidden">
        <div class="h-1 w-full bg-gradient-to-r from-rose-500 via-red-500 to-amber-500"></div>

        <form method="POST" action="">
            <input type="hidden" name="action" value="toggle_ban">
            <input type="hidden" name="user_id" id="banModalUserId" value="">
            <input type="hidden" name="is_banned" value="1">

            <div class="p-6">
                <div class="w-12 h-12 rounded-2xl bg-rose-500/15 text-rose-400 border border-rose-500/30 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                    </svg>
                </div>

                <h3 id="banModalTitle" class="text-lg font-black text-white text-center tracking-tight">Suspend &amp; Ban Account?</h3>
                <p id="banModalUserName" class="text-xs font-bold text-rose-400 text-center mt-1"></p>
                <p id="banModalSubtitle" class="text-xs text-slate-300 text-center mt-2 leading-relaxed">
                    This user will be immediately blocked from logging in or booking tickets until unbanned.
                </p>

                <div class="mt-4">
                    <label for="banModalReasonInput" class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">
                        Suspension Reason (Shown to User)
                    </label>
                    <input type="text" id="banModalReasonInput" name="banned_reason" maxlength="255"
                           placeholder="e.g. Violation of event guidelines / fraudulent bookings"
                           class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 focus:border-rose-500 rounded-xl text-xs text-white placeholder-slate-500 outline-none transition">
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-800/60 border-t border-slate-700/70 flex items-center gap-3">
                <button type="button" onclick="closeBanUserModal()" class="w-1/2 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-600/70 text-xs font-bold text-slate-200 transition">
                    Cancel
                </button>
                <button type="submit" id="banModalSubmitBtn" class="w-1/2 py-2.5 rounded-xl bg-gradient-to-r from-rose-600 to-red-600 hover:from-rose-500 hover:to-red-500 text-xs font-bold text-white shadow-lg shadow-rose-600/25 transition">
                    Confirm Ban
                </button>
            </div>
        </form>
    </div>
</div>