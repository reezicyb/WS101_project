<?php
// views/reset_password_view.php — UI Template
/** @var array $viewData */
$viewData = $viewData ?? [];

include 'includes/header.php';

$valid_token = !empty($viewData['valid_token']);
$is_success  = !empty($viewData['is_success']);
$feedback    = $viewData['feedback'] ?? null;
?>

<div class="relative min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 py-12 px-4 sm:px-6 lg:px-8 flex items-center justify-center overflow-x-clip">
    
    <!-- AMBIENT BACKGROUND GLOWS -->
    <div class="absolute top-1/4 left-1/3 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/3 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-md bg-slate-900/95 border border-slate-800 rounded-2xl p-8 shadow-2xl shadow-black relative z-10 backdrop-blur-xl">
        
        <?php if ($is_success): ?>
            <!-- PASSWORD UPDATED SUCCESS STATE -->
            <div class="text-center py-2">
                <div class="w-16 h-16 rounded-2xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 flex items-center justify-center mx-auto mb-5 shadow-lg shadow-emerald-500/10">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <span class="inline-block px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-[10px] font-extrabold uppercase tracking-widest mb-2">
                    Security Verified
                </span>
                <h1 class="text-2xl font-black text-white tracking-tight mb-2">Password Updated</h1>
                <p class="text-xs text-slate-400 mb-6 leading-relaxed">
                    <?php echo htmlspecialchars($feedback['message'] ?? 'Your password has been updated successfully.'); ?>
                </p>
                <a href="index.php?show_login=1" class="inline-flex items-center justify-center gap-2 w-full bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-black py-3.5 px-4 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/25 transition-all duration-200 transform hover:-translate-y-0.5">
                    <span>Proceed to Sign In</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>

        <?php elseif ($valid_token): ?>
            <!-- VALID TOKEN: SET NEW PASSWORD FORM -->
            <div class="mb-6 pb-5 border-b border-slate-800">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-400 text-[10px] font-bold uppercase tracking-widest mb-2.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-400 animate-pulse"></span>
                    Account Recovery
                </div>
                <h1 class="text-2xl font-black text-white tracking-tight">Set New Password</h1>
                <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                    <?php if (!empty($viewData['first_name'])): ?>
                        Hi <strong class="text-slate-200"><?php echo htmlspecialchars($viewData['first_name']); ?></strong>, create a strong new password for your account.
                    <?php else: ?>
                        Choose a strong password (minimum 8 characters with letters and numbers).
                    <?php endif; ?>
                </p>
            </div>

            <!-- SERVER VALIDATION ERROR -->
            <?php if ($feedback && $feedback['type'] === 'error'): ?>
                <div class="text-rose-300 bg-rose-500/10 border border-rose-500/30 p-4 rounded-xl text-xs font-semibold mb-6 leading-relaxed shadow-lg shadow-rose-500/5">
                    <?php echo htmlspecialchars($feedback['message']); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" id="resetPasswordForm" class="space-y-5">
                
                <!-- NEW PASSWORD -->
                <div>
                    <label for="newPasswordInput" class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">New Password</label>
                    <div class="relative">
                        <input type="password" id="newPasswordInput" name="new_password" required minlength="8" placeholder="Min. 8 chars (letters & numbers)"
                               class="w-full pl-4 pr-11 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                        <button type="button" data-toggle-target="newPasswordInput" aria-label="Toggle password visibility"
                                class="toggle-password-btn absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-sky-400 transition p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>

                    <!-- LIVE PASSWORD REQUIREMENTS CHECKLIST -->
                    <div class="mt-2.5 grid grid-cols-3 gap-1.5 text-[10px] font-semibold">
                        <div id="reqLength" class="px-2 py-1 rounded-lg bg-slate-950 border border-slate-800 text-slate-500 text-center transition">
                            8+ Chars
                        </div>
                        <div id="reqLetter" class="px-2 py-1 rounded-lg bg-slate-950 border border-slate-800 text-slate-500 text-center transition">
                            1+ Letter
                        </div>
                        <div id="reqNumber" class="px-2 py-1 rounded-lg bg-slate-950 border border-slate-800 text-slate-500 text-center transition">
                            1+ Number
                        </div>
                    </div>
                </div>

                <!-- CONFIRM NEW PASSWORD -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="confirmPasswordInput" class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest">Confirm New Password</label>
                        <span id="passwordMatchBadge" class="hidden text-[10px] font-bold"></span>
                    </div>
                    <div class="relative">
                        <input type="password" id="confirmPasswordInput" name="confirm_password" required minlength="8" placeholder="Re-enter your new password"
                               class="w-full pl-4 pr-11 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                        <button type="button" data-toggle-target="confirmPasswordInput" aria-label="Toggle confirm password visibility"
                                class="toggle-password-btn absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-sky-400 transition p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" id="updatePasswordBtn" class="w-full bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-black py-3.5 px-4 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/25 transition-all duration-200 transform hover:-translate-y-0.5">
                    Update Password
                </button>
            </form>

        <?php else: ?>
            <!-- INVALID OR EXPIRED TOKEN STATE -->
            <div class="text-center py-2">
                <div class="w-16 h-16 rounded-2xl bg-rose-500/10 text-rose-400 border border-rose-500/30 flex items-center justify-center mx-auto mb-5 shadow-lg shadow-rose-500/10">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <span class="inline-block px-3 py-1 rounded-full bg-rose-500/10 border border-rose-500/20 text-rose-400 text-[10px] font-extrabold uppercase tracking-widest mb-2">
                    Link Expired
                </span>
                <h1 class="text-2xl font-black text-white tracking-tight mb-2">Invalid Recovery Link</h1>
                <p class="text-xs text-slate-400 mb-6 leading-relaxed">
                    This password reset link is invalid or has already expired. Please request a fresh recovery link to continue.
                </p>
                <div class="space-y-2.5">
                    <a href="forgot_password.php" class="block text-center w-full bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-black py-3.5 px-4 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/25 transition-all duration-200">
                        Request New Link
                    </a>
                    <a href="index.php" class="block text-center w-full bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold py-3 px-4 rounded-xl text-xs uppercase tracking-wider transition">
                        Back to Home
                    </a>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<script src="assets/js/reset_password.js?v=1"></script>
<?php include 'includes/footer.php'; ?>