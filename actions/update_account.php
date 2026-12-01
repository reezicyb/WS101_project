<?php
// actions/update_account.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Session expired. Please sign in again.']);
    exit;
}

require_once __DIR__ . '/../config/db.php';

if (!isset($conn) || !($conn instanceof mysqli)) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection ($conn) not found.']);
    exit;
}

$user_id = intval($_SESSION['user_id']);
$action  = $_POST['action'] ?? '';

// ==========================================
// ACTION A: UPDATE PROFILE
// ==========================================
if ($action === 'update_profile') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name  = trim($_POST['last_name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $contact    = trim($_POST['contact_number'] ?? '');

    if ($first_name === '' || $last_name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Please enter a valid first name, last name, and email.']);
        exit;
    }

    $chk = $conn->prepare("SELECT user_id FROM user WHERE email = ? AND user_id != ?");
    $chk->bind_param("si", $email, $user_id);
    $chk->execute();
    if ($chk->get_result()->num_rows > 0) {
        $chk->close();
        echo json_encode(['status' => 'error', 'message' => 'That email address is already in use by another account.']);
        exit;
    }
    $chk->close();

    $has_contact = ($c_res = $conn->query("SHOW COLUMNS FROM `user` LIKE 'contact_number'")) && ($c_res->num_rows > 0);

    if ($has_contact) {
        $stmt = $conn->prepare("UPDATE user SET first_name = ?, last_name = ?, email = ?, contact_number = ? WHERE user_id = ?");
        $stmt->bind_param("ssssi", $first_name, $last_name, $email, $contact, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE user SET first_name = ?, last_name = ?, email = ? WHERE user_id = ?");
        $stmt->bind_param("sssi", $first_name, $last_name, $email, $user_id);
    }

    if ($stmt && $stmt->execute()) {
        $_SESSION['first_name']     = $first_name;
        $_SESSION['last_name']      = $last_name;
        $_SESSION['email']          = $email;
        $_SESSION['contact_number'] = $contact;
        echo json_encode(['status' => 'success', 'message' => 'Profile updated! Refreshing...']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
    }
    if ($stmt) $stmt->close();
    exit;
}

// ==========================================
// ACTION B: CHANGE PASSWORD
// ==========================================
if ($action === 'change_password') {
    $current = $_POST['current_password'] ?? '';
    $new_pw  = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($current === '' || $new_pw === '' || $confirm === '') {
        echo json_encode(['status' => 'error', 'message' => 'All password fields are required.']);
        exit;
    }
    if (strlen($new_pw) < 6) {
        echo json_encode(['status' => 'error', 'message' => 'New password must be at least 6 characters long.']);
        exit;
    }
    if ($new_pw !== $confirm) {
        echo json_encode(['status' => 'error', 'message' => 'New password and confirmation do not match.']);
        exit;
    }
    if ($current === $new_pw) {
        echo json_encode(['status' => 'error', 'message' => 'New password must be different from your current password.']);
        exit;
    }

    $stmt = $conn->prepare("SELECT password_hash FROM user WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$row) {
        echo json_encode(['status' => 'error', 'message' => 'User account not found.']);
        exit;
    }

    $stored   = $row['password_hash'] ?? '';
    $is_valid = password_verify($current, $stored) || hash_equals($stored, $current);

    if (!$is_valid) {
        echo json_encode(['status' => 'error', 'message' => 'Your current password is incorrect.']);
        exit;
    }

    $hashed = password_hash($new_pw, PASSWORD_DEFAULT);
    $upd    = $conn->prepare("UPDATE user SET password_hash = ? WHERE user_id = ?");
    $upd->bind_param("si", $hashed, $user_id);

    if ($upd->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Password updated successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update password: ' . $upd->error]);
    }
    $upd->close();
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);