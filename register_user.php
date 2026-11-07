<?php
include 'config/db.php';
session_start();

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $phone_number = trim($_POST['phone_number']);

    $check_stmt = $conn->prepare("SELECT user_id FROM user WHERE email = ?");
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    
    if ($check_stmt->get_result()->num_rows > 0) {
        $message = "<div style='color:red; padding:10px; margin-bottom:15px; border:1px solid red; background: #fef2f2;'>Email is already registered!</div>";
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
            $message = "<div style='color:red; padding:10px; margin-bottom:15px; border:1px solid red; background: #fef2f2;'>Error creating account.</div>";
        }
    }
}

include 'includes/header.php';
?>

<div class="container" style="max-width: 500px;">
    <?php echo $message; ?>
</div>

<?php include 'includes/footer.php'; ?>