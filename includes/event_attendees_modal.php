<?php
// includes/event_attendees_modal.php — Modals for Hosted Events
?>

<!-- TICKET BUYERS & ATTENDEE MODAL -->
<div id="eventAttendeesModal" onclick="if(event.target === this) closeEventAttendeesModal()" class="hidden fixed inset-0 bg-slate-950/85 backdrop-blur-md z-50 flex items-center justify-center p-4 sm:p-6 overflow-y-auto">
    <div class="bg-slate-900 border border-slate-800 w-full max-w-6xl rounded-2xl shadow-2xl shadow-black overflow-hidden my-8">
        
        <!-- MODAL HEADER -->
        <div class="p-6 sm:px-8 border-b border-slate-800 flex flex-col sm:flex-row sm:items-start justify-between gap-4 bg-slate-950/70">
            <div>
                <div class="flex items-center gap-2.5 mb-2">
                    <span id="modalEventRef" class="px-2.5 py-0.5 rounded-md bg-sky-500/10 border border-sky-500/25 text-sky-400 font-mono text-xs font-extrabold whitespace-nowrap">#000000</span>
                    <span id="modalEventStatus" class="px-2.5 py-0.5 rounded-md text-[10px] font-extrabold uppercase tracking-wider whitespace-nowrap">UPCOMING</span>
                </div>
                <h2 id="modalEventTitle" class="text-xl sm:text-2xl font-black text-white tracking-tight">Event Title</h2>
                <p id="modalEventMeta" class="text-xs text-slate-400 mt-1">Venue · Date & Time</p>
            </div>

            <div class="flex items-center gap-2.5 self-end sm:self-start shrink-0">
                <button type="button" onclick="exportCurrentEventBuyersCSV()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-500/10 hover:bg-emerald-500 text-emerald-400 hover:text-white border border-emerald-500/30 text-xs font-bold transition whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Export CSV</span>
                </button>
                <button type="button" onclick="closeEventAttendeesModal()" class="p-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition" aria-label="Close modal">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <!-- MODAL QUICK STATS + TIER BREAKDOWN + SEARCH -->
        <div class="p-5 sm:px-8 border-b border-slate-800/80 space-y-4 bg-slate-900/95">
            <div class="flex flex-wrap items-center gap-3 text-xs">
                <div class="px-3.5 py-2 rounded-xl bg-slate-950 border border-slate-800 whitespace-nowrap">
                    <span class="text-slate-400">Tickets Sold: </span>
                    <strong id="modalSeatsSummary" class="font-mono text-white">0 / 0</strong>
                </div>
                <div class="px-3.5 py-2 rounded-xl bg-slate-950 border border-slate-800 whitespace-nowrap">
                    <span class="text-slate-400">Confirmed Revenue: </span>
                    <strong id="modalRevenueSummary" class="font-mono text-emerald-400">&#8369;0.00</strong>
                </div>
                <div id="modalTierBreakdown" class="flex flex-wrap items-center gap-2">
                    <!-- Populated dynamically via JS -->
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <span class="text-[11px] text-slate-400">Tip: Click any <strong class="text-sky-400">#Ref ID</strong> badge below to copy it for gate check-in.</span>

                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative">
                        <input type="text" id="modalBuyerSearch" oninput="renderModalBuyersTable()" placeholder="Search buyer name, email, or #Ref..."
                               class="w-60 sm:w-72 pl-8 pr-3 py-2 bg-slate-950 border border-slate-800 focus:border-sky-500 rounded-xl text-xs text-white placeholder-slate-500 outline-none transition">
                        <svg class="w-3.5 h-3.5 text-slate-500 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>

                    <select id="modalBuyerStatusFilter" onchange="renderModalBuyersTable()" class="px-3.5 py-2 bg-slate-950 border border-slate-800 rounded-xl text-xs text-slate-200 font-semibold outline-none focus:border-sky-500">
                        <option value="all">All Status</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- BUYERS LIST TABLE -->
        <div class="max-h-[55vh] overflow-y-auto overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="sticky top-0 bg-slate-950 border-b border-slate-800 text-[10px] font-bold text-slate-400 uppercase tracking-widest z-10">
                    <tr>
                        <th class="py-3.5 pl-8 pr-4 whitespace-nowrap">Ref ID</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Attendee</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Ticket Tier</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Paid</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Method</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Status</th>
                        <th class="py-3.5 pl-4 pr-8 whitespace-nowrap">Booked At</th>
                    </tr>
                </thead>
                <tbody id="modalBuyersTableBody" class="divide-y divide-slate-800/60 text-xs">
                    <!-- Populated dynamically via JS -->
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- EVENT DELETION CONFIRMATION MODAL -->
<div id="deleteHostedModal" onclick="if(event.target === this) closeHostedDeleteModal()" class="hidden fixed inset-0 bg-slate-950/75 backdrop-blur-sm z-50 flex items-center justify-center p-4 transition-all duration-300">
    <div onclick="event.stopPropagation()" class="bg-slate-900 border border-slate-700/80 w-full max-w-md rounded-2xl shadow-2xl shadow-black/60 relative overflow-hidden">
        <div class="h-1 w-full bg-gradient-to-r from-rose-500 via-red-500 to-amber-500"></div>

        <div class="p-6 text-center">
            <div class="w-12 h-12 rounded-xl bg-red-500/15 text-red-400 border border-red-500/30 flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </div>
            <h3 class="text-lg font-black text-white mb-1">Delete Event Listing?</h3>
            <p id="deleteHostedEventName" class="text-xs font-bold text-sky-400 mb-2 truncate"></p>
            <p class="text-xs text-slate-300 leading-relaxed">Are you sure you want to remove this event listing? All associated registration and ticket data will be permanently affected.</p>

            <!-- SOLD TICKETS & REFUND WARNING BANNER (Shown dynamically if tickets_sold > 0) -->
            <div id="deleteHostedTicketWarning" class="hidden text-left rounded-xl bg-amber-500/15 border border-amber-500/35 p-3.5 mt-4 space-y-2">
                <div class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-amber-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div class="text-xs text-amber-200 leading-relaxed">
                        <p class="font-extrabold text-amber-300">Active Ticket Purchases Detected</p>
                        <p id="deleteHostedTicketSummary" class="mt-0.5"></p>
                    </div>
                </div>
                <label class="flex items-center gap-2 pt-1.5 border-t border-amber-500/20 text-[11px] font-semibold text-amber-100 cursor-pointer select-none">
                    <input type="checkbox" id="hostedAcknowledgeRefundCheckbox" class="rounded border-amber-400/50 bg-slate-900 text-rose-500 focus:ring-rose-500">
                    <span>I understand all confirmed registrations will be cancelled &amp; queued for refund.</span>
                </label>
            </div>
        </div>
        
        <div class="px-6 py-4 bg-slate-800/60 border-t border-slate-700/70 flex gap-3">
            <button type="button" onclick="closeHostedDeleteModal()" class="w-1/2 bg-slate-800 hover:bg-slate-700 border border-slate-600/70 text-slate-200 font-bold py-2.5 rounded-xl text-xs transition">
                Keep Event
            </button>
            <a id="confirmHostedDeleteBtn" href="#" class="w-1/2 bg-red-600 hover:bg-red-500 text-white font-bold py-2.5 rounded-xl text-xs shadow-lg shadow-red-600/25 transition flex items-center justify-center">
                Yes, Delete
            </a>
        </div>
    </div>
</div>