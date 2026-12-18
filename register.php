
<?php

session_start();

require_once __DIR__ . "/db.php";

// =====================================
// DIRECT ACCESS PROTECTION
// =====================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: signup.php");
    exit;
}

// =====================================
// GET FORM DATA
// =====================================

$name = trim($_POST["name"] ?? "");
$email = strtolower(trim($_POST["email"] ?? ""));
$password = $_POST["password"] ?? "";
$confirm_password = $_POST["confirm_password"] ?? "";

$message = "";

// =====================================
// VALIDATION
// =====================================

if (
    $name === "" ||
    $email === "" ||
    $password === "" ||
    $confirm_password === ""
) {

    $message = "Please fill all required fields.";

} elseif (strlen($name) > 100) {

    $message = "Name must not exceed 100 characters.";

} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $message = "Please enter a valid email address.";

} elseif (strlen($email) > 190) {

    $message = "Email address is too long.";

} elseif (strlen($password) < 8) {

    $message = "Password must be at least 8 characters.";

} elseif ($password !== $confirm_password) {

    $message = "Password and Confirm Password do not match.";

} else {

    try {

        // =====================================
        // CHECK EXISTING EMAIL
        // =====================================

        $check = $pdo->prepare(
            "SELECT id FROM users
             WHERE email = :email
             LIMIT 1"
        );

        $check->execute([
            ':email' => $email
        ]);

        if ($check->fetch()) {

            $message = "This email is already registered. Please login.";

        } else {

            // =====================================
            // HASH PASSWORD
            // =====================================

            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // =====================================
            // INSERT USER INTO DATABASE
            // =====================================

            $sql = "INSERT INTO users
                    (name, email, password)
                    VALUES
                    (:name, :email, :password)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':password' => $hashed_password
            ]);

            // =====================================
            // REGISTRATION SUCCESS
            // =====================================

            $_SESSION['login_message'] =
                "Account created successfully! Please login.";

            // REDIRECT TO LOGIN PAGE
            header("Location: login.php");
            exit;

        }

    } catch (PDOException $e) {

        error_log(
            "Healthcare Plus Registration Error: " .
            $e->getMessage()
        );

        if ($e->getCode() == '23000') {

            $message = "This email is already registered.";

        } else {

            $message = "Registration failed. Please try again.";

        }

    } catch (Throwable $e) {

        error_log(
            "Healthcare Plus Error: " .
            $e->getMessage()
        );

        $message = "Something went wrong. Please try again.";

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Registration | Healthcare Plus</title>

<style>

/* GENERAL */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

body {
    min-height: 100vh;
    background: #eef7fa;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 20px;
}

/* CONTAINER */

.container {
    width: 100%;
    max-width: 600px;

    background: white;

    padding: 45px;

    border-radius: 22px;

    text-align: center;

    box-shadow: 0 15px 45px
    rgba(8,100,110,0.12);
}

/* LOGO */

.logo {
    color: #087f86;
    font-size: 30px;
    font-weight: bold;
    margin-bottom: 30px;
}

.logo span {
    color: #20aaa5;
}

/* ERROR ICON */

.status-icon {
    width: 80px;
    height: 80px;

    margin: 0 auto 22px;

    border-radius: 50%;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 40px;

    background: #fff0f0;
    color: #d33b3b;
}

/* HEADING */

h2 {
    color: #087f86;
    font-size: 27px;
    margin-bottom: 12px;
}

.subtitle {
    color: #8193a3;
    font-size: 14px;

    margin-bottom: 25px;

    line-height: 1.7;
}

/* ERROR MESSAGE */

.message {
    padding: 16px;

    background: #fff0f0;
    color: #c62828;

    border: 1px solid #ffcaca;

    border-radius: 11px;

    font-size: 14px;
    line-height: 1.7;

    margin-bottom: 25px;
}

/* BUTTON */

.btn {
    display: block;
    width: 100%;

    padding: 15px;

    border-radius: 11px;

    text-decoration: none;

    color: white;

    font-size: 16px;
    font-weight: bold;

    background: linear-gradient(
        90deg,
        #087f86,
        #20aaa5
    );

    transition: 0.3s;
}

.btn:hover {
    background: #076b72;
    transform: translateY(-2px);
}

/* LINKS */

.home-link {
    display: inline-block;

    margin-top: 23px;

    color: #078b91;

    font-size: 14px;
    font-weight: 600;

    text-decoration: none;
}

.home-link:hover {
    text-decoration: underline;
}

/* FOOTER */

.footer {
    margin-top: 30px;

    color: #94a5b4;

    font-size: 12px;
}

/* RESPONSIVE */

@media(max-width: 600px) {

    .container {
        padding: 30px 20px;
    }

    .logo {
        font-size: 25px;
    }

    h2 {
        font-size: 23px;
    }

}

</style>

</head>

<body>

<div class="container">

    <!-- LOGO -->

    <div class="logo">
        🏥 Healthcare <span>Plus</span>
    </div>

    <!-- ERROR ICON -->

    <div class="status-icon">
        !
    </div>

    <!-- HEADING -->

    <h2>Registration Failed</h2>

    <p class="subtitle">
        We could not complete your registration.
        Please check the message below.
    </p>

    <!-- ERROR MESSAGE -->

    <div class="message">

        <?php

        echo htmlspecialchars(
            $message,
            ENT_QUOTES,
            'UTF-8'
        );

        ?>

    </div>

    <!-- TRY AGAIN -->

    <a href="signup.php" class="btn">
        Try Again →
    </a>

    <!-- LOGIN LINK -->

    <a href="login.php" class="home-link">
        Already have an account? Login
    </a>

    <br>

    <!-- HOME LINK -->

    <a href="index.php" class="home-link">
        ← Back to Home
    </a>

    <!-- FOOTER -->

    <div class="footer">
        © 2026 Healthcare Plus. All Rights Reserved.
    </div>

</div>

</body>
</html>
