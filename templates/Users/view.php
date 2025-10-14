<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
// patient view (view from other user types)
$displayName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
$assignedClinicianLabel = '—';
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

<!-- <div class="container-fluid d-flex justify-content-center align-items-start"> -->
    <!-- <div class="account">
        <h2 class="heading">Account Details</h2>
        <div class="body">
            <dl>
                <dt><?= __('First Name') ?></dt>
                <dd><?= h($user->first_name) ?></dd>

                <dt><?= __('Last Name') ?></dt>
                <dd><?= h($user->last_name) ?></dd>

                <dt><?= __('Email') ?></dt>
                <dd><?= h($user->email) ?></dd>

                <dt><?= __('Created') ?></dt>
                <dd><?= $user->created ? $user->created->format('d/m/Y') : '' ?></dd>

                <dt><?= __('Assigned Clinician') ?></dt>
            </dl>
        </div>
    </div> -->
<div class="card shadow justify-content-center w-50 text-center">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= __('Account Details') ?></h6>
    </div>
    <div class="card-body">
        <dl class="mb-0">
            <dt class="text-gray-700"><?= __('Name') ?></dt>
            <dd class="mb-3"><?= h($displayName) ?></dd>

            <dt class="text-gray-700"><?= __('Email') ?></dt>
            <dd class="mb-3"><?= h($user->email ?? '') ?></dd>

            <dt class="text-gray-700"><?= __('Role') ?></dt>
            <dd class="mb-3"><?= h($user->role ?? 'admin') ?></dd>

            <dt class="text-gray-700"><?= __('Created') ?></dt>
            <dd class="mb-3">
                <?php $created = $user->created ?? null;
                echo $created ? h($created->format('d/m/Y')) : '—'; ?>
            </dd>
            <?php if($user->role == 'user') : ?>
                <dt class="text-gray-700"><?= __('Assigned Clinician') ?></dt>
                <dd class="mb-0"><?= h($assignedClinicianLabel) ?></dd>
            <?php endif; ?>
            <!-- <dt class="text-gray-700"><?= __('Assigned Clinician') ?></dt>
            <dd class="mb-0"><?= h($assignedClinicianLabel) ?></dd> -->
        </dl>
    </div>
    <!-- </div> -->
</div>

<!-- <style>
    .container {
        display: flex;
        justify-content: center;
        align-items: center;
        background: #f3f4f6;
        margin: 0;
    }


    .account {
        background: #fff;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        width: 400px;
        font-family: "Segoe UI", sans-serif;
        text-align: center;
    }


    .heading {
        margin: 0 0 1rem 0;
        font-size: 1.6rem;
        font-weight: 500;
        color: #333;
        text-align: center;
    }


    .body {
        margin-top: 1.4rem;
        text-align: left;
    }

    .body dt {
        font-weight: bold;
        color: #333;
        margin-top: 0.5rem;
    }

    .body dd {
        margin: 0 0 0.3rem 0;
        padding: 0 0 0.3rem 0;
        color: #333;
    }

</style> -->
