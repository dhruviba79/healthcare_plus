<?php
require_once __DIR__ . '/includes/language.php';
require_once "access.php";
require_once "db.php";
$services = [
    [
        'id' => 'general',
        'name' => t('general_checkup'),
        'icon' => '🩺',
        'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=900',
        'description' => t('general_desc')
    ],
    [
        'id' => 'cardiology',
        'name' => t('heart_care'),
        'icon' => '❤️',
        'image' => 'https://images.unsplash.com/photo-1628348068343-c6a848d2b6dd?w=900',
        'description' => t('heart_desc')
    ],
    [
        'id' => 'dental',
        'name' => t('dental_care'),
        'icon' => '🦷',
        'image' => 'https://images.unsplash.com/photo-1606811971618-4486d14f3f99?w=900',
        'description' => t('dental_desc')
    ],
    [
        'id' => 'pediatrics',
        'name' => t('child_care'),
        'icon' => '👶',
        'image' => 'https://images.unsplash.com/photo-1516627145497-ae6968895b74?w=900',
        'description' => t('child_desc')
    ],
    [
        'id' => 'eye',
        'name' => t('eye_care'),
        'icon' => '👁️',
        'image' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=900',
        'description' => t('eye_desc')
    ],
    [
        'id' => 'orthopedic',
        'name' => t('orthopedic_care'),
        'icon' => '🦴',
        'image' => 'https://images.unsplash.com/photo-1530026405186-ed1f139313f8?w=900',
        'description' => t('orthopedic_desc')
    ],
    [
        'id' => 'dermatology',
        'name' => t('skin_care'),
        'icon' => '✨',
        'image' => 'https://images.unsplash.com/photo-1616394584738-fc6e612e71b9?w=900',
        'description' => t('skin_desc')
    ],
    [
        'id' => 'emergency',
        'name' => t('emergency_care'),
        'icon' => '🚑',
        'image' => 'https://images.unsplash.com/photo-1584982751601-97dcc096659c?w=900',
        'description' => t('emergency_desc')
    ]
];

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Our Services | Healthcare Plus</title>

<style>

.logo {
    display: flex;
    align-items: center;
    text-decoration: none;
    flex-shrink: 0;
}

.website-logo {
    width: 210px;
    height: 65px;
    object-fit: contain;
    display: block;
}

.logo:hover .website-logo {
    transform: scale(1.04);
}
{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f6fafb;
    color: #172b4d;
}

a {
    text-decoration: none;
}

/* NAVBAR */

.navbar {
    padding: 5px 7%;
    height: 75px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #ffffff;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 3px 20px rgba(20,40,80,0.06);
}
.logo {
    display: flex;
    align-items: center;
    text-decoration: none;
    flex-shrink: 0;
}

.website-logo {
    width: 220px;
    height: 60px;
    object-fit: contain;
    display: block;
}
.nav-links {
    display: flex;
    gap: 25px;
    flex-wrap: wrap;
}

.nav-links a {
    color: #52627a;
    font-size: 14px;
    font-weight: bold;
    transition: 0.3s;
}

.nav-links a:hover,
.nav-links a.active {
    color: #12a98e;
}

/* HERO SECTION */
/* MODERN SERVICES HERO */

.hero {
    min-height: 340px;
    padding: 55px 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;

    background: linear-gradient(
        135deg,
        #e0f7f1 0%,
        #edf2ff 55%,
        #ffffff 100%
    );
}

.hero .container {
    max-width: 950px;
    margin: auto;
}

.hero-label {
    display: inline-block;
    color: #087f83;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 2px;
    margin-bottom: 15px;
}

.hero h1 {
    font-size: 56px;
    font-weight: 800;
    color: #172b4d;
    margin: 10px 0 20px;
}

.hero h1 span {
    color: #12b89a;
}

.hero p {
    max-width: 750px;
    margin: auto;
    color: #68788f;
    font-size: 17px;
    line-height: 1.8;
}

.hero .btn {
    margin-top: 25px;
    padding: 13px 30px;
    font-weight: 600;
    transition: 0.3s;
}

.hero .btn:hover {
    transform: translateY(-3px);
}

html {
    scroll-behavior: smooth;
}

#services {
    scroll-margin-top: 100px;
}

@media (max-width: 768px) {
    .hero h1 {
        font-size: 36px;
    }

    .hero {
        min-height: 300px;
    }
}
/* SERVICES */

.services-section {
    padding: 75px 7%;
}

.section-heading {
    text-align: center;
    margin-bottom: 45px;
}

.section-heading h2 {
    font-size: 32px;
    margin-bottom: 12px;
}

.section-heading h2 span {
    color: #12b89a;
}

.section-heading p {
    color: #78869a;
    font-size: 14px;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
}

.service-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    border: 1px solid #eaf0f2;
    transition: 0.3s;
    color: #172b4d;
    display: block;
}

.service-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 14px 30px rgba(23,43,77,0.12);
}

.image-box {
    height: 190px;
    overflow: hidden;
}

.image-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.4s;
    display: block;
}

.service-card:hover img {
    transform: scale(1.07);
}

.service-info {
    padding: 23px;
}

.service-icon {
    font-size: 28px;
    margin-bottom: 12px;
}

.service-info h3 {
    font-size: 19px;
    margin-bottom: 12px;
}

.service-info p {
    font-size: 13px;
    color: #78869a;
    line-height: 1.8;
    min-height: 48px;
}

.view-details {
    display: inline-block;
    margin-top: 18px;
    color: #12a98e;
    font-weight: bold;
    font-size: 13px;
}

/* CTA */

.cta {
    margin: 0 7% 70px;
    padding: 45px 25px;
    background: #e6f8f4;
    text-align: center;
    border-radius: 15px;
}

.cta h2 {
    margin-bottom: 12px;
}

.cta p {
    color: #68788f;
    margin-bottom: 22px;
}

.btn {
    display: inline-block;
    padding: 13px 25px;
    background: #12a98e;
    color: white;
    border-radius: 7px;
    font-weight: bold;
    transition: 0.3s;
}

.btn:hover {
    background: #087e70;
}

/* FOOTER */

.footer {
    background: #101f39;
    color: white;
    padding: 27px;
    text-align: center;
    font-size: 13px;
}

.footer span {
    color: #12b89a;
}

/* RESPONSIVE */

@media(max-width: 1050px) {
    .services-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 650px) {
    .navbar {
        flex-direction: column;
        gap: 18px;
    }

    .nav-links {
        justify-content: center;
        gap: 14px;
    }

    .services-grid {
        grid-template-columns: 1fr;
    }

    .hero h1 {
        font-size: 32px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">
 <a href="index.php" class="logo">
    <img src="image/healthcare-plus-logo.png"
         alt="Healthcare Plus Logo"
         class="website-logo">
</a>

    <nav class="nav-links">

        <a href="index.php">
            <?= t('nav_home') ?>
        </a>

        <a href="services.php" class="active">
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

        <a href="login.php">
            <?= t('nav_login') ?>
        </a>

        <?php include __DIR__ . '/includes/language_header.php'; ?>

    </nav>

</header>
<!-- HERO -->

<section class="hero bg-body-tertiary text-center d-flex align-items-center justify-content-center">
    <div class="container py-5">

        <span class="badge rounded-pill text-bg-success px-3 py-2 mb-3">
            OUR HEALTHCARE SERVICES
        </span>

        <h1 class="display-3 fw-bold text-dark mb-3">
            Explore Our <span class="text-success">Services</span>
        </h1>

        <p class="lead text-secondary mx-auto">
            Discover quality healthcare services designed to keep you
            healthy, supported, and cared for at every step.
        </p>

        <a href="#services" class="btn btn-success btn-lg rounded-pill px-4 mt-3">
            Discover Services ↓
        </a>

    </div>
</section>

<!-- SERVICES -->

<section class="services-section" id="services">
    <div class="section-heading">
     <h2><?= t('medical_services') ?></h2>

    <p><?= t('choose_service') ?></p>
    </div>

    <div class="services-grid">

        <?php foreach($services as $service): ?>

        <a class="service-card"
           href="service-details.php?service=<?php echo urlencode($service['id']); ?>">

            <div class="image-box">
                <img
                    src="<?php echo e($service['image']); ?>"
                    alt="<?php echo e($service['name']); ?>"
                    loading="lazy"
                >
            </div>

            <div class="service-info">

                <div class="service-icon">
                    <?php echo e($service['icon']); ?>
                </div>

                <h3><?php echo e($service['name']); ?></h3>

                <p><?php echo e($service['description']); ?></p>

                <span class="view-details">
                 <?= t('view_details') ?> →
                </span>
</div>

        </a>

        <?php endforeach; ?>

    </div>

</section>

<!-- CTA SECTION -->
<section class="cta">

    <h2><?= t('need_consultation') ?></h2>

    <p><?= t('consultation_desc') ?></p>

    <a href="appointment.php" class="btn">
        <?= t('book_appointment_btn') ?> →
    </a>

</section>
<!-- FOOTER -->
<footer class="footer">

    <div class="copyright">
        <?= t('copyright') ?>
    </div>

</footer>

<!-- CHATBOT (જો તમારા services.php માં chatbot વપરાતો હોય તો) -->
<?php include_once __DIR__ . '/chatbot-widget.php'; ?>

</body>
</html>