<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
// Fallback to the logged-in identity if $user isn't passed
if (!isset($user) || $user === null) {
    $identity = $this->request->getAttribute('identity');
    if ($identity && method_exists($identity, 'getOriginalData')) {
        $user = $identity->getOriginalData();
    } else {
        $user = $identity;
    }
}

$displayName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
if ($displayName === '') {
    $displayName = $user->email ?? __('Admin');
}

?>

<?= $this->Flash->render() ?>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= __('Welcome to Zenith Telehealth!') ?></h1>
    </div>

    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'edit', $user->id]) ?>" class="text-decoration-none">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?= __('Manage Profile') ?></div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= h($displayName) ?></div>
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
            <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'index']) ?>" class="text-decoration-none">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1"><?= __('Number of users in the system') ?></div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <p><?= $totalUsers ?></p>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>


        <div class="col-xl-4 col-md-6 mb-4">
            <a href="<?= $this->Url->build('/users/show_enquiry') ?>" class="text-decoration-none">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1"><?= __('View Enquiries') ?></div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= __('Inbox & messages') ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-inbox fa-2x text-gray-300"></i>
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
                    <h6 class="m-0 font-weight-bold text-primary"><?= __('My Details') ?></h6>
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
                        <dd class="mb-0">
                            <?php $created = $user->created ?? null;
                            echo $created ? h($created->format('d/m/Y')) : '—'; ?>
                        </dd>
                    </dl>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end">
                    <?= $this->Html->link(__('Edit Profile'), ['controller' => 'Users', 'action' => 'edit', $user->id], ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="col mb-4" id="assigned-patients">
                <div class="card shadow">
                    <div class="card-header py-3 d-flex align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-success"><?= __('Assign a Clinician') ?></h6>
                    </div>

                    <div class="card-body p-20">
                        <td>
                            <?= $this->Html->link(__('Assign'), ['controller' => 'Users', 'action' => 'allPatients'], ['class' => 'btn btn-sm btn-success']) ?>
                        </td>
                    </div>
                </div>
            </div>

            <div class="col mb-4" id="content-blocks">
                <div class="card shadow">
                    <div class="card-header py-3 d-flex align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-success"><?= __('Content Blocks Manager') ?></h6>
                    </div>

                    <div class="card-body p-20">
                        <td>
                           <?= $this->Html->link(__('Content Blocks'), ['plugin' => 'ContentBlocks', 'controller' => 'ContentBlocks', 'action' => 'index'], ['class' => 'btn btn-sm btn-info']) ?>
                        </td>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




