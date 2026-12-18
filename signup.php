
<?php
// =============================================
// HEALTHCARE PLUS - USER REGISTRATION
// =============================================

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/db.php";

$message = "";

// =============================================
// 1. REDIRECT IF ALREADY LOGGED IN
// =============================================

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// =============================================
// 2. CSRF TOKEN
// =============================================

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// =============================================
// 3. SIGNUP FORM PROCESSING
// =============================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get form data
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');

    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $csrf_token = $_POST['csrf_token'] ?? '';

    // =========================================
    // 4. VALIDATION
    // =========================================

    if (
        !hash_equals($_SESSION['csrf_token'], $csrf_token)
    ) {

        $message = "Invalid request. Please refresh the page.";

    } elseif (
        $name === '' ||
        $email === '' ||
        $phone === '' ||
        $password === '' ||
        $confirm_password === ''
    ) {

        $message = "Please fill in all fields.";

    } elseif (strlen($name) > 100) {

        $message = "Name must not exceed 100 characters.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } elseif (strlen($email) > 190) {

        $message = "Email address is too long.";

    } elseif (
        !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)
    ) {

        $message = "Please enter a valid phone number.";

    } elseif (strlen($password) < 8) {

        $message = "Password must contain at least 8 characters.";

    } elseif (strlen($password) > 72) {

        $message = "Password must not exceed 72 characters.";

    } elseif ($password !== $confirm_password) {

        $message = "Passwords do not match.";

    } else {

        // =====================================
        // 5. DATABASE PROCESSING
        // =====================================

        try {

            // Check duplicate email

            $check = $pdo->prepare("
                SELECT id
                FROM users
                WHERE email = ?
                LIMIT 1
            ");

            $check->execute([$email]);

            if ($check->fetch()) {

                $message = "This email is already registered.";

            } else {

                // Hash password

                $hashed_password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Insert new user

                $stmt = $pdo->prepare("
                    INSERT INTO users
                    (
                        name,
                        email,
                        phone,
                        password
                    )
                    VALUES (?, ?, ?, ?)
                ");

                $stmt->execute([
                    $name,
                    $email,
                    $phone,
                    $hashed_password
                ]);

                // =================================
                // 6. REGISTRATION SUCCESS
                // =================================

                $_SESSION['login_success'] =
                    "Account created successfully! Please login to continue.";

                $_SESSION['registered_email'] = $email;

                // Normal registration goes to dashboard
                // after the user logs in.

                unset($_SESSION['redirect_after_login']);

                // Refresh CSRF token

                $_SESSION['csrf_token'] =
                    bin2hex(random_bytes(32));

                header("Location: login.php");
                exit();
            }

        } catch (PDOException $ex) {

            error_log("Signup Database Error: " . $ex->getMessage());

            if ($ex->getCode() === '23000') {
                $message = "This email is already registered.";
            } else {
                $message = "Registration failed. Please try again.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Create Account | Healthcare Plus</title>

    <style>

        /* =================================
           GLOBAL STYLES
        ================================= */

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

            background: #eaf7f8;

            padding: 20px;
        }

        /* =================================
           SIGNUP CARD
        ================================= */

        .signup-box {

            width: 100%;
            max-width: 450px;

            background: white;

            padding: 35px;

            border-radius: 18px;

            box-shadow:
                0 8px 30px rgba(0, 100, 110, 0.12);
        }

        /* =================================
           LOGO
        ================================= */

        .logo {

            text-align: center;

            color: #087f83;

            font-size: 27px;

            font-weight: bold;

            margin-bottom: 15px;
        }

        h2 {

            text-align: center;

            color: #234b50;

            margin-bottom: 8px;
        }

        .subtitle {

            text-align: center;

            color: #777;

            margin-bottom: 25px;

            font-size: 14px;

            line-height: 1.5;
        }

        /* =================================
           FORM
        ================================= */

        label {

            display: block;

            margin-bottom: 7px;

            color: #31575b;

            font-weight: 600;

            font-size: 14px;
        }

        input {

            width: 100%;

            padding: 13px;

            border: 1px solid #c9e3e4;

            border-radius: 9px;

            margin-bottom: 17px;

            outline: none;

            font-size: 15px;

            transition: 0.3s;
        }

        input:focus {

            border-color: #087f83;

            box-shadow:
                0 0 0 3px rgba(8,127,131,0.10);
        }

        input::placeholder {
            color: #a0aeb0;
        }

        /* =================================
           ERROR MESSAGE
        ================================= */

        .message {

            background: #fff0f0;

            color: #c0392b;

            border: 1px solid #f5c6c6;

            padding: 12px;

            border-radius: 8px;

            margin-bottom: 17px;

            text-align: center;

            font-size: 14px;
        }

        /* =================================
           BUTTON
        ================================= */

        button {

            width: 100%;

            padding: 14px;

            border: none;

            border-radius: 9px;

            background: linear-gradient(
                120deg,
                #087f83,
                #12a89b
            );

            color: white;

            font-size: 16px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;
        }

        button:hover {

            background: #06696d;

            transform: translateY(-2px);
        }

        /* =================================
           LOGIN LINK
        ================================= */

        .auth-link {

            text-align: center;

            margin-top: 20px;

            font-size: 14px;

            color: #52627a;
        }

        .auth-link a {

            color: #087f83;

            font-weight: bold;

            text-decoration: none;
        }

        .auth-link a:hover {
            text-decoration: underline;
        }

        /* =================================
           FOOTER
        ================================= */

        .footer {

            text-align: center;

            margin-top: 22px;

            color: #777;

            font-size: 13px;
        }

        /* =================================
           RESPONSIVE DESIGN
        ================================= */

        @media(max-width: 480px) {

            .signup-box {
                padding: 25px 20px;
            }

            .logo {
                font-size: 23px;
            }
        }

    </style>

</head>

<body>

    <!-- =================================
         SIGNUP CONTAINER
    ================================= -->

    <div class="signup-box">

        <div class="logo">
            🏥 Healthcare Plus
        </div>

        <h2>Create Account</h2>

        <p class="subtitle">
            Register to access healthcare services
            and book your appointments.
        </p>


        <!-- ERROR MESSAGE -->

        <?php if ($message !== ''): ?>

            <div class="message">

                <?php echo htmlspecialchars(
                    $message,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>

            </div>

        <?php endif; ?>


        <!-- REGISTRATION FORM -->

        <form method="POST" action="signup.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars(
                    $_SESSION['csrf_token'],
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>"
            >

            <!-- NAME -->

            <label for="name">
                Full Name
            </label>

            <input
                type="text"
                id="name"
                name="name"
                placeholder="Enter your full name"
                maxlength="100"
                value="<?php echo htmlspecialchars(
                    $_POST['name'] ?? '',
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>"
                required
            >


            <!-- EMAIL -->

            <label for="email">
                Email Address
            </label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                maxlength="190"
                value="<?php echo htmlspecialchars(
                    $_POST['email'] ?? '',
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>"
                required
            >


            <!-- PHONE -->

            <label for="phone">
                Phone Number
            </label>

            <input
                type="tel"
                id="phone"
                name="phone"
                placeholder="Enter your phone number"
                maxlength="20"
                value="<?php echo htmlspecialchars(
                    $_POST['phone'] ?? '',
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>"
                required
            >


            <!-- PASSWORD -->

            <label for="password">
                Password
            </label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Minimum 8 characters"
                minlength="8"
                maxlength="72"
                required
            >


            <!-- CONFIRM PASSWORD -->

            <label for="confirm_password">
                Confirm Password
            </label>

            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                placeholder="Confirm your password"
                minlength="8"
                maxlength="72"
                required
            >


            <!-- SUBMIT -->

            <button type="submit">
                Create Account →
            </button>

        </form>


        <!-- LOGIN LINK -->

        <div class="auth-link">

            Already have an account?

            <a href="login.php">
                Login Now
            </a>

        </div>


        <!-- FOOTER -->

        <div class="footer">

            Healthcare Plus | Your Health, Our Priority

        </div>

    </div>

</body>

</html>
