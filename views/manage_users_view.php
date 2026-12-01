<?php
// views/manage_users_view.php — UI Template
/** @var array $viewData */
$viewData = $viewData ?? [];

include __DIR__ . '/../includes/header.php';
?>

<div class="flex flex-col lg:flex-row min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 relative overflow-x-clip">

    <!-- AMBIENT BACKGROUND GLOWS -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <!-- REUSABLE ADMIN SIDEBAR -->
    <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>

    <!-- MAIN CONTENT AREA -->
    <main class="flex-1 p-6 sm:p-10 max-w-7xl mx-auto relative z-10 w-full overflow-x-hidden">
        
        <!-- PAGE HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 mb-8 border-b border-slate-800/80 gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-400 text-xs font-bold uppercase tracking-widest mb-2">
                    <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                    Identity &amp; Access Management
                </div>
                <h1 class="text-3xl font-black text-white tracking-tight">User Accounts Directory</h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">View registered system users, manage account privileges, and verify contact records.</p>
            </div>
        </div>

        <!-- SERVER FEEDBACK ALERT -->
        <?php if (!empty($viewData['feedback'])): ?>
            <?php
            $alertClass = ($viewData['feedback']['type'] === 'success')
                ? 'text-emerald-400 bg-emerald-500/10 border-emerald-500/30 shadow-emerald-500/5'
                : 'text-rose-300 bg-rose-500/10 border-rose-500/30 shadow-rose-500/5';
            ?>
            <div class="<?php echo $alertClass; ?> border p-4 rounded-xl text-xs sm:text-sm font-semibold mb-6 shadow-lg">
                <?php echo htmlspecialchars($viewData['feedback']['message']); ?>
            </div>
        <?php endif; ?>

        <!-- ROLE SUMMARY METRICS -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 shadow-xl shadow-black/40 backdrop-blur-xl relative overflow-hidden hover:border-blue-500/40 transition-all duration-300">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-blue-500"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Accounts</p>
                <p class="text-3xl font-black text-white mt-2 font-mono tracking-tight"><?php echo number_format($viewData['total_users'] ?? 0); ?></p>
            </div>

            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 shadow-xl shadow-black/40 backdrop-blur-xl relative overflow-hidden hover:border-rose-500/40 transition-all duration-300">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-rose-500"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Administrators</p>
                <p class="text-3xl font-black text-rose-400 mt-2 font-mono tracking-tight"><?php echo number_format($viewData['admin_count'] ?? 0); ?></p>
            </div>

            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 shadow-xl shadow-black/40 backdrop-blur-xl relative overflow-hidden hover:border-sky-500/40 transition-all duration-300">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-sky-500"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Standard Users</p>
                <p class="text-3xl font-black text-sky-400 mt-2 font-mono tracking-tight"><?php echo number_format($viewData['user_count'] ?? 0); ?></p>
            </div>
        </div>

        <!-- USER ACCOUNTS TABLE CARD -->
        <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-6 shadow-2xl shadow-black/50 backdrop-blur-xl">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <div class="flex items-center gap-2.5">
                    <h2 class="text-lg font-black text-white tracking-tight">System User Directory</h2>
                    <span id="visibleUserCount" class="text-xs font-bold text-slate-400 bg-slate-950 border border-slate-800 px-3 py-1 rounded-xl">
                        <?php echo intval($viewData['total_users'] ?? 0); ?> Accounts
                    </span>
                </div>

                <!-- SEARCH & ROLE FILTER CONTROLS -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative">
                        <input type="text" id="userSearchInput" placeholder="Search name, email, phone..."
                               class="w-56 sm:w-64 pl-9 pr-3.5 py-2 bg-slate-950 border border-slate-800 focus:border-sky-500 rounded-xl text-xs text-white placeholder-slate-500 outline-none transition">
                        <svg class="w-4 h-4 text-slate-500 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>

                    <div class="inline-flex rounded-xl bg-slate-950 p-1 border border-slate-800 text-[11px] font-bold">
                        <button type="button" onclick="filterUserRows('all', this)" class="user-filter-btn px-3 py-1 rounded-lg bg-sky-500/20 text-sky-300 border border-sky-500/30 transition">All</button>
                        <button type="button" onclick="filterUserRows('admin', this)" class="user-filter-btn px-3 py-1 rounded-lg text-slate-400 hover:text-white transition">Admins</button>
                        <button type="button" onclick="filterUserRows('user', this)" class="user-filter-btn px-3 py-1 rounded-lg text-slate-400 hover:text-white transition">Users</button>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-950/80 border-b border-slate-800 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">
                            <th class="p-4 rounded-l-xl">User ID</th>
                            <th class="p-4">Full Name</th>
                            <th class="p-4">Email Address</th>
                            <th class="p-4">Phone Number</th>
                            <th class="p-4">Role &amp; Access</th>
                            <th class="p-4">Registered On</th>
                            <th class="p-4 text-center rounded-r-xl">Access Control</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-xs">
                        <?php if (!empty($viewData['users'])): ?>
                            <?php foreach ($viewData['users'] as $u): ?>
                                <?php
                                $roleKey   = $u['is_admin'] ? 'admin' : 'user';
                                $searchKey = strtolower('#' . $u['user_id'] . ' ' . $u['full_name'] . ' ' . $u['email'] . ' ' . ($u['phone_number'] ?? ''));
                                ?>
                                <tr class="user-directory-row hover:bg-slate-800/40 transition-colors"
                                    data-search="<?php echo htmlspecialchars($searchKey, ENT_QUOTES, 'UTF-8'); ?>"
                                    data-role="<?php echo $roleKey; ?>">
                                    <td class="p-4 font-mono font-bold text-slate-500">#<?php echo sprintf('%04d', intval($u['user_id'])); ?></td>
                                    
                                    <!-- USER NAME & AVATAR -->
                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-xl <?php echo $u['is_admin'] ? 'bg-rose-500/15 text-rose-300 border-rose-500/30' : 'bg-blue-600/15 text-sky-300 border-sky-500/30'; ?> border flex items-center justify-center font-black text-xs shadow-inner">
                                                <?php echo htmlspecialchars($u['initials']); ?>
                                            </div>
                                            <div>
                                                <span class="font-extrabold text-white text-sm block">
                                                    <?php echo htmlspecialchars($u['full_name']); ?>
                                                    <?php if ($u['is_self']): ?>
                                                        <span class="ml-1.5 text-[10px] font-bold text-sky-400 bg-sky-500/10 border border-sky-500/20 px-2 py-0.5 rounded-md">You</span>
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- EMAIL + COPY BUTTON -->
                                    <td class="p-4 text-slate-300 font-medium font-mono">
                                        <div class="inline-flex items-center gap-2">
                                            <span><?php echo htmlspecialchars($u['email']); ?></span>
                                            <button type="button"
                                                    onclick="copyUserEmail(<?php echo htmlspecialchars(json_encode($u['email']), ENT_QUOTES, 'UTF-8'); ?>, this)"
                                                    title="Copy email"
                                                    class="text-slate-500 hover:text-sky-400 transition p-1 rounded-lg hover:bg-slate-800">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                            </button>
                                        </div>
                                    </td>

                                    <td class="p-4 text-slate-400 font-mono"><?php echo htmlspecialchars(!empty($u['phone_number']) ? $u['phone_number'] : 'N/A'); ?></td>
                                    
                                    <!-- ROLE BADGES -->
                                    <td class="p-4">
                                        <?php if ($u['is_admin']): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[10px] font-black bg-rose-500/10 text-rose-400 border border-rose-500/30 uppercase tracking-wider">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-400 animate-pulse"></span>
                                                Administrator
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-3 py-1 rounded-lg text-[10px] font-black bg-sky-500/10 text-sky-400 border border-sky-500/30 uppercase tracking-wider">
                                                Standard User
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="p-4 text-slate-300 font-semibold font-mono">
                                        <?php echo htmlspecialchars($u['formatted_date']); ?>
                                    </td>

                                    <!-- ROLE TOGGLE ACTION -->
                                    <td class="p-4 text-center whitespace-nowrap">
                                        <?php if ($u['is_self']): ?>
                                            <span class="text-[11px] font-semibold text-slate-500 italic">Active Session</span>
                                        <?php else: ?>
                                            <form method="POST" action="" class="inline" onsubmit="return confirm('Change privilege level for <?php echo htmlspecialchars(addslashes($u['full_name']), ENT_QUOTES, 'UTF-8'); ?>?');">
                                                <input type="hidden" name="action" value="toggle_role">
                                                <input type="hidden" name="user_id" value="<?php echo intval($u['user_id']); ?>">
                                                <?php if ($u['is_admin']): ?>
                                                    <input type="hidden" name="new_role" value="user">
                                                    <button type="submit" class="inline-flex items-center bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700 px-3 py-1.5 rounded-xl text-[11px] font-bold transition">
                                                        Set as User
                                                    </button>
                                                <?php else: ?>
                                                    <input type="hidden" name="new_role" value="admin">
                                                    <button type="submit" class="inline-flex items-center bg-blue-600/15 hover:bg-blue-600/25 text-sky-400 border border-sky-500/30 px-3 py-1.5 rounded-xl text-[11px] font-bold transition">
                                                        Promote Admin
                                                    </button>
                                                <?php endif; ?>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="p-8 text-center text-slate-500 font-semibold">
                                    No user accounts found in the database.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

<script src="assets/js/manage_users.js?v=1"></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>