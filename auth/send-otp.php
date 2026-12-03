
<?php

session_start();

require_once __DIR__ . '/../config/mail.php';

// Accept email address from the form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Invalid request.');
}

$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);

if (!$email) {
    exit('Please enter a valid email address.');
}

// Generate a random 6-digit OTP
$otp = (string) random_int(100000, 999999);

// Set OTP expiration time (5 minutes)
$_SESSION['reset_otp'] = password_hash($otp, PASSWORD_DEFAULT);
$_SESSION['reset_email'] = $email;
$_SESSION['reset_otp_expiry'] = time() + 300;

// Send OTP to the recipient's email
if (sendOTPEmail($email, $otp)) {

    header('Location: verify-email.php');
    exit;

} else {

    unset(
        $_SESSION['reset_otp'],
        $_SESSION['reset_email'],
        $_SESSION['reset_otp_expiry']
    );

    exit('Unable to send verification code. Please try again.');
}

?>
