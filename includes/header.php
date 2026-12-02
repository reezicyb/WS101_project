<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$current_page = basename($_SERVER['PHP_SELF']);
$is_logged_in = isset($_SESSION['user_id']);
$is_admin     = (($_SESSION['role'] ?? '') === 'admin');
$first_name   = $_SESSION['first_name'] ?? 'User';
$full_name    = trim($first_name . ' ' . ($_SESSION['last_name'] ?? ''));
$avatar_ini   = strtoupper(substr($first_name, 0, 1));

function navPillClass(bool $active, bool $mobile = false): string {
    $base = $mobile
        ? 'flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs transition-colors duration-150 '
        : 'flex items-center gap-2 px-3.5 py-1.5 rounded-lg text-xs transition-colors duration-150 group ';
    return $base . ($active
        ? 'bg-gradient-to-b from-sky-500 to-blue-600 border-t border-white/25 text-white font-bold shadow-[0_2px_0_#1e40af,0_6px_14px_rgba(37,99,235,0.28)]'
        : ($mobile ? 'text-slate-300 hover:text-white hover:bg-slate-900 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800/60 font-semibold'));
}

$nav_items = $is_logged_in ? [
    ['id' => 'nav-home',    'label' => 'Browse Events',    'href' => 'index.php',            'active' => $current_page === 'index.php',            'icon' => 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z'],
    ['id' => 'nav-tickets', 'label' => 'My Tickets',       'href' => 'my_registration.php',  'active' => $current_page === 'my_registration.php',  'icon' => 'M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z'],
    ['id' => 'nav-hosted',  'label' => 'My Hosted Events', 'href' => 'my_hosted_events.php', 'active' => $current_page === 'my_hosted_events.php', 'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5'],
] : [
    ['id' => 'guest-nav-home',   'label' => 'Home',           'href' => 'index.php#top',                   'active' => $current_page === 'index.php', 'icon' => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
    ['id' => 'guest-nav-events', 'label' => 'Explore Events', 'href' => 'index.php#discoverEventsSection', 'active' => false,                         'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5'],
    ['id' => 'guest-nav-host',   'label' => 'Host an Event',  'onclick' => "openModal('loginModal')",       'active' => false,                         'icon' => 'M12 4.5v15m7.5-7.5h-15'],
];
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title ?? 'EventPulse — Event Management System'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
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
        body { font-family: 'Inter', system-ui, sans-serif; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }
        h1, h2, h3, .font-black { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; letter-spacing: -0.02em; }
        .font-mono { font-family: 'JetBrains Mono', monospace; font-variant-numeric: tabular-nums; }
    </style>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body id="top" class="bg-slate-950 text-slate-100 font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-sky-500 selection:text-white">

    <!-- HIGH-IMPACT NAVIGATION HEADER -->
    <header class="bg-slate-950/90 backdrop-blur-xl border-b border-slate-800/80 sticky top-0 z-50 shadow-2xl shadow-black/40">
        <div class="h-[1px] bg-gradient-to-r from-transparent via-sky-500/40 to-transparent"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-18 py-3.5 flex justify-between items-center gap-4">
            <!-- BRANDING & LOGO -->
            <a href="index.php#top" class="group flex items-center gap-2.5 shrink-0 transition">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-sky-600 via-blue-600 to-indigo-500 border-t border-white/25 flex items-center justify-center shadow-lg shadow-sky-500/20 group-hover:shadow-sky-500/40 group-hover:scale-105 transition-all duration-200">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <span class="text-2xl leading-none font-black tracking-tight text-white group-hover:text-slate-100 transition">
                    EVENT<span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 to-blue-500">PULSE</span>
                </span>
            </a>

            <!-- CENTER PILL NAVIGATION (UNIFIED FOR GUESTS & MEMBERS) -->
            <nav id="desktopHeaderNav" class="hidden md:flex items-center gap-1 bg-slate-900/90 border border-slate-800/90 p-1 rounded-xl shadow-[inset_0_2px_4px_rgba(0,0,0,0.55)]">
                <?php foreach ($nav_items as $item): ?>
                    <?php $iconClass = 'w-3.5 h-3.5 ' . ($item['active'] ? 'text-white' : 'text-slate-400 group-hover:text-sky-400') . ' transition'; ?>
                    <?php if (!empty($item['onclick'])): ?>
                        <button type="button" data-nav-id="<?php echo $item['id']; ?>" onclick="<?php echo $item['onclick']; ?>" class="<?php echo navPillClass($item['active']); ?>">
                            <svg class="<?php echo $iconClass; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo $item['icon']; ?>" /></svg>
                            <span><?php echo $item['label']; ?></span>
                        </button>
                    <?php else: ?>
                        <a href="<?php echo $item['href']; ?>" data-nav-id="<?php echo $item['id']; ?>" class="<?php echo navPillClass($item['active']); ?>">
                            <svg class="<?php echo $iconClass; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo $item['icon']; ?>" /></svg>
                            <span><?php echo $item['label']; ?></span>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>

            <!-- RIGHT ACTIONS -->
            <div class="flex items-center gap-2.5">
                <?php if ($is_logged_in): ?>
                    <?php if (!$is_admin): ?>
                        <a href="create_event.php"
                           class="hidden sm:flex items-center gap-1.5 <?php echo ($current_page === 'create_event.php')
                               ? 'bg-sky-400 text-slate-950 font-black px-3.5 py-2 rounded-xl text-xs shadow-lg shadow-sky-500/25'
                               : 'bg-gradient-to-b from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 border-t border-white/25 text-white font-bold px-3.5 py-2 rounded-xl text-xs shadow-[0_3px_0_#1e40af,0_8px_16px_rgba(37,99,235,0.25)] active:translate-y-[1px]'; ?> transition-all duration-150">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                            <span>Host Event</span>
                        </a>
                    <?php else: ?>
                        <a href="admin_dashboard.php" class="relative group overflow-hidden rounded-xl p-[1px] font-bold text-xs shadow-lg shadow-sky-500/10 hover:shadow-sky-500/25 transition-all duration-200">
                            <span class="absolute inset-0 bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-600"></span>
                            <span class="relative flex items-center gap-2 bg-slate-950 px-3.5 py-2 rounded-[11px] <?php echo in_array($current_page, ['admin_dashboard.php', 'manage_venues.php', 'manage_users.php']) ? 'text-white bg-slate-900' : 'text-sky-400 group-hover:text-white'; ?> transition">
                                <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                                <span class="hidden sm:inline">Admin Console</span>
                                <span class="sm:hidden">Admin</span>
                            </span>
                        </a>
                    <?php endif; ?>

                    <!-- USER PROFILE DROPDOWN -->
                    <div class="relative" id="userProfileDropdownWrapper">
                        <button type="button" id="userProfileDropdownBtn" onclick="toggleUserProfileDropdown(event)" aria-expanded="false"
                                class="flex items-center gap-2 bg-slate-900 hover:bg-slate-800/90 border border-slate-800 hover:border-slate-700 px-2.5 py-1.5 rounded-xl transition duration-200">
                            <div class="w-7 h-7 rounded-lg bg-gradient-to-tr from-sky-500/25 to-blue-600/25 text-sky-300 border border-sky-500/30 flex items-center justify-center font-extrabold text-xs">
                                <?php echo $avatar_ini; ?>
                            </div>
                            <span class="text-xs font-bold text-slate-100 max-w-[100px] truncate hidden sm:inline"><?php echo htmlspecialchars($first_name); ?></span>
                            <svg id="userProfileChevron" class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div id="userProfileDropdownMenu" class="hidden absolute right-0 mt-2.5 w-64 rounded-2xl bg-slate-900 border border-slate-700/70 border-t-white/15 shadow-[0_20px_45px_rgba(0,0,0,0.85)] py-2 z-50">
                            <div class="px-4 py-3 border-b border-slate-800/80">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-extrabold text-white truncate"><?php echo htmlspecialchars($full_name); ?></p>
                                    <span class="shrink-0 text-[9px] font-extrabold px-2 py-0.5 rounded-md uppercase tracking-wider border <?php echo $is_admin ? 'text-rose-400 bg-rose-500/10 border-rose-500/25' : 'text-sky-400 bg-sky-500/10 border-sky-500/25'; ?>">
                                        <?php echo $is_admin ? 'Admin' : 'Member'; ?>
                                    </span>
                                </div>
                                <?php if (!empty($_SESSION['email'])): ?>
                                    <p class="text-[11px] text-slate-400 truncate mt-1"><?php echo htmlspecialchars($_SESSION['email']); ?></p>
                                <?php endif; ?>
                            </div>

                            <div class="py-1.5 px-2 space-y-0.5">
                                <button type="button" onclick="openAccountModal('profileModal');" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:text-white hover:bg-slate-800/80 transition">
                                    <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    Account Settings
                                </button>
                                <button type="button" onclick="openAccountModal('changePasswordModal');" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:text-white hover:bg-slate-800/80 transition">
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

                            <div class="pt-1.5 mt-1 border-t border-slate-800/80 px-2">
                                <button type="button" onclick="closeUserProfileDropdown(); openModal('logoutModal');" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                    Sign Out
                                </button>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <button type="button" onclick="openModal('loginModal')" class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-900 transition duration-200">
                        Sign In
                    </button>
                    <button type="button" onclick="openModal('signupModal')" class="bg-gradient-to-b from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 border-t border-white/25 text-white text-xs font-bold px-4 sm:px-5 py-2.5 rounded-xl shadow-[0_3px_0_#1e40af,0_8px_18px_rgba(37,99,235,0.3)] active:translate-y-[1px] transition-all duration-150">
                        Create Account
                    </button>
                <?php endif; ?>

                <!-- MOBILE MENU TOGGLE -->
                <button type="button" onclick="document.getElementById('mobileNavDrawer').classList.toggle('hidden')" aria-label="Toggle Menu"
                        class="md:hidden p-2 rounded-xl bg-slate-900 border border-slate-800 text-slate-300 hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>
            </div>
        </div>

        <!-- MOBILE NAVIGATION DRAWER -->
        <div id="mobileNavDrawer" class="hidden md:hidden border-t border-slate-800/80 bg-slate-950/95 px-4 py-3 space-y-1.5">
            <?php foreach ($nav_items as $item): ?>
                <?php $mIconClass = 'w-4 h-4 ' . ($item['active'] ? 'text-white' : 'text-slate-400'); ?>
                <?php if (!empty($item['onclick'])): ?>
                    <button type="button" onclick="document.getElementById('mobileNavDrawer').classList.add('hidden'); <?php echo $item['onclick']; ?>" class="w-full <?php echo navPillClass($item['active'], true); ?>">
                        <svg class="<?php echo $mIconClass; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo $item['icon']; ?>" /></svg>
                        <span><?php echo $item['label']; ?></span>
                    </button>
                <?php else: ?>
                    <a href="<?php echo $item['href']; ?>" onclick="document.getElementById('mobileNavDrawer').classList.add('hidden');" class="<?php echo navPillClass($item['active'], true); ?>">
                        <svg class="<?php echo $mIconClass; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo $item['icon']; ?>" /></svg>
                        <span><?php echo $item['label']; ?></span>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
            <?php if ($is_logged_in && !$is_admin): ?>
                <a href="create_event.php" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs font-extrabold text-sky-400 bg-sky-500/10 border border-sky-500/20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    <span>Host Event</span>
                </a>
            <?php endif; ?>
        </div>
    </header>

    <!-- INCLUDED MODAL COMPONENTS -->
    <?php include 'includes/login_modal.php'; ?>
    <?php include 'includes/signup_modal.php'; ?>
    <?php include 'includes/logout_modal.php'; ?>
    <?php include 'includes/event_details_modal.php'; ?>
    <?php include 'includes/profile_modal.php'; ?>
    <?php include 'includes/change_password_modal.php'; ?>

    <script src="assets/js/auth_modals.js?v=1"></script>
    <script src="assets/js/header.js?v=1"></script>