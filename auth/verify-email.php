
<?php
session_start();

// ParcelPoint - Email Verification

$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $enteredOTP = trim($_POST['otp'] ?? '');

    if (
        empty($_SESSION['reset_otp']) ||
        empty($_SESSION['reset_otp_expiry'])
    ) {
        $errorMessage = 'No active verification code. Please request a new code.';
    }
    elseif (time() > $_SESSION['reset_otp_expiry']) {
        $errorMessage = 'Your verification code has expired. Please request a new code.';
    }
    elseif (!preg_match('/^[0-9]{6}$/', $enteredOTP)) {
        $errorMessage = 'Please enter a valid 6-digit code.';
    }
   elseif (password_verify($enteredOTP, $_SESSION['reset_otp'])) {

    // Mark OTP as successfully verified
    $_SESSION['reset_otp_verified'] = true;

    // Pass the verified email to the reset password page
    $_SESSION['reset_request_email'] = $_SESSION['reset_email'];

    // Allow 10 minutes to reset the password
    $_SESSION['reset_request_expires'] = time() + 600;

    header('Location: reset-password.php');
    exit;

}
    else {
        $errorMessage = 'Incorrect verification code. Please try again.';
    }
}

$registeredEmail = $_SESSION['reset_email'] ?? '';

$remainingTime = 0;

if (!empty($_SESSION['reset_otp_expiry'])) {
    $remainingTime = max(0, $_SESSION['reset_otp_expiry'] - time());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Email Verification | ParcelPoint</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    min-height: 100vh;
    background: linear-gradient(135deg, #F5F8FD, #DFEAF7);
    color: #26364A;
    display: flex;
    flex-direction: column;
}

.header {
    padding: 15px 7%;
    background: rgba(255,255,255,.9);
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

.main {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 30px 18px;
}

.verify-card {
    width: 100%;
    max-width: 550px;
    background: #FFFFFF;
    padding: 45px 40px;
    border-radius: 16px;
    border: 1px solid #E8EDF4;
    box-shadow: 0 12px 35px rgba(23,54,93,.09);
    text-align: center;
}

.email-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 20px;
    border-radius: 22px;
    background: #EAF1FA;
    display: flex;
    justify-content: center;
    align-items: center;
}

.email-icon svg {
    width: 34px;
    height: 34px;
    stroke: #17365D;
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.verify-card h1 {
    font-size: 28px;
    color: #17365D;
    margin-bottom: 12px;
}

.description {
    color: #8995A5;
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 25px;
}

.email-display {
    color: #416B9B;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.code-label {
    display: block;
    text-align: left;
    font-size: 14px;
    font-weight: 600;
    color: #34465D;
    margin-bottom: 12px;
}

.otp-inputs {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-bottom: 9px;
}

.otp-inputs input {
    width: 60px;
    height: 65px;
    border: 1px solid #DCE3EC;
    border-radius: 9px;
    outline: none;
    text-align: center;
    font-size: 24px;
    font-weight: 700;
    color: #17365D;
    background: #FCFDFE;
}

.otp-inputs input:focus {
    border-color: #5279A8;
    box-shadow: 0 0 0 3px rgba(82,121,168,.10);
}

.otp-inputs input.invalid {
    border-color: #D94A4A;
    animation: shake .3s ease;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    20%, 60% { transform: translateX(-4px); }
    40%, 80% { transform: translateX(4px); }
}

.error-message {
    display: none;
    text-align: left;
    color: #D94A4A;
    font-size: 12px;
    margin-top: 10px;
    line-height: 1.5;
}

.error-message.visible {
    display: block;
}

.server-error {
    display: block;
    padding: 10px 12px;
    margin-top: 12px;
    border-radius: 7px;
    background: #FFF0F0;
    color: #C03939;
    font-size: 12px;
    text-align: left;
    line-height: 1.5;
}

.timer {
    font-size: 13px;
    color: #8995A5;
    margin: 24px 0;
}

.timer span {
    color: #416B9B;
    font-weight: 700;
}

.verify-button {
    width: 100%;
    height: 55px;
    background: #17365D;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: background .2s;
}

.verify-button:hover {
    background: #274D78;
}

.verify-button:disabled {
    background: #AAB4C1;
    cursor: not-allowed;
}

.resend-text {
    margin-top: 25px;
    color: #8995A5;
    font-size: 13px;
}

.resend-button {
    border: none;
    background: transparent;
    color: #416B9B;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

.resend-button:disabled {
    color: #AAB4C1;
    cursor: not-allowed;
}

.back-link {
    display: inline-block;
    margin-top: 28px;
    color: #58708E;
    font-size: 13px;
    text-decoration: none;
}

.back-link:hover {
    text-decoration: underline;
}

.footer {
    padding: 18px;
    text-align: center;
    font-size: 12px;
    color: #8290A3;
}

@media (max-width: 480px) {

    .verify-card {
        padding: 35px 20px;
    }

    .verify-card h1 {
        font-size: 23px;
    }

    .otp-inputs {
        gap: 6px;
    }

    .otp-inputs input {
        width: 43px;
        height: 52px;
        font-size: 20px;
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

    <section class="verify-card">

        <div class="email-icon">
            <svg viewBox="0 0 24 24">
                <rect x="3" y="5" width="18" height="14" rx="1"></rect>
                <path d="M3 7l9 7 9-7"></path>
            </svg>
        </div>

        <h1>Verify Your Email</h1>

        <p class="description">
            We've sent a verification code to your email address.
            Please enter the 6-digit code to verify your account.
        </p>

        <p class="description">
            Verification email:
            <span class="email-display">
                <?= htmlspecialchars($registeredEmail ?: 'Email not available') ?>
            </span>
        </p>

        <form id="otpForm" method="POST" action="" novalidate>

            <label class="code-label">Verification Code</label>

            <div class="otp-inputs">

                <?php for ($i = 0; $i < 6; $i++): ?>

                    <input
                        type="text"
                        maxlength="1"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        aria-label="Digit <?= $i + 1 ?>"
                    >

                <?php endfor; ?>

            </div>

            <input type="hidden" name="otp" id="otpValue">

            <div class="error-message" id="otpError"></div>

            <?php if (!empty($errorMessage)): ?>

                <div class="server-error">
                    <?= htmlspecialchars($errorMessage) ?>
                </div>

            <?php endif; ?>

            <div class="timer">
                Code expires in
                <span id="countdown">00:00</span>
            </div>

            <button type="submit" class="verify-button">
                Verify Email
            </button>

        </form>

        <div class="resend-text">

            Didn't receive the code?

            <form method="POST" action="send-otp.php" style="display:inline;">

                <input
                    type="hidden"
                    name="email"
                    value="<?= htmlspecialchars($registeredEmail) ?>"
                >

                <button
                    type="submit"
                    class="resend-button"
                    id="resendButton"
                    <?= $remainingTime > 0 ? 'disabled' : '' ?>
                >
                    Resend Code
                </button>

            </form>

        </div>

        <a href="forgot-password.php" class="back-link">
            &larr; Back to Forgot Password
        </a>

    </section>

</main>

<footer class="footer">

    &copy; 2026 ParcelPoint Campus Parcel Services.
    All rights reserved.

</footer>

<script>

const otpInputs = [
    ...document.querySelectorAll(".otp-inputs input")
];

const otpForm = document.getElementById("otpForm");
const otpValue = document.getElementById("otpValue");
const otpError = document.getElementById("otpError");
const countdown = document.getElementById("countdown");
const resendButton = document.getElementById("resendButton");

let remaining = <?= (int)$remainingTime ?>;

function updateCountdown() {

    const minutes = String(
        Math.floor(remaining / 60)
    ).padStart(2, "0");

    const seconds = String(
        remaining % 60
    ).padStart(2, "0");

    countdown.textContent = `${minutes}:${seconds}`;

}

function startCountdown() {

    updateCountdown();

    const timer = setInterval(() => {

        if (remaining > 0) {

            remaining--;

            updateCountdown();

        } else {

            clearInterval(timer);

            resendButton.disabled = false;

        }

    }, 1000);

}

otpInputs.forEach((input, index) => {

    input.addEventListener("input", () => {

        input.value = input.value
            .replace(/[^0-9]/g, "")
            .slice(0, 1);

        input.classList.remove("invalid");

        otpError.classList.remove("visible");

        if (input.value && index < otpInputs.length - 1) {

            otpInputs[index + 1].focus();

        }

    });

    input.addEventListener("keydown", event => {

        if (
            event.key === "Backspace" &&
            !input.value &&
            index > 0
        ) {

            otpInputs[index - 1].focus();

        }

        if (
            event.key === "ArrowLeft" &&
            index > 0
        ) {

            otpInputs[index - 1].focus();

        }

        if (
            event.key === "ArrowRight" &&
            index < 5
        ) {

            otpInputs[index + 1].focus();

        }

    });

    input.addEventListener("paste", event => {

        event.preventDefault();

        const pasted = event.clipboardData
            .getData("text")
            .replace(/\D/g, "")
            .slice(0, 6);

        pasted.split("").forEach((digit, i) => {

            otpInputs[i].value = digit;

        });

        otpInputs[Math.min(pasted.length, 5)].focus();

    });

});

otpForm.addEventListener("submit", event => {

    const code = otpInputs
        .map(input => input.value)
        .join("");

    otpValue.value = code;

    if (code.length !== 6) {

        event.preventDefault();

        otpInputs.forEach(input => {

            if (!input.value) {

                input.classList.add("invalid");

            }

        });

        otpError.textContent =
            "Please enter all 6 digits of the verification code.";

        otpError.classList.add("visible");

        return;

    }

    if (remaining <= 0) {

        event.preventDefault();

        otpError.textContent =
            "Your verification code has expired. Please request a new code.";

        otpError.classList.add("visible");

    }

});

startCountdown();

</script>

</body>
</html>
