<!-- SIGN UP MODAL -->
<div id="signupModal"
     class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/85 backdrop-blur-md">

    <div class="min-h-screen w-full flex items-center justify-center p-4">
        <div onclick="event.stopPropagation()"
             class="relative m-auto w-full max-w-md rounded-2xl bg-slate-900 border border-slate-700/70 border-t-white/20 shadow-[0_24px_50px_rgba(0,0,0,0.85),inset_0_1px_0_rgba(255,255,255,0.12)] overflow-hidden">

            <!-- MERGED GRADIENT HEADER -->
            <div class="px-6 py-5 bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-500 border-b border-black/30 shadow-[inset_0_1px_0_rgba(255,255,255,0.3)] flex items-center justify-between">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-slate-950/35 border border-white/30 text-white shadow-[0_4px_10px_rgba(0,0,0,0.3),inset_0_1px_0_rgba(255,255,255,0.2)] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-white tracking-tight">Create Account</h3>
                        <p class="text-[11px] font-medium text-white/90">Join EventPulse to host events &amp; book seats</p>
                    </div>
                </div>
                <button type="button"
                        onclick="closeModal('signupModal')"
                        class="p-2 rounded-xl bg-slate-950/25 hover:bg-slate-950/40 text-white border border-white/20 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- SIGN UP FORM -->
            <form method="POST" action="actions/register_user.php" class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">First Name</label>
                        <input type="text" name="first_name" required minlength="2" pattern="^[A-Za-z]+(\s[A-Za-z]+)*$"
                               placeholder="Jeff"
                               class="w-full bg-slate-950 border border-slate-800 border-b-slate-700/50 focus:border-sky-500 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 shadow-[inset_0_2px_5px_rgba(0,0,0,0.7)] outline-none transition">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Last Name</label>
                        <input type="text" name="last_name" required minlength="2" pattern="^[A-Za-z]+(\s[A-Za-z]+)*$"
                               placeholder="Bata"
                               class="w-full bg-slate-950 border border-slate-800 border-b-slate-700/50 focus:border-sky-500 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 shadow-[inset_0_2px_5px_rgba(0,0,0,0.7)] outline-none transition">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Email Address</label>
                    <input type="email" name="email" required
                           placeholder="jeffbata@example.com"
                           class="w-full bg-slate-950 border border-slate-800 border-b-slate-700/50 focus:border-sky-500 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 shadow-[inset_0_2px_5px_rgba(0,0,0,0.7)] outline-none transition">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Password</label>
                    <div class="relative flex items-center">
                        <input type="password" name="password" id="signup_password" required minlength="8"
                               pattern="^(?=.*[A-Za-z])(?=.*\d).{8,}$" title="Min 8 characters with letters & numbers"
                               placeholder="••••••••"
                               class="w-full bg-slate-950 border border-slate-800 border-b-slate-700/50 focus:border-sky-500 rounded-xl pl-3.5 pr-16 py-2.5 text-xs text-white placeholder-slate-500 shadow-[inset_0_2px_5px_rgba(0,0,0,0.7)] outline-none transition">
                        <button type="button"
                                onclick="togglePassword('signup_password', this)"
                                class="absolute right-2.5 px-2 py-1 rounded-md text-[11px] font-bold text-sky-400 hover:text-sky-300 hover:bg-slate-800/80 transition select-none">
                            Show
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Phone Number</label>
                    <input type="tel" name="phone_number" required pattern="^09\d{9}$"
                           title="11-digit PH mobile starting with 09"
                           placeholder="09123456789"
                           class="w-full bg-slate-950 border border-slate-800 border-b-slate-700/50 focus:border-sky-500 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 shadow-[inset_0_2px_5px_rgba(0,0,0,0.7)] outline-none transition">
                </div>

                <!-- SUBTLE 3D BUTTON -->
                <button type="submit"
                        class="w-full py-3 rounded-xl bg-gradient-to-b from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 border-t border-white/25 text-xs font-bold uppercase tracking-wider text-white shadow-[0_4px_0_#1e40af,0_10px_20px_rgba(37,99,235,0.3)] active:translate-y-[2px] active:shadow-[0_2px_0_#1e40af] transition">
                    Create Account
                </button>

                <p class="text-center text-xs text-slate-400 pt-1">
                    Already registered?
                    <button type="button" onclick="switchModal('signupModal', 'loginModal')" class="text-sky-400 hover:text-sky-300 font-bold">
                        Sign In
                    </button>
                </p>
            </form>
        </div>
    </div>
</div>