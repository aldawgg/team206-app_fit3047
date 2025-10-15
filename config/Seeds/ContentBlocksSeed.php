<?php
declare(strict_types=1);

use Migrations\AbstractSeed;

class ContentBlocksSeed extends AbstractSeed
{
    public function run(): void
    {
        $data = [
            [
                'parent' => 'global',
                'label' => 'Website Title',
                'description' => 'Shown on the home page, as well as any tabs in the users browser.',
                'slug' => 'website-title',
                'type' => 'text',
                'value' => 'Welcome to Zenith Telehealth',
            ],
            [
                'parent' => 'global',
                'label' => 'Logo',
                'description' => 'Shown in the centre of the home page, and also in the top corner of all administration pages.',
                'slug' => 'logo',
                'type' => 'image',
                'value' => '/content-blocks/uploads/logo.77cc96ee38f8a72dc9d7172a86cbce0e.png'
            ],
            [
                'parent' => 'home',
                'label' => 'Home Page Header',
                'description' => 'The header content shown at the top of the page.',
                'slug' => 'header-content',
                'type' => 'text',
                'value' => 'We care for those affected by COPD',
            ],
            [
                'parent' => 'home',
                'label' => 'Home Page Header Message',
                'description' => 'The message content shown at the bottom of the header',
                'slug' => 'header-content-msg',
                'type' => 'text',
                'value' => 'The #1 leading clinic in COPD research',
            ],
            [
                'parent' => 'home',
                'label' => 'Copyright Message',
                'description' => 'Copyright information shown at the bottom of the home page.',
                'slug' => 'copyright-message',
                'type' => 'text',
                'value' => 'Copyright (c) 2025 Zenith Telehealth 2025.',
            ],
            [
                'parent' => 'about us',
                'label' => 'About Us Page Header',
                'description' => 'The content for the header at the top of the about us page.',
                'slug' => 'about-us-header',
                'type' => 'html',
                'value' => '<h1>Managing COPD with Zenith Telehealth</h1>
                            <p>We specialise in helping patients manage Chronic Obstructive Pulmonary Disease (COPD) through remote monitoring, secure health data sharing, and access to expert medical advice from home.</p>',
            ],
            [
                'parent' => 'about us',
                'label' => 'About Us Page Content',
                'description' => 'The content for the display box at the center of the page.',
                'slug' => 'who-we-are-content',
                'type' => 'html',
                'value' => '        <h2>Who We Are</h2>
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
        </p>',
            ],
            [
                'parent' => 'about-us',
                'label' => 'General Enquiries Info Box',
                'description' => 'General enquiries information shown towards the bottom of the display box.',
                'slug' => 'enquiries-info-box',
                'type' => 'html',
                'value' => '<h3>General Enquiries</h3>
                            <p><strong>Phone:</strong> 03 9000 1234</p>
                            <p><strong>Email:</strong> copd@zenithtelehealth.com.au</p>',
            ],
            [
                'parent' => 'about-us',
                'label' => 'Operating Hours Info Box',
                'description' => 'Operating hours information shown towards the bottom of the display box.',
                'slug' => 'operating-hours-info-box',
                'type' => 'html',
                'value' => '<h3>Operating Hours</h3>
                            <p><strong>Mon – Sun:</strong> 7am – 11pm</p>
                            <p><strong>Public Holidays:</strong> 9am – 7pm</p>',
            ],
            [
                'parent' => 'about-us',
                'label' => 'Location Info Box',
                'description' => 'Location of the clinic shown towards the bottom of the display box.',
                'slug' => 'location-info-box',
                'type' => 'html',
                'value' => '<h3>Location</h3>
                            <p>100 Zenith Drive<br>Melbourne, VIC 3000<br>Australia</p>',
            ],
        ];

        $table = $this->table('content_blocks');
        $table->insert($data)->save();
    }
}
