
<?php
// =============================================
// HEALTHCARE PLUS - LOGIN SYSTEM
// =============================================

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/db.php";

$message = "";
$success = "";

// =============================================
// 1. REDIRECT ALREADY LOGGED-IN USER
// =============================================

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// =============================================
// 2. GET SIGNUP SUCCESS MESSAGE
// =============================================

if (isset($_SESSION['login_success'])) {
    $success = $_SESSION['login_success'];
    unset($_SESSION['login_success']);
}

// Get registered email from signup

$registered_email = $_SESSION['registered_email'] ?? '';

unset($_SESSION['registered_email']);

// =============================================
// 3. CSRF TOKEN
// =============================================

if (empty($_SESSION['login_csrf_token'])) {
    $_SESSION['login_csrf_token'] = bin2hex(random_bytes(32));
}

// =============================================
// 4. LOGIN PROCESS
// =============================================

$email = $registered_email;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = strtolower(trim($_POST['email'] ?? ''));

    // Do not trim passwords because spaces may be intentional.
    $password = $_POST['password'] ?? '';

    $csrf_token = $_POST['csrf_token'] ?? '';

    // -----------------------------------------
    // VALIDATION
    // -----------------------------------------

    if (
        !hash_equals(
            $_SESSION['login_csrf_token'],
            $csrf_token
        )
    ) {

        $message = "Invalid request. Please refresh the page.";

    } elseif ($email === '' || $password === '') {

        $message = "Please enter your email and password.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } else {

        try {

            // ---------------------------------
            // FIND USER
            // ---------------------------------

            $stmt = $pdo->prepare("
                SELECT
                    id,
                    name,
                    email,
                    password
                FROM users
                WHERE email = ?
                LIMIT 1
            ");

            $stmt->execute([$email]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // ---------------------------------
            // VERIFY PASSWORD
            // ---------------------------------

            if (
                $user &&
                password_verify($password, $user['password'])
            ) {

                // ---------------------------------
                // LOGIN SUCCESS
                // ---------------------------------

                session_regenerate_id(true);

                $_SESSION['user_id'] = (int) $user['id'];

                $_SESSION['user_name'] = $user['name'];

                $_SESSION['user_email'] = $user['email'];

                // ---------------------------------
                // REDIRECT AFTER LOGIN
                // ---------------------------------

                $redirect = $_SESSION['redirect_after_login']
                    ?? 'dashboard.php';

                // Remove saved redirect after reading it

                unset($_SESSION['redirect_after_login']);

                // Allow only valid internal pages

                $allowed_pages = [
                    'dashboard.php',
                    'appointment.php'
                ];

                if (!in_array($redirect, $allowed_pages, true)) {
                    $redirect = 'dashboard.php';
                }

                // Refresh login CSRF token

                $_SESSION['login_csrf_token'] =
                    bin2hex(random_bytes(32));

                header("Location: " . $redirect);
                exit();

            } else {

                $message = "Invalid email address or password.";

            }

        } catch (PDOException $ex) {

            error_log("Login Database Error: " . $ex->getMessage());

            $message = "Unable to login right now. Please try again.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | Healthcare Plus</title>

<style>

/* =========================================
   GLOBAL STYLES
========================================= */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {

    min-height: 100vh;

    display: flex;
    justify-content: center;
    align-items: center;

    background: #eef7fa;

    padding: 25px;
}

/* =========================================
   MAIN LOGIN CONTAINER
========================================= */

.login-container {

    width: 100%;
    max-width: 1100px;

    min-height: 620px;

    display: grid;

    grid-template-columns: 1fr 1fr;

    background: white;

    border-radius: 25px;

    overflow: hidden;

    box-shadow:
        0 10px 40px rgba(0, 70, 80, 0.12);
}

/* =========================================
   LEFT PANEL
========================================= */

.left-panel {

    background: linear-gradient(
        145deg,
        #078b8c,
        #19a99f
    );

    color: white;

    padding: 55px 45px;

    display: flex;

    flex-direction: column;

    justify-content: space-between;
}

.logo {

    font-size: 25px;

    font-weight: bold;

    margin-bottom: 40px;
}

.left-content h1 {

    font-size: 36px;

    line-height: 1.35;

    margin-bottom: 20px;
}

.left-content p {

    font-size: 15px;

    line-height: 1.9;

    color: #e7ffff;
}

.medical-icon {

    font-size: 85px;

    text-align: center;

    margin: 35px 0;
}

.features {

    list-style: none;

    display: flex;

    flex-direction: column;

    gap: 17px;
}

.features li {

    display: flex;

    align-items: center;

    gap: 13px;

    font-size: 14px;
}

.check {

    width: 29px;
    height: 29px;

    background: rgba(255,255,255,0.18);

    border-radius: 50%;

    display: flex;

    justify-content: center;
    align-items: center;
}

/* =========================================
   RIGHT PANEL
========================================= */

.right-panel {

    padding: 55px 50px;

    display: flex;

    flex-direction: column;

    justify-content: center;
}

.back-home {

    text-decoration: none;

    color: #078b8c;

    font-size: 14px;

    margin-bottom: 45px;

    display: inline-block;
}

.back-home:hover {
    text-decoration: underline;
}

.right-panel h2 {

    color: #087f83;

    font-size: 30px;

    margin-bottom: 12px;
}

.subtitle {

    color: #849095;

    font-size: 14px;

    line-height: 1.6;

    margin-bottom: 30px;
}

/* =========================================
   MESSAGES
========================================= */

.message {

    padding: 13px;

    border-radius: 9px;

    margin-bottom: 20px;

    font-size: 14px;

    line-height: 1.5;
}

.error {

    color: #b42318;

    background: #fff0ef;

    border: 1px solid #ffd0cc;
}

.success {

    color: #087443;

    background: #eafaf1;

    border: 1px solid #bcebd0;
}

/* =========================================
   FORM
========================================= */

.form-group {

    margin-bottom: 23px;
}

label {

    display: block;

    color: #34495e;

    font-size: 14px;

    font-weight: 600;

    margin-bottom: 10px;
}

.input-box {

    position: relative;
}

.input-box input {

    width: 100%;

    padding: 16px 45px;

    border: 1px solid #dce5eb;

    border-radius: 12px;

    background: #f1f5ff;

    outline: none;

    font-size: 14px;

    transition: 0.3s;
}

.input-box input:focus {

    border-color: #0b9997;

    box-shadow: 0 0 0 3px rgba(8,127,131,0.10);

    background: white;
}

.input-icon {

    position: absolute;

    left: 15px;

    top: 50%;

    transform: translateY(-50%);

    font-size: 18px;
}

.toggle-password {

    position: absolute;

    right: 14px;

    top: 50%;

    transform: translateY(-50%);

    cursor: pointer;

    font-size: 18px;

    user-select: none;
}

/* =========================================
   REMEMBER / FORGOT
========================================= */

.options {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 28px;

    font-size: 13px;
}

.remember {

    display: flex;

    align-items: center;

    gap: 7px;

    color: #718087;
}

.remember input {

    cursor: pointer;
}

.options a {

    color: #078b8c;

    text-decoration: none;

    font-weight: 600;
}

/* =========================================
   LOGIN BUTTON
========================================= */

.login-btn {

    width: 100%;

    padding: 17px;

    border: none;

    border-radius: 12px;

    background: linear-gradient(
        110deg,
        #078b8c,
        #20aaa0
    );

    color: white;

    font-size: 16px;

    font-weight: bold;

    cursor: pointer;

    transition: 0.3s;
}

.login-btn:hover {

    background: #06777b;

    transform: translateY(-2px);

    box-shadow: 0 6px 15px rgba(8,127,131,0.2);
}

/* =========================================
   SIGNUP LINK
========================================= */

.signup-link {

    text-align: center;

    color: #899399;

    font-size: 14px;

    margin-top: 28px;
}

.signup-link a {

    color: #078b8c;

    font-weight: bold;

    text-decoration: none;
}

.signup-link a:hover {
    text-decoration: underline;
}

/* =========================================
   FOOTER
========================================= */

.footer {

    text-align: center;

    margin-top: 30px;

    color: #9ba4aa;

    font-size: 12px;
}

/* =========================================
   RESPONSIVE
========================================= */

@media(max-width: 850px) {

    .login-container {
        max-width: 550px;
        grid-template-columns: 1fr;
    }

    .left-panel {
        padding: 35px;
    }

    .left-content h1 {
        font-size: 28px;
    }

    .medical-icon {
        font-size: 55px;
        margin: 20px 0;
    }

    .right-panel {
        padding: 40px 35px;
    }

    .back-home {
        margin-bottom: 30px;
    }
}

@media(max-width: 480px) {

    body {
        padding: 12px;
    }

    .left-panel {
        padding: 28px 22px;
    }

    .right-panel {
        padding: 30px 22px;
    }

    .right-panel h2 {
        font-size: 25px;
    }

    .left-content h1 {
        font-size: 25px;
    }

    .options {
        gap: 10px;
    }
}

</style>

</head>

<body>

<!-- =========================================
     MAIN CONTAINER
========================================= -->

<div class="login-container">


    <!-- =====================================
         LEFT PANEL
    ====================================== -->

    <div class="left-panel">

        <div>

            <div class="logo">
                🏥 Healthcare Plus
            </div>

            <div class="left-content">

                <h1>
                    Welcome Back!<br>
                    Your Health Matters.
                </h1>

                <p>
                    Login to Healthcare Plus and access
                    your healthcare services, appointments
                    and patient information.
                </p>

            </div>

            <div class="medical-icon">
                ⚕️
            </div>

        </div>

        <ul class="features">

            <li>
                <span class="check">✓</span>
                Easy Online Access
            </li>

            <li>
                <span class="check">✓</span>
                Healthcare Services
            </li>

            <li>
                <span class="check">✓</span>
                Appointment Management
            </li>

            <li>
                <span class="check">✓</span>
                Patient Information
            </li>

        </ul>

    </div>


    <!-- =====================================
         RIGHT PANEL
    ====================================== -->

    <div class="right-panel">

        <a href="index.php" class="back-home">
            ← Back to Home
        </a>

        <h2>Login Account</h2>

        <p class="subtitle">
            Enter your registered details to access your account.
        </p>


        <!-- SUCCESS MESSAGE -->

        <?php if ($success !== ''): ?>

            <div class="message success">

                <?php echo htmlspecialchars(
                    $success,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>

            </div>

        <?php endif; ?>


        <!-- ERROR MESSAGE -->

        <?php if ($message !== ''): ?>

            <div class="message error">

                <?php echo htmlspecialchars(
                    $message,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>

            </div>

        <?php endif; ?>


        <!-- =================================
             LOGIN FORM
        ================================== -->

        <form method="POST" action="login.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars(
                    $_SESSION['login_csrf_token'],
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>"
            >


            <!-- EMAIL -->

            <div class="form-group">

                <label for="email">
                    Email Address
                </label>

                <div class="input-box">

                    <span class="input-icon">✉️</span>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email address"
                        maxlength="190"
                        value="<?php echo htmlspecialchars(
                            $email,
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>"
                        required
                    >

                </div>

            </div>


            <!-- PASSWORD -->

            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <div class="input-box">

                    <span class="input-icon">🔒</span>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >

                    <span
                        class="toggle-password"
                        id="togglePassword"
                        onclick="togglePasswordVisibility()"
                    >
                        👁️
                    </span>

                </div>

            </div>


            <!-- REMEMBER / FORGOT -->

            <div class="options">

                <label class="remember">

                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                    >

                    Remember Me

                </label>

                <a href="forgot_password.php">
                    Forgot Password?
                </a>

            </div>


            <!-- LOGIN BUTTON -->

            <button type="submit" class="login-btn">

                Login Now →

            </button>

        </form>


        <!-- CREATE ACCOUNT -->

        <div class="signup-link">

            Don't have an account?

            <a href="signup.php">
                Create Account
            </a>

        </div>


        <!-- FOOTER -->

        <div class="footer">

            © 2026 Healthcare Plus. All Rights Reserved.

        </div>

    </div>

</div>


<!-- =========================================
     JAVASCRIPT - SHOW/HIDE PASSWORD
========================================= -->

<script>

function togglePasswordVisibility() {

    const password = document.getElementById("password");

    const toggle = document.getElementById("togglePassword");

    if (password.type === "password") {

        password.type = "text";

        toggle.textContent = "🙈";

    } else {

        password.type = "password";

        toggle.textContent = "👁️";

    }

}

</script>

</body>
</html>
