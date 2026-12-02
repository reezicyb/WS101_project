<!-- includes/edit_venue_modal.php -->
<div id="editVenueModal" onclick="closeModal('editVenueModal')" class="hidden fixed inset-0 z-50 bg-slate-950/75 backdrop-blur-sm flex items-center justify-center p-4">
    <div onclick="event.stopPropagation()" class="relative w-full max-w-lg rounded-2xl bg-slate-900 border border-slate-700/80 shadow-2xl shadow-black/60 overflow-hidden">

        <div class="h-1 w-full bg-gradient-to-r from-emerald-400 via-sky-500 to-blue-600"></div>

        <!-- HEADER -->
        <div class="px-6 py-4 bg-slate-800/60 border-b border-slate-700/70 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-sky-500/15 border border-sky-400/30 text-sky-300 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-black text-white tracking-tight">Edit Venue Status &amp; Pin Location</h3>
                    <p class="text-[11px] text-slate-300">Name and street address are locked to preserve historical records.</p>
                </div>
            </div>
            <button type="button" onclick="closeModal('editVenueModal')" class="p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-slate-700/70 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- EDIT FORM -->
        <form method="POST" action="manage_venues.php">
            <div class="p-6 space-y-4">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" id="editVenueId" name="venue_id" value="">

                <!-- LOCKED VENUE NAME & ADDRESS -->
                <div class="grid grid-cols-1 gap-3 p-3.5 rounded-xl bg-slate-800/50 border border-slate-700/70">
                    <div>
                        <label class="flex items-center justify-between text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">
                            <span>Venue Name</span>
                            <span class="inline-flex items-center gap-1 text-[9px] text-slate-400 font-semibold">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                Read-only
                            </span>
                        </label>
                        <input type="text" id="editVenueName" readonly disabled
                               class="w-full px-3.5 py-2 bg-slate-900/90 border border-slate-700 rounded-lg text-xs text-slate-300 font-bold cursor-not-allowed">
                    </div>
                    <div>
                        <label class="flex items-center justify-between text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">
                            <span>Street Address</span>
                            <span class="inline-flex items-center gap-1 text-[9px] text-slate-400 font-semibold">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                Read-only
                            </span>
                        </label>
                        <input type="text" id="editVenueAddress" readonly disabled
                               class="w-full px-3.5 py-2 bg-slate-900/90 border border-slate-700 rounded-lg text-xs text-slate-300 cursor-not-allowed">
                    </div>
                </div>

                <!-- STATUS, CAPACITY & CONTACT -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Venue Status</label>
                        <select id="editVenueStatus" name="is_active" class="w-full px-3 py-2.5 bg-slate-800 border border-slate-600/80 rounded-xl text-xs text-white font-semibold focus:outline-none focus:border-sky-400 transition">
                            <option value="1">Active (Available)</option>
                            <option value="0">Maintenance / Inactive</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Capacity (Seats)</label>
                        <input type="number" id="editVenueCapacity" name="capacity" min="1" required
                               class="w-full px-3 py-2.5 bg-slate-800 border border-slate-600/80 rounded-xl text-xs text-white font-mono font-bold focus:outline-none focus:border-sky-400 transition">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Contact Number</label>
                        <input type="text" id="editVenueContact" name="contact_number" placeholder="Optional"
                               class="w-full px-3 py-2.5 bg-slate-800 border border-slate-600/80 rounded-xl text-xs text-white placeholder-slate-400 focus:outline-none focus:border-sky-400 transition">
                    </div>
                </div>

                <!-- EXACT GPS PIN COORDINATES -->
                <div class="p-3.5 bg-slate-800/50 border border-slate-700/70 rounded-xl space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-300">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Exact GPS Pin Coordinates</span>
                        </span>
                        <span class="text-[10px] text-slate-400">Leave blank to auto-geocode</span>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">Latitude</label>
                            <input type="text" id="editVenueLat" name="latitude" placeholder="e.g. 7.07706"
                                   class="w-full px-3 py-2 bg-slate-900 border border-slate-600/80 rounded-lg text-xs text-white font-mono placeholder-slate-500 focus:outline-none focus:border-sky-400 transition">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">Longitude</label>
                            <input type="text" id="editVenueLng" name="longitude" placeholder="e.g. 125.61619"
                                   class="w-full px-3 py-2 bg-slate-900 border border-slate-600/80 rounded-lg text-xs text-white font-mono placeholder-slate-500 focus:outline-none focus:border-sky-400 transition">
                        </div>
                    </div>

                    <!-- LIVE MODAL MAP PIN PREVIEW -->
                    <div class="w-full h-36 rounded-lg overflow-hidden border border-slate-700 bg-slate-900">
                        <iframe id="editVenueMapPreview"
                                class="w-full h-full border-0"
                                style="filter: invert(90%) hue-rotate(180deg) contrast(95%);"
                                loading="lazy"
                                src=""></iframe>
                    </div>
                </div>
            </div>

            <!-- FOOTER BAR -->
            <div class="px-6 py-4 bg-slate-800/60 border-t border-slate-700/70 flex items-center justify-between gap-2.5">
                <button type="button" id="modalSwitchToDeleteBtn"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 border border-rose-500/35 text-xs font-bold text-rose-300 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Delete Venue</span>
                </button>
                <div class="flex items-center gap-2.5">
                    <button type="button" onclick="closeModal('editVenueModal')" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-600/70 text-xs font-bold text-slate-200 transition">
                        Cancel
                    </button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-xs font-bold text-white shadow-lg shadow-blue-600/25 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Save Changes</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>