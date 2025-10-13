<?php
/**
 * Terms of Service
 * Path: templates/Pages/terms.php
 */
$this->disableAutoLayout();
?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Terms of Service · Zenith Telehealth</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
    <main class="py-5">
        <div class="container">
            <h1 class="display-6 mb-4">Terms of Service</h1>
            <p class="text-muted">Last updated: <?= h(date('F j, Y')) ?></p>

            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5">1. Acceptance of Terms</h2>
                    <p>By using Zenith Telehealth, you agree to these Terms and any policies referenced herein.</p>

                    <h2 class="h5 mt-4">2. Service Description</h2>
                    <p>We provide a telehealth platform that enables patients and clinicians to share health data and communicate securely.</p>

                    <h2 class="h5 mt-4">3. Eligibility</h2>
                    <p>You must be legally capable of entering into these Terms and comply with all applicable laws and clinical guidance.</p>

                    <h2 class="h5 mt-4">4. User Responsibilities</h2>
                    <ul>
                        <li>Maintain accurate account and health information</li>
                        <li>Protect your login credentials</li>
                        <li>Use the platform only for lawful and medical-support purposes</li>
                    </ul>

                    <h2 class="h5 mt-4">5. Clinical Disclaimer</h2>
                    <p>The platform supports—not replaces—professional medical advice, diagnosis, or treatment. Always consult your clinician for medical decisions.</p>

                    <h2 class="h5 mt-4">6. Acceptable Use</h2>
                    <p>No misuse, reverse engineering, unauthorized access, or harmful content. We may suspend accounts that violate these Terms.</p>

                    <h2 class="h5 mt-4">7. Intellectual Property</h2>
                    <p>All content, trademarks, and software are owned by Zenith Telehealth or its licensors.</p>

                    <h2 class="h5 mt-4">8. Termination</h2>
                    <p>We may suspend or terminate access for violations. You may stop using the service at any time.</p>

                    <h2 class="h5 mt-4">9. Limitation of Liability</h2>
                    <p>To the maximum extent permitted by law, we are not liable for indirect, incidental, or consequential damages.</p>

                    <h2 class="h5 mt-4">10. Changes to Terms</h2>
                    <p>We may update these Terms. Continued use constitutes acceptance of the revised Terms.</p>

                    <h2 class="h5 mt-4">11. Contact</h2>
                    <p>Email: support@zenithtelehealth.example</p>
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
<?php
