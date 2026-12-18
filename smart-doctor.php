
<?php

// ==========================================
// HEALTHCARE PLUS - SMART DOCTOR AI
// ==========================================

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get logged-in user's name
$user_name = $_SESSION['user_name'] ?? 'Guest';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Healthcare Plus Smart Doctor AI helps patients find relevant medical departments based on their health concerns.">

    <title>Smart Doctor AI | Healthcare Plus</title>

    <!-- SMART DOCTOR CSS -->
    
    <link rel="stylesheet"
      href="/healthcare_plus/assets/css/smart-doctors.css?v=3">
</head>


<body>


<!-- =====================================
     HEADER
===================================== -->

<header class="site-header">

    <a href="index.php" class="brand">

        <span class="brand-mark">+</span>

        Healthcare <strong>Plus</strong>

    </a>


    <nav class="main-nav">

        <a href="index.php">Home</a>

        <a href="services.php">Services</a>

        <a href="doctors.php">Doctors</a>

        <a href="smart-doctor.php" class="active">
            Smart Doctor AI
        </a>

        <a href="appointment.php">Appointment</a>

        <a href="contact.php">Contact</a>

    </nav>


    <a href="login.php" class="login-link">

        <?php echo htmlspecialchars(
            $user_name,
            ENT_QUOTES,
            'UTF-8'
        ); ?>

    </a>

</header>



<!-- =====================================
     MAIN CONTENT
===================================== -->

<main>


<!-- =====================================
     HERO SECTION
===================================== -->

<section class="hero">


    <div class="hero-copy">

        <span class="eyebrow">

            SMART HEALTHCARE ASSISTANT

        </span>


        <h1>

            Find the right

            <span>doctor</span>

            for your needs.

        </h1>


        <p>

            Describe your health concern and let our
            Smart Doctor AI suggest a relevant medical
            department to help you find appropriate care.

        </p>


        <div class="trust-note">

            <span>✓</span>

            Smart Department Guidance

        </div>


        <div class="trust-note">

            <span>✓</span>

            Quick Health Concern Analysis

        </div>


    </div>



    <div class="hero-art">

        <div class="pulse-circle">

            ✚

        </div>


        <div class="art-card">

            <span class="art-icon">🩺</span>


            <div>

                <strong>Smart Guidance</strong>

                <small>
                    Start with your concern
                </small>

            </div>

        </div>

    </div>


</section>



<!-- =====================================
     SMART DOCTOR AI FORM
===================================== -->

<section class="recommendation-section">


    <div class="section-heading">


        <span class="eyebrow">

            PERSONALIZED DEPARTMENT GUIDANCE

        </span>


        <h2>

            How can we help you today?

        </h2>


        <p>

            Describe your health concern below.
            Our system will suggest a relevant department.

        </p>


    </div>



    <!-- HEALTH CONCERN FORM -->

    <form
        class="concern-form"
        id="concernForm"
        method="POST"
        novalidate
    >


        <label for="healthConcern">

            Describe Your Health Concern

        </label>



        <textarea

            id="healthConcern"

            name="health_concern"

            rows="5"

            minlength="5"

            maxlength="1000"

            placeholder="Example: I have a toothache and pain while eating..."

            aria-describedby="characterCount formMessage"

            required

        ></textarea>



        <!-- FORM FOOTER -->

        <div class="form-footer">


            <small id="characterCount">

                0 / 1000 characters

            </small>



            <button

                type="submit"

                class="primary-button"

                id="recommendButton"

            >

                Find a Department →

            </button>


        </div>



        <!-- AI RESULT MESSAGE -->

        <div

            class="form-message"

            id="formMessage"

            role="status"

            aria-live="polite"

        ></div>


    </form>



    <!-- =====================================
         AI FEATURE INFORMATION
    ====================================== -->

    <div class="how-it-works">


        <h3>

            What Happens Next?

        </h3>



        <div class="steps-grid">



            <!-- STEP 1 -->

            <article class="step-card">


                <span>01</span>


                <h4>

                    Describe Your Concern

                </h4>


                <p>

                    Enter your health concern
                    using simple words.

                </p>


            </article>



            <!-- STEP 2 -->

            <article class="step-card">


                <span>02</span>


                <h4>

                    AI Analysis

                </h4>


                <p>

                    The Python-based recommendation
                    system analyzes relevant keywords.

                </p>


            </article>



            <!-- STEP 3 -->

            <article class="step-card">


                <span>03</span>


                <h4>

                    Department Recommendation

                </h4>


                <p>

                    Receive a suggested medical
                    department for further guidance.

                </p>


            </article>



        </div>


    </div>


</section>



<!-- =====================================
     MEDICAL DISCLAIMER
===================================== -->

<aside class="medical-note">


    <strong>

        Important Medical Notice

    </strong>


    <p>

        Smart Doctor AI provides general department
        navigation guidance only. It does not diagnose
        diseases or replace professional medical advice.

        For potentially serious or emergency symptoms,
        seek urgent medical attention immediately.

    </p>


</aside>



</main>



<!-- =====================================
     FOOTER
===================================== -->

<footer class="site-footer">


    <p>

        © <?php echo date('Y'); ?>

        Healthcare Plus.

        All Rights Reserved.

    </p>


    <small>

        Your Health, Our Priority.

    </small>


</footer>



<!-- =====================================
     SMART DOCTOR JAVASCRIPT
===================================== -->

<script src="assets/js/smart-doctor.js" defer></script>


</body>

</html>
