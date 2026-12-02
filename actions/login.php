<?php
// actions/login.php
include '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_ajax = (
    !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
);

// If already logged in
if (isset($_SESSION['user_id'])) {
    $dest = (($_SESSION['role'] ?? '') === 'admin') ? 'admin_dashboard.php' : 'index.php';
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'redirect' => $dest]);
        exit;
    }
    header("Location: ../{$dest}");
    exit;
}

// Process login form submission from modal
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        if ($is_ajax) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Please enter both your email and password.']);
            exit;
        }
        header("Location: ../index.php?login_error=invalid");
        exit;
    }

    $stmt = $conn->prepare("SELECT user_id, first_name, last_name, email, password_hash, role, is_banned, banned_reason FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password_hash']) || $password === $row['password_hash']) {
            // Block banned users before creating session
            if (intval($row['is_banned'] ?? 0) === 1) {
                $reason = trim($row['banned_reason'] ?? '');
                $banMsg = $reason !== ''
                    ? "Account suspended: {$reason}"
                    : "Your account has been suspended by an administrator.";

                if ($is_ajax) {
                    header('Content-Type: application/json');
                    echo json_encode([
                        'status'  => 'error',
                        'message' => $banMsg
                    ]);
                    exit;
                }

                $_SESSION['login_error'] = $banMsg;
                header("Location: ../index.php?login_error=banned");
                exit;
            }

            $_SESSION['user_id']    = $row['user_id'];
            $_SESSION['first_name'] = $row['first_name'];
            $_SESSION['last_name']  = $row['last_name'];
            $_SESSION['email']      = $row['email'];
            $_SESSION['role']       = $row['role'];

            $redirect_page = ($row['role'] === 'admin') ? 'admin_dashboard.php' : 'index.php';

            if ($is_ajax) {
                header('Content-Type: application/json');
                echo json_encode([
                    'status'   => 'success',
                    'message'  => 'Welcome back! Redirecting...',
                    'redirect' => $redirect_page
                ]);
                exit;
            }

            header("Location: ../{$redirect_page}");
            exit;
        }
    }

    // Invalid credentials -> keep modal open via JSON error (or fallback query flag)
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status'  => 'error',
            'message' => 'Invalid email or password. Please check your credentials and try again.'
        ]);
        exit;
    }

    header("Location: ../index.php?login_error=invalid");
    exit;
}

// If accessed directly without POST data, redirect immediately to index.php
header("Location: ../index.php");
exit;