<?php
// ParcelPoint - Student Login
session_start();
require_once __DIR__ . '/../database/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = trim((string) ($_POST['identity'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($identity === '' || $password === '') {
        $error = 'Please enter your email or phone number and password.';
    } else {
        try {
            // Find the account, role and residential college using bound parameters.
            $stmt = $conn->prepare("SELECT u.*, r.Role_name, c.College_name
                FROM `user` u
                INNER JOIN `roles` r ON u.User_role_ID = r.Role_ID
                LEFT JOIN `college` c ON u.User_college_ID = c.College_ID
                WHERE u.User_email = :email OR u.User_no_phone = :phone");
            $stmt->execute(['email' => $identity, 'phone' => $identity]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user &&
                password_verify($password, $user['User_password_hash']) &&
                strtolower(trim($user['Role_name'])) === 'student' &&
                strtolower(trim($user['User_account_status'])) === 'active') {
                // Start a fresh authenticated session before redirecting.
                session_regenerate_id(true);
                $_SESSION = [];
                $_SESSION['user_id'] = $user['User_ID'];
                $_SESSION['user_full_name'] = $user['User_full_name'];
                $_SESSION['user_email'] = $user['User_email'];
                $_SESSION['role'] = $user['Role_name'];
                $_SESSION['college_id'] = $user['User_college_ID'];
                $_SESSION['college_name'] = $user['College_name'];
                header('Location: ../student-dashboard.php');
                exit;
            }
            $error = 'Invalid login credentials or account access.';
        } catch (PDOException $e) {
            error_log('ParcelPoint login query failed: ' . $e->getMessage());
            $error = 'Unable to process login. Please check the database configuration.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login | ParcelPoint</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at 85% 20%, #FFFFFF 0%, transparent 30%),
                linear-gradient(135deg, #F5F8FD, #DFEAF7);
            color: #26364A;
            display: flex;
            flex-direction: column;
        }

        /* Header */

        .header {
            padding: 15px 7%;
            background: rgba(255,255,255,0.8);
            border-bottom: 1px solid #E7EDF5;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .brand img {
            width: 46px;
            height: 46px;
            object-fit: contain;
        }

        .brand-name {
            font-size: 20px;
            font-weight: 700;
            color: #17365D;
        }

        .brand-tagline {
            font-size: 10px;
            color: #8290A3;
            letter-spacing: 1px;
            margin-top: 4px;
        }

        /* Main layout */

        .main {
            flex: 1;
            width: 100%;
            max-width: 1120px;
            margin: auto;
            padding: 38px 30px;
            display: grid;
            grid-template-columns: 1fr 420px;
            align-items: center;
            gap: 65px;
        }

        /* Introduction */

        .intro-label {
            display: inline-block;
            padding: 8px 13px;
            border-radius: 30px;
            background: #FFFFFF;
            color: #416B9B;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            margin-bottom: 20px;
        }

        .intro h1 {
            font-size: 42px;
            line-height: 1.2;
            color: #17365D;
            margin-bottom: 16px;
        }

        .intro h1 span {
            color: #527DAE;
        }

        .intro-description {
            max-width: 430px;
            font-size: 14px;
            line-height: 1.8;
            color: #718198;
        }

        .feature-list {
            margin-top: 27px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            color: #405570;
        }

        .feature-icon {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: #FFFFFF;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #416B9B;
            font-weight: 700;
        }

        /* Login section */

        .login-container {
            width: 100%;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 14px;
            color: #58708E;
            font-size: 12px;
            text-decoration: none;
        }

        .back-link:hover {
            color: #17365D;
        }

        .login-card {
            width: 100%;
            background: #FFFFFF;
            padding: 32px;
            border-radius: 14px;
            border: 1px solid #E8EDF4;
            box-shadow: 0 12px 35px rgba(23,54,93,0.09);
        }

        .login-heading {
            text-align: center;
            margin-bottom: 25px;
        }

        .student-icon {
            width: 55px;
            height: 55px;
            margin: 0 auto 13px;
            border-radius: 15px;
            background: #EAF1FA;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 26px;
        }

        .login-heading h2 {
            font-size: 23px;
            color: #17365D;
            margin-bottom: 8px;
        }

        .login-heading p {
            font-size: 12px;
            line-height: 1.6;
            color: #8995A5;
        }

        /* Form */

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #34465D;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            height: 45px;
            padding: 0 13px;
            border: 1px solid #DCE3EC;
            border-radius: 7px;
            outline: none;
            background: #FCFDFE;
            font-size: 12px;
            color: #26364A;
        }

        .form-group input:focus {
            border-color: #5279A8;
            box-shadow: 0 0 0 3px rgba(82,121,168,0.10);
        }

        .form-group input::placeholder {
            color: #AAB4C1;
        }

        .forgot-password {
            display: block;
            text-align: right;
            margin: -3px 0 20px;
            color: #416B9B;
            font-size: 12px;
            text-decoration: none;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .login-button {
            width: 100%;
            height: 46px;
            border: none;
            border-radius: 7px;
            background: #17365D;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .login-button:hover {
            background: #274D78;
        }

        .register-text {
            text-align: center;
            margin-top: 21px;
            font-size: 12px;
            color: #8793A3;
        }

        .register-text a {
            color: #416B9B;
            font-weight: 700;
            text-decoration: none;
        }

        /* Footer */

        .footer {
            padding: 15px;
            text-align: center;
            font-size: 11px;
            color: #8290A3;
        }

        /* Responsive */

        @media (max-width: 900px) {
            .main {
                max-width: 520px;
                grid-template-columns: 1fr;
                gap: 22px;
                padding: 30px 22px;
            }

            .intro {
                text-align: center;
            }

            .intro h1 {
                font-size: 30px;
                margin-bottom: 10px;
            }

            .intro-description {
                margin: auto;
                font-size: 13px;
            }

            .feature-list {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .header {
                padding: 13px 5%;
            }

            .main {
                padding: 25px 17px;
            }

            .login-card {
                padding: 27px 22px;
            }

            .intro h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

    <header class="header">
        <div class="brand">
            <img src="../images/parcelpoint-logo.png" alt="ParcelPoint Logo">

            <div>
                <div class="brand-name">ParcelPoint</div>
                <div class="brand-tagline">CAMPUS PARCEL SERVICES</div>
            </div>
        </div>
    </header>

    <main class="main">

        <section class="intro">

            <div class="intro-label">
                YOUR CAMPUS PARCEL PORTAL
            </div>

            <h1>
                Your Parcels,<br>
                <span>Made Simple.</span>
            </h1>

            <p class="intro-description">
                A smarter way to manage your campus parcels.
                Track deliveries, stay updated and view your
                collection history in one convenient place.
            </p>

            <div class="feature-list">

                <div class="feature">
                    <div class="feature-icon">✓</div>
                    <span>Track your parcel delivery status</span>
                </div>

                <div class="feature">
                    <div class="feature-icon">✓</div>
                    <span>Stay updated on parcel collection</span>
                </div>

                <div class="feature">
                    <div class="feature-icon">✓</div>
                    <span>View your collection history</span>
                </div>

            </div>

        </section>

        <section class="login-container">

            <a href="../index.html" class="back-link">
                &#8592; Back to Welcome Page
            </a>

            <div class="login-card">

                <div class="login-heading">

                    <div class="student-icon">&#127891;</div>

                    <h2>Student Sign In</h2>

                    <p>
                        Welcome back! Please sign in to access
                        your ParcelPoint account.
                    </p>

                </div>

                <?php if ($error !== ''): ?>
                    <p role="alert" style="color: #B42318; font-size: 12px; margin-bottom: 15px;">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                <?php endif; ?>

                <form action="student-login.php" method="POST">

                    <div class="form-group">
                        <label for="identity">
                            Email Address or Phone Number
                        </label>

                        <input
                            type="text"
                            id="identity"
                            name="identity"
                            placeholder="Enter your email or phone number"
                            autocomplete="username"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                  <div class="forgot-password">
 <a href="forgot-password.php"
   class="forgot-link"
   style="color: #416B9B !important;
          text-decoration: none !important;
          font-size: 12px;
          font-weight: 600;">
    Forgot Password?
</a>
</div>

                    <button type="submit" class="login-button">
                        Sign In
                    </button>

                </form>

                <div class="register-text">
                    Don't have an account?
                    <a href="student-register.php">Create Account</a>
                </div>

            </div>

        </section>

    </main>

    <footer class="footer">
        &copy; 2026 ParcelPoint Campus Parcel Services.
        All rights reserved.
    </footer>

</body>
</html>
