<?php
// views/forgot_password_view.php — UI Template
/** @var array $viewData */
$viewData = $viewData ?? [];

include 'includes/header.php';

$is_sent       = !empty($viewData['is_sent']);
$entered_email = $viewData['entered_email'] ?? '';
$feedback      = $viewData['feedback'] ?? null;
?>

<div class="relative min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 py-12 px-4 sm:px-6 lg:px-8 flex items-center justify-center overflow-x-clip">
    
    <!-- AMBIENT BACKGROUND GLOWS -->
    <div class="absolute top-1/4 left-1/3 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/3 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-md bg-slate-900/95 border border-slate-800 rounded-2xl p-8 shadow-2xl shadow-black relative z-10 backdrop-blur-xl">
        
        <?php if ($is_sent): ?>
            <!-- EMAIL DISPATCHED CONFIRMATION STATE -->
            <div class="text-center py-2">
                <div class="w-16 h-16 rounded-2xl bg-sky-500/10 text-sky-400 border border-sky-500/30 flex items-center justify-center mx-auto mb-5 shadow-lg shadow-sky-500/10">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span class="inline-block px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-[10px] font-extrabold uppercase tracking-widest mb-2">
                    Recovery Link Sent
                </span>
                <h1 class="text-2xl font-black text-white tracking-tight mb-2">Check Your Inbox</h1>
                <p class="text-xs text-slate-300 font-mono bg-slate-950 border border-slate-800 rounded-xl py-2 px-3 mb-3 truncate">
                    <?php echo htmlspecialchars($entered_email); ?>
                </p>
                <p class="text-xs text-slate-400 mb-6 leading-relaxed">
                    <?php echo htmlspecialchars($feedback['message'] ?? ''); ?>
                </p>

                <div class="space-y-2.5">
                    <a href="index.php?show_login=1" class="inline-flex items-center justify-center gap-2 w-full bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-black py-3.5 px-4 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/25 transition-all duration-200">
                        <span>Back to Sign In</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="forgot_password.php" class="block text-center w-full bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold py-3 px-4 rounded-xl text-xs uppercase tracking-wider transition">
                        Try Another Email
                    </a>
                </div>
            </div>

        <?php else: ?>
            <!-- RECOVERY EMAIL REQUEST FORM -->
            <div class="mb-6 pb-5 border-b border-slate-800">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-400 text-[10px] font-bold uppercase tracking-widest mb-2.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-400 animate-pulse"></span>
                    Account Recovery
                </div>
                <h1 class="text-2xl font-black text-white tracking-tight">Forgot Password?</h1>
                <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                    Enter your registered email address and we will send a password reset link to your inbox.
                </p>
            </div>

            <!-- ERROR ALERT -->
            <?php if ($feedback && $feedback['type'] === 'error'): ?>
                <div class="text-rose-300 bg-rose-500/10 border border-rose-500/30 p-4 rounded-xl text-xs font-semibold mb-6 leading-relaxed shadow-lg shadow-rose-500/5">
                    <?php echo htmlspecialchars($feedback['message']); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" id="forgotPasswordForm" class="space-y-5">
                <div>
                    <label for="recoveryEmailInput" class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Registered Email Address</label>
                    <div class="relative">
                        <input type="email" id="recoveryEmailInput" name="email" required
                               value="<?php echo htmlspecialchars($entered_email); ?>"
                               placeholder="you@gmail.com"
                               class="w-full pl-10 pr-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                        <svg class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>

                <button type="submit" id="sendRecoveryBtn" class="w-full bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 disabled:opacity-60 disabled:cursor-not-allowed text-white font-black py-3.5 px-4 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/25 transition-all duration-200 transform hover:-translate-y-0.5">
                    Send Recovery Email
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-800/80 text-center">
                <a href="index.php?show_login=1" class="text-xs font-bold text-slate-400 hover:text-sky-400 transition">
                    &larr; Back to Sign In
                </a>
            </div>
        <?php endif; ?>

    </div>
</div>

<script src="assets/js/forgot_password.js?v=1"></script>
<?php include 'includes/footer.php'; ?>