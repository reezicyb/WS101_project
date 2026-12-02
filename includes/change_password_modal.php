<?php
// includes/change_password_modal.php
if (!isset($_SESSION['user_id'])) return;
?>
<div id="changePasswordModal"
     class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/85 backdrop-blur-md">

    <div class="min-h-screen w-full flex items-center justify-center p-4">
        <div onclick="event.stopPropagation()"
             class="relative m-auto w-full max-w-md rounded-2xl bg-slate-900 border border-slate-700/70 border-t-white/20 shadow-[0_24px_50px_rgba(0,0,0,0.85),inset_0_1px_0_rgba(255,255,255,0.12)] overflow-hidden">

            <!-- MERGED GRADIENT HEADER -->
            <div class="px-6 py-5 bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-500 border-b border-black/30 shadow-[inset_0_1px_0_rgba(255,255,255,0.3)] flex items-center justify-between">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-slate-950/35 border border-white/30 text-white shadow-[0_4px_10px_rgba(0,0,0,0.3),inset_0_1px_0_rgba(255,255,255,0.2)] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-white tracking-tight">Security &amp; Password</h3>
                        <p class="text-[11px] font-medium text-white/90">Update your EventPulse login password</p>
                    </div>
                </div>
                <button type="button"
                        onclick="closeModal('changePasswordModal')"
                        class="p-2 rounded-xl bg-slate-950/25 hover:bg-slate-950/40 text-white border border-white/20 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- CHANGE PASSWORD FORM -->
            <form id="changePasswordForm" method="POST" action="actions/update_account.php" onsubmit="submitAccountAction(event, 'changePasswordForm', 'passwordFeedback')" class="p-6 space-y-4">
                <input type="hidden" name="action" value="change_password">

                <div id="passwordFeedback" class="hidden text-xs font-semibold px-3.5 py-2.5 rounded-xl border"></div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Current Password</label>
                    <div class="relative flex items-center">
                        <input type="password" id="cpCurrentPassword" name="current_password" required
                               placeholder="Enter your current password"
                               class="w-full bg-slate-950 border border-slate-800 border-b-slate-700/50 focus:border-sky-500 rounded-xl pl-3.5 pr-16 py-2.5 text-xs text-white shadow-[inset_0_2px_5px_rgba(0,0,0,0.7)] outline-none transition">
                        <button type="button"
                                onclick="togglePassword('cpCurrentPassword', this)"
                                class="absolute right-2.5 px-2 py-1 rounded-md text-[11px] font-bold text-sky-400 hover:text-sky-300 hover:bg-slate-800/80 transition select-none">
                            Show
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">New Password</label>
                    <div class="relative flex items-center">
                        <input type="password" id="cpNewPassword" name="new_password" required minlength="6"
                               placeholder="Minimum 6 characters"
                               class="w-full bg-slate-950 border border-slate-800 border-b-slate-700/50 focus:border-sky-500 rounded-xl pl-3.5 pr-16 py-2.5 text-xs text-white shadow-[inset_0_2px_5px_rgba(0,0,0,0.7)] outline-none transition">
                        <button type="button"
                                onclick="togglePassword('cpNewPassword', this)"
                                class="absolute right-2.5 px-2 py-1 rounded-md text-[11px] font-bold text-sky-400 hover:text-sky-300 hover:bg-slate-800/80 transition select-none">
                            Show
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Confirm New Password</label>
                    <div class="relative flex items-center">
                        <input type="password" id="cpConfirmPassword" name="confirm_password" required minlength="6"
                               placeholder="Re-enter new password"
                               class="w-full bg-slate-950 border border-slate-800 border-b-slate-700/50 focus:border-sky-500 rounded-xl pl-3.5 pr-16 py-2.5 text-xs text-white shadow-[inset_0_2px_5px_rgba(0,0,0,0.7)] outline-none transition">
                        <button type="button"
                                onclick="togglePassword('cpConfirmPassword', this)"
                                class="absolute right-2.5 px-2 py-1 rounded-md text-[11px] font-bold text-sky-400 hover:text-sky-300 hover:bg-slate-800/80 transition select-none">
                            Show
                        </button>
                    </div>
                </div>

                <!-- ACTIONS WITH SUBTLE 3D BUTTONS -->
                <div class="pt-3 border-t border-slate-800/80 flex items-center justify-end gap-2.5">
                    <button type="button"
                            onclick="closeModal('changePasswordModal')"
                            class="px-4 py-2.5 rounded-xl bg-slate-800/90 hover:bg-slate-800 border border-slate-700/70 text-xs font-bold text-slate-300 hover:text-white transition">
                        Cancel
                    </button>
                    <button type="submit"
                            data-no-loading="true"
                            class="px-5 py-2.5 rounded-xl bg-gradient-to-b from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 border-t border-white/25 text-xs font-bold text-white shadow-[0_3px_0_#1e40af,0_8px_18px_rgba(37,99,235,0.3)] active:translate-y-[1px] active:shadow-[0_1px_0_#1e40af] transition">
                        Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>