<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// RESTRICT ACCESS: Render sidebar ONLY if user is logged in as an admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    return;
}

$current_page = basename($_SERVER['PHP_SELF']);

function getNavLinkClass($page, $current) {
    $base = "flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 group ";
    if ($page === $current) {
        return $base . "bg-blue-600 text-white font-semibold shadow-sm shadow-blue-500/20";
    }
    return $base . "text-slate-400 hover:text-slate-100 hover:bg-slate-800/70";
}
?>

<!-- DESKTOP SPACER (reserves 16rem / 256px width in flex layout so main content never slides underneath) -->
<div class="hidden lg:block w-64 flex-shrink-0"></div>

<aside style="top: 80px; height: calc(100vh - 80px);"
       class="w-full lg:w-64 lg:fixed lg:left-0 bg-slate-950 text-slate-100 p-5 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-slate-800/80 overflow-y-auto select-none z-30">
    <div>
        <!-- SIDEBAR BRAND / BADGE HEADER -->
        <div class="pb-5 mb-6 border-b border-slate-800/60 flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-sky-400 uppercase tracking-widest block mb-0.5">Management Portal</span>
                <h3 class="text-base font-bold text-white tracking-tight flex items-center gap-2">
                    Admin Control Center
                </h3>
            </div>
            <span class="h-2 w-2 rounded-full bg-emerald-500 ring-4 ring-emerald-500/20" title="Active Console"></span>
        </div>

        <!-- NAVIGATION LINKS WITH SVG ICONS -->
        <nav class="flex flex-col space-y-1.5">
            
            <!-- Host New Event Link -->
            <a href="create_event.php" class="<?php echo getNavLinkClass('create_event.php', $current_page); ?>">
                <svg class="w-5 h-5 transition-transform duration-150 group-hover:scale-110 <?php echo ($current_page === 'create_event.php') ? 'text-white' : 'text-slate-400 group-hover:text-slate-200'; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Host New Event</span>
            </a>

            <!-- Dashboard Link -->
            <a href="admin_dashboard.php" class="<?php echo getNavLinkClass('admin_dashboard.php', $current_page); ?>">
                <svg class="w-5 h-5 transition-transform duration-150 group-hover:scale-110 <?php echo ($current_page === 'admin_dashboard.php') ? 'text-white' : 'text-slate-400 group-hover:text-slate-200'; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                </svg>
                <span>Admin Dashboard</span>
            </a>
            
            <!-- Venues Link -->
            <a href="manage_venues.php" class="<?php echo getNavLinkClass('manage_venues.php', $current_page); ?>">
                <svg class="w-5 h-5 transition-transform duration-150 group-hover:scale-110 <?php echo ($current_page === 'manage_venues.php') ? 'text-white' : 'text-slate-400 group-hover:text-slate-200'; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                </svg>
                <span>Venues Management</span>
            </a>
            
            <!-- User Accounts Link -->
            <a href="manage_users.php" class="<?php echo getNavLinkClass('manage_users.php', $current_page); ?>">
                <svg class="w-5 h-5 transition-transform duration-150 group-hover:scale-110 <?php echo ($current_page === 'manage_users.php') ? 'text-white' : 'text-slate-400 group-hover:text-slate-200'; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
                <span>User Accounts</span>
            </a>

        </nav>
    </div>

    <!-- BOTTOM PROFILE CARD -->
    <div class="pt-4 border-t border-slate-800/80">
        <div class="flex items-center gap-3 p-2.5 bg-slate-900/80 border border-slate-800/60 rounded-xl">
            <div class="w-9 h-9 rounded-lg bg-blue-600/20 text-blue-400 border border-blue-500/30 flex items-center justify-center font-bold text-sm flex-shrink-0">
                <?php echo strtoupper(substr($_SESSION['first_name'] ?? 'A', 0, 1)); ?>
            </div>
            <div class="overflow-hidden">
                <p class="text-xs font-semibold text-slate-100 truncate">
                    <?php echo htmlspecialchars($_SESSION['first_name'] ?? 'Admin'); ?>
                </p>
                <p class="text-[10px] text-slate-400 uppercase tracking-wider font-semibold">
                    Administrator
                </p>
            </div>
        </div>
    </div>
</aside>