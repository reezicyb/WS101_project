<!-- includes/login_modal.php -->
<?php
$has_login_error   = (!empty($_SESSION['login_error']) || isset($_GET['login_error']));
$should_open_login = ($has_login_error || isset($_GET['show_login']));
?>
<div id="loginModal"
     class="<?php echo $should_open_login ? 'flex' : 'hidden'; ?> fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-md flex items-center justify-center p-4">
    <div onclick="event.stopPropagation()"
         class="relative w-full max-w-md rounded-2xl bg-slate-900/95 border border-slate-800 shadow-2xl shadow-black/80 overflow-hidden">
        
        <!-- TOP ACCENT LINE -->
        <div class="h-1 bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-500"></div>

        <!-- HEADER -->
        <div class="px-6 py-5 border-b border-slate-800/80 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-sky-500/15 border border-sky-500/30 text-sky-400 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-white">Welcome Back</h3>
                    <p class="text-[11px] text-slate-400">Sign in to your EventPulse account</p>
                </div>
            </div>
            <button type="button"
                    onclick="closeModal('loginModal')"
                    class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- LOGIN FORM -->
        <form id="loginModalForm" action="actions/login.php" method="POST" onsubmit="handleModalLogin(event)" class="p-6 space-y-4">
            
            <!-- INLINE ERROR / SUCCESS ALERT -->
            <div id="loginFeedbackBox"
                 class="<?php echo $has_login_error ? '' : 'hidden'; ?> text-xs font-semibold px-3.5 py-2.5 rounded-xl border bg-rose-500/15 border-rose-500/30 text-rose-300">
                <?php
                if (!empty($_SESSION['login_error'])) {
                    echo htmlspecialchars($_SESSION['login_error']);
                    unset($_SESSION['login_error']);
                } elseif (isset($_GET['login_error'])) {
                    echo 'Invalid email or password. Please check your credentials and try again.';
                }
                ?>
            </div>

            <!-- EMAIL -->
            <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Email Address</label>
                <input type="email" name="email" required
                       placeholder="you@example.com"
                       class="w-full bg-slate-950/90 border border-slate-800 focus:border-sky-500 rounded-xl px-3.5 py-2.5 text-xs text-white outline-none transition">
            </div>

            <!-- PASSWORD WITH SHOW / HIDE BUTTON -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider">Password</label>
                    <a href="forgot_password.php" class="text-[11px] font-semibold text-sky-400 hover:text-sky-300 transition">
                        Forgot password?
                    </a>
                </div>
                <div class="relative flex items-center">
                    <input type="password" id="loginPasswordInput" name="password" required
                           placeholder="Enter your password"
                           class="w-full bg-slate-950/90 border border-slate-800 focus:border-sky-500 rounded-xl pl-3.5 pr-16 py-2.5 text-xs text-white outline-none transition">
                    <button type="button"
                            onclick="togglePassword('loginPasswordInput', this)"
                            class="absolute right-2.5 px-2 py-1 rounded-md text-[11px] font-bold text-sky-400 hover:text-sky-300 hover:bg-slate-800/80 transition select-none">
                        Show
                    </button>
                </div>
            </div>

            <button type="submit"
                    data-no-loading="true"
                    class="w-full py-3 rounded-xl bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-xs font-bold uppercase tracking-wider text-white shadow-lg shadow-blue-600/25 transition">
                Sign In
            </button>

            <p class="text-center text-xs text-slate-400 pt-1">
                Don't have an account?
                <button type="button" onclick="switchModal('loginModal', 'signupModal')" class="text-sky-400 hover:text-sky-300 font-bold">
                    Create Account
                </button>
            </p>
        </form>
    </div>
</div>