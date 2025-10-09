<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
//dashboard
$assignedClinicianLabel = '—';
$assignedClinicianEmail = null;

if (!empty($user->clinician)) {
    $assignedClinicianLabel = trim(($user->clinician->first_name ?? '') . ' ' . ($user->clinician->last_name ?? ''));
    if ($assignedClinicianLabel === '') {
        $assignedClinicianLabel = $user->clinician->email ?? '—';
    }
    $assignedClinicianEmail = $user->clinician->email ?? null;
} elseif (!empty($user->clinician_id)) {
    try {
        $usersTable = (new \Cake\ORM\Locator\TableLocator())->get('Users');
        $c = $usersTable->find()
            ->select(['first_name', 'last_name', 'email'])
            ->where(['id' => $user->clinician_id])
            ->first();
        if ($c) {
            $assignedClinicianLabel = trim(($c->first_name ?? '') . ' ' . ($c->last_name ?? ''));
            if ($assignedClinicianLabel === '') {
                $assignedClinicianLabel = $c->email ?? '—';
            }
            $assignedClinicianEmail = $c->email ?? null;
        }
    } catch (\Throwable $e) {
        // keep defaults
    }
}
?>

<?= $this->Flash->render() ?>

<div class="container-fluid">


    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= __('Account Details') ?></h1>
    </div>


    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'edit', $user->id]) ?>" class="text-decoration-none">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?= __('Manage Account') ?></div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= h(trim($user->first_name . ' ' . $user->last_name)) ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user-cog fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <a href="#assigned-clinician" class="text-decoration-none">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1"><?= __('Assigned Clinician') ?></div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= h($assignedClinicianLabel) ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user-md fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <a href="<?= $this->Url->build(['controller' => 'Enquiries', 'action' => 'add']) ?>" class="text-decoration-none">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1"><?= __('Send Enquiry') ?></div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= __('Compose a Message') ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-envelope-open-text fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><?= __('Account Details') ?></h6>
                </div>
                <div class="card-body">
                    <dl class="mb-0">
                        <dt class="text-gray-700"><?= __('First Name') ?></dt>
                        <dd class="mb-3"><?= h($user->first_name) ?></dd>

                        <dt class="text-gray-700"><?= __('Last Name') ?></dt>
                        <dd class="mb-3"><?= h($user->last_name) ?></dd>

                        <dt class="text-gray-700"><?= __('Email') ?></dt>
                        <dd class="mb-3"><?= h($user->email) ?></dd>

                        <dt class="text-gray-700"><?= __('Created') ?></dt>
                        <dd class="mb-0"><?= $user->created ? h($user->created->format('d/m/Y')) : '' ?></dd>
                    </dl>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end">
                    <?= $this->Html->link(__('Edit Profile'), ['controller' => 'Users', 'action' => 'edit', $user->id], ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4" id="assigned-clinician">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success"><?= __('Assigned Clinician') ?></h6>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong><?= __('Clinician') ?>:</strong> <?= h($assignedClinicianLabel) ?></p>
                    <?php if ($assignedClinicianEmail): ?>
                        <p class="mb-3"><strong><?= __('Email') ?>:</strong> <?= h($assignedClinicianEmail) ?></p>
                    <?php endif; ?>
                    <div>
                        <?= $this->Html->link(__('Message Clinician'), ['controller' => 'Enquiries', 'action' => 'add'], ['class' => 'btn btn-success mr-2']) ?>
                        <?= $this->Html->link(__('View Enquiries'), ['controller' => 'Enquiries', 'action' => 'patient_inbox'], ['class' => 'btn btn-outline-success']) ?>
                    </div>
                </div>
            </div>

            <div class="card shadow mt-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success"><?= __('Health Readings') ?></h6>
                </div>
                <div class="card-body">
                    <p class="text-gray-700 mb-3"><?= __('Track your daily vitals and share them with your clinician.') ?></p>
                    <div class="d-flex flex-wrap">
                        <?= $this->Html->link(
                            __('View Health Readings'),
                            ['controller' => 'HealthReadings', 'action' => 'patientReadings'],
                            ['class' => 'btn btn-outline-success mr-2 mb-2']
                        ) ?>
                        <?= $this->Html->link(
                            __('Add Health Reading'),
                            ['controller' => 'HealthReadings', 'action' => 'add'],
                            ['class' => 'btn btn-success mb-2']
                        ) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
