<!-- HIGH-IMPACT FOOTER -->
    <footer class="border-t border-slate-800/80 bg-slate-950/95 text-slate-400 text-xs py-10 px-6 backdrop-blur-xl relative z-10">
        <!-- TOP GRADIENT ACCENT LINE -->
        <div class="absolute top-0 left-0 right-0 h-[1px] bg-gradient-to-r from-transparent via-sky-500/50 to-transparent"></div>

        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
            
            <!-- BRAND & COPYRIGHT -->
            <div class="flex flex-col items-center md:items-start gap-1">
                <a href="index.php" class="flex items-center gap-2 group">
                    <span class="text-base font-black tracking-tight text-white transition">
                        EVENT<span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 to-blue-500">PULSE</span>
                    </span>
                    <span class="text-[9px] font-extrabold uppercase bg-sky-500/10 text-sky-400 border border-sky-500/20 px-2 py-0.5 rounded-md">Management Suite</span>
                </a>
                <p class="text-[11px] text-slate-500 font-medium mt-1">
                    &copy; <?php echo date('Y'); ?> EventPulse Management Suite. Davao &amp; Manila Event Portal.
                </p>
            </div>

            <!-- QUICK NAVIGATION LINKS -->
            <div class="flex flex-wrap items-center justify-center gap-6 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                <a href="index.php" class="hover:text-sky-400 transition">Browse Events</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="my_tickets.php" class="hover:text-sky-400 transition">My Tickets</a>
                    <a href="host_event.php" class="hover:text-sky-400 transition">Host an Event</a>
                <?php else: ?>
                    <a href="index.php?show_login=1" class="hover:text-sky-400 transition">Sign In</a>
                    <a href="forgot_password.php" class="hover:text-sky-400 transition">Account Recovery</a>
                <?php endif; ?>
            </div>

        </div>
    </footer>

</body>
</html>