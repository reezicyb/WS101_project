<?php
// manage_users.php — Controller
include __DIR__ . '/config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Access Control Guard
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: index.php");
    exit;
}

$current_admin_id = intval($_SESSION['user_id']);
$feedback = null;

// 1. Optional Role Update Action (with self-demotion protection)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle_role') {
    $target_user_id = intval($_POST['user_id'] ?? 0);
    $new_role       = ($_POST['new_role'] ?? '') === 'admin' ? 'admin' : 'user';

    if ($target_user_id === $current_admin_id) {
        $feedback = [
            'type'    => 'error',
            'message' => 'Action blocked: You cannot change your own administrator role while logged in.'
        ];
    } elseif ($target_user_id > 0) {
        $stmt = $conn->prepare("UPDATE user SET role = ? WHERE user_id = ?");
        $stmt->bind_param("si", $new_role, $target_user_id);
        if ($stmt->execute()) {
            $roleLabel = ($new_role === 'admin') ? 'Administrator' : 'Standard User';
            $feedback = [
                'type'    => 'success',
                'message' => "Account #{$target_user_id} role updated to {$roleLabel}."
            ];
        } else {
            $feedback = [
                'type'    => 'error',
                'message' => 'Failed to update user role. Please try again.'
            ];
        }
        $stmt->close();
    }
}

// 2. Fetch User Accounts
$users_result = $conn->query("
    SELECT user_id, first_name, last_name, email, phone_number, role, create_at
    FROM user
    ORDER BY create_at DESC
");

$users_list  = [];
$admin_count = 0;
$user_count  = 0;

if ($users_result && $users_result->num_rows > 0) {
    while ($row = $users_result->fetch_assoc()) {
        $fullName = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
        $initials = strtoupper(
            substr($row['first_name'] ?? 'U', 0, 1) .
            substr($row['last_name'] ?? '', 0, 1)
        );

        $isAdmin = (($row['role'] ?? 'user') === 'admin');
        if ($isAdmin) {
            $admin_count++;
        } else {
            $user_count++;
        }

        $row['full_name']      = $fullName !== '' ? $fullName : 'Unnamed User';
        $row['initials']       = $initials !== '' ? $initials : 'U';
        $row['is_admin']       = $isAdmin;
        $row['is_self']        = (intval($row['user_id']) === $current_admin_id);
        $row['formatted_date'] = !empty($row['create_at']) ? date('M d, Y', strtotime($row['create_at'])) : 'N/A';
        $users_list[]          = $row;
    }
}

$viewData = [
    'page_title'  => 'User Accounts Directory — EventPulse',
    'feedback'    => $feedback,
    'users'       => $users_list,
    'total_users' => count($users_list),
    'admin_count' => $admin_count,
    'user_count'  => $user_count,
];

$page_title = $viewData['page_title'];
include __DIR__ . '/views/manage_users_view.php';