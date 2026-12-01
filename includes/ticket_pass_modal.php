<?php
// includes/ticket_pass_modal.php — Digital Ticket Pass Modal
?>

<div id="ticketPassModal" onclick="if(event.target === this) closeTicketPassModal()" class="hidden fixed inset-0 bg-slate-950/85 backdrop-blur-md z-50 flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-slate-900 border border-slate-800 w-full max-w-lg rounded-2xl shadow-2xl shadow-black overflow-hidden my-8">
        
        <!-- TOP BAR -->
        <div class="p-5 sm:px-6 border-b border-slate-800 flex items-center justify-between bg-slate-950/70">
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-400 text-[10px] font-extrabold uppercase tracking-widest">
                    EventPulse Digital Pass
                </span>
                <span id="passStatusBadge" class="px-2.5 py-0.5 rounded-md text-[10px] font-extrabold uppercase tracking-wider">
                    CONFIRMED
                </span>
            </div>

            <button type="button" onclick="closeTicketPassModal()" class="p-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition" aria-label="Close pass modal">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- PASS BODY -->
        <div class="p-6 sm:px-7 space-y-5">
            <div>
                <h2 id="passEventTitle" class="text-xl sm:text-2xl font-black text-white tracking-tight">Event Title</h2>
                <p id="passEventMeta" class="text-xs text-slate-400 mt-1">Venue · Date & Time</p>
            </div>

            <div class="bg-slate-950/90 border border-slate-800 rounded-2xl p-4 sm:p-5 space-y-3 text-xs">
                <div class="flex items-center justify-between pb-3 border-b border-slate-800/80">
                    <span class="text-slate-400 font-semibold">Reference Number</span>
                    <button type="button" id="passRefCopyBtn" onclick="copyPassRefCode(this)" title="Click to copy reference number"
                            class="px-3 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 border border-slate-800 font-mono font-black text-sm text-sky-400 transition">
                        #000000
                    </button>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-slate-400 font-semibold">Ticket Category</span>
                    <span id="passTierLabel" class="px-2.5 py-1 rounded-lg bg-slate-900 border border-slate-800 text-white font-bold">VIP</span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-slate-400 font-semibold">Payment Method</span>
                    <span id="passPaymentMethod" class="text-slate-200 font-semibold">GCash</span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-slate-400 font-semibold">Booked On</span>
                    <span id="passBookedAt" class="text-slate-300 font-medium">Nov 10, 2026 · 03:23 PM</span>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-slate-800/80">
                    <span class="text-slate-400 font-semibold">Amount Paid</span>
                    <span id="passAmountPaid" class="font-mono font-black text-base text-emerald-400">FREE</span>
                </div>
            </div>

            <!-- MODAL ACTIONS -->
            <div class="flex flex-col sm:flex-row gap-3 pt-1">
                <button type="button" onclick="window.print()" class="flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-bold py-3 px-4 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/25 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Print / Save Pass</span>
                </button>
                <button type="button" onclick="closeTicketPassModal()" class="px-5 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold uppercase tracking-wider transition">
                    Close
                </button>
            </div>
        </div>

    </div>
</div>