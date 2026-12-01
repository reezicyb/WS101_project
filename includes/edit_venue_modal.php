<!-- includes/edit_venue_modal.php -->
<div id="editVenueModal" class="hidden fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-md flex items-center justify-center p-4">
    <div onclick="event.stopPropagation()" class="relative w-full max-w-lg rounded-2xl bg-slate-900/95 border border-slate-800 shadow-2xl shadow-black/80 overflow-hidden">
        
        <div class="h-1 bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-500"></div>

        <!-- HEADER -->
        <div class="px-6 py-4 border-b border-slate-800/80 flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold text-white">Edit Venue Status &amp; Pin Location</h3>
                <p class="text-[11px] text-slate-400">Venue name and street address are locked to preserve historical records.</p>
            </div>
            <button type="button" onclick="closeModal('editVenueModal')" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- EDIT FORM -->
        <form method="POST" action="manage_venues.php" class="p-6 space-y-4">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" id="editVenueId" name="venue_id" value="">

            <!-- LOCKED VENUE NAME & ADDRESS -->
            <div class="grid grid-cols-1 gap-3 p-3.5 rounded-xl bg-slate-950/70 border border-slate-800/80">
                <div>
                    <label class="flex items-center justify-between text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">
                        <span>Venue Name</span>
                        <span class="text-[9px] text-slate-500 font-semibold">🔒 Read-only</span>
                    </label>
                    <input type="text" id="editVenueName" readonly disabled
                           class="w-full px-3.5 py-2 bg-slate-900/80 border border-slate-800 rounded-lg text-xs text-slate-400 font-bold cursor-not-allowed">
                </div>
                <div>
                    <label class="flex items-center justify-between text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">
                        <span>Street Address</span>
                        <span class="text-[9px] text-slate-500 font-semibold">🔒 Read-only</span>
                    </label>
                    <input type="text" id="editVenueAddress" readonly disabled
                           class="w-full px-3.5 py-2 bg-slate-900/80 border border-slate-800 rounded-lg text-xs text-slate-400 cursor-not-allowed">
                </div>
            </div>

            <!-- STATUS, CAPACITY & CONTACT -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div>
                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Venue Status</label>
                    <select id="editVenueStatus" name="is_active" class="w-full px-3 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white font-semibold focus:outline-none focus:border-sky-400">
                        <option value="1">Active (Available)</option>
                        <option value="0">Under Maintenance / Inactive</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Capacity (Seats)</label>
                    <input type="number" id="editVenueCapacity" name="capacity" min="1" required
                           class="w-full px-3 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white font-mono font-bold focus:outline-none focus:border-sky-400">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1.5">Contact Number</label>
                    <input type="text" id="editVenueContact" name="contact_number" placeholder="Optional"
                           class="w-full px-3 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-sky-400">
                </div>
            </div>

            <!-- EXACT GPS PIN COORDINATES -->
            <div class="p-3.5 bg-slate-950/80 border border-slate-800 rounded-xl space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-sky-400">📍 Exact GPS Pin Coordinates</span>
                    <span class="text-[10px] text-slate-500">Leave blank to use Venue Name + Address</span>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Latitude</label>
                        <input type="text" id="editVenueLat" name="latitude" placeholder="e.g. 7.07706"
                               class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white font-mono focus:outline-none focus:border-sky-400">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Longitude</label>
                        <input type="text" id="editVenueLng" name="longitude" placeholder="e.g. 125.61619"
                               class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-xs text-white font-mono focus:outline-none focus:border-sky-400">
                    </div>
                </div>

                <!-- LIVE MODAL MAP PIN PREVIEW -->
                <div class="w-full h-36 rounded-lg overflow-hidden border border-slate-800 bg-slate-900">
                    <iframe id="editVenueMapPreview"
                            class="w-full h-full border-0"
                            style="filter: invert(90%) hue-rotate(180deg) contrast(95%);"
                            loading="lazy"
                            src=""></iframe>
                </div>
            </div>

            <div class="pt-2 border-t border-slate-800/80 flex items-center justify-between gap-2.5">
                <button type="button" id="modalSwitchToDeleteBtn"
                        class="px-3.5 py-2.5 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/30 text-xs font-bold text-rose-400 transition">
                    Delete Venue
                </button>
                <div class="flex items-center gap-2.5">
                    <button type="button" onclick="closeModal('editVenueModal')" class="px-4 py-2.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 text-xs font-bold text-slate-300 transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-xs font-bold text-white shadow-lg shadow-blue-600/25 transition">
                        Save Venue Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>