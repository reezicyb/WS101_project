<?php
// actions/register_user.php
include '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name   = trim($_POST['first_name'] ?? '');
    $last_name    = trim($_POST['last_name'] ?? '');
    $raw_email    = trim($_POST['email'] ?? '');
    $email        = filter_var($raw_email, FILTER_VALIDATE_EMAIL);
    $password     = $_POST['password'] ?? '';
    $phone_number = trim($_POST['phone_number'] ?? '');

    // 1. Detailed Field Checks
    if (strlen($first_name) < 2) {
        $message = "<div class='text-rose-300 bg-rose-500/15 border border-rose-500/30 p-4 rounded-xl text-xs font-semibold mb-4'>Please enter a valid First Name (at least 2 characters).</div>";
    } elseif (strlen($last_name) < 2) {
        $message = "<div class='text-rose-300 bg-rose-500/15 border border-rose-500/30 p-4 rounded-xl text-xs font-semibold mb-4'>Please enter a valid Last Name (at least 2 characters).</div>";
    } elseif (!$email) {
        $message = "<div class='text-rose-300 bg-rose-500/15 border border-rose-500/30 p-4 rounded-xl text-xs font-semibold mb-4'>Please enter a valid Email Address.</div>";
    } elseif (empty($password)) {
        $message = "<div class='text-rose-300 bg-rose-500/15 border border-rose-500/30 p-4 rounded-xl text-xs font-semibold mb-4'>Password field cannot be empty.</div>";
    } elseif (empty($phone_number)) {
        $message = "<div class='text-rose-300 bg-rose-500/15 border border-rose-500/30 p-4 rounded-xl text-xs font-semibold mb-4'>Phone number field cannot be empty.</div>";
    }
    // 2. Strict Password Strength Check (Min 8 chars, 1 letter, 1 number)
    elseif (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $message = "<div class='text-rose-300 bg-rose-500/15 border border-rose-500/30 p-4 rounded-xl text-xs font-semibold mb-4'>Password must be at least 8 characters long and contain both letters and numbers.</div>";
    }
    // 3. Strict Phone Number Check (11 digits, starts with 09)
    elseif (!preg_match('/^09\d{9}$/', $phone_number)) {
        $message = "<div class='text-rose-300 bg-rose-500/15 border border-rose-500/30 p-4 rounded-xl text-xs font-semibold mb-4'>Phone number must be a valid 11-digit PH mobile number starting with 09 (e.g., 09123456789).</div>";
    } else {
        // Check for duplicate email
        $check_stmt = $conn->prepare("SELECT user_id FROM user WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();

        if ($check_stmt->get_result()->num_rows > 0) {
            $check_stmt->close();
            $message = "<div class='text-rose-300 bg-rose-500/15 border border-rose-500/30 p-4 rounded-xl text-xs font-semibold mb-4'>Email address is already registered!</div>";
        } else {
            $check_stmt->close();
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO user (first_name, last_name, email, password_hash, phone_number) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $first_name, $last_name, $email, $password_hash, $phone_number);

            if ($stmt->execute()) {
                $_SESSION['user_id']    = $conn->insert_id;
                $_SESSION['first_name'] = $first_name;
                $_SESSION['last_name']  = $last_name;
                $_SESSION['email']      = $email;
                $_SESSION['role']       = 'user';
                $stmt->close();

                header("Location: ../index.php");
                exit;
            } else {
                $stmt->close();
                $message = "<div class='text-rose-300 bg-rose-500/15 border border-rose-500/30 p-4 rounded-xl text-xs font-semibold mb-4'>Error creating account. Please try again.</div>";
            }
        }
    }
} else {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Notice — EventPulse</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-2xl">
        <h2 class="text-lg font-extrabold text-white mb-3">Registration Notice</h2>
        <?php echo $message; ?>
        <a href="../index.php" class="inline-flex items-center justify-center w-full py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-xs font-bold text-white transition">
            &larr; Return to EventPulse
        </a>
    </div>
</body>
</html>