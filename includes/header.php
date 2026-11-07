<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPulse - Event Registration System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Header Base Styling */
        header {
            background-color: #0f172a;
            color: #ffffff;
            padding: 0.85rem 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .brand-logo {
            font-size: 1.35rem;
            font-weight: 700;
            color: #ffffff;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .brand-logo span {
            color: #38bdf8;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .nav-link {
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .nav-link:hover {
            color: #ffffff;
        }

        /* Action Buttons */
        .btn-header-action {
            background: #059669;
            color: #ffffff !important;
            padding: 7px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: background 0.2s ease;
        }

        .btn-header-action:hover {
            background: #047857;
        }

        .btn-admin {
            background: #dc2626;
        }
        .btn-admin:hover {
            background: #b91c1c;
        }

        .btn-venue {
            background: #475569;
        }
        .btn-venue:hover {
            background: #334155;
        }

        .btn-login {
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            padding: 6px 12px;
        }

        .btn-signup {
            background: #2563eb;
            color: #ffffff !important;
            padding: 7px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: background 0.2s ease;
        }

        .btn-signup:hover {
            background: #1d4ed8;
        }

        /* Modal Overlay & Box Styling */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(15, 23, 42, 0.70);
            backdrop-filter: blur(5px);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-box {
            background: #ffffff;
            width: 90%;
            max-width: 420px;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
            position: relative;
            animation: modalFadeIn 0.2s ease-out;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .close-btn {
            position: absolute;
            top: 18px; right: 20px;
            font-size: 1.4rem;
            color: #94a3b8;
            cursor: pointer;
            border: none;
            background: none;
            line-height: 1;
        }

        .close-btn:hover { color: #0f172a; }

        .modal-toggle-link {
            color: #2563eb;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
        }

        .modal-toggle-link:hover {
            text-decoration: underline;
        }

        .form-control-input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.9rem;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }

        .form-control-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
    </style>
</head>
<body>
    <header>
        <a href="index.php" class="brand-logo">Event<span>Pulse</span></a>
        <nav>
            <a href="index.php" class="nav-link">Browse Events</a>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="my_registrations.php" class="nav-link">My Tickets</a>
                <a href="my_hosted_events.php" class="nav-link">My Hosted Events</a>
                
                <a href="create_event.php" class="btn-header-action">+ Host Event</a>
                
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="admin_dashboard.php" class="btn-header-action btn-admin">Admin Dashboard</a>
                    <a href="manage_venues.php" class="btn-header-action btn-venue">Venues</a>
                <?php endif; ?>

                <span style="color: #64748b; font-size: 0.9rem; margin: 0 4px;">|</span>
                <span style="color: #cbd5e1; font-size: 0.85rem; font-weight: 500;">Hi, <?php echo htmlspecialchars($_SESSION['first_name']); ?></span>
                <a href="logout.php" style="color: #f87171; text-decoration: none; font-size: 0.85rem; font-weight: 600; margin-left: 4px;">Logout</a>
            <?php else: ?>
                <!-- Buttons Trigger Modals -->
                <a href="#" onclick="openModal('loginModal')" class="btn-login">Login</a>
                <a href="#" onclick="openModal('signupModal')" class="btn-signup">Sign Up</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- LOGIN MODAL -->
    <div id="loginModal" class="modal-overlay">
        <div class="modal-box">
            <button class="close-btn" onclick="closeModal('loginModal')">&times;</button>
            <h2 style="margin-bottom: 6px; color: #0f172a; font-size: 1.35rem; font-weight: 700;">Welcome Back</h2>
            <p style="color: #64748b; font-size: 0.85rem; margin-bottom: 20px;">Please enter your credentials to access your account.</p>
            
            <form method="POST" action="login.php">
                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #334155; font-size: 0.85rem;">Email Address</label>
                    <input type="email" name="email" required placeholder="jeffbata@example.com" class="form-control-input">
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #334155; font-size: 0.85rem;">Password</label>
                    <input type="password" name="password" required placeholder="••••••••" class="form-control-input">
                </div>
                <button type="submit" style="width: 100%; background: #2563eb; color: #ffffff; border: none; padding: 11px; border-radius: 6px; font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: background 0.2s;">Sign In</button>
            </form>
            <br>
            <p style="font-size: 0.85rem; text-align: center; color: #64748b; margin-top: 5px;">Don't have an account? <span class="modal-toggle-link" onclick="switchModal('loginModal', 'signupModal')">Sign up here</span></p>
        </div>
    </div>

    <!-- SIGN UP MODAL -->
    <div id="signupModal" class="modal-overlay">
        <div class="modal-box">
            <button class="close-btn" onclick="closeModal('signupModal')">&times;</button>
            <h2 style="margin-bottom: 6px; color: #0f172a; font-size: 1.35rem; font-weight: 700;">Create Account</h2>
            <p style="color: #64748b; font-size: 0.85rem; margin-bottom: 18px;">One account lets you book tickets and host events.</p>
            
            <form method="POST" action="register_user.php">
                <div style="margin-bottom: 12px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #334155; font-size: 0.85rem;">First Name</label>
                    <input type="text" name="first_name" required placeholder="Jeff" class="form-control-input">
                </div>
                <div style="margin-bottom: 12px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #334155; font-size: 0.85rem;">Last Name</label>
                    <input type="text" name="last_name" required placeholder="Bata" class="form-control-input">
                </div>
                <div style="margin-bottom: 12px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #334155; font-size: 0.85rem;">Email Address</label>
                    <input type="email" name="email" required placeholder="jeffbata@example.com" class="form-control-input">
                </div>
                <div style="margin-bottom: 12px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #334155; font-size: 0.85rem;">Password</label>
                    <input type="password" name="password" required placeholder="••••••••" class="form-control-input">
                </div>
                <div style="margin-bottom: 18px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #334155; font-size: 0.85rem;">Phone Number</label>
                    <input type="text" name="phone_number" placeholder="09123456789" class="form-control-input">
                </div>
                <button type="submit" style="width: 100%; background: #2563eb; color: #ffffff; border: none; padding: 11px; border-radius: 6px; font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: background 0.2s;">Create Account</button>
            </form>
            <br>
            <p style="font-size: 0.85rem; text-align: center; color: #64748b; margin-top: 5px;">Already have an account? <span class="modal-toggle-link" onclick="switchModal('signupModal', 'loginModal')">Login here</span></p>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).style.display = 'flex';
        }

        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }

        function switchModal(closeId, openId) {
            closeModal(closeId);
            openModal(openId);
        }

        // Close modal if user clicks backdrop
        window.onclick = function(event) {
            if (event.target.classList.contains('modal-overlay')) {
                event.target.style.display = 'none';
            }
        }
    </script>