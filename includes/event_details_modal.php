<!-- EVENT DETAILS & DYNAMIC GOOGLE MAPS MODAL -->
<div id="eventDetailsModal" class="hidden fixed inset-0 bg-slate-950/85 backdrop-blur-md z-50 overflow-y-auto">
    <div class="min-h-screen w-full flex items-center justify-center p-4">
        <div onclick="event.stopPropagation();" class="relative m-auto bg-slate-900 border border-slate-700/70 border-t-white/20 w-full max-w-2xl rounded-2xl shadow-[0_24px_50px_rgba(0,0,0,0.85),inset_0_1px_0_rgba(255,255,255,0.12)] max-h-[90vh] overflow-y-auto overflow-x-hidden">
            
            <!-- TOP GRADIENT HEADER BANNER -->
            <div class="relative bg-slate-900 border-b border-slate-800/90 p-6 sm:px-8 sm:pt-7 sm:pb-6 overflow-hidden">
                <img id="modalBannerImg" src="" alt="" onerror="this.style.display='none';" class="absolute inset-0 w-full h-full object-cover opacity-40 pointer-events-none">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/55 to-slate-950/70 pointer-events-none"></div>
                <div class="absolute -right-8 -top-8 w-36 h-36 bg-sky-500/15 rounded-full blur-2xl pointer-events-none"></div>
                <div class="absolute inset-0 opacity-15 pointer-events-none" style="background-image: radial-gradient(#38bdf8 0.75px, transparent 0.75px); background-size: 14px 14px;"></div>

                <!-- BADGES ROW -->
                <div class="relative z-10 flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span id="modalCategory" class="inline-block text-[10px] font-black uppercase tracking-widest text-sky-300 bg-sky-500/15 border border-sky-500/30 px-3 py-1 rounded-lg"></span>
                        <span id="modalUrgency" class="inline-block text-[10px] font-bold uppercase tracking-wider text-slate-200 bg-slate-950/80 border border-slate-700/80 px-2.5 py-1 rounded-lg"></span>
                    </div>
                    <button type="button"
                            onclick="closeModal('eventDetailsModal')"
                            aria-label="Close modal"
                            class="p-2 rounded-xl bg-slate-950/60 hover:bg-slate-900 text-slate-300 hover:text-white border border-slate-700/80 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- TITLE & ORGANIZER -->
                <h2 id="modalTitle" class="relative z-10 text-2xl sm:text-3xl font-black text-white tracking-tight leading-snug mb-2"></h2>
                <p class="relative z-10 text-xs text-slate-300">
                    Hosted by <span id="modalOrganizer" class="text-white font-bold"></span>
                    <span class="mx-1.5 text-slate-600">&bull;</span>
                    <span id="modalDate" class="text-sky-400 font-bold"></span>
                </p>
            </div>

            <!-- MODAL BODY -->
            <div class="p-6 sm:px-8 sm:pb-8">
                <!-- TICKET PRICING & SEAT AVAILABILITY SUMMARY STRIP -->
                <div id="modalStatsRow" class="grid grid-cols-2 gap-3 mb-6">
                    <div class="bg-slate-950 border border-slate-800 border-b-slate-700/50 rounded-xl p-3.5 flex items-center gap-3 shadow-[inset_0_2px_5px_rgba(0,0,0,0.7)]">
                        <div class="w-9 h-9 rounded-lg bg-sky-500/15 border border-sky-500/30 text-sky-400 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Price</span>
                            <span id="modalPriceRange" class="block text-xs sm:text-sm font-extrabold text-sky-300 mt-0.5"></span>
                        </div>
                    </div>

                    <div class="bg-slate-950 border border-slate-800 border-b-slate-700/50 rounded-xl p-3.5 flex items-center gap-3 shadow-[inset_0_2px_5px_rgba(0,0,0,0.7)]">
                        <div class="w-9 h-9 rounded-lg bg-indigo-500/15 border border-indigo-500/30 text-indigo-400 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Availability</span>
                            <span id="modalSeatsLeft" class="block text-xs sm:text-sm font-extrabold text-white mt-0.5"></span>
                        </div>
                    </div>
                </div>

                <!-- DESCRIPTION -->
                <div class="mb-6 pb-6 border-b border-slate-800/70">
                    <h4 class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">About Event</h4>
                    <p id="modalDescription" class="text-xs sm:text-sm text-slate-300 leading-relaxed whitespace-pre-line"></p>
                </div>

                <!-- LOCATION & DARK-STYLED GOOGLE MAP EMBED -->
                <div class="mb-6">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                        <h4 class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Venue Location</h4>
                        <span id="modalVenueName" class="text-xs font-bold text-sky-400"></span>
                    </div>

                    <div class="flex items-start justify-between gap-3 mb-3">
                        <p id="modalVenueAddress" class="text-xs text-slate-400 leading-relaxed"></p>
                        <button type="button" id="copyAddressBtn" onclick="copyModalVenueAddress()" class="flex-shrink-0 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-800/90 hover:bg-slate-700 border border-slate-700 text-[11px] font-bold text-slate-200 transition">
                            <svg class="w-3.5 h-3.5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            <span id="copyAddressText">Copy Address</span>
                        </button>
                    </div>

                    <!-- DARK-MODE MAP CONTAINER -->
                    <div class="w-full h-52 rounded-xl overflow-hidden border border-slate-800 bg-slate-950 relative shadow-inner">
                        <iframe id="modalMapIframe" 
                                class="w-full h-full border-0" 
                                style="filter: invert(90%) hue-rotate(180deg) contrast(95%);"
                                loading="lazy" 
                                allowfullscreen 
                                src=""></iframe>
                    </div>
                </div>

                <!-- ACTION BUTTONS -->
                <div class="flex gap-3 pt-4 border-t border-slate-800">
                    <button type="button" onclick="closeModal('eventDetailsModal')" class="w-1/3 bg-slate-800/90 hover:bg-slate-800 border border-slate-700/70 text-slate-300 hover:text-white font-bold py-3 rounded-xl text-xs transition">
                        Close
                    </button>
                    <button type="button" id="modalReserveBtn" class="w-2/3 bg-gradient-to-b from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 border-t border-white/25 text-white font-bold py-3 rounded-xl text-xs uppercase tracking-wider shadow-[0_4px_0_#1e40af,0_10px_20px_rgba(37,99,235,0.3)] active:translate-y-[2px] active:shadow-[0_2px_0_#1e40af] transition">
                        Reserve Tickets Now
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>