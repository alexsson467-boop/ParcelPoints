<?php
session_start();

// Require a fresh OTP verification for the email in this recovery request.
$email = filter_var($_SESSION['reset_request_email'] ?? '', FILTER_VALIDATE_EMAIL);
if (
    ($_SESSION['reset_otp_verified'] ?? false) !== true ||
    !$email ||
    time() >= (int) ($_SESSION['reset_request_expires'] ?? 0)
) {
    unset($_SESSION['reset_otp_verified'], $_SESSION['reset_request_email'],
        $_SESSION['reset_request_expires'], $_SESSION['reset_csrf']);
    header('Location: forgot-password.php');
    exit;
}

require_once __DIR__ . '/../database/db.php';

$error = '';
$success = false;
if (empty($_SESSION['reset_csrf'])) {
    $_SESSION['reset_csrf'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $csrf = $_POST['reset_csrf'] ?? '';

    if (!is_string($csrf) || !hash_equals($_SESSION['reset_csrf'], $csrf)) {
        $error = 'Invalid request. Please refresh the page and try again.';
    } elseif (!is_string($newPassword) || !is_string($confirmPassword) ||
        $newPassword === '' || $confirmPassword === '') {
        $error = 'Please fill in both password fields.';
    } elseif (strlen($newPassword) < 8) {
        $error = 'Password must contain at least 8 characters.';
    } elseif (strlen($newPassword) > 72 || strpos($newPassword, "\0") !== false) {
        $error = 'Password must not exceed 72 bytes or contain null characters.';
    } elseif (!preg_match('/[A-Z]/', $newPassword)) {
        $error = 'Password must contain at least one uppercase letter.';
    } elseif (!preg_match('/[a-z]/', $newPassword)) {
        $error = 'Password must contain at least one lowercase letter.';
    } elseif (!preg_match('/[0-9]/', $newPassword)) {
        $error = 'Password must contain at least one number.';
    } elseif (!preg_match('/[^A-Za-z0-9]/', $newPassword)) {
        $error = 'Password must contain at least one special character.';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'Passwords do not match. Please try again.';
    } else {
        try {
            // Identify the verified active account, not an email from the form.
            $find = $conn->prepare("SELECT User_ID FROM `user`
                WHERE User_email = :email AND User_account_status = 'Active'
                LIMIT 2");
            $find->execute(['email' => $email]);
            $accounts = $find->fetchAll(PDO::FETCH_ASSOC);

            if (count($accounts) !== 1) {
                $error = 'Unable to reset this account. Please request a new verification code.';
            } else {
                // Save a bcrypt hash, never the original password.
                $hash = password_hash($newPassword, PASSWORD_BCRYPT);
                $update = $conn->prepare("UPDATE `user`
                    SET User_password_hash = :hash
                    WHERE User_ID = :id AND User_email = :email
                    AND User_account_status = 'Active'");
                $update->execute([
                    'hash' => $hash,
                    'id' => $accounts[0]['User_ID'],
                    'email' => $email
                ]);

                if ($update->rowCount() !== 1) {
                    $error = 'Password could not be updated. Please try again.';
                } else {
                    // Consume the recovery session so it cannot be reused.
                    unset($_SESSION['reset_otp'], $_SESSION['reset_email'],
                        $_SESSION['reset_otp_expiry'], $_SESSION['reset_otp_verified'],
                        $_SESSION['reset_request_email'], $_SESSION['reset_request_expires'],
                        $_SESSION['reset_csrf'], $_SESSION['pending_new_password_hash'],
                        $_SESSION['reset_otp_attempts']);
                    session_regenerate_id(true);
                    $success = true;
                }
            }
        } catch (PDOException $e) {
            error_log('ParcelPoint password reset failed: ' . $e->getMessage());
            $error = 'Unable to update your password. Please try again later.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reset Password | ParcelPoint</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f3f6fa;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            color: #243447;
        }

        .reset-container {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            padding: 38px 35px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(20, 45, 75, 0.08);
        }

        .icon-container {
            width: 66px;
            height: 66px;
            margin: 0 auto 20px;
            background: #edf4fc;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3478c7;
        }

        .icon-container svg {
            width: 31px;
            height: 31px;
        }

        h1 {
            text-align: center;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 9px;
            color: #243447;
        }

        .subtitle {
            text-align: center;
            font-size: 13px;
            color: #8290a0;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #35465a;
            margin-bottom: 9px;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            width: 100%;
            height: 48px;
            padding: 0 46px 0 14px;
            border: 1px solid #e1e7ef;
            border-radius: 9px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            color: #243447;
            background: #ffffff;
            transition: 0.2s;
        }

        .password-wrapper input:focus {
            border-color: #3478c7;
            box-shadow: 0 0 0 3px rgba(52, 120, 199, 0.10);
        }

        .password-wrapper input::placeholder {
            color: #a3adba;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            color: #8995a3;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3px;
        }

        .toggle-password:hover {
            color: #3478c7;
        }

        .toggle-password svg {
            width: 19px;
            height: 19px;
        }

        .password-rules {
            background: #f5f7fa;
            border-radius: 9px;
            padding: 14px 15px;
            margin-top: 8px;
            margin-bottom: 23px;
        }

        .password-rules p {
            font-size: 11px;
            font-weight: 600;
            color: #596a7d;
            margin-bottom: 9px;
        }

        .password-rules ul {
            list-style: none;
        }

        .password-rules li {
            font-size: 11px;
            color: #8995a3;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .password-rules li:last-child {
            margin-bottom: 0;
        }

        .password-rules li::before {
            content: "";
            width: 5px;
            height: 5px;
            background: #aab5c1;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .error-message {
            background: #fff0f0;
            color: #c0392b;
            border: 1px solid #f5cccc;
            border-radius: 8px;
            padding: 12px;
            font-size: 12px;
            margin-bottom: 18px;
            line-height: 1.5;
        }

        .success-message {
            background: #edf8f0;
            color: #287744;
            border: 1px solid #ccebd5;
            border-radius: 8px;
            padding: 14px;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .submit-button {
            width: 100%;
            height: 49px;
            background: #3478c7;
            border: none;
            border-radius: 9px;
            color: #ffffff;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .submit-button:hover {
            background: #2866ae;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 21px;
            font-size: 12px;
            color: #718096;
            text-decoration: none;
        }

        .back-link:hover {
            color: #3478c7;
        }

        @media (max-width: 480px) {
            .reset-container {
                padding: 30px 23px;
            }

            h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="reset-container">

    <div class="icon-container">
        <svg viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="1.8"
             stroke-linecap="round" stroke-linejoin="round">
            <rect x="4" y="10" width="16" height="11" rx="2"></rect>
            <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
            <path d="M12 14v3"></path>
        </svg>
    </div>

    <h1>Reset Password</h1>

    <p class="subtitle">
        Create a new password for your ParcelPoint account.
    </p>

    <?php if (!empty($error)): ?>
        <div class="error-message">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>

        <div class="success-message">
            Your password has been successfully reset.
            You can now log in using your new password.
        </div>

    <?php else: ?>

        <form method="POST" action="">
            <input type="hidden" name="reset_csrf" value="<?php echo htmlspecialchars($_SESSION['reset_csrf'], ENT_QUOTES, 'UTF-8'); ?>">

            <div class="form-group">
                <label for="new_password">New Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="new_password"
                        name="new_password"
                        placeholder="Enter new password"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('new_password', this)"
                        aria-label="Show new password"
                    >
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        placeholder="Re-enter new password"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('confirm_password', this)"
                        aria-label="Show confirm password"
                    >
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="password-rules">
                <p>Password must contain:</p>
                <ul>
                    <li>At least 8 characters</li>
                    <li>One uppercase letter</li>
                    <li>One lowercase letter</li>
                    <li>One number</li>
                    <li>One special character</li>
                </ul>
            </div>

            <button type="submit" class="submit-button">
                Reset Password
            </button>

        </form>

    <?php endif; ?>

    <a href="student-login.php" class="back-link">
        Back to Login
    </a>

</div>

<script>
function togglePassword(inputId, button) {

    const input = document.getElementById(inputId);

    if (input.type === "password") {
        input.type = "text";
        button.setAttribute("aria-label", "Hide password");
    } else {
        input.type = "password";
        button.setAttribute("aria-label", "Show password");
    }
}
</script>

</body>
</html>
