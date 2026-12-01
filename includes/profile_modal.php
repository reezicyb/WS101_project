<?php
// includes/profile_modal.php
if (!isset($_SESSION['user_id'])) return;
?>
<div id="profileModal" class="hidden fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-md flex items-center justify-center p-4">
    <div class="relative w-full max-w-md rounded-2xl bg-slate-900/95 border border-slate-800 shadow-2xl shadow-black/80 overflow-hidden">
        
        <div class="h-1 bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-500"></div>

        <div class="px-6 py-5 border-b border-slate-800/80 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-sky-500/15 border border-sky-500/30 text-sky-400 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-white">Account Settings</h3>
                    <p class="text-[11px] text-slate-400">Update your personal profile details</p>
                </div>
            </div>
            <button type="button" onclick="closeModal('profileModal')" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="profileUpdateForm" method="POST" action="actions/update_account.php" onsubmit="submitAccountAction(event, 'profileUpdateForm', 'profileFeedback')" class="p-6 space-y-4">
            <input type="hidden" name="action" value="update_profile">

            <div id="profileFeedback" class="hidden text-xs font-semibold px-3.5 py-2.5 rounded-xl border"></div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">First Name</label>
                    <input type="text" name="first_name" required
                           value="<?php echo htmlspecialchars($_SESSION['first_name'] ?? ''); ?>"
                           class="w-full bg-slate-950/90 border border-slate-800 focus:border-sky-500 rounded-xl px-3.5 py-2.5 text-xs text-white outline-none transition">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Last Name</label>
                    <input type="text" name="last_name" required
                           value="<?php echo htmlspecialchars($_SESSION['last_name'] ?? ''); ?>"
                           class="w-full bg-slate-950/90 border border-slate-800 focus:border-sky-500 rounded-xl px-3.5 py-2.5 text-xs text-white outline-none transition">
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Email Address</label>
                <input type="email" name="email" required
                       value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>"
                       class="w-full bg-slate-950/90 border border-slate-800 focus:border-sky-500 rounded-xl px-3.5 py-2.5 text-xs text-white outline-none transition">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Contact Number (Optional)</label>
                <input type="text" name="contact_number"
                       value="<?php echo htmlspecialchars($_SESSION['contact_number'] ?? ''); ?>"
                       placeholder="e.g., 0917 123 4567"
                       class="w-full bg-slate-950/90 border border-slate-800 focus:border-sky-500 rounded-xl px-3.5 py-2.5 text-xs text-white outline-none transition">
            </div>

            <div class="pt-3 border-t border-slate-800/80 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeModal('profileModal')" class="px-4 py-2.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 text-xs font-bold text-slate-300 transition">
                    Cancel
                </button>
                <button type="submit" data-no-loading="true" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-xs font-bold text-white shadow-lg shadow-blue-600/25 transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>