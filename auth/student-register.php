
<?php
// ParcelPoint - Student Registration
require_once __DIR__ . '/../database/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Registration | ParcelPoint</title>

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
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 35px 18px;
}

.register-container {
    width: 100%;
    max-width: 490px;
}

.back-link {
    display: inline-block;
    margin-bottom: 14px;
    font-size: 12px;
    color: #58708E;
    text-decoration: none;
}

.back-link:hover {
    color: #17365D;
}

.register-card {
    background: #FFFFFF;
    padding: 32px;
    border-radius: 14px;
    border: 1px solid #E8EDF4;
    box-shadow: 0 12px 35px rgba(23,54,93,.09);
}

.heading {
    text-align: center;
    margin-bottom: 25px;
}

.heading-icon {
    width: 55px;
    height: 55px;
    margin: 0 auto 13px;
    border-radius: 15px;
    background: #EAF1FA;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
}

.heading h1 {
    font-size: 23px;
    color: #17365D;
    margin-bottom: 8px;
}

.heading p {
    color: #8995A5;
    font-size: 12px;
    line-height: 1.6;
}

.form-group {
    margin-bottom: 16px;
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
    height: 44px;
    padding: 0 13px;
    border: 1px solid #DCE3EC;
    border-radius: 7px;
    outline: none;
    background: #FCFDFE;
    font-size: 13px;
    color: #26364A;
    transition: border-color .2s, box-shadow .2s;
}

.form-group input:focus {
    border-color: #5279A8;
    box-shadow: 0 0 0 3px rgba(82,121,168,.10);
}

.form-group input::placeholder {
    color: #AAB4C1;
}

.form-group input.invalid {
    border: 1px solid #D94A4A;
    background: #FFF9F9;
    box-shadow: 0 0 0 3px rgba(217,74,74,.07);
}

.form-group input.valid {
    border: 1px solid #39966A;
}

.error-message {
    display: none;
    color: #D94A4A;
    font-size: 11px;
    margin-top: 7px;
    line-height: 1.5;
}

.error-message.visible {
    display: block;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    20%, 60% { transform: translateX(-4px); }
    40%, 80% { transform: translateX(4px); }
}

.shake {
    animation: shake .3s ease;
}

.password-wrapper {
    position: relative;
}

.password-wrapper input {
    padding-right: 65px;
}

.show-password {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    color: #416B9B;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
}

.password-hint {
    margin-top: 8px;
    color: #8995A5;
    font-size: 11px;
    line-height: 1.6;
}

.strength-track {
    height: 5px;
    background: #E8EDF4;
    border-radius: 10px;
    margin-top: 9px;
    overflow: hidden;
}

.strength-bar {
    height: 100%;
    width: 0;
    border-radius: 10px;
    transition: .2s;
}

.strength-text {
    font-size: 11px;
    color: #8995A5;
    margin-top: 5px;
}

.register-button {
    width: 100%;
    height: 46px;
    margin-top: 8px;
    border: none;
    border-radius: 7px;
    background: #17365D;
    color: white;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: .2s;
}

.register-button:hover {
    background: #274D78;
}

.register-button:disabled {
    opacity: .65;
    cursor: not-allowed;
}

.login-text {
    text-align: center;
    margin-top: 20px;
    color: #8793A3;
    font-size: 12px;
}

.login-text a {
    color: #416B9B;
    font-weight: 700;
    text-decoration: none;
}

.footer {
    padding: 15px;
    text-align: center;
    font-size: 11px;
    color: #8290A3;
}

.popup-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(18,36,59,.48);
    z-index: 100;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.popup-overlay.active {
    display: flex;
}

.popup {
    background: white;
    width: 100%;
    max-width: 370px;
    padding: 27px;
    border-radius: 14px;
    text-align: center;
    box-shadow: 0 15px 45px rgba(0,0,0,.15);
}

.popup-icon {
    font-size: 30px;
    margin-bottom: 12px;
}

.popup h2 {
    color: #17365D;
    font-size: 19px;
    margin-bottom: 9px;
}

.popup p {
    color: #718198;
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 20px;
}

.popup button {
    width: 100%;
    padding: 12px;
    background: #17365D;
    border: none;
    border-radius: 7px;
    color: white;
    font-weight: 600;
    cursor: pointer;
}

@media (max-width: 600px) {
    .header {
        padding: 13px 5%;
    }

    .main {
        padding: 25px 16px;
    }

    .register-card {
        padding: 26px 21px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .shake {
        animation: none;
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
    <div class="register-container">

        <a href="student-login.php" class="back-link">
            &#8592; Back to Student Sign In
        </a>

        <div class="register-card">

            <div class="heading">
                <div class="heading-icon">&#127891;</div>
                <h1>Create Student Account</h1>
                <p>Register your account to access ParcelPoint services.</p>
            </div>

            <form id="registerForm" novalidate>

                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName"
                        placeholder="Enter your full name"
                        autocomplete="name">
                    <div class="error-message" id="fullNameError"></div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email"
                        placeholder="example@gmail.com"
                        autocomplete="email">
                    <div class="error-message" id="emailError"></div>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone"
                        placeholder="Enter your phone number"
                        autocomplete="tel">
                    <div class="error-message" id="phoneError"></div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="password-wrapper">
                        <input type="password" id="password"
                            placeholder="Create a strong password"
                            autocomplete="new-password">

                        <button type="button" class="show-password"
                            data-target="password">Show</button>
                    </div>

                    <div class="error-message" id="passwordError"></div>

                    <div class="password-hint">
                        Use at least 8 characters with uppercase,
                        lowercase, number and special character.
                    </div>

                    <div class="strength-track">
                        <div class="strength-bar" id="strengthBar"></div>
                    </div>

                    <div class="strength-text" id="strengthText">
                        Password strength: Not entered
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirmPassword">Confirm Password</label>

                    <div class="password-wrapper">
                        <input type="password" id="confirmPassword"
                            placeholder="Re-enter your password"
                            autocomplete="new-password">

                        <button type="button" class="show-password"
                            data-target="confirmPassword">Show</button>
                    </div>

                    <div class="error-message" id="confirmPasswordError"></div>
                </div>

                <button type="submit" class="register-button">
                    Create Account
                </button>

            </form>

            <div class="login-text">
                Already have an account?
                <a href="student-login.php">Sign In</a>
            </div>

        </div>
    </div>
</main>

<footer class="footer">
    &copy; 2026 ParcelPoint Campus Parcel Services.
    All rights reserved.
</footer>

<div class="popup-overlay" id="popupOverlay">
    <div class="popup">
        <div class="popup-icon" id="popupIcon">!</div>
        <h2 id="popupTitle">Notice</h2>
        <p id="popupMessage"></p>
        <button type="button" id="popupButton">Understood</button>
    </div>
</div>

<script>

// Field validation helpers

function showError(input, message) {
    const error = document.getElementById(input.id + "Error");

    input.classList.remove("valid");
    input.classList.add("invalid");

    error.textContent = message;
    error.classList.add("visible");

    input.classList.remove("shake");
    void input.offsetWidth;
    input.classList.add("shake");
}

function clearError(input) {
    const error = document.getElementById(input.id + "Error");

    input.classList.remove("invalid", "shake");
    error.textContent = "";
    error.classList.remove("visible");
}

function markValid(input) {
    clearError(input);
    input.classList.add("valid");
}

// Show password for one second

document.querySelectorAll(".show-password").forEach(button => {
    let hideTimer;

    button.addEventListener("click", () => {
        const input = document.getElementById(button.dataset.target);

        clearTimeout(hideTimer);

        input.type = "text";
        button.textContent = "Hide";

        hideTimer = setTimeout(() => {
            input.type = "password";
            button.textContent = "Show";
        }, 1000);
    });
});

// Password strength

const passwordInput = document.getElementById("password");
const confirmInput = document.getElementById("confirmPassword");
const strengthBar = document.getElementById("strengthBar");
const strengthText = document.getElementById("strengthText");

function checkPasswordStrength(password) {
    const checks = [
        password.length >= 8,
        /[A-Z]/.test(password),
        /[a-z]/.test(password),
        /[0-9]/.test(password),
        /[^A-Za-z0-9]/.test(password)
    ];

    return checks.filter(Boolean).length;
}

function isStrongPassword(password) {
    return checkPasswordStrength(password) === 5;
}

passwordInput.addEventListener("input", () => {
    const password = passwordInput.value;
    const score = checkPasswordStrength(password);

    const labels = [
        "Not entered", "Very weak", "Weak",
        "Fair", "Good", "Strong"
    ];

    strengthBar.style.width = (score * 20) + "%";
    strengthText.textContent = "Password strength: " + labels[score];

    strengthBar.style.background =
        score <= 2 ? "#D9534F" :
        score <= 3 ? "#E0A13A" :
        score <= 4 ? "#6D9BCB" : "#31966B";

    if (password && isStrongPassword(password)) {
        markValid(passwordInput);
    } else if (passwordInput.classList.contains("invalid")) {
        showError(passwordInput,
            "Password must meet all the security requirements.");
    } else {
        clearError(passwordInput);
    }

    if (confirmInput.value) {
        validateConfirmPassword();
    }
});

// Email validation

function validateEmail() {
    const email = document.getElementById("email");
    const value = email.value.trim();

    if (!value) {
        showError(email, "Email address is required.");
        return false;
    }

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(value)) {
        showError(email, "Please enter a valid email address.");
        return false;
    }

    markValid(email);
    return true;
}

// Phone validation

function validatePhone() {
    const phone = document.getElementById("phone");
    const value = phone.value.trim();

    if (!value) {
        showError(phone, "Phone number is required.");
        return false;
    }

    const phonePattern = /^\+?[0-9\s-]{8,20}$/;

    if (!phonePattern.test(value)) {
        showError(phone, "Please enter a valid phone number.");
        return false;
    }

    markValid(phone);
    return true;
}

// Full name validation

function validateName() {
    const name = document.getElementById("fullName");
    const value = name.value.trim();

    if (!value) {
        showError(name, "Full name is required.");
        return false;
    }

    if (value.length < 2) {
        showError(name, "Please enter your full name.");
        return false;
    }

    markValid(name);
    return true;
}

// Password validation

function validatePassword() {
    const password = passwordInput.value;

    if (!password) {
        showError(passwordInput, "Password is required.");
        return false;
    }

    if (!isStrongPassword(password)) {
        showError(passwordInput,
            "Use at least 8 characters, uppercase, lowercase, a number and a special character.");
        return false;
    }

    markValid(passwordInput);
    return true;
}

// Confirm password validation

function validateConfirmPassword() {
    const confirm = confirmInput;
    const password = passwordInput.value;

    if (!confirm.value) {
        showError(confirm, "Please confirm your password.");
        return false;
    }

    if (confirm.value !== password) {
        showError(confirm, "Passwords do not match. Please try again.");
        return false;
    }

    markValid(confirm);
    return true;
}

// Clear or update errors while typing

document.getElementById("fullName").addEventListener("input", validateName);
document.getElementById("email").addEventListener("input", validateEmail);
document.getElementById("phone").addEventListener("input", validatePhone);
confirmInput.addEventListener("input", validateConfirmPassword);

// Custom popup

const popupOverlay = document.getElementById("popupOverlay");

function showPopup(title, message, icon = "!") {
    document.getElementById("popupTitle").textContent = title;
    document.getElementById("popupMessage").textContent = message;
    document.getElementById("popupIcon").textContent = icon;
    popupOverlay.classList.add("active");
}

function closePopup() {
    popupOverlay.classList.remove("active");
}

document.getElementById("popupButton")
    .addEventListener("click", closePopup);

// Form submission

document.getElementById("registerForm")
.addEventListener("submit", event => {

    event.preventDefault();

    const checks = [
        validateName(),
        validateEmail(),
        validatePhone(),
        validatePassword(),
        validateConfirmPassword()
    ];

    if (checks.includes(false)) {
        const firstInvalid = document.querySelector(
            "#registerForm .invalid"
        );

        if (firstInvalid) {
            firstInvalid.scrollIntoView({
                behavior: "smooth",
                block: "center"
            });

            firstInvalid.focus({ preventScroll: true });
        }

        return;
    }

    showPopup(
        "Details Verified",
        "All fields passed the initial checks. Email verification and account creation will be connected in the next step.",
        "✓"
    );
});

</script>

</body>
</html>
