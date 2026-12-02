<?php
// views/reset_password_view.php — UI Template
/** @var array $viewData */
$viewData = $viewData ?? [];

include 'includes/header.php';

$valid_token = !empty($viewData['valid_token']);
$is_success  = !empty($viewData['is_success']);
$feedback    = $viewData['feedback'] ?? null;
?>

<div class="relative min-h-[calc(100vh-4rem)] bg-slate-950 text-slate-100 py-12 px-4 sm:px-6 lg:px-8 flex items-center justify-center overflow-x-clip">
    
    <!-- AMBIENT BACKGROUND GLOWS -->
    <div class="absolute top-1/4 left-1/3 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/3 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-md rounded-2xl bg-slate-900 border border-slate-700/70 border-t-white/20 shadow-[0_24px_50px_rgba(0,0,0,0.85),inset_0_1px_0_rgba(255,255,255,0.12)] overflow-hidden">
        
        <?php if ($is_success): ?>
            <!-- MERGED GRADIENT HEADER (SUCCESS STATE) -->
            <div class="px-6 py-5 bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-500 border-b border-black/30 shadow-[inset_0_1px_0_rgba(255,255,255,0.3)] flex items-center justify-between">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-slate-950/35 border border-white/30 text-white shadow-[0_4px_10px_rgba(0,0,0,0.3),inset_0_1px_0_rgba(255,255,255,0.2)] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base font-extrabold text-white tracking-tight">Password Updated</h1>
                        <p class="text-[11px] font-medium text-white/90">Your EventPulse account is secured</p>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-slate-950/30 border border-white/20 text-white text-[10px] font-extrabold uppercase tracking-wider">
                    Verified
                </span>
            </div>

            <!-- PASSWORD UPDATED BODY -->
            <div class="p-6 space-y-4">
                <p class="text-xs text-slate-300 leading-relaxed text-center bg-slate-950 border border-slate-800 border-b-slate-700/50 rounded-xl px-4 py-3.5 shadow-[inset_0_2px_5px_rgba(0,0,0,0.7)]">
                    <?php echo htmlspecialchars($feedback['message'] ?? 'Your password has been updated successfully.'); ?>
                </p>

                <a href="index.php?show_login=1"
                   class="flex items-center justify-center gap-2 w-full py-3 rounded-xl bg-gradient-to-b from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 border-t border-white/25 text-xs font-bold uppercase tracking-wider text-white shadow-[0_4px_0_#1e40af,0_10px_20px_rgba(37,99,235,0.3)] active:translate-y-[2px] active:shadow-[0_2px_0_#1e40af] transition">
                    <span>Proceed to Sign In</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>

        <?php elseif ($valid_token): ?>
            <!-- MERGED GRADIENT HEADER (SET NEW PASSWORD) -->
            <div class="px-6 py-5 bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-500 border-b border-black/30 shadow-[inset_0_1px_0_rgba(255,255,255,0.3)] flex items-center justify-between">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-slate-950/35 border border-white/30 text-white shadow-[0_4px_10px_rgba(0,0,0,0.3),inset_0_1px_0_rgba(255,255,255,0.2)] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base font-extrabold text-white tracking-tight">Set New Password</h1>
                        <p class="text-[11px] font-medium text-white/90">Create a strong password for your account</p>
                    </div>
                </div>
                <a href="index.php?show_login=1"
                   title="Back to Sign In"
                   class="p-2 rounded-xl bg-slate-950/25 hover:bg-slate-950/40 text-white border border-white/20 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
            </div>

            <!-- SET NEW PASSWORD FORM -->
            <form method="POST" action="" id="resetPasswordForm" class="p-6 space-y-4">
                <p class="text-xs text-slate-400 leading-relaxed">
                    <?php if (!empty($viewData['first_name'])): ?>
                        Hi <strong class="text-slate-200"><?php echo htmlspecialchars($viewData['first_name']); ?></strong>, create a strong new password for your account.
                    <?php else: ?>
                        Choose a strong password (minimum 8 characters with letters and numbers).
                    <?php endif; ?>
                </p>

                <!-- SERVER VALIDATION ERROR -->
                <?php if ($feedback && $feedback['type'] === 'error'): ?>
                    <div class="text-rose-300 bg-rose-500/15 border border-rose-500/30 px-3.5 py-2.5 rounded-xl text-xs font-semibold leading-relaxed">
                        <?php echo htmlspecialchars($feedback['message']); ?>
                    </div>
                <?php endif; ?>

                <!-- NEW PASSWORD -->
                <div>
                    <label for="newPasswordInput" class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">
                        New Password
                    </label>
                    <div class="relative flex items-center">
                        <input type="password" id="newPasswordInput" name="new_password" required minlength="8"
                               placeholder="Min. 8 chars (letters & numbers)"
                               class="w-full bg-slate-950 border border-slate-800 border-b-slate-700/50 focus:border-sky-500 rounded-xl pl-3.5 pr-12 py-2.5 text-xs text-white placeholder-slate-500 shadow-[inset_0_2px_5px_rgba(0,0,0,0.7)] outline-none transition">
                        <button type="button" data-toggle-target="newPasswordInput" aria-label="Toggle password visibility"
                                class="toggle-password-btn absolute right-2.5 p-1.5 rounded-lg text-slate-400 hover:text-sky-400 hover:bg-slate-800/80 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>

                    <!-- LIVE PASSWORD REQUIREMENTS CHECKLIST -->
                    <div class="mt-2.5 grid grid-cols-3 gap-1.5 text-[10px] font-semibold">
                        <div id="reqLength" class="px-2 py-1.5 rounded-lg bg-slate-950 border border-slate-800 text-slate-500 text-center shadow-[inset_0_1px_3px_rgba(0,0,0,0.6)] transition">
                            8+ Chars
                        </div>
                        <div id="reqLetter" class="px-2 py-1.5 rounded-lg bg-slate-950 border border-slate-800 text-slate-500 text-center shadow-[inset_0_1px_3px_rgba(0,0,0,0.6)] transition">
                            1+ Letter
                        </div>
                        <div id="reqNumber" class="px-2 py-1.5 rounded-lg bg-slate-950 border border-slate-800 text-slate-500 text-center shadow-[inset_0_1px_3px_rgba(0,0,0,0.6)] transition">
                            1+ Number
                        </div>
                    </div>
                </div>

                <!-- CONFIRM NEW PASSWORD -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="confirmPasswordInput" class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            Confirm New Password
                        </label>
                        <span id="passwordMatchBadge" class="hidden text-[10px] font-bold"></span>
                    </div>
                    <div class="relative flex items-center">
                        <input type="password" id="confirmPasswordInput" name="confirm_password" required minlength="8"
                               placeholder="Re-enter your new password"
                               class="w-full bg-slate-950 border border-slate-800 border-b-slate-700/50 focus:border-sky-500 rounded-xl pl-3.5 pr-12 py-2.5 text-xs text-white placeholder-slate-500 shadow-[inset_0_2px_5px_rgba(0,0,0,0.7)] outline-none transition">
                        <button type="button" data-toggle-target="confirmPasswordInput" aria-label="Toggle confirm password visibility"
                                class="toggle-password-btn absolute right-2.5 p-1.5 rounded-lg text-slate-400 hover:text-sky-400 hover:bg-slate-800/80 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- SUBTLE 3D SUBMIT BUTTON -->
                <button type="submit"
                        id="updatePasswordBtn"
                        class="w-full py-3 rounded-xl bg-gradient-to-b from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 border-t border-white/25 disabled:opacity-60 disabled:cursor-not-allowed text-xs font-bold uppercase tracking-wider text-white shadow-[0_4px_0_#1e40af,0_10px_20px_rgba(37,99,235,0.3)] active:translate-y-[2px] active:shadow-[0_2px_0_#1e40af] transition">
                    Update Password
                </button>
            </form>

        <?php else: ?>
            <!-- MERGED GRADIENT HEADER (INVALID / EXPIRED TOKEN) -->
            <div class="px-6 py-5 bg-gradient-to-r from-rose-600 via-red-600 to-rose-500 border-b border-black/30 shadow-[inset_0_1px_0_rgba(255,255,255,0.3)] flex items-center justify-between">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-slate-950/35 border border-white/30 text-white shadow-[0_4px_10px_rgba(0,0,0,0.3),inset_0_1px_0_rgba(255,255,255,0.2)] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base font-extrabold text-white tracking-tight">Invalid Recovery Link</h1>
                        <p class="text-[11px] font-medium text-white/90">Reset token expired or already used</p>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-slate-950/30 border border-white/20 text-white text-[10px] font-extrabold uppercase tracking-wider">
                    Expired
                </span>
            </div>

            <!-- EXPIRED LINK BODY -->
            <div class="p-6 space-y-4">
                <p class="text-xs text-slate-400 leading-relaxed text-center">
                    This password reset link is invalid or has already expired. Please request a fresh recovery link to continue.
                </p>

                <div class="pt-1 space-y-2.5">
                    <a href="forgot_password.php"
                       class="block text-center w-full py-3 rounded-xl bg-gradient-to-b from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 border-t border-white/25 text-xs font-bold uppercase tracking-wider text-white shadow-[0_4px_0_#1e40af,0_10px_20px_rgba(37,99,235,0.3)] active:translate-y-[2px] active:shadow-[0_2px_0_#1e40af] transition">
                        Request New Link
                    </a>
                    <a href="index.php"
                       class="block text-center w-full py-2.5 rounded-xl bg-slate-800/90 hover:bg-slate-800 border border-slate-700/70 text-xs font-bold text-slate-300 hover:text-white transition">
                        Back to Home
                    </a>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<script src="assets/js/reset_password.js?v=1"></script>
<?php include 'includes/footer.php'; ?>