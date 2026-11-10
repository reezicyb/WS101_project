<?php
include 'config/db.php';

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
        $message = "<div style='color:#dc2626; padding:10px; margin-bottom:15px; border:1px solid #fca5a5; background: #fef2f2; border-radius: 6px;'>Please enter a valid First Name (at least 2 characters).</div>";
    } elseif (strlen($last_name) < 2) {
        $message = "<div style='color:#dc2626; padding:10px; margin-bottom:15px; border:1px solid #fca5a5; background: #fef2f2; border-radius: 6px;'>Please enter a valid Last Name (at least 2 characters).</div>";
    } elseif (!$email) {
        $message = "<div style='color:#dc2626; padding:10px; margin-bottom:15px; border:1px solid #fca5a5; background: #fef2f2; border-radius: 6px;'>Please enter a valid Email Address.</div>";
    } elseif (empty($password)) {
        $message = "<div style='color:#dc2626; padding:10px; margin-bottom:15px; border:1px solid #fca5a5; background: #fef2f2; border-radius: 6px;'>Password field cannot be empty.</div>";
    } elseif (empty($phone_number)) {
        $message = "<div style='color:#dc2626; padding:10px; margin-bottom:15px; border:1px solid #fca5a5; background: #fef2f2; border-radius: 6px;'>Phone number field cannot be empty.</div>";
    }
    // 2. Strict Password Strength Check (Min 8 chars, 1 letter, 1 number)
    elseif (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $message = "<div style='color:#dc2626; padding:10px; margin-bottom:15px; border:1px solid #fca5a5; background: #fef2f2; border-radius: 6px;'>Password must be at least 8 characters long and contain both letters and numbers.</div>";
    } 
    // 3. Strict Phone Number Check (11 digits, starts with 09)
    elseif (!preg_match('/^09\d{9}$/', $phone_number)) {
        $message = "<div style='color:#dc2626; padding:10px; margin-bottom:15px; border:1px solid #fca5a5; background: #fef2f2; border-radius: 6px;'>Phone number must be a valid 11-digit PH mobile number starting with 09 (e.g., 09123456789).</div>";
    } 
    else {
        // Check for duplicate email
        $check_stmt = $conn->prepare("SELECT user_id FROM user WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        
        if ($check_stmt->get_result()->num_rows > 0) {
            $message = "<div style='color:#dc2626; padding:10px; margin-bottom:15px; border:1px solid #fca5a5; background: #fef2f2; border-radius: 6px;'>Email address is already registered!</div>";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO user (first_name, last_name, email, password_hash, phone_number) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $first_name, $last_name, $email, $password_hash, $phone_number);

            if ($stmt->execute()) {
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['first_name'] = $first_name;
                $_SESSION['role'] = 'user';

                header("Location: index.php");
                exit;
            } else {
                $message = "<div style='color:#dc2626; padding:10px; margin-bottom:15px; border:1px solid #fca5a5; background: #fef2f2; border-radius: 6px;'>Error creating account. Please try again.</div>";
            }
        }
    }
}

include 'includes/header.php';
?>

<div class="container" style="max-width: 500px; margin: 40px auto; padding: 0 20px;">
    <?php echo $message; ?>
</div>

<?php include 'includes/footer.php'; ?>