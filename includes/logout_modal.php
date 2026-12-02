<!-- LOGOUT CONFIRMATION MODAL -->
<div id="logoutModal"
     onclick="if(event.target === this) closeModal('logoutModal')"
     role="dialog"
     aria-modal="true"
     aria-labelledby="logoutModalTitle"
     class="hidden fixed inset-0 z-50 bg-slate-950/75 backdrop-blur-sm flex items-center justify-center p-4">
    <div onclick="event.stopPropagation()"
         class="relative w-full max-w-md mx-auto rounded-2xl bg-slate-900 border border-slate-700/80 shadow-2xl shadow-black/60 overflow-hidden">

        <!-- TOP ACCENT BAR -->
        <div class="h-1 w-full bg-red-600"></div>

        <!-- MODAL BODY -->
        <div class="p-6 text-center">
            <div class="w-12 h-12 rounded-2xl bg-red-500/15 text-red-400 border border-red-500/30 flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </div>

            <h3 id="logoutModalTitle" class="text-lg font-black text-white tracking-tight">
                Sign Out of Session?
            </h3>
            <p class="text-xs text-slate-300 mt-2 leading-relaxed">
                You will need to sign back in to access your dashboard, events, or account controls.
            </p>
        </div>

        <!-- MODAL FOOTER -->
        <div class="px-6 py-4 bg-slate-800/60 border-t border-slate-700/70 flex items-center justify-center gap-3">
            <button type="button"
                    onclick="closeModal('logoutModal')"
                    class="w-1/2 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-600/70 text-xs font-bold text-slate-200 transition">
                Cancel
            </button>

            <button type="button"
                    id="confirmLogoutBtn"
                    onclick="processLogout()"
                    class="w-1/2 py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-xs font-bold text-white shadow-lg shadow-red-600/25 transition flex items-center justify-center gap-2">
                <span id="logoutBtnText">Yes, Sign Out</span>
                <svg id="logoutSpinner" class="hidden animate-spin w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </div>

    </div>
</div>