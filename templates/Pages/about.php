<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            line-height: 1.6;
            background-color: #f9f9f9;
            color: #333;
        }

        .hero {
            background: #eaf6ff;
            text-align: center;
            padding: 40px 20px;
        }
        .hero h1 {
            font-size: 2.5em;
            margin-bottom: 5px;
            color: #2e86c1;
        }
        .hero p {
            font-size: 1.2em;
            max-width: 800px;
            margin: 0 auto 20px;
        }
        .hero .btn-primary {
            display: inline-block;
            background-color: #2e86c1;
            color: #fff;
            padding: 12px 30px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 1em;
            transition: background-color 0.3s;
        }
        .hero .btn-primary:hover {
            background-color: #216093;
        }

        .content {
            width: 90%;
            max-width: 1100px;
            margin: 30px auto;
        }
        .section {
            margin-bottom: 40px;
        }
        .section h2 {
            color: #2e86c1;
            margin-bottom: 15px;
        }

        .info-blocks {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }
        .info-box {
            flex: 1 1 300px;
            background: #fff;
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 6px;
        }
        .info-box h3 {
            margin-top: 0;
            color: #2e86c1;
        }

        .map {
            margin: 40px auto;
            width: 100%;
            max-width: 1100px;
            border: 0;
            border-radius: 8px;
            overflow: hidden;
        }
        .two-col {
            display: flex;
            flex-wrap: wrap;       
            align-items: stretch;
            gap: 30px;

        }
        .two-col .col {
            flex: 1 1 50%;
            min-width: 300px;
        }

        .image-col img {
            width: 100%;           
            max-width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        @media (min-width: 900px) {
            .two-col { flex-wrap: nowrap; }
        }



    </style>
</head>
<body>
    <section class="hero">
        <!-- <h1>Managing COPD with Zenith Telehealth</h1>
        <p>We specialise in helping patients manage Chronic Obstructive Pulmonary Disease (COPD) through remote monitoring, secure health data sharing, and access to expert medical advice from home.</p> -->
        <?= $this->ContentBlock->html('about-us-header'); ?>
        <a href="/appointment.php" class="btn-primary">Send an Enquiry</a>
    </section>

    <div class="content">
        <section class="section two-col">
    <div class="col image-col">
    <!-- <img src="/team206-app_fit3047/img/about_us.jpg" alt="About Zenith TeleHealth">  -->
    <?php
        echo $this->Html->image('about_us.jpg', ['alt' => 'About Zenith Telehealth']);
    ?>
    </div>
    <div class="col text-col">
        <!-- <h2>Who We Are</h2>
        <p>
            At <strong>Zenith Telehealth</strong>, our focus is on empowering patients living with COPD to take control of their condition. 
            We provide tools to track symptoms, share health data securely with your care team, and receive timely feedback to improve quality of life.
        </p>

        <h2>How We Help Manage COPD</h2>
        <p>
            Our telehealth platform makes it simple to record and send daily health information, such as breathing status, oxygen levels, and medication usage, directly to your healthcare provider. 
            Clinicians can monitor your progress, adjust treatment plans, and provide support without requiring frequent in-person visits.
        </p>

        <h2>Information About COPD</h2>
        <p>
            COPD (Chronic Obstructive Pulmonary Disease) is a long-term condition that makes it difficult to breathe due to narrowed airways. 
            Early detection, continuous monitoring, and lifestyle management can significantly slow progression and improve patient wellbeing. 
            With Zenith Telehealth, patients receive education resources, digital reminders, and access to care teams who understand the challenges of living with COPD.
        </p> -->
        <?= $this->ContentBlock->html('who-we-are-content'); ?>
    </div>
</section>
        <section class="section">
            <div class="info-blocks">
                <div class="info-box">
                    <!-- <h3>General Enquiries</h3>
                    <p><strong>Phone:</strong> 03 9000 1234</p>
                    <p><strong>Email:</strong> copd@zenithtelehealth.com.au</p> -->
                    <?= $this->ContentBlock->html('enquiries-info-box'); ?>
                </div>
                <div class="info-box">
                    <h3>Operating Hours</h3>
                    <p><strong>Mon – Sun:</strong> 7am – 11pm</p>
                    <p><strong>Public Holidays:</strong> 9am – 7pm</p>
                    <?= $this->ContentBlock->html('operating-hours-info-box'); ?>
                </div>
                <div class="info-box">
                    <h3>Location</h3>
                    <p>100 Zenith Drive<br>Melbourne, VIC 3000<br>Australia</p>
                    <?= $this->ContentBlock->html('location-info-box'); ?>
                </div>
            </div>
        </section>

        <section class="section">
            <h2>Find Us</h2>
            <iframe class="map"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.8354345093717!2d144.95373631531696!3d-37.81627944202102!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad642af0f11fd81%3A0xf577c5e5c8f4f0b0!2sMelbourne%20VIC!5e0!3m2!1sen!2sau!4v1614115308886!5m2!1sen!2sau"
                width="100%" height="400" allowfullscreen="" loading="lazy"></iframe>
        </section>
    </div>

</body>
</html>
