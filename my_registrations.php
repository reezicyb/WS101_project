<?php
include 'config/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT r.registration_id, r.registration_date, r.status, r.total_amount,
               t.name AS ticket_name, e.title AS event_title, p.payment_method, p.payment_status
        FROM registration r
        JOIN ticket_type t ON r.ticket_type_id = t.ticket_type_id
        JOIN event e ON t.event_id = e.event_id
        LEFT JOIN payment p ON r.registration_id = p.registration_id
        WHERE r.user_id = ?
        ORDER BY r.registration_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- MAIN MY TICKETS SECTION -->
<div class="relative min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 py-12 px-4 sm:px-6 lg:px-8 overflow-hidden">
    
    <!-- BACKGROUND AMBIENT GLOW EFFECTS -->
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/2 right-1/4 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto relative z-10">
        
        <!-- HEADER TITLE & SUMMARY BADGE -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end pb-8 mb-8 border-b border-slate-800/80 gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-400 text-xs font-bold uppercase tracking-widest mb-3">
                    <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                    Personal Dashboard
                </div>
                <h1 class="text-3xl sm:text-4xl font-black text-white tracking-tight">
                    My Ticket Bookings
                </h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-1 max-w-xl">
                    View active event registrations, ticket receipts, payment methods, and manage your bookings.
                </p>
            </div>

            <div class="flex items-center gap-3 bg-slate-900/90 border border-slate-800 p-3 rounded-2xl shadow-xl">
                <div class="w-10 h-10 rounded-xl bg-blue-600/20 text-blue-400 border border-blue-500/30 flex items-center justify-center font-black text-lg">
                    <?php echo $result ? $result->num_rows : 0; ?>
                </div>
                <div class="text-left pr-2">
                    <span class="block text-xs font-bold text-white uppercase tracking-wider">Total Bookings</span>
                    <span class="block text-[10px] text-slate-400 font-medium">Recorded Tickets</span>
                </div>
            </div>
        </div>

        <!-- TABLE CONTAINER -->
        <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl overflow-hidden shadow-2xl shadow-black/50 backdrop-blur-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-950 border-b border-slate-800/90 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                            <th class="p-4 pl-6">Reg ID</th>
                            <th class="p-4">Event Title</th>
                            <th class="p-4">Ticket Category</th>
                            <th class="p-4">Amount Paid</th>
                            <th class="p-4">Payment Method</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Booking Date</th>
                            <th class="p-4 text-center pr-6">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-xs">
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr class="hover:bg-slate-800/40 transition-colors duration-150">
                                    <td class="p-4 pl-6 text-slate-400 font-bold font-mono">
                                        #<?php echo sprintf('%05d', $row['registration_id']); ?>
                                    </td>
                                    <td class="p-4">
                                        <div class="font-extrabold text-white text-sm hover:text-sky-400 transition-colors">
                                            <?php echo htmlspecialchars($row['event_title']); ?>
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-lg bg-slate-950 text-slate-300 border border-slate-800">
                                            <?php echo htmlspecialchars($row['ticket_name']); ?>
                                        </span>
                                    </td>
                                    <td class="p-4 font-black text-sm text-white">
                                        <?php if ($row['total_amount'] == 0): ?>
                                            <span class="text-emerald-400">FREE</span>
                                        <?php else: ?>
                                            ₱<?php echo number_format($row['total_amount'], 2); ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 text-slate-300 font-medium">
                                        <?php 
                                            $method = $row['payment_method'] ?? 'Free Claim';
                                            if ($method === 'FREE_CLAIM' || $method === 'Free Claim') {
                                                echo '<span class="text-emerald-400 font-semibold">Free Claim</span>';
                                            } elseif (strpos($method, 'GCash') !== false) {
                                                echo '<span class="text-sky-400 font-semibold">GCash</span>';
                                            } else {
                                                echo '<span class="text-slate-300 font-semibold">' . htmlspecialchars($method) . '</span>';
                                            }
                                        ?>
                                    </td>
                                    <td class="p-4">
                                        <?php if (strtolower($row['status']) === 'confirmed'): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-[10px] font-extrabold rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 uppercase tracking-wider">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                                CONFIRMED
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-[10px] font-extrabold rounded-xl bg-red-500/10 text-red-400 border border-red-500/30 uppercase tracking-wider">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
                                                CANCELLED
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 text-slate-300 font-medium">
                                        <div><?php echo date('M d, Y', strtotime($row['registration_date'])); ?></div>
                                        <span class="block text-[10px] text-slate-500 font-normal mt-0.5"><?php echo date('h:i A', strtotime($row['registration_date'])); ?></span>
                                    </td>
                                    <td class="p-4 text-center pr-6 whitespace-nowrap">
                                        <?php if (strtolower($row['status']) === 'confirmed'): ?>
                                            <button onclick="confirmCancellation('cancel_registration.php?registration_id=<?php echo $row['registration_id']; ?>')" 
                                                    class="inline-flex items-center gap-1.5 bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white border border-red-500/20 text-xs font-bold px-3.5 py-1.5 rounded-xl transition-all duration-200 shadow-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                <span>Cancel Booking</span>
                                            </button>
                                        <?php else: ?>
                                            <span class="text-[10px] font-extrabold text-slate-600 uppercase tracking-widest">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="p-16 text-center text-slate-400 text-xs">
                                    <div class="w-12 h-12 rounded-2xl bg-slate-950 text-slate-600 border border-slate-800 flex items-center justify-center mx-auto mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                                    </div>
                                    <p class="font-bold text-white text-sm mb-1">No Active Bookings</p>
                                    <p class="text-slate-500 mb-4">You haven't reserved any event tickets yet.</p>
                                    <a href="index.php" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-bold px-4 py-2.5 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/20 transition-all duration-200">
                                        <span>Browse Upcoming Events</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- CANCELLATION CONFIRMATION MODAL -->
<div id="cancelModal" class="hidden fixed inset-0 bg-slate-950/80 backdrop-blur-md z-50 flex items-center justify-center p-4 transition-all duration-300">
    <div class="bg-slate-900 border border-slate-800 w-full max-w-sm p-6 rounded-2xl shadow-2xl shadow-black relative text-center">
        <div class="w-12 h-12 rounded-xl bg-red-500/10 text-red-400 border border-red-500/20 flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <h3 class="text-lg font-black text-white mb-1">Cancel Registration?</h3>
        <p class="text-xs text-slate-400 mb-6">Are you sure you want to cancel this ticket booking? This action cannot be reversed.</p>
        
        <div class="flex gap-3">
            <button onclick="closeCancelModal()" class="w-1/2 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold py-2.5 rounded-xl text-xs transition">
                Keep Booking
            </button>
            <a id="confirmCancelBtn" href="#" class="w-1/2 bg-red-600 hover:bg-red-500 text-white font-bold py-2.5 rounded-xl text-xs shadow-lg shadow-red-600/25 transition flex items-center justify-center">
                Yes, Cancel
            </a>
        </div>
    </div>
</div>

<script src="assets/js/main.js"></script>

<?php include 'includes/footer.php'; ?>