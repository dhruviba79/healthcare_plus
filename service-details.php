<?php

$services = [

    'general' => [
        'name' => 'General Checkup',
        'icon' => '🩺',
        'department' => 'General Medicine',
        'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=1000',
        'intro' => 'Complete general health examination and routine medical consultation.',
        'details' => 'General checkup helps assess your overall health. A healthcare professional may review your medical history, measure basic health indicators and discuss your health concerns. Further tests may be suggested according to your needs.',
        'features' => [
            'Blood Pressure Check',
            'Body Temperature Check',
            'Weight and Height Measurement',
            'General Health Assessment',
            'Doctor Consultation'
        ],
        'benefits' => [
            'Monitor your general health',
            'Discuss health concerns with a doctor',
            'Understand basic health measurements',
            'Receive guidance about further checkups'
        ]
    ],

    'cardiology' => [
        'name' => 'Heart Care',
        'icon' => '❤️',
        'department' => 'Cardiology',
        'image' => 'https://images.unsplash.com/photo-1628348068343-c6a848d2b6dd?w=1000',
        'intro' => 'Heart health examination and cardiovascular consultation.',
        'details' => 'Heart care focuses on cardiovascular health. A cardiology consultation may include review of symptoms, medical history, blood pressure and other assessments. Additional tests may be recommended by the doctor.',
        'features' => [
            'Heart Health Consultation',
            'Blood Pressure Monitoring',
            'ECG Assessment When Recommended',
            'Cardiovascular Risk Review',
            'Cardiologist Consultation'
        ],
        'benefits' => [
            'Discuss heart-related symptoms',
            'Understand cardiovascular risk factors',
            'Receive professional health guidance',
            'Plan further evaluation if needed'
        ]
    ],

    'dental' => [
        'name' => 'Dental Care',
        'icon' => '🦷',
        'department' => 'Dental Department',
        'image' => 'https://images.unsplash.com/photo-1606811971618-4486d14f3f99?w=1000',
        'intro' => 'Dental examination and complete oral health consultation.',
        'details' => 'Dental care focuses on maintaining healthy teeth and gums. Dental consultations may include examination of teeth, gum health and guidance about oral hygiene.',
        'features' => [
            'Dental Examination',
            'Teeth and Gum Checkup',
            'Oral Hygiene Guidance',
            'Dental Problem Consultation',
            'Dentist Consultation'
        ],
        'benefits' => [
            'Understand your oral health',
            'Learn proper dental hygiene',
            'Discuss tooth and gum concerns',
            'Get guidance about dental treatment'
        ]
    ],

    'pediatrics' => [
        'name' => 'Child Care',
        'icon' => '👶',
        'department' => 'Pediatrics',
        'image' => 'https://images.unsplash.com/photo-1516627145497-ae6968895b74?w=1000',
        'intro' => 'Healthcare consultation and checkups for children.',
        'details' => 'Pediatric care focuses on children’s health, growth and development. A consultation may include review of medical history, height, weight, nutrition and general health concerns.',
        'features' => [
            'Child Health Checkup',
            'Height and Weight Monitoring',
            'Nutrition Guidance',
            'Growth and Development Review',
            'Pediatrician Consultation'
        ],
        'benefits' => [
            'Monitor child growth',
            'Discuss nutrition concerns',
            'Receive age-appropriate health guidance',
            'Discuss child health concerns'
        ]
    ],

    'eye' => [
        'name' => 'Eye Care',
        'icon' => '👁️',
        'department' => 'Ophthalmology',
        'image' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=1000',
        'intro' => 'Eye examination and vision consultation.',
        'details' => 'Eye care focuses on vision and eye health. An eye consultation may include vision testing and an examination based on the patient’s symptoms and needs.',
        'features' => [
            'Vision Testing',
            'Eye Examination',
            'Eye Health Consultation',
            'Vision Problem Assessment',
            'Eye Doctor Consultation'
        ],
        'benefits' => [
            'Discuss vision problems',
            'Understand eye health',
            'Receive professional guidance',
            'Learn about further eye examinations'
        ]
    ],

    'orthopedic' => [
        'name' => 'Orthopedic Care',
        'icon' => '🦴',
        'department' => 'Orthopedics',
        'image' => 'https://images.unsplash.com/photo-1530026405186-ed1f139313f8?w=1000',
        'intro' => 'Bone, joint and muscle health consultation.',
        'details' => 'Orthopedic care focuses on bones, joints, muscles and movement-related concerns. A consultation may include assessment of joint pain, mobility and injury history.',
        'features' => [
            'Bone Health Consultation',
            'Joint Pain Assessment',
            'Muscle and Movement Assessment',
            'Mobility Guidance',
            'Orthopedic Doctor Consultation'
        ],
        'benefits' => [
            'Discuss bone and joint concerns',
            'Understand mobility problems',
            'Receive professional guidance',
            'Discuss suitable treatment options'
        ]
    ],

    'dermatology' => [
        'name' => 'Skin Care',
        'icon' => '✨',
        'department' => 'Dermatology',
        'image' => 'https://images.unsplash.com/photo-1616394584738-fc6e612e71b9?w=1000',
        'intro' => 'Skin examination and skincare consultation.',
        'details' => 'Dermatology consultations focus on skin, hair and nail concerns. A dermatologist may examine the skin and discuss suitable skincare or treatment options.',
        'features' => [
            'Skin Examination',
            'Acne Consultation',
            'Skin Health Assessment',
            'Skincare Guidance',
            'Dermatologist Consultation'
        ],
        'benefits' => [
            'Discuss skin concerns',
            'Understand skin health',
            'Receive professional skincare guidance',
            'Discuss suitable treatment options'
        ]
    ],

    'emergency' => [
        'name' => 'Emergency Care',
        'icon' => '🚑',
        'department' => 'Emergency Department',
        'image' => 'https://images.unsplash.com/photo-1584982751601-97dcc096659c?w=1000',
        'intro' => 'Urgent medical assessment and emergency care information.',
        'details' => 'Emergency care provides urgent assessment for serious health situations. For a life-threatening emergency, contact local emergency services or visit the nearest emergency department immediately.',
        'features' => [
            'Urgent Medical Assessment',
            'Emergency Medical Support',
            'Initial Health Assessment',
            'First Aid Information',
            'Emergency Department Guidance'
        ],
        'benefits' => [
            'Understand where to seek urgent care',
            'Get timely medical assessment',
            'Receive emergency support',
            'Learn about immediate medical assistance'
        ]
    ]

];

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$id = $_GET['service'] ?? '';
$service = $services[$id] ?? null;

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
<?php echo $service ? e($service['name']) : 'Service Not Found'; ?> | Healthcare Plus
</title>

<style>
* {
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
    background: white;
    padding: 18px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 15px rgba(0,0,0,0.05);
}

.logo {
    font-size: 25px;
    font-weight: bold;
    color: #172b4d;
}

.logo span {
    color: #12b89a;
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
}

.nav-links a:hover {
    color: #12a98e;
}

/* MAIN */

.container {
    max-width: 1100px;
    margin: 45px auto;
    padding: 0 25px;
}

.back-link {
    display: inline-block;
    margin-bottom: 25px;
    color: #12a98e;
    font-weight: bold;
}

/* DETAIL CARD */

.details-card {
    background: white;
    border-radius: 17px;
    overflow: hidden;
    box-shadow: 0 10px 35px rgba(23,43,77,0.07);
}

.top-section {
    display: grid;
    grid-template-columns: 1fr 1fr;
}

.service-image {
    width: 100%;
    height: 100%;
    min-height: 390px;
    object-fit: cover;
    display: block;
}

.service-content {
    padding: 40px;
}

.service-icon {
    width: 55px;
    height: 55px;
    background: #e2f8f2;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    margin-bottom: 20px;
}

.small-title {
    color: #12a98e;
    font-weight: bold;
    letter-spacing: 2px;
    font-size: 12px;
}

h1 {
    font-size: 35px;
    margin: 15px 0;
}

.department {
    display: inline-block;
    background: #e2f8f2;
    color: #087e70;
    padding: 9px 15px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    margin-bottom: 18px;
}

p {
    color: #68788f;
    font-size: 14px;
    line-height: 1.9;
}

/* DETAILS */

.more-details {
    padding: 40px;
    border-top: 1px solid #edf0f5;
}

.detail-section {
    margin-bottom: 35px;
}

.detail-section h2 {
    font-size: 22px;
    margin-bottom: 18px;
}

.detail-list {
    list-style: none;
}

.detail-list li {
    padding: 13px 0;
    border-bottom: 1px solid #edf0f5;
    color: #52627a;
    font-size: 14px;
}

.detail-list li span {
    color: #12a98e;
    font-weight: bold;
    margin-right: 12px;
}

.book-btn {
    display: inline-block;
    background: #12a98e;
    color: white;
    padding: 14px 25px;
    border-radius: 7px;
    font-weight: bold;
    margin-top: 10px;
}

.book-btn:hover {
    background: #087e70;
}

/* NOT FOUND */

.not-found {
    background: white;
    padding: 60px 20px;
    text-align: center;
    border-radius: 15px;
}

.not-found h1 {
    font-size: 28px;
}

/* FOOTER */

.footer {
    background: #101f39;
    color: white;
    padding: 27px;
    text-align: center;
    margin-top: 65px;
    font-size: 13px;
}

.footer span {
    color: #12b89a;
}

/* RESPONSIVE */

@media(max-width: 750px) {
    .navbar {
        flex-direction: column;
        gap: 18px;
    }

    .nav-links {
        justify-content: center;
        gap: 14px;
    }

    .top-section {
        grid-template-columns: 1fr;
    }

    .service-image {
        min-height: 250px;
        height: 270px;
    }

    .service-content,
    .more-details {
        padding: 25px;
    }

    h1 {
        font-size: 28px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->

<header class="navbar">

    <a href="index.php" class="logo">
        Healthcare <span>Plus.</span>
    </a>

    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="services.php">Services</a>
        <a href="appointment.php">Appointment</a>
        <a href="contact.php">Contact</a>
    </nav>

</header>

<main class="container">

    <a href="services.php" class="back-link">
        ← Back to All Services
    </a>

    <?php if($service): ?>

    <div class="details-card">

        <!-- SERVICE INTRODUCTION -->

        <div class="top-section">

            <img
                src="<?php echo e($service['image']); ?>"
                alt="<?php echo e($service['name']); ?>"
                class="service-image"
            >

            <div class="service-content">

                <div class="service-icon">
                    <?php echo e($service['icon']); ?>
                </div>

                <span class="small-title">
                    HEALTHCARE PLUS SERVICES
                </span>

                <h1><?php echo e($service['name']); ?></h1>

                <span class="department">
                    <?php echo e($service['department']); ?>
                </span>

                <p><?php echo e($service['intro']); ?></p>

                <br>

                <p><?php echo e($service['details']); ?></p>

                <a href="appointment.php" class="book-btn">
                    Book Appointment →
                </a>

            </div>

        </div>

        <!-- SERVICE FEATURES AND BENEFITS -->

        <div class="more-details">

            <div class="detail-section">

                <h2>Our Service Features</h2>

                <ul class="detail-list">

                    <?php foreach($service['features'] as $feature): ?>

                    <li>
                        <span>✓</span>
                        <?php echo e($feature); ?>
                    </li>

                    <?php endforeach; ?>

                </ul>

            </div>

            <div class="detail-section">

                <h2>Benefits of This Service</h2>

                <ul class="detail-list">

                    <?php foreach($service['benefits'] as $benefit): ?>

                    <li>
                        <span>✓</span>
                        <?php echo e($benefit); ?>
                    </li>

                    <?php endforeach; ?>

                </ul>

            </div>

            <a href="appointment.php" class="book-btn">
                Book Your Appointment →
            </a>

            <a href="find-providers.php?service=<?php echo urlencode($id); ?>"
          class="book-btn"
          style="background:#172b4d;margin-left:8px;">
           Find Nearby Doctors & Hospitals →
        </a>


        </div>

    </div>

    <?php else: ?>

    <div class="not-found">

        <h1>Service Not Found!</h1>

        <p>
            The selected service does not exist.
            Please select a service from our services page.
        </p>

        <br>

        <a href="services.php" class="book-btn">
            View All Services
        </a>

    </div>

    <?php endif; ?>

</main>

<!-- FOOTER -->

<footer class="footer">
    © 2026 Healthcare <span>Plus.</span> All Rights Reserved.
</footer>

<?php include_once __DIR__ . '/chatbot-widget.php'; ?>

</body>
</html>