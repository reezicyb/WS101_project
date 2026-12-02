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
                <p class="text-xs sm:text-sm text-slate-400 mt-1">View registered system users, manage account privileges, and enforce account bans.</p>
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

        <!-- ROLE & STATUS SUMMARY METRICS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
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

            <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 shadow-xl shadow-black/40 backdrop-blur-xl relative overflow-hidden hover:border-amber-500/40 transition-all duration-300">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-amber-500"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Banned Accounts</p>
                <p class="text-3xl font-black text-amber-400 mt-2 font-mono tracking-tight"><?php echo number_format($viewData['banned_count'] ?? 0); ?></p>
            </div>
        </div>

        <!-- USER ACCOUNTS TABLE CARD -->
        <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-5 sm:p-6 shadow-2xl shadow-black/50 backdrop-blur-xl">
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
                        <button type="button" onclick="filterUserRows('banned', this)" class="user-filter-btn px-3 py-1 rounded-lg text-slate-400 hover:text-white transition">Banned</button>
                    </div>
                </div>
            </div>

            <div>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-950/80 border-b border-slate-800 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">
                            <th class="px-2.5 py-3 rounded-l-xl">ID</th>
                            <th class="px-2.5 py-3">Full Name</th>
                            <th class="px-2.5 py-3">Email</th>
                            <th class="px-2.5 py-3">Phone</th>
                            <th class="px-2.5 py-3">Status</th>
                            <th class="px-2.5 py-3">Registered</th>
                            <th class="px-2.5 py-3 text-center rounded-r-xl">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-xs">
                        <?php if (!empty($viewData['users'])): ?>
                            <?php foreach ($viewData['users'] as $u): ?>
                                <?php
                                $roleKey   = $u['is_admin'] ? 'admin' : 'user';
                                $isBanned  = !empty($u['is_banned']);
                                $reasonStr = (string)($u['banned_reason'] ?? '');
                                $searchKey = strtolower('#' . $u['user_id'] . ' ' . $u['full_name'] . ' ' . $u['email'] . ' ' . ($u['phone_number'] ?? '') . ($isBanned ? ' banned suspended ' . $reasonStr : ''));
                                ?>
                                <tr class="user-directory-row <?php echo $isBanned ? 'bg-rose-950/15 hover:bg-rose-950/25' : 'hover:bg-slate-800/40'; ?> transition-colors"
                                    data-search="<?php echo htmlspecialchars($searchKey, ENT_QUOTES, 'UTF-8'); ?>"
                                    data-role="<?php echo $roleKey; ?>"
                                    data-banned="<?php echo $isBanned ? '1' : '0'; ?>">
                                    <td class="px-2.5 py-3 font-mono font-bold text-slate-500 whitespace-nowrap">#<?php echo sprintf('%04d', intval($u['user_id'])); ?></td>
                                    
                                    <!-- USER NAME & BOX INITIALS -->
                                    <td class="px-2.5 py-3 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 shrink-0 rounded-lg <?php echo $isBanned ? 'bg-amber-500/15 text-amber-300 border-amber-500/30' : ($u['is_admin'] ? 'bg-rose-500/15 text-rose-300 border-rose-500/30' : 'bg-blue-600/15 text-sky-300 border-sky-500/30'); ?> border flex items-center justify-center font-black text-[11px]">
                                                <?php echo htmlspecialchars($u['initials']); ?>
                                            </div>
                                            <span class="font-extrabold <?php echo $isBanned ? 'text-slate-300 line-through decoration-rose-500/70' : 'text-white'; ?> text-xs sm:text-sm">
                                                <?php echo htmlspecialchars($u['full_name']); ?>
                                            </span>
                                            <?php if ($u['is_self']): ?>
                                                <span class="text-[10px] font-bold text-sky-400 bg-sky-500/10 border border-sky-500/20 px-1.5 py-0.5 rounded-md">You</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>

                                    <!-- EMAIL + COPY BUTTON -->
                                    <td class="px-2.5 py-3 text-slate-300 font-medium font-mono">
                                        <div class="inline-flex items-center gap-1 max-w-[215px]">
                                            <span class="truncate" title="<?php echo htmlspecialchars($u['email']); ?>"><?php echo htmlspecialchars($u['email']); ?></span>
                                            <button type="button"
                                                    onclick="copyUserEmail(<?php echo htmlspecialchars(json_encode($u['email']), ENT_QUOTES, 'UTF-8'); ?>, this)"
                                                    title="Copy email"
                                                    class="text-slate-500 hover:text-sky-400 transition p-1 rounded-lg hover:bg-slate-800 shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                            </button>
                                        </div>
                                    </td>

                                    <td class="px-2.5 py-3 text-slate-400 font-mono whitespace-nowrap"><?php echo htmlspecialchars(!empty($u['phone_number']) ? $u['phone_number'] : 'N/A'); ?></td>
                                    
                                    <!-- ROLE & STATUS BADGE -->
                                    <td class="px-2.5 py-3 whitespace-nowrap">
                                        <?php if ($isBanned): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[10px] font-black bg-amber-500/15 text-amber-300 border border-amber-500/35 uppercase tracking-wider">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                                Banned User
                                            </span>
                                        <?php elseif ($u['is_admin']): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[10px] font-black bg-rose-500/10 text-rose-400 border border-rose-500/30 uppercase tracking-wider">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-400 animate-pulse"></span>
                                                Administrator
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black bg-sky-500/10 text-sky-400 border border-sky-500/30 uppercase tracking-wider">
                                                Standard User
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="px-2.5 py-3 text-slate-300 font-semibold font-mono whitespace-nowrap">
                                        <?php echo htmlspecialchars($u['formatted_date']); ?>
                                    </td>

                                    <!-- ROLE TOGGLE & BAN/UNBAN ACTIONS -->
                                    <td class="px-2.5 py-3 text-center whitespace-nowrap">
                                        <?php if ($u['is_self']): ?>
                                            <span class="text-[11px] font-semibold text-slate-500 italic">Active Session</span>
                                        <?php else: ?>
                                            <div class="inline-flex items-center gap-1">
                                                <form method="POST" action="" class="inline" onsubmit="return confirm('Change privilege level for <?php echo htmlspecialchars(addslashes($u['full_name']), ENT_QUOTES, 'UTF-8'); ?>?');">
                                                    <input type="hidden" name="action" value="toggle_role">
                                                    <input type="hidden" name="user_id" value="<?php echo intval($u['user_id']); ?>">
                                                    <?php if ($u['is_admin']): ?>
                                                        <input type="hidden" name="new_role" value="user">
                                                        <button type="submit" class="inline-flex items-center bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700 px-2 py-1 rounded-lg text-[11px] font-bold transition">
                                                            User
                                                        </button>
                                                    <?php else: ?>
                                                        <input type="hidden" name="new_role" value="admin">
                                                        <button type="submit" class="inline-flex items-center bg-blue-600/15 hover:bg-blue-600/25 text-sky-400 border border-sky-500/30 px-2 py-1 rounded-lg text-[11px] font-bold transition">
                                                            Admin
                                                        </button>
                                                    <?php endif; ?>
                                                </form>

                                                <?php if ($isBanned): ?>
                                                    <button type="button"
                                                            onclick="openBanUserModal(
                                                                <?php echo intval($u['user_id']); ?>,
                                                                <?php echo htmlspecialchars(json_encode($u['full_name']), ENT_QUOTES, 'UTF-8'); ?>,
                                                                <?php echo htmlspecialchars(json_encode($u['email']), ENT_QUOTES, 'UTF-8'); ?>,
                                                                <?php echo htmlspecialchars(json_encode($reasonStr), ENT_QUOTES, 'UTF-8'); ?>,
                                                                true
                                                            )"
                                                            class="inline-flex items-center bg-amber-500/15 hover:bg-amber-500/25 text-amber-300 border border-amber-500/35 px-2 py-1 rounded-lg text-[11px] font-bold transition">
                                                        Reason
                                                    </button>
                                                    <form method="POST" action="" class="inline" onsubmit="return confirm('Unban and restore access for <?php echo htmlspecialchars(addslashes($u['full_name']), ENT_QUOTES, 'UTF-8'); ?>?');">
                                                        <input type="hidden" name="action" value="toggle_ban">
                                                        <input type="hidden" name="user_id" value="<?php echo intval($u['user_id']); ?>">
                                                        <input type="hidden" name="is_banned" value="0">
                                                        <button type="submit" class="inline-flex items-center bg-emerald-500/15 hover:bg-emerald-500/25 text-emerald-400 border border-emerald-500/30 px-2 py-1 rounded-lg text-[11px] font-bold transition">
                                                            Unban
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="button"
                                                            onclick="openBanUserModal(
                                                                <?php echo intval($u['user_id']); ?>,
                                                                <?php echo htmlspecialchars(json_encode($u['full_name']), ENT_QUOTES, 'UTF-8'); ?>,
                                                                <?php echo htmlspecialchars(json_encode($u['email']), ENT_QUOTES, 'UTF-8'); ?>
                                                            )"
                                                            class="inline-flex items-center bg-rose-500/15 hover:bg-rose-500/25 text-rose-400 border border-rose-500/30 px-2 py-1 rounded-lg text-[11px] font-bold transition">
                                                        Ban
                                                    </button>
                                                <?php endif; ?>
                                            </div>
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

<!-- BAN USER & REASON MODAL -->
<?php include __DIR__ . '/../includes/ban_user_modal.php'; ?>

<script src="assets/js/manage_users.js?v=3"></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>