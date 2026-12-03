<?php
// ParcelPoint - Student Registration
session_start();
require_once __DIR__ . '/../database/db.php';

// This registration flow creates student accounts only.
// Email OTP remains part of the separate password recovery flow.
if (empty($_SESSION['registration_csrf'])) {
    $_SESSION['registration_csrf'] = bin2hex(random_bytes(32));
}

function registrationResponse($success, $message, $status = 200, $field = null) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => $success, 'message' => $message, 'field' => $field]);
    exit;
}

function registrationInput($key) {
    return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['registration_csrf'], registrationInput('csrf'))) {
        registrationResponse(false, 'Please refresh the page and try again.', 403);
    }

    $fullName = trim(registrationInput('fullName'));
    $email = trim(registrationInput('email'));
    $phone = preg_replace('/[\s-]+/', '', trim(registrationInput('phone')));
    $collegeId = filter_var(registrationInput('college'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $password = registrationInput('password');
    $confirmPassword = registrationInput('confirmPassword');

    // Server-side validation: never rely only on JavaScript.
    if (!preg_match('/^.{2,100}$/u', $fullName)) {
        registrationResponse(false, 'Enter a full name of 2 to 100 characters.', 422, 'fullName');
    }
    if (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        registrationResponse(false, 'Please enter a valid email address.', 422, 'email');
    }
    if (!preg_match('/^\+?[0-9]{8,19}$/D', $phone) || strlen($phone) > 20) {
        registrationResponse(false, 'Please enter a valid phone number.', 422, 'phone');
    }
    if ($collegeId === false) {
        registrationResponse(false, 'Please select your residential college.', 422, 'college');
    }
    if (strlen($password) < 8 || strlen($password) > 72 || strpos($password, "\0") !== false ||
        !preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password) || !preg_match('/[^A-Za-z0-9]/', $password)) {
        registrationResponse(false, 'Use 8 to 72 bytes with uppercase, lowercase, a number and a special character.', 422, 'password');
    }
    if ($password !== $confirmPassword) {
        registrationResponse(false, 'Passwords do not match.', 422, 'confirmPassword');
    }

    try {
        // Read the Student role from the database; never trust a browser-supplied role.
        $roleStmt = $conn->prepare("SELECT Role_ID FROM `roles` WHERE LOWER(TRIM(Role_name)) = :role LIMIT 2");
        $roleStmt->execute(['role' => 'student']);
        $roles = $roleStmt->fetchAll(PDO::FETCH_COLUMN);
        if (count($roles) !== 1) {
            registrationResponse(false, 'Student role configuration is missing or ambiguous. Contact the administrator.', 500);
        }

        $collegeStmt = $conn->prepare("SELECT College_ID FROM `college` WHERE College_ID = :id");
        $collegeStmt->execute(['id' => $collegeId]);
        if ($collegeStmt->fetchColumn() === false) {
            registrationResponse(false, 'The selected college does not exist.', 422, 'college');
        }

        // Reject an existing email or phone number before inserting.
        $duplicateStmt = $conn->prepare("SELECT User_email, User_no_phone FROM `user`
            WHERE User_email = :email OR REPLACE(REPLACE(User_no_phone, ' ', ''), '-', '') = :phone");
        $duplicateStmt->execute(['email' => $email, 'phone' => $phone]);
        $existing = $duplicateStmt->fetchAll(PDO::FETCH_ASSOC);
        if ($existing) {
            registrationResponse(false, 'An account with this email or phone number already exists. Please sign in or use Forgot Password.', 409);
        }

        // Store a bcrypt hash, never the original password.
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        // INSERT creates a new User_ID automatically and links the student to a college.
        $insert = $conn->prepare("INSERT INTO `user`
            (User_full_name, User_email, User_no_phone, User_password_hash,
             User_account_status, User_account_create_time, User_role_ID, User_college_ID)
            VALUES (:full_name, :email, :phone, :password_hash, :status, NOW(), :role_id, :college_id)");
        $insert->execute([
            'full_name' => $fullName,
            'email' => $email,
            'phone' => $phone,
            'password_hash' => $passwordHash,
            'status' => 'Active',
            'role_id' => $roles[0],
            'college_id' => $collegeId
        ]);
        if ($insert->rowCount() !== 1) {
            registrationResponse(false, 'Account creation was not completed. Please try again.', 500);
        }
        // Only show success after the INSERT succeeds. The popup leads to Student Sign In.
        registrationResponse(true, 'Your student account has been created successfully. You can now sign in.', 201);
    } catch (PDOException $e) {
        error_log('ParcelPoint registration failed: ' . $e->getMessage());
        if ((string) $e->getCode() === '23000') {
            registrationResponse(false, 'Account creation conflicts with an existing record or database rule.', 409);
        }
        registrationResponse(false, 'Unable to create your account. Please check the database configuration.', 500);
    }
}

// Populate the dropdown using the actual college records, not hardcoded IDs.
$colleges = [];
$collegeLoadError = '';
try {
    $colleges = $conn->query("SELECT College_ID, College_name FROM `college` ORDER BY College_name")->fetchAll(PDO::FETCH_ASSOC);
    if (!$colleges) {
        $collegeLoadError = 'No colleges are available. Please contact the administrator.';
    }
} catch (PDOException $e) {
    error_log('ParcelPoint college lookup failed: ' . $e->getMessage());
    $collegeLoadError = 'Unable to load colleges. Please check the database configuration.';
}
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

.form-group input,
.form-group select {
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

.form-group input:focus,
.form-group select:focus {
    border-color: #5279A8;
    box-shadow: 0 0 0 3px rgba(82,121,168,.10);
}

.form-group input::placeholder {
    color: #AAB4C1;
}

.form-group input.invalid,
.form-group select.invalid {
    border: 1px solid #D94A4A;
    background: #FFF9F9;
    box-shadow: 0 0 0 3px rgba(217,74,74,.07);
}

.form-group input.valid,
.form-group select.valid {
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

            <form id="registerForm" method="post" action="student-register.php" novalidate>
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['registration_csrf'], ENT_QUOTES, 'UTF-8') ?>">

                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" name="fullName" maxlength="100"
                        placeholder="Enter your full name"
                        autocomplete="name">
                    <div class="error-message" id="fullNameError"></div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" maxlength="100"
                        placeholder="example@gmail.com"
                        autocomplete="email">
                    <div class="error-message" id="emailError"></div>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" maxlength="25"
                        placeholder="Enter your phone number"
                        autocomplete="tel">
                    <div class="error-message" id="phoneError"></div>
                </div>

                <div class="form-group">
                    <label for="college">Residential College</label>
                    <select id="college" name="college" required>
                        <option value="">Select your residential college</option>
                        <?php foreach ($colleges as $college): ?>
                            <option value="<?= (int) $college['College_ID'] ?>"><?= htmlspecialchars($college['College_name'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="error-message" id="collegeError"></div>
                    <?php if ($collegeLoadError): ?>
                        <div class="error-message visible"><?= htmlspecialchars($collegeLoadError, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" maxlength="72"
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
                        <input type="password" id="confirmPassword" name="confirmPassword" maxlength="72"
                            placeholder="Re-enter your password"
                            autocomplete="new-password">

                        <button type="button" class="show-password"
                            data-target="confirmPassword">Show</button>
                    </div>

                    <div class="error-message" id="confirmPasswordError"></div>
                </div>

                <button type="submit" class="register-button" <?= $collegeLoadError ? 'disabled' : '' ?>>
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

    const phonePattern = /^\+?[0-9]{8,19}$/;

    if (!phonePattern.test(value.replace(/[\s-]+/g, ""))) {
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

// Residential college validation
function validateCollege() {
    const college = document.getElementById("college");
    if (!college.value) {
        showError(college, "Please select your residential college.");
        return false;
    }
    markValid(college);
    return true;
}

document.getElementById("college").addEventListener("change", validateCollege);

// Password validation

function validatePassword() {
    const password = passwordInput.value;

    if (!password) {
        showError(passwordInput, "Password is required.");
        return false;
    }

    if (!isStrongPassword(password) || new TextEncoder().encode(password).length > 72) {
        showError(passwordInput,
            "Use at least 8 characters (maximum 72 bytes), uppercase, lowercase, a number and a special character.");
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

let registrationComplete = false;
function closePopup() {
    if (registrationComplete) {
        window.location.href = "student-login.php";
        return;
    }
    popupOverlay.classList.remove("active");
}

document.getElementById("popupButton")
    .addEventListener("click", closePopup);

// Form submission

document.getElementById("registerForm")
.addEventListener("submit", async event => {

    event.preventDefault();

    const checks = [
        validateName(),
        validateEmail(),
        validatePhone(),
        validateCollege(),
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

    const form = event.currentTarget;
    const button = form.querySelector(".register-button");
    if (button.disabled || registrationComplete) return;
    button.disabled = true;
    button.textContent = "Creating Account...";

    try {
        // Send the validated form to PHP, which inserts the account into MySQL.
        const response = await fetch(form.action, {
            method: "POST",
            body: new FormData(form),
            credentials: "same-origin"
        });
        const result = await response.json();

        if (response.ok && result.success === true) {
            registrationComplete = true;
            form.reset();
            document.getElementById("popupButton").textContent = "Go to Sign In";
            showPopup("Account Created Successfully", result.message, "✓");
        } else {
            const field = result.field && document.getElementById(result.field);
            if (field) showError(field, result.message);
            showPopup("Registration Unsuccessful", result.message || "Please try again.");
        }
    } catch (error) {
        showPopup("Registration Unsuccessful", "Unable to confirm account creation. Please check XAMPP and try signing in or registering again.");
    } finally {
        if (!registrationComplete) {
            button.disabled = false;
            button.textContent = "Create Account";
        }
    }
});

</script>

</body>
</html>
