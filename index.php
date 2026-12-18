
<?php
// =====================================
// 1. START SESSION
// =====================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =====================================
// 2. LANGUAGE SYSTEM
// =====================================

require_once __DIR__ . '/includes/language.php';

// =====================================
// 3. VISITOR TIMER (5 MINUTES)
// =====================================

if (
    !isset($_SESSION['user_id']) &&
    !isset($_SESSION['visit_started_at'])
) {
    $_SESSION['visit_started_at'] = time();
}

$remainingSeconds = 0;

if (!isset($_SESSION['user_id'])) {

    $elapsedTime = time() - $_SESSION['visit_started_at'];

    $remainingSeconds = 300 - $elapsedTime;

    if ($remainingSeconds <= 0) {
        $_SESSION['login_message'] =
            "Your 5-minute visitor access has expired. Please login to continue.";

        header("Location: login.php");
        exit;
    }
}


// =====================================
// 4. DATABASE CONNECTION
// =====================================

require_once __DIR__ . '/db.php';
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($currentLanguage, ENT_QUOTES, 'UTF-8') ?>">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title><?= t('site_name') ?> | <?= t('home') ?></title>
<style>

/* HEALTHCARE PLUS LOGO */

.logo {
    display: flex;
    align-items: center;
    flex-shrink: 0;
}

.website-logo {
    width: 250px;
    height: 65px;
    object-fit: contain;
    display: block;
}

@media (max-width: 700px) {
    .website-logo {
        width: 180px;
        height: 55px;
    }
}

/* =====================================
   GLOBAL
===================================== */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
    scroll-padding-top: 90px;
}

body {
    font-family: Arial, sans-serif;
    background: #f7f9fc;
    color: #182b49;
    overflow-x: hidden;
}

a {
    text-decoration: none;
}

/* =====================================
   NAVBAR
===================================== */
.navbar {
    padding: 10px 7%;
    min-height: 85px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: white;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 3px 20px rgba(20,40,80,0.06);
}
.footer h2 span {
    color: #12b89a;
}

nav {
    display: flex;
    align-items: center;
    gap: 18px;
    flex-wrap: wrap;
}

nav a {
    color: #52627a;
    font-size: 14px;
    font-weight: 600;
    transition: 0.3s;
}

nav a:hover,
nav a.active {
    color: #12a98e;
}

nav .nav-btn {
    background: #172b4d;
    color: white;
    padding: 11px 20px;
    border-radius: 8px;
}

nav .nav-btn:hover {
    background: #12a98e;
    color: white;
}

/* LANGUAGE SELECTOR */

.language-selector {
    display: inline-flex;
    align-items: center;
    margin-left: 5px;
}

.language-selector form {
    margin: 0;
}

.language-selector select {
    width: 125px;
    padding: 10px;
    border: 1px solid #dce8e9;
    border-radius: 8px;
    background: #fff;
    color: #087f83;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    outline: none;
}

.language-selector select:focus {
    border-color: #12a98e;
}

/* =====================================
   BUTTONS
===================================== */

.primary-btn,
.secondary-btn,
.cta-btn {
    display: inline-block;
    padding: 14px 23px;
    border-radius: 9px;
    font-size: 14px;
    font-weight: bold;
    transition: 0.3s;
    cursor: pointer;
}

.primary-btn {
    background: #12a98e;
    color: white;
}

.primary-btn:hover {
    background: #087e70;
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(18,169,142,0.2);
}

.secondary-btn {
    border: 1px solid #172b4d;
    color: #172b4d;
}

.secondary-btn:hover {
    background: #172b4d;
    color: white;
    transform: translateY(-4px);
}

/* =====================================
   HERO
===================================== */

.hero {
    min-height: 590px;
    padding: 80px 8%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 40px;
    background: linear-gradient(120deg,#e9f9f6,#f1f1ff);
    overflow: hidden;
}

.hero-content {
    max-width: 570px;
    animation: slideLeft 1s ease;
}

.small-tag {
    color: #0b9f86;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 2px;
    display: inline-block;
    margin-bottom: 18px;
}

.hero h1 {
    font-size: 58px;
    line-height: 1.2;
    color: #172b4d;
}

.hero h1 span,
.section-heading h2 span,
.why-content h2 span {
    color: #12b89a;
}

.hero-content > p {
    color: #68788f;
    line-height: 1.9;
    margin: 22px 0;
    font-size: 15px;
}

.hero-buttons {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.hero-features {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    margin-top: 30px;
    color: #52627a;
    font-size: 12px;
    font-weight: bold;
}

/* =====================================
   HERO VISUAL
===================================== */

.hero-visual {
    width: 430px;
    height: 390px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    flex-shrink: 0;
    animation: fadeIn 1.2s ease;
}

.circle {
    position: absolute;
    border-radius: 50%;
}

.circle-one {
    width: 340px;
    height: 340px;
    background: #c8f0e8;
    animation: float 5s ease-in-out infinite;
}

.circle-two {
    width: 250px;
    height: 250px;
    background: #d9d9ff;
    opacity: 0.65;
    animation: float 4s ease-in-out infinite reverse;
}

.health-card {
    position: relative;
    z-index: 2;
    width: 270px;
    padding: 35px 25px;
    border-radius: 20px;
    background: white;
    text-align: center;
    box-shadow: 0 15px 45px rgba(23,43,77,0.13);
    animation: float 4s ease-in-out infinite;
}

.health-icon {
    width: 75px;
    height: 75px;
    background: #e2f8f2;
    color: #12a98e;
    border-radius: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto 18px;
    font-size: 40px;
}

.health-card h2 {
    color: #172b4d;
    margin-bottom: 8px;
}

.health-card p {
    color: #7a8798;
    font-size: 13px;
}

.health-divider {
    height: 1px;
    background: #e9edf2;
    margin: 22px 0;
}

.health-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 10px;
    font-weight: bold;
    color: #12a98e;
}

.heart-icon {
    font-size: 22px;
}

.floating-card {
    position: absolute;
    z-index: 3;
    background: white;
    padding: 13px 17px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: bold;
    box-shadow: 0 8px 25px rgba(23,43,77,0.12);
}

.floating-card span {
    color: #12a98e;
    margin-right: 7px;
    font-size: 16px;
}

.floating-top {
    top: 40px;
    right: 0;
    animation: float 3s ease-in-out infinite;
}

.floating-bottom {
    bottom: 40px;
    left: 0;
    animation: float 3.5s ease-in-out infinite;
}

/* =====================================
   SECTIONS
===================================== */

.section {
    padding: 85px 8%;
}

.section-heading {
    text-align: center;
    max-width: 650px;
    margin: 0 auto 45px;
}

.section-heading h2 {
    font-size: 36px;
    color: #172b4d;
    margin-bottom: 12px;
}

.section-heading p {
    color: #78869a;
    font-size: 14px;
    line-height: 1.8;
}

/* =====================================
   SERVICES
===================================== */

.services-grid {
    display: grid;
    grid-template-columns: repeat(4,1fr);
    gap: 22px;
}

.service-card {
    display: block;
    background: white;
    padding: 30px 23px;
    border-radius: 15px;
    border: 1px solid #edf0f5;
    transition: 0.35s;
    color: inherit;
    cursor: pointer;
}

.service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 35px rgba(23,43,77,0.09);
    border-color: #b9eadf;
}

.service-card:focus-visible {
    outline: 3px solid #12a98e;
    outline-offset: 4px;
}

.service-icon {
    width: 60px;
    height: 60px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 15px;
    font-size: 28px;
    margin-bottom: 22px;
}

.purple {
    background: #eeeaff;
    color: #7662d8;
}

.green {
    background: #e2f8f0;
    color: #12a98e;
}

.orange {
    background: #fff0e3;
    color: #ed9a45;
}

.blue {
    background: #e5f1ff;
    color: #4288d5;
}

.service-card h3 {
    font-size: 17px;
    color: #172b4d;
    margin-bottom: 12px;
}

.service-card p {
    color: #78869a;
    font-size: 13px;
    line-height: 1.8;
    min-height: 70px;
}

.service-link {
    display: inline-block;
    color: #12a98e;
    font-size: 13px;
    font-weight: bold;
    margin-top: 18px;
}

/* =====================================
   WHY CHOOSE US
===================================== */

.why-section {
    padding: 85px 8%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 60px;
    background: #172b4d;
    color: white;
}

.why-content {
    max-width: 570px;
}

.why-content .small-tag {
    color: #68dfc4;
}

.why-content h2 {
    font-size: 38px;
    line-height: 1.35;
    margin-bottom: 18px;
}

.why-content > p {
    color: #c1ccdc;
    font-size: 14px;
    line-height: 1.9;
    margin-bottom: 25px;
}

.why-item {
    display: flex;
    gap: 15px;
    align-items: flex-start;
    margin: 20px 0;
}

.why-item > span {
    width: 28px;
    height: 28px;
    background: #12a98e;
    color: white;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-shrink: 0;
}

.why-item h3 {
    font-size: 15px;
    margin-bottom: 5px;
}

.why-item p {
    font-size: 12px;
    color: #bdc9d9;
}

.why-visual {
    width: 350px;
    height: 350px;
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-shrink: 0;
}

.why-circle {
    width: 260px;
    height: 260px;
    border-radius: 50%;
    background: linear-gradient(135deg,#12b89a,#83e2cc);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    color: #172b4d;
    box-shadow: 0 0 0 20px rgba(18,184,154,0.1);
    animation: float 4s ease-in-out infinite;
}

.why-circle span {
    font-size: 45px;
    margin-bottom: 10px;
}

.why-circle h3 {
    font-size: 22px;
    line-height: 1.3;
}

.why-circle p {
    font-size: 12px;
    margin-top: 10px;
}

.big-cross {
    position: absolute;
    top: 0;
    right: 0;
    color: #8a9fbc;
    font-size: 65px;
    opacity: 0.4;
}

/* =====================================
   CTA
===================================== */

.cta-section {
    margin: 80px 8%;
    padding: 65px 25px;
    border-radius: 20px;
    text-align: center;
    background: linear-gradient(120deg,#dff8f1,#e9eaff);
}

.cta-section h2 {
    font-size: 32px;
    color: #172b4d;
    margin-bottom: 15px;
}

.cta-section p {
    color: #697b91;
    font-size: 14px;
    margin-bottom: 25px;
}

.cta-btn {
    background: #172b4d;
    color: white;
}

.cta-btn:hover {
    background: #12a98e;
    transform: translateY(-4px);
}

/* =====================================
   FOOTER
===================================== */

.footer {
    background: #101f39;
    color: white;
    padding: 45px 8% 20px;
}

.footer-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
    padding-bottom: 30px;
}

.footer h2 {
    font-size: 24px;
    margin-bottom: 8px;
}

.footer p {
    color: #b5c1d2;
    font-size: 13px;
}

.footer-links {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.footer-links a {
    color: #c6d0df;
    font-size: 13px;
}

.footer-links a:hover {
    color: #68dfc4;
}

.copyright {
    border-top: 1px solid #34445d;
    padding-top: 20px;
    text-align: center;
    color: #aab7c9;
    font-size: 12px;
}

/* =====================================
   ANIMATIONS
===================================== */

@keyframes float {
    0%,100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-13px);
    }
}

@keyframes slideLeft {
    from {
        opacity: 0;
        transform: translateX(-40px);
    }

    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }

    to {
        opacity: 1;
    }
}

/* =====================================
   RESPONSIVE
===================================== */

@media(max-width:1000px) {

    .hero h1 {
        font-size: 46px;
    }

    .hero-visual {
        width: 350px;
    }

    .services-grid {
        grid-template-columns: repeat(2,1fr);
    }
}

@media(max-width:700px) {

    .navbar {
        flex-direction: column;
        gap: 18px;
    }

    nav {
        justify-content: center;
        gap: 12px;
    }

    .hero {
        flex-direction: column;
        text-align: center;
        padding: 60px 6%;
    }

    .hero h1 {
        font-size: 40px;
    }

    .hero-buttons,
    .hero-features {
        justify-content: center;
    }

    .hero-visual {
        width: 100%;
        max-width: 380px;
    }

    .section {
        padding: 65px 6%;
    }

    .why-section {
        flex-direction: column;
        text-align: center;
    }

    .why-visual {
        max-width: 100%;
    }

    .cta-section {
        margin: 50px 5%;
    }

    .footer-content {
        flex-direction: column;
        text-align: center;
    }

    .footer-links {
        justify-content: center;
    }
}

@media(max-width:450px) {

    .navbar nav a {
        font-size: 12px;
    }

    .hero h1 {
        font-size: 34px;
    }

    .services-grid {
        grid-template-columns: 1fr;
    }

    .health-card {
        width: 235px;
    }

    .circle-one {
        width: 290px;
        height: 290px;
    }

    .circle-two {
        width: 210px;
        height: 210px;
    }
}

@media(prefers-reduced-motion:reduce) {

    *,
    *::before,
    *::after {
        animation: none !important;
        transition: none !important;
    }
}

</style>

<link rel="stylesheet" href="assets/css/prediction.css">

</head>


<body>


<body>

<!-- NAVBAR -->
<header class="navbar">

    <!-- HEALTHCARE PLUS NEW LOGO -->
    <a href="index.php" class="logo">
        <img src="image/healthcare-plus-logo.png"
             alt="Healthcare Plus Logo"
             class="website-logo">
    </a>

    <nav>
        <a href="index.php" class="active">
            <?= t('nav_home') ?>
        </a>

        <a href="services.php">
            <?= t('nav_services') ?>
        </a>

        <a href="appointment.php">
            <?= t('nav_appointment') ?>
        </a>

        <a href="contact.php">
            <?= t('nav_contact') ?>
        </a>

        <a href="signup.php">
            <?= t('nav_signup') ?>
        </a>

        <a href="login.php" class="nav-btn">
            <?= t('nav_login') ?>
        </a>

        <?php include __DIR__ . '/includes/language_header.php'; ?>

    </nav>

</header>

<!-- HERO -->
<section class="hero">

    <div class="hero-content">

        <span class="small-tag">
            <?= t('hero_tag') ?>
        </span>

        <h1>
            <?= t('hero_title_1') ?><br>
            <span><?= t('hero_title_2') ?></span>
        </h1>

        <p><?= t('hero_description') ?></p>

        <div class="hero-buttons">

            <a href="appointment.php" class="primary-btn">
                <?= t('hero_book') ?> →
            </a>

            <a href="services.php" class="secondary-btn">
                <?= t('hero_explore') ?>
            </a>

        </div>

        <div class="hero-features">
            <span>✓ <?= t('easy_booking') ?></span>
            <span>✓ <?= t('simple_access') ?></span>
            <span>✓ <?= t('user_friendly') ?></span>
        </div>

    </div>

    <div class="hero-visual">

        <div class="circle circle-one"></div>
        <div class="circle circle-two"></div>

        <div class="health-card">

            <div class="health-icon">✚</div>

            <h2><?= t('healthcare') ?></h2>

            <p><?= t('wellness_journey') ?></p>

            <div class="health-divider"></div>

            <div class="health-bottom">
                <span><?= t('site_name') ?></span>
                <span class="heart-icon">♥</span>
            </div>

        </div>

        <div class="floating-card floating-top">
            <span>✓</span> <?= t('easy_appointment') ?>
        </div>

        <div class="floating-card floating-bottom">
            <span>♡</span> <?= t('health_matters') ?>
        </div>

    </div>

</section>

<!-- SERVICES -->
<section class="section" id="services">

    <div class="section-heading">

        <span class="small-tag"><?= t('what_we_offer') ?></span>

        <h2><?= t('explore_our') ?> <span><?= t('services') ?></span></h2>

        <p><?= t('services_description') ?></p>

    </div>

    <div class="services-grid">

        <a href="services.php" class="service-card">

            <div class="service-icon purple">✚</div>

            <h3><?= t('doctor_consultation') ?></h3>

            <p><?= t('doctor_desc') ?></p>

            <span class="service-link"><?= t('learn_more') ?> →</span>

        </a>

        <a href="appointment.php" class="service-card">

            <div class="service-icon green">▣</div>

            <h3><?= t('appointment_booking') ?></h3>

            <p><?= t('appointment_desc') ?></p>

            <span class="service-link"><?= t('book_now') ?> →</span>

        </a>

        <a href="services.php" class="service-card">

            <div class="service-icon orange">♡</div>

            <h3><?= t('patient_care') ?></h3>

            <p><?= t('patient_desc') ?></p>

            <span class="service-link"><?= t('learn_more') ?> →</span>

        </a>

        <a href="contact.php" class="service-card">

            <div class="service-icon blue">☏</div>

            <h3><?= t('contact_support') ?></h3>

            <p><?= t('support_desc') ?></p>

            <span class="service-link"><?= t('contact_us') ?> →</span>

        </a>

    </div>

</section>

<!-- WHY CHOOSE US -->
<section class="why-section">

    <div class="why-content">

        <span class="small-tag"><?= t('why_tag') ?></span>

        <h2>
            <?= t('healthcare_made') ?><br>
            <span><?= t('simple_convenient') ?></span>
        </h2>

        <p><?= t('why_description') ?></p>

        <div class="why-list">

            <div class="why-item">
                <span>✓</span>
                <div>
                    <h3><?= t('easy_to_use') ?></h3>
                    <p><?= t('easy_to_use_desc') ?></p>
                </div>
            </div>

            <div class="why-item">
                <span>✓</span>
                <div>
                    <h3><?= t('online_appointment') ?></h3>
                    <p><?= t('online_appointment_desc') ?></p>
                </div>
            </div>

            <div class="why-item">
                <span>✓</span>
                <div>
                    <h3><?= t('convenient_access') ?></h3>
                    <p><?= t('convenient_access_desc') ?></p>
                </div>
            </div>

        </div>

        <a href="signup.php" class="primary-btn">
            <?= t('create_account') ?> →
        </a>

    </div>

    <div class="why-visual">

        <div class="big-cross">✚</div>

        <div class="why-circle">

            <span>♥</span>

            <h3><?= t('health_matters') ?></h3>

            <p><?= t('site_name') ?></p>

        </div>

    </div>

</section>

<!-- CTA -->
<section class="cta-section">

    <span class="small-tag"><?= t('start_journey') ?></span>

    <h2><?= t('journey_title') ?></h2>

    <p><?= t('journey_description') ?></p>

    <a href="signup.php" class="cta-btn">
        <?= t('join_healthcare') ?> →
    </a>

</section>

<!-- FOOTER -->
<footer class="footer">

    <div class="footer-content">

        <div>

            <h2><?= t('site_name') ?></h2>

            <p><?= t('footer_tagline') ?></p>

        </div>

        <div class="footer-links">

            <a href="index.php"><?= t('nav_home') ?></a>
            <a href="services.php"><?= t('nav_services') ?></a>
            <a href="appointment.php"><?= t('nav_appointment') ?></a>
            <a href="contact.php"><?= t('nav_contact') ?></a>
            <a href="signup.php"><?= t('nav_signup') ?></a>
            <a href="login.php"><?= t('nav_login') ?></a>

        </div>

    </div>

    <div class="copyright">
        <?= t('copyright') ?>
    </div>

</footer>

<!-- CHATBOT -->
<?php
include_once __DIR__ . '/chatbot-widget.php';
?>

<!-- VISITOR TIMER -->
<?php if (!isset($_SESSION['user_id'])): ?>

<script>

const remainingSeconds = <?= (int)$remainingSeconds ?>;

setTimeout(function () {
    window.location.href = "login.php";
}, remainingSeconds * 1000);

</script>

<?php endif; ?>

</body>
</html>
