<?php
include 'config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Access Control Guard
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Fetch user accounts
$users_result = $conn->query("SELECT user_id, first_name, last_name, email, phone_number, role, create_at FROM user ORDER BY create_at DESC");

include 'includes/header.php';
?>

<div class="flex min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 relative overflow-hidden">

    <!-- AMBIENT BACKGROUND GLOWS -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <!-- REUSABLE ADMIN SIDEBAR -->
    <?php include 'includes/admin_sidebar.php'; ?>

    <!-- MAIN CONTENT AREA -->
    <main class="flex-1 p-6 sm:p-10 max-w-7xl mx-auto relative z-10 w-full overflow-x-hidden">
        
        <!-- PAGE HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 mb-8 border-b border-slate-800/80 gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-400 text-xs font-bold uppercase tracking-widest mb-2">
                    <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                    Identity & Access Management
                </div>
                <h1 class="text-3xl font-black text-white tracking-tight">User Accounts Directory</h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">View registered system users, assigned account privileges, and contact records.</p>
            </div>
            <div>
                <div class="flex items-center gap-3 bg-slate-900/90 border border-slate-800 p-3 rounded-2xl shadow-xl">
                    <div class="w-10 h-10 rounded-xl bg-blue-600/20 text-blue-400 border border-blue-500/30 flex items-center justify-center font-black text-lg font-mono">
                        <?php echo $users_result ? $users_result->num_rows : 0; ?>
                    </div>
                    <div class="text-left pr-2">
                        <span class="block text-xs font-bold text-white uppercase tracking-wider">Registered Accounts</span>
                        <span class="block text-[10px] text-slate-400 font-medium">Database Active</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- USER ACCOUNTS TABLE CARD -->
        <div class="bg-slate-900/90 border border-slate-800/90 rounded-2xl p-6 shadow-2xl shadow-black/50 backdrop-blur-xl">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-black text-white tracking-tight">System User Directory</h2>
                <span class="text-xs font-bold text-slate-400 bg-slate-950 border border-slate-800 px-3 py-1 rounded-xl">
                    Sorted by Registration Date
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-950/80 border-b border-slate-800 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">
                            <th class="p-4 rounded-l-xl">User ID</th>
                            <th class="p-4">Full Name</th>
                            <th class="p-4">Email Address</th>
                            <th class="p-4">Phone Number</th>
                            <th class="p-4">Role & Access</th>
                            <th class="p-4 rounded-r-xl">Registered On</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-xs">
                        <?php if ($users_result && $users_result->num_rows > 0): ?>
                            <?php while($u = $users_result->fetch_assoc()): ?>
                                <tr class="hover:bg-slate-800/40 transition-colors">
                                    <td class="p-4 font-mono font-bold text-slate-500">#<?php echo $u['user_id']; ?></td>
                                    
                                    <!-- USER NAME & AVATAR -->
                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-slate-800 to-slate-700 text-slate-200 border border-slate-700/50 flex items-center justify-center font-black text-xs shadow-inner">
                                                <?php echo strtoupper(substr($u['first_name'] ?? 'U', 0, 1)); ?>
                                            </div>
                                            <span class="font-extrabold text-white text-sm">
                                                <?php echo htmlspecialchars($u['first_name'] . ' ' . $u['last_name']); ?>
                                            </span>
                                        </div>
                                    </td>

                                    <td class="p-4 text-slate-300 font-medium font-mono"><?php echo htmlspecialchars($u['email']); ?></td>
                                    <td class="p-4 text-slate-400 font-mono"><?php echo htmlspecialchars($u['phone_number'] ?? 'N/A'); ?></td>
                                    
                                    <!-- ROLE BADGES -->
                                    <td class="p-4">
                                        <?php if ($u['role'] === 'admin'): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[10px] font-black bg-red-500/10 text-red-400 border border-red-500/30 uppercase tracking-wider">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-400 animate-pulse"></span>
                                                Administrator
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-3 py-1 rounded-lg text-[10px] font-black bg-sky-500/10 text-sky-400 border border-sky-500/30 uppercase tracking-wider">
                                                Standard User
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="p-4 text-slate-300 font-semibold font-mono">
                                        <?php echo date('M d, Y', strtotime($u['create_at'])); ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="p-8 text-center text-slate-500 font-semibold">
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

<?php include 'includes/footer.php'; ?>