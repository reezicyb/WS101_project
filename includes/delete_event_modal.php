<!-- includes/delete_event_modal.php -->
<div id="deleteModal" class="hidden fixed inset-0 bg-slate-950/80 backdrop-blur-md z-50 flex items-center justify-center p-4">
    <div onclick="event.stopPropagation()" class="bg-slate-900 border border-slate-800 w-full max-w-sm p-6 rounded-2xl shadow-2xl shadow-black relative text-center">
        <div class="w-12 h-12 rounded-xl bg-red-500/10 text-red-400 border border-red-500/20 flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        </div>
        <h3 class="text-lg font-black text-white mb-1">Delete Event</h3>
        <p class="text-xs text-slate-400 mb-6">
            Are you sure you want to permanently delete <span id="deleteEventTitle" class="text-white font-bold">this event record</span>?
        </p>
        <div class="flex gap-3">
            <button type="button" onclick="closeDeleteModal()" class="w-1/2 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold py-2.5 rounded-xl text-xs transition">Cancel</button>
            <a id="confirmDeleteBtn" href="#" class="w-1/2 bg-red-600 hover:bg-red-500 text-white font-bold py-2.5 rounded-xl text-xs shadow-lg shadow-red-600/25 transition flex items-center justify-center">Delete</a>
        </div>
    </div>
</div>