<!-- EVENT DETAILS & DYNAMIC GOOGLE MAPS MODAL -->
<div id="eventDetailsModal" class="hidden fixed inset-0 bg-slate-950/80 backdrop-blur-md z-50 flex items-center justify-center p-4">
    <div class="bg-slate-900 border border-slate-800 w-full max-w-2xl p-6 sm:p-8 rounded-2xl shadow-2xl shadow-black relative max-h-[90vh] overflow-y-auto">
        
        <!-- CLOSE BUTTON -->
        <button type="button" onclick="closeModal('eventDetailsModal')" class="absolute top-5 right-5 text-slate-400 hover:text-white p-2 rounded-xl bg-slate-800/50 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <!-- CATEGORY BADGE -->
        <span id="modalCategory" class="inline-block text-[10px] font-black uppercase tracking-widest text-sky-400 bg-sky-500/10 border border-sky-500/20 px-3 py-1 rounded-md mb-3"></span>

        <!-- TITLE & ORGANIZER -->
        <h2 id="modalTitle" class="text-2xl font-black text-white mb-2"></h2>
        <p class="text-xs text-slate-400 mb-6">Hosted by <span id="modalOrganizer" class="text-slate-200 font-bold"></span> • Scheduled on <span id="modalDate" class="text-sky-400 font-bold"></span></p>

        <!-- DESCRIPTION -->
        <div class="mb-6">
            <h4 class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">About Event</h4>
            <p id="modalDescription" class="text-xs text-slate-300 leading-relaxed bg-slate-950 border border-slate-800/80 p-4 rounded-xl"></p>
        </div>

        <!-- LOCATION & GOOGLE MAP EMBED -->
        <div class="mb-6">
            <div class="flex items-center justify-between mb-2">
                <h4 class="text-xs font-bold text-slate-300 uppercase tracking-wider">Venue Location</h4>
                <span id="modalVenueName" class="text-xs font-bold text-sky-400"></span>
            </div>
            <p id="modalVenueAddress" class="text-xs text-slate-400 mb-3"></p>

            <!-- MAP CONTAINER -->
            <div class="w-full h-56 rounded-xl overflow-hidden border border-slate-800 bg-slate-950 relative shadow-inner">
                <iframe id="modalMapIframe" class="w-full h-full border-0" loading="lazy" allowfullscreen src=""></iframe>
            </div>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="flex gap-3 pt-4 border-t border-slate-800">
            <button type="button" onclick="closeModal('eventDetailsModal')" class="w-1/2 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold py-3 rounded-xl text-xs transition">
                Close
            </button>
            <button type="button" id="modalReserveBtn" class="w-1/2 bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-bold py-3 rounded-xl text-xs shadow-lg shadow-blue-600/25 transition">
                Reserve Tickets Now
            </button>
        </div>

    </div>
</div>