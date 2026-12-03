
<?php
session_start();

$emailValue = $_SESSION['reset_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password | ParcelPoint</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background: linear-gradient(135deg, #F5F8FD, #DFEAF7);
    color: #26364A;
}

.header {
    padding: 15px 7%;
    background: #fff;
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
    align-items: center;
    justify-content: center;
    padding: 35px 18px;
}

.reset-card {
    width: 100%;
    max-width: 480px;
    padding: 40px 36px;
    background: #fff;
    border: 1px solid #E8EDF4;
    border-radius: 15px;
    box-shadow: 0 12px 35px rgba(23,54,93,.09);
}

.icon-box {
    width: 66px;
    height: 66px;
    margin: 0 auto 20px;
    border-radius: 18px;
    background: #EAF1FA;
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon-box svg {
    width: 30px;
    height: 30px;
    stroke: #17365D;
    fill: none;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

h1 {
    text-align: center;
    font-size: 25px;
    color: #17365D;
    margin-bottom: 10px;
}

.description {
    text-align: center;
    color: #8995A5;
    font-size: 13px;
    line-height: 1.7;
    margin-bottom: 27px;
}

.method-label,
.input-label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #34465D;
    margin-bottom: 11px;
}

.method-options {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 24px;
}

.method-option input {
    position: absolute;
    opacity: 0;
    width: 1px;
    height: 1px;
}

.method-option label {
    min-height: 78px;
    padding: 13px 11px;
    border: 1px solid #DCE3EC;
    border-radius: 9px;
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}

.method-option input:checked + label {
    border: 1.5px solid #416B9B;
    background: #F2F6FC;
}

.method-option input:focus-visible + label {
    outline: 2px solid #416B9B;
    outline-offset: 3px;
}

.method-option svg {
    width: 23px;
    height: 23px;
    flex-shrink: 0;
    stroke: #416B9B;
    fill: none;
    stroke-width: 1.8;
}

.method-option strong {
    display: block;
    font-size: 12px;
    color: #34465D;
}

.method-option small {
    display: block;
    font-size: 10px;
    color: #8995A5;
    margin-top: 4px;
}

.form-group {
    margin-bottom: 19px;
}

.form-group input {
    width: 100%;
    height: 49px;
    padding: 0 14px;
    border: 1px solid #DCE3EC;
    border-radius: 7px;
    outline: none;
    background: #FCFDFE;
    font-size: 13px;
    color: #26364A;
}

.form-group input:focus {
    border-color: #5279A8;
    box-shadow: 0 0 0 3px rgba(82,121,168,.10);
}

.helper-text {
    color: #8995A5;
    font-size: 11px;
    line-height: 1.6;
    margin-top: 8px;
}

.message {
    display: none;
    padding: 11px 13px;
    margin-bottom: 16px;
    border-radius: 7px;
    font-size: 12px;
    line-height: 1.5;
    color: #B93838;
    background: #FFF0F0;
    border: 1px solid #F4D0D0;
}

.message.visible {
    display: block;
}

.submit-button {
    width: 100%;
    height: 49px;
    border: none;
    border-radius: 7px;
    background: #17365D;
    color: #fff;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
}

.submit-button:hover {
    background: #274D78;
}

.back-link {
    display: block;
    margin-top: 23px;
    text-align: center;
    color: #58708E;
    font-size: 12px;
    text-decoration: none;
}

.back-link:hover {
    text-decoration: underline;
}

.footer {
    padding: 16px;
    text-align: center;
    color: #8290A3;
    font-size: 11px;
}

@media(max-width: 480px) {
    .reset-card {
        padding: 32px 21px;
    }

    .method-options {
        gap: 8px;
    }

    .method-option label {
        gap: 7px;
        padding: 11px 8px;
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
    <section class="reset-card">

        <div class="icon-box">
            <svg viewBox="0 0 24 24">
                <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                <path d="m3 7 9 7 9-7"></path>
            </svg>
        </div>

        <h1>Forgot Password?</h1>

        <p class="description">
            Choose how you want to receive your password reset code.
        </p>

        <form method="POST" action="send-otp.php" id="recoveryForm" novalidate>

            <span class="method-label">Verification Method</span>

            <div class="method-options">

                <div class="method-option">
                    <input
                        type="radio"
                        name="recovery_method"
                        id="emailMethod"
                        value="email"
                        checked
                    >

                    <label for="emailMethod">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                            <path d="m3 7 9 7 9-7"></path>
                        </svg>
                        <span>
                            <strong>Email Address</strong>
                            <small>Receive code by email</small>
                        </span>
                    </label>
                </div>

                <div class="method-option">
                    <input
                        type="radio"
                        name="recovery_method"
                        id="phoneMethod"
                        value="phone"
                    >

                    <label for="phoneMethod">
                        <svg viewBox="0 0 24 24">
                            <rect x="6" y="2" width="12" height="20" rx="2"></rect>
                            <path d="M10 18h4"></path>
                        </svg>
                        <span>
                            <strong>Phone Number</strong>
                            <small>Receive code by SMS</small>
                        </span>
                    </label>
                </div>

            </div>

            <div class="form-group" id="emailGroup">
                <label class="input-label" for="email">
                    Registered Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your registered email"
                    value="<?= htmlspecialchars($emailValue, ENT_QUOTES, 'UTF-8') ?>"
                    autocomplete="email"
                    required
                >

                <p class="helper-text">
                    Enter the email address linked to your account.
                </p>
            </div>

            <div class="form-group" id="phoneGroup" hidden>
                <label class="input-label" for="phone">
                    Registered Phone Number
                </label>

                <input
                    type="tel"
                    id="phone"
                    placeholder="Enter your registered phone number"
                    autocomplete="tel"
                    disabled
                >

                <p class="helper-text">
                    SMS verification will be available once the SMS service is connected.
                </p>
            </div>

            <div class="message" id="formMessage" role="alert"></div>

            <button type="submit" class="submit-button" id="submitButton">
                Send Verification Code
            </button>

        </form>

        <a href="student-login.php" class="back-link">
            Back to Sign In
        </a>

    </section>
</main>

<footer class="footer">
    &copy; 2026 ParcelPoint Campus Parcel Services.
    All rights reserved.
</footer>

<script>
const emailMethod = document.getElementById('emailMethod');
const phoneMethod = document.getElementById('phoneMethod');
const emailGroup = document.getElementById('emailGroup');
const phoneGroup = document.getElementById('phoneGroup');
const emailInput = document.getElementById('email');
const phoneInput = document.getElementById('phone');
const formMessage = document.getElementById('formMessage');
const submitButton = document.getElementById('submitButton');

function updateMethod() {
    const useEmail = emailMethod.checked;

    emailGroup.hidden = !useEmail;
    phoneGroup.hidden = useEmail;

    emailInput.disabled = !useEmail;
    emailInput.required = useEmail;

    phoneInput.disabled = useEmail;
    phoneInput.required = !useEmail;

    submitButton.textContent = useEmail
        ? 'Send Verification Code'
        : 'Continue';

    formMessage.classList.remove('visible');
    formMessage.textContent = '';
}

emailMethod.addEventListener('change', updateMethod);
phoneMethod.addEventListener('change', updateMethod);

document.getElementById('recoveryForm').addEventListener('submit', function(event) {
    if (phoneMethod.checked) {
        event.preventDefault();

        formMessage.textContent =
            'SMS verification is not available yet. Please use Email Address for now.';

        formMessage.classList.add('visible');
        return;
    }

    if (!emailInput.value.trim() || !emailInput.checkValidity()) {
        event.preventDefault();

        formMessage.textContent =
            'Please enter a valid email address.';

        formMessage.classList.add('visible');
        emailInput.focus();
    }
});

updateMethod();
</script>

</body>
</html>
