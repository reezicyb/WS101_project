<?php
include 'config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If already logged in, send to index
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Process login form submission from modal
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT user_id, first_name, last_name, password_hash, role FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password_hash']) || $password === $row['password_hash']) {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['first_name'] = $row['first_name'];
            $_SESSION['last_name'] = $row['last_name']; // STORE LAST NAME IN SESSION
            $_SESSION['role'] = $row['role'];

            if ($row['role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit;
        }
    }
    
    // Invalid credentials logic -> redirect to index with an error flag
    header("Location: index.php?login_error=invalid");
    exit;
}

// If accessed directly without POST data, redirect immediately to index.php
header("Location: index.php");
exit;
?>