<?php
// includes/change_password_modal.php
if (!isset($_SESSION['user_id'])) return;
?>
<div id="changePasswordModal" class="hidden fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-md flex items-center justify-center p-4">
    <div class="relative w-full max-w-md rounded-2xl bg-slate-900/95 border border-slate-800 shadow-2xl shadow-black/80 overflow-hidden">
        
        <div class="h-1 bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-500"></div>

        <div class="px-6 py-5 border-b border-slate-800/80 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-sky-500/15 border border-sky-500/30 text-sky-400 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-white">Security &amp; Password</h3>
                    <p class="text-[11px] text-slate-400">Update your EventPulse login password</p>
                </div>
            </div>
            <button type="button" onclick="closeModal('changePasswordModal')" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="changePasswordForm" method="POST" action="actions/update_account.php" onsubmit="submitAccountAction(event, 'changePasswordForm', 'passwordFeedback')" class="p-6 space-y-4">
            <input type="hidden" name="action" value="change_password">

            <div id="passwordFeedback" class="hidden text-xs font-semibold px-3.5 py-2.5 rounded-xl border"></div>

            <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Current Password</label>
                <div class="relative">
                    <input type="password" id="cpCurrentPassword" name="current_password" required
                           placeholder="Enter your current password"
                           class="w-full bg-slate-950/90 border border-slate-800 focus:border-sky-500 rounded-xl pl-3.5 pr-14 py-2.5 text-xs text-white outline-none transition">
                    <button type="button" onclick="togglePassword('cpCurrentPassword', this)" class="absolute inset-y-0 right-3 flex items-center text-[11px] font-bold text-sky-400 hover:text-sky-300 transition">
                        Show
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">New Password</label>
                <div class="relative">
                    <input type="password" id="cpNewPassword" name="new_password" required minlength="6"
                           placeholder="Minimum 6 characters"
                           class="w-full bg-slate-950/90 border border-slate-800 focus:border-sky-500 rounded-xl pl-3.5 pr-14 py-2.5 text-xs text-white outline-none transition">
                    <button type="button" onclick="togglePassword('cpNewPassword', this)" class="absolute inset-y-0 right-3 flex items-center text-[11px] font-bold text-sky-400 hover:text-sky-300 transition">
                        Show
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Confirm New Password</label>
                <div class="relative">
                    <input type="password" id="cpConfirmPassword" name="confirm_password" required minlength="6"
                           placeholder="Re-enter new password"
                           class="w-full bg-slate-950/90 border border-slate-800 focus:border-sky-500 rounded-xl pl-3.5 pr-14 py-2.5 text-xs text-white outline-none transition">
                    <button type="button" onclick="togglePassword('cpConfirmPassword', this)" class="absolute inset-y-0 right-3 flex items-center text-[11px] font-bold text-sky-400 hover:text-sky-300 transition">
                        Show
                    </button>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-800/80 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeModal('changePasswordModal')" class="px-4 py-2.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 text-xs font-bold text-slate-300 transition">
                    Cancel
                </button>
                <button type="submit" data-no-loading="true" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-xs font-bold text-white shadow-lg shadow-blue-600/25 transition">
                    Update Password
                </button>
            </div>
        </form>
    </div>
</div>