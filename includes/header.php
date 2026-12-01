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

$full_name  = trim(($_SESSION['first_name'] ?? '') . ' ' . ($_SESSION['last_name'] ?? ''));
$first_name = $_SESSION['first_name'] ?? 'User';
$avatar_ini = strtoupper(substr($first_name, 0, 1));
$is_admin   = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title ?? 'EventPulse — Premier Event Management Portal'); ?></title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Plus Jakarta Sans, Inter & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        display: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        h1, h2, h3, .font-black {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            letter-spacing: -0.02em;
        }
        .font-mono {
            font-family: 'JetBrains Mono', monospace;
            font-variant-numeric: tabular-nums;
        }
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
                    <a href="my_registration.php" class="<?php echo getHeaderLinkClass('my_registration.php', $current_page); ?>">
                        My Tickets
                    </a>
                    <a href="my_hosted_events.php" class="<?php echo getHeaderLinkClass('my_hosted_events.php', $current_page); ?>">
                        My Hosted Events
                    </a>

                    <!-- HOST NEW EVENT BUTTON (EXCLUSIVELY FOR STANDARD USERS) -->
                    <?php if (!$is_admin): ?>
                        <a href="create_event.php" class="<?php echo ($current_page === 'create_event.php') ? 'flex items-center gap-1.5 bg-sky-500 text-slate-950 font-black px-3.5 py-2 rounded-xl text-xs shadow-lg shadow-sky-500/25 transition-all duration-200' : 'flex items-center gap-1.5 bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white px-3.5 py-2 rounded-xl text-xs font-bold shadow-lg shadow-blue-600/20 transition-all duration-200 hover:-translate-y-0.5'; ?>">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Host Event</span>
                        </a>
                    <?php endif; ?>

                    <!-- ADMIN PORTAL ACCESS BADGE -->
                    <?php if ($is_admin): ?>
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

                    <!-- COMPACT USER PROFILE DROPDOWN -->
                    <div class="relative" id="userProfileDropdownWrapper">
                        <button type="button"
                                id="userProfileDropdownBtn"
                                onclick="toggleUserProfileDropdown(event)"
                                aria-expanded="false"
                                class="flex items-center gap-2.5 bg-slate-900/90 hover:bg-slate-800/90 border border-slate-800/80 hover:border-slate-700 px-3 py-1.5 rounded-xl transition duration-200">
                            <div class="w-7 h-7 rounded-lg bg-gradient-to-tr from-sky-600/30 to-blue-600/30 text-sky-300 border border-sky-500/30 flex items-center justify-center font-extrabold text-xs shadow-inner">
                                <?php echo $avatar_ini; ?>
                            </div>
                            <span class="text-xs font-bold text-slate-100 max-w-[120px] truncate">
                                <?php echo htmlspecialchars($first_name); ?>
                            </span>
                            <svg id="userProfileChevron" class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- DROPDOWN MENU -->
                        <div id="userProfileDropdownMenu"
                             class="hidden absolute right-0 mt-2.5 w-64 rounded-2xl bg-slate-900/95 backdrop-blur-xl border border-slate-800 shadow-2xl shadow-black/70 py-2 z-50">
                            
                            <!-- ACCOUNT IDENTITY HEADER -->
                            <div class="px-4 py-3 border-b border-slate-800/80">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-extrabold text-white truncate">
                                        <?php echo htmlspecialchars($full_name); ?>
                                    </p>
                                    <?php if ($is_admin): ?>
                                        <span class="shrink-0 text-[9px] font-extrabold text-red-400 bg-red-500/10 border border-red-500/25 px-2 py-0.5 rounded-md uppercase tracking-wider">Administrator</span>
                                    <?php else: ?>
                                        <span class="shrink-0 text-[9px] font-extrabold text-emerald-400 bg-emerald-500/10 border border-emerald-500/25 px-2 py-0.5 rounded-md uppercase tracking-wider">User</span>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($_SESSION['email'])): ?>
                                    <p class="text-[11px] text-slate-400 truncate mt-1">
                                        <?php echo htmlspecialchars($_SESSION['email']); ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <!-- ACCOUNT & SECURITY MODAL TRIGGERS -->
                            <div class="py-1.5 px-2 space-y-0.5">
                                <button type="button"
                                        onclick="openAccountModal('profileModal');"
                                        class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:text-white hover:bg-slate-800/80 transition">
                                    <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    Account Settings
                                </button>

                                <button type="button"
                                        onclick="openAccountModal('changePasswordModal');"
                                        class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:text-white hover:bg-slate-800/80 transition">
                                    <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    Security &amp; Password
                                </button>

                                <?php if ($is_admin): ?>
                                    <a href="manage_venues.php" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-sky-400 hover:text-white hover:bg-slate-800/80 transition">
                                        <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        Manage Venues
                                    </a>
                                <?php endif; ?>
                            </div>

                            <!-- SIGN OUT -->
                            <div class="pt-1.5 mt-1 border-t border-slate-800/80 px-2">
                                <button type="button"
                                        onclick="closeUserProfileDropdown(); openModal('logoutModal');"
                                        class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-red-400 hover:text-red-300 hover:bg-red-500/10 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Sign Out
                                </button>
                            </div>
                        </div>
                    </div>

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
    <?php include 'includes/profile_modal.php'; ?>
    <?php include 'includes/change_password_modal.php'; ?>

    <!-- GLOBAL INTERACTION SCRIPT -->
    <script src="assets/js/main.js?v=15"></script>