<?php
// reset_password.php — Controller
include 'config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$token       = trim($_GET['token'] ?? '');
$valid_token = false;
$user        = null;
$feedback    = null;
$is_success  = false;

// 1. Validate Reset Token & Expiration
if ($token !== '') {
    $now  = date('Y-m-d H:i:s');
    $stmt = $conn->prepare("SELECT user_id, first_name, email FROM user WHERE reset_token = ? AND reset_expires > ? LIMIT 1");
    $stmt->bind_param("ss", $token, $now);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $valid_token = true;
        $user        = $result->fetch_assoc();
    }
    $stmt->close();
}

// 2. Handle Password Update Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $valid_token && $user) {
    $new_password     = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (strlen($new_password) < 8 || !preg_match('/[A-Za-z]/', $new_password) || !preg_match('/[0-9]/', $new_password)) {
        $feedback = [
            'type'    => 'error',
            'message' => 'Password must be at least 8 characters long and contain both letters and numbers.'
        ];
    } elseif ($new_password !== $confirm_password) {
        $feedback = [
            'type'    => 'error',
            'message' => 'Passwords do not match. Please re-enter both fields.'
        ];
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $update = $conn->prepare("UPDATE user SET password_hash = ?, reset_token = NULL, reset_expires = NULL WHERE user_id = ?");
        $update->bind_param("si", $hashed_password, $user['user_id']);

        if ($update->execute()) {
            $valid_token = false;
            $is_success  = true;
            $feedback    = [
                'type'    => 'success',
                'message' => 'Your password has been updated successfully! You can now sign in with your new credentials.'
            ];
        } else {
            $feedback = [
                'type'    => 'error',
                'message' => 'Failed to update password. Please try again.'
            ];
        }
        $update->close();
    }
}

$viewData = [
    'page_title'  => 'Reset Password — EventPulse',
    'valid_token' => $valid_token,
    'is_success'  => $is_success,
    'first_name'  => $user['first_name'] ?? '',
    'email'       => $user['email'] ?? '',
    'feedback'    => $feedback,
];

$page_title = $viewData['page_title'];
include 'views/reset_password_view.php';