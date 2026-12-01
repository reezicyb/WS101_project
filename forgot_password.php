<?php
// forgot_password.php — Controller
include 'config/db.php';
include 'config/mail.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$feedback     = null;
$is_sent      = false;
$entered_mail = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email        = trim($_POST['email'] ?? '');
    $entered_mail = $email;

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $feedback = [
            'type'    => 'error',
            'message' => 'Please enter a valid registered email address.'
        ];
    } else {
        $stmt = $conn->prepare("SELECT user_id, first_name FROM user WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $stmt->close();

            $token   = bin2hex(random_bytes(32));
            $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

            $update = $conn->prepare("UPDATE user SET reset_token = ?, reset_expires = ? WHERE user_id = ?");
            $update->bind_param("ssi", $token, $expires, $user['user_id']);
            $update->execute();
            $update->close();

            $protocol  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
            $host      = ($_SERVER['HTTP_HOST'] === 'localhost') ? '127.0.0.1' : $_SERVER['HTTP_HOST'];
            $dir       = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
            $reset_url = "$protocol://$host$dir/reset_password.php?token=$token";

            $subject  = "EventPulse - Reset Your Password";
            $htmlBody = "
                <div style='font-family: Arial, sans-serif; background-color: #020617; color: #f8fafc; padding: 32px; border-radius: 12px; border: 1px solid #1e293b;'>
                    <h2 style='color: #38bdf8; margin-top: 0;'>Password Reset Request</h2>
                    <p>Hi " . htmlspecialchars($user['first_name']) . ",</p>
                    <p>We received a request to reset your EventPulse account password. Click the button below to set a new one:</p>
                    <p style='margin: 28px 0;'>
                        <a href='" . htmlspecialchars($reset_url) . "' style='background-color: #0284c7; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold; display: inline-block;'>
                            Reset Password
                        </a>
                    </p>
                    <p style='font-size: 12px; color: #94a3b8;'>This link expires in 1 hour. If you did not request a password reset, you can safely ignore this email.</p>
                </div>
            ";

            $sendResult = sendEventPulseEmail($email, $user['first_name'], $subject, $htmlBody);

            if (!empty($sendResult['success'])) {
                $is_sent  = true;
                $feedback = [
                    'type'    => 'success',
                    'message' => 'We sent a password recovery link to your inbox. Please check your Spam or Junk folder if it does not arrive within a minute.'
                ];
            } else {
                $feedback = [
                    'type'    => 'error',
                    'message' => 'Email delivery failed: ' . ($sendResult['error'] ?? 'Unable to send email.')
                ];
            }
        } else {
            $stmt->close();
            $feedback = [
                'type'    => 'error',
                'message' => 'No account found with that email address.'
            ];
        }
    }
}

$viewData = [
    'page_title'    => 'Forgot Password — EventPulse',
    'is_sent'       => $is_sent,
    'entered_email' => $entered_mail,
    'feedback'      => $feedback,
];

$page_title = $viewData['page_title'];
include 'views/forgot_password_view.php';