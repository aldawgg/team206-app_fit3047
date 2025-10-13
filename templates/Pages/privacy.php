<?php
/**
 * Privacy Policy
 * Path: templates/Pages/privacy.php
 */
$this->disableAutoLayout();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Privacy Policy · Zenith Telehealth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<main class="py-5">
    <div class="container">
        <h1 class="display-6 mb-4">Privacy Policy</h1>
        <p class="text-muted">Last updated: <?= h(date('F j, Y')) ?></p>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h5">1. Overview</h2>
                <p>Zenith Telehealth (“we”, “our”, “us”) is committed to protecting your privacy. This policy explains how we collect, use, and safeguard your personal information.</p>

                <h2 class="h5 mt-4">2. Information We Collect</h2>
                <ul>
                    <li>Account details (name, email)</li>
                    <li>Health readings you submit</li>
                    <li>Messages and enquiries you send within the platform</li>
                    <li>Technical data (IP address, device/browser info)</li>
                </ul>

                <h2 class="h5 mt-4">3. How We Use Your Information</h2>
                <ul>
                    <li>To provide telehealth services and manage your account</li>
                    <li>To share necessary data with your assigned clinician(s)</li>
                    <li>To improve safety, security, and performance of our services</li>
                    <li>To comply with legal obligations</li>
                </ul>

                <h2 class="h5 mt-4">4. Sharing & Disclosure</h2>
                <p>We may share data with your assigned clinician(s), service providers bound by confidentiality, and when required by law. We do not sell your personal information.</p>

                <h2 class="h5 mt-4">5. Data Security</h2>
                <p>We implement administrative, technical, and physical safeguards to protect your information. No method of transmission or storage is 100% secure.</p>

                <h2 class="h5 mt-4">6. Data Retention</h2>
                <p>We retain information for as long as necessary to provide services and meet legal or regulatory requirements.</p>

                <h2 class="h5 mt-4">7. Your Rights</h2>
                <p>You may request access, correction, or deletion of your personal data (subject to legal limits). Contact us using the details below.</p>

                <h2 class="h5 mt-4">8. Contact</h2>
                <p>Email: support@zenithtelehealth.example<br>Address: 100 Zenith Drive, Melbourne VIC 3000, Australia</p>
            </div>
        </div>
        <div class="text-center mt-4">
            <a class="btn btn-outline-secondary" href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'display', 'home']) ?>">Back to Home</a>
        </div>
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
