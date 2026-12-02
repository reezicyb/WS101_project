<?php
// views/forgot_password_view.php — UI Template
/** @var array $viewData */
$viewData = $viewData ?? [];

include 'includes/header.php';

$is_sent       = !empty($viewData['is_sent']);
$entered_email = $viewData['entered_email'] ?? '';
$feedback      = $viewData['feedback'] ?? null;
?>

<div class="relative min-h-[calc(100vh-4rem)] bg-slate-950 text-slate-100 py-12 px-4 sm:px-6 lg:px-8 flex items-center justify-center overflow-x-clip">
    
    <!-- AMBIENT BACKGROUND GLOWS -->
    <div class="absolute top-1/4 left-1/3 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/3 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-md rounded-2xl bg-slate-900 border border-slate-700/70 border-t-white/20 shadow-[0_24px_50px_rgba(0,0,0,0.85),inset_0_1px_0_rgba(255,255,255,0.12)] overflow-hidden">
        
        <?php if ($is_sent): ?>
            <!-- MERGED GRADIENT HEADER (SENT STATE) -->
            <div class="px-6 py-5 bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-500 border-b border-black/30 shadow-[inset_0_1px_0_rgba(255,255,255,0.3)] flex items-center justify-between">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-slate-950/35 border border-white/30 text-white shadow-[0_4px_10px_rgba(0,0,0,0.3),inset_0_1px_0_rgba(255,255,255,0.2)] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base font-extrabold text-white tracking-tight">Check Your Inbox</h1>
                        <p class="text-[11px] font-medium text-white/90">Password recovery link dispatched</p>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-slate-950/30 border border-white/20 text-white text-[10px] font-extrabold uppercase tracking-wider">
                    Sent
                </span>
            </div>

            <!-- EMAIL DISPATCHED CONFIRMATION BODY -->
            <div class="p-6 space-y-4">
                <div class="bg-slate-950 border border-slate-800 border-b-slate-700/50 rounded-xl px-3.5 py-2.5 text-xs font-mono text-sky-300 shadow-[inset_0_2px_5px_rgba(0,0,0,0.7)] truncate text-center">
                    <?php echo htmlspecialchars($entered_email); ?>
                </div>

                <p class="text-xs text-slate-400 leading-relaxed text-center">
                    <?php echo htmlspecialchars($feedback['message'] ?? ''); ?>
                </p>

                <div class="pt-2 space-y-2.5">
                    <a href="index.php?show_login=1"
                       class="flex items-center justify-center gap-2 w-full py-3 rounded-xl bg-gradient-to-b from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 border-t border-white/25 text-xs font-bold uppercase tracking-wider text-white shadow-[0_4px_0_#1e40af,0_10px_20px_rgba(37,99,235,0.3)] active:translate-y-[2px] active:shadow-[0_2px_0_#1e40af] transition">
                        <span>Back to Sign In</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                    <a href="forgot_password.php"
                       class="block text-center w-full py-2.5 rounded-xl bg-slate-800/90 hover:bg-slate-800 border border-slate-700/70 text-xs font-bold text-slate-300 hover:text-white transition">
                        Try Another Email
                    </a>
                </div>
            </div>

        <?php else: ?>
            <!-- MERGED GRADIENT HEADER (REQUEST FORM) -->
            <div class="px-6 py-5 bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-500 border-b border-black/30 shadow-[inset_0_1px_0_rgba(255,255,255,0.3)] flex items-center justify-between">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-slate-950/35 border border-white/30 text-white shadow-[0_4px_10px_rgba(0,0,0,0.3),inset_0_1px_0_rgba(255,255,255,0.2)] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base font-extrabold text-white tracking-tight">Forgot Password?</h1>
                        <p class="text-[11px] font-medium text-white/90">Recover your EventPulse account</p>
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

            <!-- RECOVERY EMAIL REQUEST FORM -->
            <form method="POST" action="" id="forgotPasswordForm" class="p-6 space-y-4">
                <p class="text-xs text-slate-400 leading-relaxed">
                    Enter your registered email address and we will send a password reset link to your inbox.
                </p>

                <!-- ERROR ALERT -->
                <?php if ($feedback && $feedback['type'] === 'error'): ?>
                    <div class="text-rose-300 bg-rose-500/15 border border-rose-500/30 px-3.5 py-2.5 rounded-xl text-xs font-semibold leading-relaxed">
                        <?php echo htmlspecialchars($feedback['message']); ?>
                    </div>
                <?php endif; ?>

                <div>
                    <label for="recoveryEmailInput" class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">
                        Registered Email Address
                    </label>
                    <div class="relative flex items-center">
                        <input type="email" id="recoveryEmailInput" name="email" required
                               value="<?php echo htmlspecialchars($entered_email); ?>"
                               placeholder="you@example.com"
                               class="w-full bg-slate-950 border border-slate-800 border-b-slate-700/50 focus:border-sky-500 rounded-xl pl-10 pr-3.5 py-2.5 text-xs text-white placeholder-slate-500 shadow-[inset_0_2px_5px_rgba(0,0,0,0.7)] outline-none transition">
                        <svg class="w-4 h-4 text-slate-500 absolute left-3.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>

                <!-- SUBTLE 3D SUBMIT BUTTON -->
                <button type="submit"
                        id="sendRecoveryBtn"
                        class="w-full py-3 rounded-xl bg-gradient-to-b from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 border-t border-white/25 disabled:opacity-60 disabled:cursor-not-allowed text-xs font-bold uppercase tracking-wider text-white shadow-[0_4px_0_#1e40af,0_10px_20px_rgba(37,99,235,0.3)] active:translate-y-[2px] active:shadow-[0_2px_0_#1e40af] transition">
                    Send Recovery Email
                </button>

                <p class="text-center text-xs text-slate-400 pt-1">
                    Remembered your password?
                    <a href="index.php?show_login=1" class="text-sky-400 hover:text-sky-300 font-bold">
                        Sign In
                    </a>
                </p>
            </form>
        <?php endif; ?>

    </div>
</div>

<script src="assets/js/forgot_password.js?v=1"></script>
<?php include 'includes/footer.php'; ?>