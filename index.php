<?php
include 'config/db.php';
include 'includes/header.php';

// AUTO-ARCHIVE: Mark past events as archived dynamically
$conn->query("UPDATE event SET is_archived = 1 WHERE date_time < NOW() AND is_archived = 0");

// READ: Select active, upcoming events only
$query = "SELECT e.*, v.name AS venue_name, v.address 
          FROM event e 
          JOIN venue v ON e.venue_id = v.venue_id 
          WHERE e.is_archived = 0 AND e.date_time >= NOW()
          ORDER BY e.date_time ASC";
$result = $conn->query($query);
?>

<!-- MAIN HERO & EVENT DISCOVERY CONTAINER -->
<div class="relative overflow-hidden bg-slate-950 text-slate-100 min-h-screen pb-20">
    
    <!-- BACKGROUND AMBIENT GLOW EFFECTS -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/3 right-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 relative z-10">
        
        <!-- HERO BANNER SECTION -->
        <div class="mb-14 text-center sm:text-left flex flex-col sm:flex-row justify-between items-start sm:items-end pb-8 border-b border-slate-800/80 gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-400 text-xs font-bold uppercase tracking-widest mb-3">
                    <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                    Live Academic & Tech Events
                </div>
                <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight">
                    Discover & Reserve <br class="hidden sm:inline"/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 via-blue-500 to-indigo-400">
                        Upcoming Experiences
                    </span>
                </h1>
                <p class="text-sm sm:text-base text-slate-400 mt-2 max-w-2xl font-normal">
                    Secure your seats for university symposiums, industry summits, and workshops with instant ticket confirmation.
                </p>
            </div>

            <div class="flex items-center gap-3 bg-slate-900/90 border border-slate-800 p-3 rounded-2xl shadow-xl">
                <div class="w-10 h-10 rounded-xl bg-blue-600/20 text-blue-400 border border-blue-500/30 flex items-center justify-center font-black text-lg">
                    <?php echo $result ? $result->num_rows : 0; ?>
                </div>
                <div class="text-left pr-2">
                    <span class="block text-xs font-bold text-white uppercase tracking-wider">Active Events</span>
                    <span class="block text-[10px] text-slate-400 font-medium">Ready for Booking</span>
                </div>
            </div>
        </div>

        <!-- EVENT CARDS GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <?php include 'includes/event_card.php'; ?>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-span-full p-16 text-center bg-slate-900/50 border border-slate-800 rounded-2xl">
                    <p class="text-slate-400 font-semibold text-sm">No upcoming events scheduled at this time.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<script src="assets/js/main.js"></script>

<?php include 'includes/footer.php'; ?>