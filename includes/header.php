<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);

function getHeaderLinkClass($page, $current_page) {
    $base = "px-3.5 py-2 rounded-xl text-sm font-semibold transition-all duration-200 ";
    if ($page === $current_page) {
        return $base . "bg-slate-900 text-sky-400 border border-sky-500/30 shadow-md shadow-sky-500/10 font-bold";
    }
    return $base . "text-slate-300 hover:text-white hover:bg-slate-900/60";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPulse — Premier Event Management Portal</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-sky-500 selection:text-white">

    <!-- HIGH-IMPACT NAVIGATION HEADER -->
    <header class="bg-slate-950/90 backdrop-blur-xl border-b border-slate-800/80 sticky top-0 z-50 shadow-2xl shadow-black/40">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            
            <!-- BRANDING & LOGO -->
            <a href="index.php" class="group flex items-center gap-3 transition">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-sky-600 via-blue-600 to-indigo-500 flex items-center justify-center shadow-lg shadow-sky-500/20 group-hover:shadow-sky-500/40 group-hover:scale-105 transition-all duration-300">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div class="flex flex-col">
                    <span class="text-xl font-black tracking-tight text-white group-hover:text-slate-100 transition">
                        EVENT<span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 to-blue-500">PULSE</span>
                    </span>
                    <span class="text-[9px] font-semibold text-slate-400 tracking-widest uppercase -mt-1">Management Suite</span>
                </div>
            </a>

            <!-- NAV LINKS -->
            <nav class="flex items-center gap-2 sm:gap-3">
                <a href="index.php" class="<?php echo getHeaderLinkClass('index.php', $current_page); ?>">
                    Browse Events
                </a>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="my_registrations.php" class="<?php echo getHeaderLinkClass('my_registrations.php', $current_page); ?>">
                        My Tickets
                    </a>
                    <a href="my_hosted_events.php" class="<?php echo getHeaderLinkClass('my_hosted_events.php', $current_page); ?>">
                        My Hosted Events
                    </a>

                    <!-- HOST NEW EVENT BUTTON (EXCLUSIVELY FOR STANDARD USERS) -->
                    <?php if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'): ?>
                        <a href="create_event.php" class="<?php echo ($current_page === 'create_event.php') ? 'flex items-center gap-1.5 bg-sky-500 text-slate-950 font-black px-3.5 py-2 rounded-xl text-xs shadow-lg shadow-sky-500/25 transition-all duration-200' : 'flex items-center gap-1.5 bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white px-3.5 py-2 rounded-xl text-xs font-bold shadow-lg shadow-blue-600/20 transition-all duration-200 hover:-translate-y-0.5'; ?>">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Host Event</span>
                        </a>
                    <?php endif; ?>

                    <!-- ADMIN PORTAL ACCESS BADGE -->
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <a href="admin_dashboard.php" class="relative group overflow-hidden rounded-xl p-[1px] font-bold text-xs shadow-lg shadow-sky-500/10 hover:shadow-sky-500/25 transition-all duration-300">
                            <span class="absolute inset-0 bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-600 group-hover:opacity-100 transition"></span>
                            <span class="relative flex items-center gap-2 bg-slate-950 px-4 py-2 rounded-[11px] <?php echo ($current_page === 'admin_dashboard.php' || $current_page === 'manage_venues.php' || $current_page === 'manage_users.php') ? 'text-white bg-slate-900 border border-sky-500/40' : 'text-sky-400 group-hover:text-white'; ?> transition duration-300">
                                <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                                Admin Console
                                <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                            </span>
                        </a>
                    <?php endif; ?>

                    <div class="h-5 w-[1px] bg-slate-800/80 mx-1"></div>

                    <!-- USER PROFILE PIP -->
                    <div class="flex items-center gap-3 bg-slate-900/90 border border-slate-800/80 px-3.5 py-1.5 rounded-xl">
                        <div class="w-7 h-7 rounded-lg bg-gradient-to-tr from-slate-800 to-slate-700 text-slate-200 border border-slate-700/50 flex items-center justify-center font-bold text-xs shadow-inner">
                            <?php echo strtoupper(substr($_SESSION['first_name'] ?? 'U', 0, 1)); ?>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs font-bold text-slate-100 leading-tight">
                                <?php echo htmlspecialchars(trim(($_SESSION['first_name'] ?? '') . ' ' . ($_SESSION['last_name'] ?? ''))); ?>
                            </span>
                            <?php if (isset($_SESSION['role'])): ?>
                                <?php if ($_SESSION['role'] === 'admin'): ?>
                                    <span class="text-[9px] font-extrabold text-red-400 uppercase tracking-wider">Administrator</span>
                                <?php else: ?>
                                    <span class="text-[9px] font-extrabold text-emerald-400 uppercase tracking-wider">User</span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- LOGOUT TRIGGER -->
                    <button type="button" onclick="openModal('logoutModal')" class="p-2 text-slate-400 hover:text-red-400 hover:bg-red-500/10 rounded-xl transition duration-200" title="Sign Out">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>

                <?php else: ?>
                    <button onclick="openModal('loginModal')" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-900 transition duration-200">
                        Sign In
                    </button>
                    <button onclick="openModal('signupModal')" class="bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-lg shadow-blue-600/25 hover:shadow-blue-600/40 transition-all duration-200 transform hover:-translate-y-0.5">
                        Create Account
                    </button>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <!-- INCLUDED MODAL COMPONENTS -->  
    <?php include 'includes/login_modal.php'; ?>
    <?php include 'includes/signup_modal.php'; ?>
    <?php include 'includes/logout_modal.php'; ?>
    <?php include 'includes/event_details_modal.php'; ?>

    <!-- GLOBAL INTERACTION SCRIPT -->
    <script src="assets/js/main.js"></script>