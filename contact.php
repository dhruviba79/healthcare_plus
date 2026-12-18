
<?php
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$success = "";
$error = "";

// Contact form validation
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (
        $name === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $phone === '' ||
        $subject === '' ||
        $message === ''
    ) {
        $error = "Please fill all fields with valid information.";
    } else {
        // Connect this form to your database to save messages.
        $success = "Your details are valid. Database saving is not connected yet.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact Us | Healthcare Plus</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4fafa;
    color: #254b50;
}

/* NAVBAR */

.navbar {
    background: white;
    padding: 18px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 15px rgba(0,0,0,0.05);
}

.logo {
    color: #087f83;
    font-size: 23px;
    font-weight: bold;
}

.navbar a {
    text-decoration: none;
    color: #45666a;
    margin-left: 25px;
    font-size: 14px;
    font-weight: bold;
}

.navbar a:hover {
    color: #087f83;
}

/* HERO */

.hero {
    min-height: 330px;
    background: linear-gradient(
        110deg,
        rgba(5,112,116,0.95),
        rgba(24,157,157,0.85)
    ),
    url('https://images.unsplash.com/photo-1559757175-0eb30cd8c063?auto=format&fit=crop&w=1500&q=85');

    background-size: cover;
    background-position: center;

    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 55px 9%;
    color: white;
    gap: 30px;
}

.hero-content {
    max-width: 550px;
}

.hero h1 {
    font-size: 42px;
    margin-bottom: 18px;
}

.hero p {
    line-height: 1.8;
    font-size: 16px;
    color: #e8ffff;
}

.hero-tag {
    display: inline-block;
    background: rgba(255,255,255,0.18);
    padding: 9px 17px;
    border-radius: 25px;
    margin-bottom: 18px;
    font-size: 13px;
}

.hero-image {
    width: 230px;
    height: 230px;
    border-radius: 50%;
    object-fit: cover;
    border: 8px solid rgba(255,255,255,0.25);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

/* SECTION */

.section {
    padding: 65px 8%;
}

.section-heading {
    text-align: center;
    margin-bottom: 38px;
}

.section-heading h2 {
    font-size: 30px;
    color: #087f83;
    margin-bottom: 12px;
}

.section-heading p {
    color: #71868c;
    font-size: 14px;
    line-height: 1.7;
}

/* CONTACT CARDS */

.contact-cards {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 22px;
    margin-bottom: 60px;
}

.contact-card {
    background: white;
    padding: 28px 20px;
    text-align: center;
    border-radius: 15px;
    border: 1px solid #e3eeee;
    box-shadow: 0 5px 18px rgba(0,0,0,0.04);
    transition: 0.3s;
}

.contact-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 12px 25px rgba(8,127,131,0.10);
}

.contact-icon {
    width: 65px;
    height: 65px;
    border-radius: 18px;
    background: #e3f6f4;
    color: #087f83;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    margin: 0 auto 18px;
}

.contact-card h3 {
    color: #087f83;
    margin-bottom: 12px;
    font-size: 18px;
}

.contact-card p {
    color: #71868c;
    font-size: 14px;
    line-height: 1.8;
    overflow-wrap: anywhere;
}

/* CONTACT AREA */

.contact-area {
    display: grid;
    grid-template-columns: 0.9fr 1.1fr;
    gap: 35px;
    align-items: stretch;
}

/* LEFT IMAGE */

.contact-info {
    background: #087f83;
    border-radius: 18px;
    padding: 35px;
    color: white;
    overflow: hidden;
    position: relative;
}

.contact-info h2 {
    font-size: 27px;
    margin-bottom: 18px;
}

.contact-info p {
    line-height: 1.8;
    color: #e0fafa;
    font-size: 14px;
}

.contact-info img {
    width: 100%;
    height: 240px;
    object-fit: cover;
    border-radius: 12px;
    margin-top: 28px;
}

.info-item {
    margin-top: 22px;
    font-size: 14px;
    line-height: 1.8;
}

/* FORM */

.contact-form {
    background: white;
    padding: 35px;
    border-radius: 18px;
    border: 1px solid #e1eded;
    box-shadow: 0 5px 20px rgba(0,0,0,0.04);
}

.contact-form h2 {
    color: #087f83;
    font-size: 26px;
    margin-bottom: 10px;
}

.contact-form .subtitle {
    color: #829397;
    font-size: 13px;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 9px;
    font-size: 13px;
    font-weight: bold;
    color: #45666a;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 14px;
    border: 1px solid #dce9e9;
    border-radius: 9px;
    outline: none;
    font-family: Arial;
    font-size: 14px;
    background: #fbfefe;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #087f83;
    box-shadow: 0 0 0 3px #e1f5f3;
}

.form-group textarea {
    height: 125px;
    resize: vertical;
}

.submit-btn {
    width: 100%;
    background: #087f83;
    color: white;
    padding: 15px;
    border: none;
    border-radius: 9px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.submit-btn:hover {
    background: #066568;
}

/* MESSAGES */

.success {
    background: #e1f7ec;
    color: #168451;
    padding: 13px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 13px;
}

.error {
    background: #ffeded;
    color: #c74747;
    padding: 13px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 13px;
}

/* MAP */

.map-section {
    padding: 10px 8% 65px;
}

.map-box {
    width: 100%;
    height: 300px;
    border-radius: 15px;
    overflow: hidden;
    background: #e2f3f2;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #087f83;
    text-align: center;
    padding: 20px;
}

/* FOOTER */

footer {
    background: #075e62;
    color: white;
    text-align: center;
    padding: 27px;
    font-size: 13px;
}

footer p {
    color: #d4eeee;
    margin-top: 8px;
}

/* RESPONSIVE */

@media(max-width:850px) {

    .hero {
        flex-direction: column;
        text-align: center;
    }

    .hero h1 {
        font-size: 32px;
    }

    .contact-cards {
        grid-template-columns: 1fr;
    }

    .contact-area {
        grid-template-columns: 1fr;
    }

    .navbar {
        flex-direction: column;
        gap: 18px;
    }

    .navbar a {
        margin: 7px;
    }

}

@media(max-width:500px) {

    .section {
        padding: 40px 5%;
    }

    .hero {
        padding: 45px 6%;
    }

    .hero-image {
        width: 170px;
        height: 170px;
    }

    .contact-form,
    .contact-info {
        padding: 23px;
    }

}

</style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar">

    <div class="logo">🏥 Healthcare Plus</div>

    <div>
        <a href="index.php">Home</a>
        <a href="services.php">Services</a>
        <a href="doctors.php">Doctors</a>
        <a href="contact.php">Contact</a>
        <a href="signup.php">Create Account</a>
        <a href="login.php">Login</a>
    </div>

</nav>

<!-- HERO -->

<section class="hero">

    <div class="hero-content">

        <span class="hero-tag">💙 We Are Here For You</span>

        <h1>Contact Us</h1>

        <p>
            Your health and happiness are our priority.
            Contact Healthcare Plus for appointments,
            medical information and any assistance.
            Our team is always ready to help you.
        </p>

    </div>

    <img
        class="hero-image"
        src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=600&q=85"
        alt="Healthcare professional"
    >

</section>

<!-- CONTACT INFORMATION -->

<section class="section">

    <div class="section-heading">

        <h2>Get In Touch With Us</h2>

        <p>
            We are happy to answer your questions.
            Reach us through the following contact details.
        </p>

    </div>

    <div class="contact-cards">

        <div class="contact-card">

            <div class="contact-icon">📞</div>

            <h3>Call Us</h3>

            <p>Contact our healthcare support team.</p>

            <p>+91 98765 43210</p>

        </div>

        <div class="contact-card">

            <div class="contact-icon">✉️</div>

            <h3>Email Us</h3>

            <p>Send your questions and enquiries.</p>

            <p>support@healthcareplus.com</p>

        </div>

        <div class="contact-card">

            <div class="contact-icon">📍</div>

            <h3>Our Location</h3>

            <p>Healthcare Plus Medical Centre</p>

            <p>Gujarat, India</p>

        </div>

    </div>

    <!-- CONTACT FORM AREA -->

    <div class="contact-area">

        <div class="contact-info">

            <h2>We Care About Your Health!</h2>

            <p>
                Have questions about our services?
                Need assistance with an appointment?
                Get in touch with our friendly team.
            </p>

            <img
                src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=800&q=85"
                alt="Medical consultation"
            >

            <div class="info-item">
                🕒 <strong>Working Hours</strong><br>
                Monday - Saturday<br>
                9:00 AM - 6:00 PM
            </div>

        </div>

        <div class="contact-form">

            <h2>Send Us A Message</h2>

            <p class="subtitle">
                Fill out the form and contact our team.
            </p>

            <?php if ($success): ?>
                <div class="success">
                    <?= e($success) ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="error">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <div class="form-group">

                    <label>Your Name</label>

                    <input
                        type="text"
                        name="name"
                        placeholder="Enter your full name"
                        value="<?= e($_POST['name'] ?? '') ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your email"
                        value="<?= e($_POST['email'] ?? '') ?>"
                        required
                    >

                </div>

                
<div class="form-group">

    <label for="subject">Subject</label>

    <select
        id="subject"
        name="subject"
        required
    >
        <option value="">Select Subject</option>

        <option value="General Inquiry"
            <?= (($_POST['subject'] ?? '') === 'General Inquiry') ? 'selected' : '' ?>>
            General Inquiry
        </option>

        <option value="Appointment Related Query"
            <?= (($_POST['subject'] ?? '') === 'Appointment Related Query') ? 'selected' : '' ?>>
            Appointment Related Query
        </option>

        <option value="Doctor Information"
            <?= (($_POST['subject'] ?? '') === 'Doctor Information') ? 'selected' : '' ?>>
            Doctor Information
        </option>

        <option value="Medical Services Inquiry"
            <?= (($_POST['subject'] ?? '') === 'Medical Services Inquiry') ? 'selected' : '' ?>>
            Medical Services Inquiry
        </option>

        <option value="Technical Support"
            <?= (($_POST['subject'] ?? '') === 'Technical Support') ? 'selected' : '' ?>>
            Technical Support
        </option>

        <option value="Feedback & Suggestions"
            <?= (($_POST['subject'] ?? '') === 'Feedback & Suggestions') ? 'selected' : '' ?>>
            Feedback & Suggestions
        </option>

        <option value="Complaint"
            <?= (($_POST['subject'] ?? '') === 'Complaint') ? 'selected' : '' ?>>
            Complaint
        </option>

        <option value="Other"
            <?= (($_POST['subject'] ?? '') === 'Other') ? 'selected' : '' ?>>
            Other
        </option>

    </select>

</div>


             
                <div class="form-group">

                    <label>Your Message</label>

                    <textarea
                        name="message"
                        placeholder="Write your message..."
                        required
                    ><?= e($_POST['message'] ?? '') ?></textarea>

                </div>

                <button type="submit" class="submit-btn">
                    Send Message →
                </button>

            </form>

        </div>

    </div>

</section>

<!-- MAP SECTION -->

<section class="map-section">

    <div class="section-heading">

        <h2>Find Our Location</h2>

        <p>We are here to support your healthcare needs.</p>

    </div>

    <div class="map-box">

        <div>
            <div style="font-size:40px;">📍</div>
            <h3>Healthcare Plus</h3>
            <p>Gujarat, India</p>
            <p>Google Map location can be added here.</p>
        </div>

    </div>

</section>

<!-- FOOTER -->

<footer>

    <h3>🏥 Healthcare Plus</h3>

    <p>
        Your Health, Our Priority.
    </p>

    <p>
        © <?= date('Y') ?> Healthcare Plus. All Rights Reserved.
    </p>

</footer>

<?php include_once __DIR__ . '/chatbot-widget.php'; ?>

</body>
</html>
