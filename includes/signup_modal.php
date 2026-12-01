<!-- SIGN UP MODAL -->
<div id="signupModal" class="hidden fixed inset-0 bg-slate-950/80 backdrop-blur-md z-50 flex items-center justify-center p-4 transition-all duration-300">
    <div class="bg-slate-900 border border-slate-800 w-full max-w-md p-8 rounded-2xl shadow-2xl shadow-black relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <button onclick="closeModal('signupModal')" class="absolute top-5 right-5 text-slate-500 hover:text-white p-2 rounded-lg hover:bg-slate-800 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <div class="mb-6">
            <div class="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
            </div>
            <h2 class="text-2xl font-black text-white tracking-tight">Create Account</h2>
            <p class="text-xs text-slate-400 mt-1">Join EventPulse to host academic conferences & book seats.</p>
        </div>

        <form method="POST" action="actions/register_user.php" class="space-y-3">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">First Name</label>
                    <input type="text" name="first_name" required minlength="2" pattern="^[A-Za-z]+(\s[A-Za-z]+)*$" placeholder="Jeff" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">Last Name</label>
                    <input type="text" name="last_name" required minlength="2" pattern="^[A-Za-z]+(\s[A-Za-z]+)*$" placeholder="Bata" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">Email Address</label>
                <input type="email" name="email" required placeholder="jeffbata@example.com" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">Password</label>
                <div class="relative flex items-center">
                    <input type="password" name="password" id="signup_password" required minlength="8" pattern="^(?=.*[A-Za-z])(?=.*\d).{8,}$" title="Min 8 characters with letters & numbers" placeholder="••••••••" class="w-full px-3.5 py-2.5 pr-16 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                    <button type="button" onclick="togglePassword('signup_password', this)" class="absolute right-2 text-xs font-bold text-slate-300 hover:text-white bg-slate-800 px-2 py-1 rounded-lg transition">Show</button>
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">Phone Number</label>
                <input type="tel" name="phone_number" required pattern="^09\d{9}$" title="11-digit PH mobile starting with 09" placeholder="09123456789" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
            </div>
            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-bold py-3 rounded-xl text-sm shadow-lg shadow-blue-600/25 transition-all duration-200 mt-2">
                Create Member Account
            </button>
        </form>

        <p class="text-xs text-center text-slate-400 mt-4">
            Already registered? <button onclick="switchModal('signupModal', 'loginModal')" class="text-sky-400 font-bold hover:underline">Sign In</button>
        </p>
    </div>
</div>