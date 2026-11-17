<!-- LOGIN MODAL -->
<div id="loginModal" class="hidden fixed inset-0 bg-slate-950/80 backdrop-blur-md z-50 flex items-center justify-center p-4 transition-all duration-300">
    <div class="bg-slate-900 border border-slate-800 w-full max-w-md p-8 rounded-2xl shadow-2xl shadow-black relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>
        
        <button onclick="closeModal('loginModal')" class="absolute top-5 right-5 text-slate-500 hover:text-white p-2 rounded-lg hover:bg-slate-800 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <div class="mb-6">
            <div class="w-12 h-12 rounded-xl bg-blue-500/10 text-blue-400 border border-blue-500/20 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h2 class="text-2xl font-black text-white tracking-tight">Welcome Back</h2>
            <p class="text-xs text-slate-400 mt-1">Access your event tickets, host dashboard, and bookings.</p>
        </div>

        <form method="POST" action="login.php" class="space-y-4">
            <div>
                <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Email Address</label>
                <input type="email" name="email" required placeholder="admin@eventpulse.com" class="w-full px-4 py-3 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Password</label>
                <div class="relative flex items-center">
                    <input type="password" name="password" id="login_password" required placeholder="••••••••" class="w-full px-4 py-3 pr-20 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400 transition">
                    <button type="button" onclick="togglePassword('login_password', this)" class="absolute right-3 text-xs font-bold text-slate-300 hover:text-white bg-slate-800 px-2.5 py-1 rounded-lg transition">Show</button>
                </div>
            </div>
            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-bold py-3 rounded-xl text-sm shadow-lg shadow-blue-600/25 transition-all duration-200 mt-2">
                Sign In to Portal
            </button>
        </form>

        <p class="text-xs text-center text-slate-400 mt-6">
            Don't have an account yet? <button onclick="switchModal('loginModal', 'signupModal')" class="text-sky-400 font-bold hover:underline">Create Account</button>
        </p>
    </div>
</div>