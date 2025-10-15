<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.10.0
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */
use Cake\Cache\Cache;
use Cake\Core\Configure;
use Cake\Core\Plugin;
use Cake\Datasource\ConnectionManager;
use Cake\Error\Debugger;
use Cake\Http\Exception\NotFoundException;

$this->disableAutoLayout();

$checkConnection = function (string $name) {
    $error = null;
    $connected = false;
    try {
        ConnectionManager::get($name)->getDriver()->connect();
        // No exception means success
        $connected = true;
    } catch (Exception $connectionError) {
        $error = $connectionError->getMessage();
        if (method_exists($connectionError, 'getAttributes')) {
            $attributes = $connectionError->getAttributes();
            if (isset($attributes['message'])) {
                $error .= '<br />' . $attributes['message'];
            }
        }
        if ($name === 'debug_kit') {
            $error = 'Try adding your current <b>top level domain</b> to the
                <a href="https://book.cakephp.org/debugkit/5/en/index.html#configuration" target="_blank">DebugKit.safeTld</a>
            config and reload.';
            if (!in_array('sqlite', \PDO::getAvailableDrivers())) {
                $error .= '<br />You need to install the PHP extension <code>pdo_sqlite</code> so DebugKit can work properly.';
            }
        }
    }

    return compact('connected', 'error');
};

if (!Configure::read('debug')) :
    throw new NotFoundException(
        'Please replace templates/Pages/home.php with your own version or re-enable debug mode.'
    );
endif;

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <!-- <?= $this->Html->charset() ?> -->
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Zenith Telehealth - COPD Clinic</title>
        <!-- Favicon-->
    <?= $this->Html->meta('icon', 'img/favicon.ico'); ?>
        <!-- <?= $this->Html->meta('icon') ?> -->

        <?= $this->Html->css('webroot/vendor/fontawesome-free/css/all.min.css') ?>
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />

    </head>
    <body class="d-flex flex-column h-100">
        <main class="flex-shrink-0">
            <!-- Navigation-->
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
                <div class="container px-5">
                    <a class="navbar-brand fw-semibold d-flex align-items-center"
                       href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'display', 'home']) ?>">
                        <!-- <?= $this->Html->image('zenith_logo-transparent.png', [
                            'alt' => 'Zenith TeleHealth',
                            'style' => 'height:100px;width:auto;display:block;'
                        ]) ?> -->
                        <?= $this->ContentBlock->image('logo', ['alt' => 'Zenith Telehealth', 'style' => 'height:100px;width:auto;display:block;']); ?>
                    </a>

                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-3">
                            <li class="nav-item"><a class="nav-link" href="<?= $this->Url->build([ 'controller' => 'Pages', 'action' => 'display', 'home'])?>">Home</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= $this->Url->build([ 'controller' => 'Pages', 'action' => 'display', 'about'])?>">About</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= $this->Url->build([ 'controller' => 'Enquiries', 'action' => 'add'])?>">Contact Us</a></li>
                            <?php if ($this->request->getAttribute('identity')): ?>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-person-fill h5"></i></a>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'dashboard']) ?>">Dashboard</a></li>
                                        <li><a class="dropdown-item" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'logout']) ?>">Logout</a></li>
                                    </ul>
                                </li>
                            <?php else: ?>
                                <li class="nav-item">
                                    <a class="btn btn-sm btn-primary shadow-sm ms-2"
                                       href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'login']) ?>">
                                        <i class="fa-solid fa-user"></i> Login
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </nav>
            <!-- Header-->
            <header class="bg-dark py-5">
                <div class="container px-5">
                    <div class="row gx-5 align-items-center justify-content-center">
                        <div class="col-lg-8 col-xl-7 col-xxl-6">
                            <div class="my-5 text-center text-xl-start">
                                <!-- <h1 class="display-5 fw-bolder text-white mb-2">We care for those affected by COPD</h1>
                                <p class="lead fw-normal text-white-50 mb-4">The #1 leading clinic in COPD research</p> -->
                                <h1 class="display-5 fw-bolder text-white mb-2"><?= $this->ContentBlock->text('header-content'); ?></h1>
                                <p class="lead fw-normal text-white-50 mb-4"><?= $this->ContentBlock->text('header-content-msg'); ?></p>
                                <div class="d-grid gap-3 d-sm-flex justify-content-sm-center justify-content-xl-start">
                                    <a class="btn btn-primary btn-lg px-4 me-sm-3" href="<?= $this->Url->build([ 'controller' => 'Enquiries', 'action' => 'add'])?>">Get Started</a>
                                    <a class="btn btn-outline-light btn-lg px-4" href="<?= $this->Url->build([ 'controller' => 'Pages', 'action' => 'display', 'about'])?>">Learn More</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-5 col-xxl-6 d-none d-xl-block text-center">
                            <!-- <img class="img-fluid rounded-3 my-5" src="webroot/img/doctor.png" alt="..." /> -->
                            <?php
                                echo $this->Html->image('doctor.png', ['class' => 'img-fluid rounded-3 my-5'], ['alt' => 'Homepage doctor']);
                            ?>
                        </div>
                    </div>
                </div>
            </header>
            <!-- Features section-->

            <!-- Testimonial section-->
            <div class="py-5 bg-light">
                <div class="container px-5 my-5">
                    <div class="row gx-5 justify-content-center">
                        <div class="col-lg-10 col-xl-7">
                            <div class="text-center">
                                <div class="fs-4 mb-4 fst-italic">"Working with Zenith Telehealth has minimized my hospital visits and eased my breathing!"</div>
                                <div class="d-flex align-items-center justify-content-center">
                                    <img class="rounded-circle me-3" src="webroot/img/daniel_icon.jpg" alt="Daniel" width="40" height="40" />
                                    <div class="fw-bold">
                                        Daniel Regondola
                                        <span class="fw-bold text-primary mx-1">/</span>
                                        CEO, Vazoline
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Blog preview section-->
            <section class="py-5">
                <div class="container px-5 my-5">
                    <div class="row gx-5 justify-content-center">
                        <div class="col-lg-8 col-xl-6">
                            <div class="text-center">
                                <h2 class="fw-bolder">Read About COPD</h2>
                                <p class="lead fw-normal text-muted mb-5">Learn from industry professionals</p>
                            </div>
                        </div>
                    </div>
                    <div class="row gx-5">
                        <div class="col-lg-4 mb-5 d-flex">
                            <div class="card h-100 shadow border-0">
                                <img class="card-img-top" src="webroot/img/treatments.jpg" alt="COPD Treatments"/>
                                <div class="card-body p-4">
                                    <div class="badge bg-primary bg-gradient rounded-pill mb-2">Guide</div>
                                    <?= $this->Html->link(
                                    '<h5 class="card-title mb-3">Patient Education</h5>',
                                    'https://www.evergreenclinic.net/_files/ugd/85c791_e2134e96a8de425197b8e5f2b5256ddc.pdf',
                                    ['escape' => false, 'class' => 'text-decoration-none link-dark stretched-link', 'target' => '_blank', 'rel' => 'noopener noreferrer']) ?>
                                    <p class="card-text mb-0">Learn the essentials of Chronic Obstructive Pulmonary Disease (COPD) — what it is, how it affects breathing, and ways to manage it in daily life. This easy-to-read guide helps patients and families understand COPD</p>
                                </div>
                                <div class="card-footer p-4 pt-0 bg-transparent border-top-0">
                                    <div class="d-flex align-items-end justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <img class="rounded-circle me-3" src="webroot/img/kelly_icon.jpg" alt="Kelly" width="40" height="40" />
                                            <div class="small">
                                                <div class="fw-bold">MeiLan King Han</div>
                                                <div class="text-muted">November 17, 2023 &middot; 10 min read</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-5 d-flex">
                            <div class="card h-100 shadow border-0">
                                <img class="card-img-top" src="webroot/img/revolutionary_diagnosis.jpg" alt="Revolutionary Diagnosis" />
                                <div class="card-body p-4">
                                    <div class="badge bg-primary bg-gradient rounded-pill mb-2">Exercises</div>
                                    <?= $this->Html->link(
                                    '<h5 class="card-title mb-3">Educational Video Series</h5>',
                                    'https://www.copdfoundation.org/Learn-More/Educational-Materials-Resources/Educational-Video-Series.aspx',
                                    ['escape' => false, 'class' => 'text-decoration-none link-dark stretched-link', 'target' => '_blank', 'rel' => 'noopener noreferrer']) ?>
                                    <p class="card-text mb-0">Watch easy-to-follow videos created by the COPD Foundation to learn how to manage your symptoms, use inhalers correctly, and take care of your lungs at home.</p>
                                </div>
                                <div class="card-footer p-4 pt-0 bg-transparent border-top-0">
                                    <div class="d-flex align-items-end justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <img class="rounded-circle me-3" src="webroot/img/josiah_icon.jpg" alt="Josiah" width="40" height="40" />
                                            <div class="small">
                                                <div class="fw-bold">COPD Foundation</div>
                                                <div class="text-muted">October 3, 2021 &middot; Watch </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-5 d-flex">
                            <div class="card h-100 shadow border-0">
                                <img class="card-img-top" src="webroot/img/mental_health.jpg" alt="Mental Health" />
                                <div class="card-body p-4">
                                    <div class="badge bg-primary bg-gradient rounded-pill mb-2">News</div>
                                    <?= $this->Html->link(
                                    '<h5 class="card-title mb-3">New Treatment Option</h5>',
                                    'https://www.hcplive.com/view/gold-2025-report-ensifentrine-a-new-treatment-in-copd',
                                    ['escape' => false, 'class' => 'text-decoration-none link-dark stretched-link', 'target' => '_blank', 'rel' => 'noopener noreferrer']) ?>
                                    <p class="card-text mb-0">The latest global COPD guidelines now include new therapy, such as ensifentrine, that target specific lung and immune pathways — expanding treatment options beyond traditional inhalers.</p>
                                </div>
                                <div class="card-footer p-4 pt-0 bg-transparent border-top-0">
                                    <div class="d-flex align-items-end justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <img class="rounded-circle me-3" src="webroot/img/evelyn_icon.jpg" alt="Evelyn" width="40" height="40" />
                                            <div class="small">
                                                <div class="fw-bold">M. Bradley Drummond</div>
                                                <div class="text-muted">January 20, 2025 &middot; 5 min read</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Call to action-->

                </div>
            </section>
        </main>
        <!-- Footer-->
        <footer class="bg-dark py-4 mt-auto">
            <div class="container px-5">
                <div class="row align-items-center justify-content-between flex-column flex-sm-row">
                    <div class="col-auto">
                        <div class="small m-0 text-white">
                            <!-- Copyright &copy; Zenith Telehealth 2025 -->
                             <?= $this->ContentBlock->text('copyright-message'); ?>
                        </div>
                    </div>
                    <!-- Redirect to Privacy and Terms Page !-->
                    <div class="col-auto">
                        <a class="link-light small" href="<?= $this->Url->build([ 'controller' => 'Pages', 'action' => 'display', 'privacy'])?>">Privacy</a>
                        <span class="text-white mx-1">&middot;</span>
                        <a class="link-light small" href="<?= $this->Url->build([ 'controller' => 'Pages', 'action' => 'display', 'terms'])?>">Terms</a>
                        <span class="text-white mx-1">&middot;</span>
                        <a class="link-light small" href="<?= $this->Url->build([ 'controller' => 'Enquiries', 'action' => 'add'])?>">Contact</a>

                    </div>
                </div>
            </div>
        </footer>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>

