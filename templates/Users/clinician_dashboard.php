<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user|null
 */

// Fallback to the logged-in identity if $user wasn't passed in
if (!isset($user) || $user === null) {
    $identity = $this->request->getAttribute('identity');
    if ($identity && method_exists($identity, 'getOriginalData')) {
        $user = $identity->getOriginalData();
    } else {
        $user = $identity; // works if identity is already an entity/array-access
    }
}

$displayName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
if ($displayName === '') {
    $displayName = $user->email ?? 'Clinician';
}
?>


<div class="alert alert-success border-0 shadow-sm py-4 px-4 mb-4 text-center">
    <h1 class="h2 mb-0 text-success font-weight-bold">
        Hello <?= h($displayName) ?>, welcome to Zenith TeleHealth!
    </h1>
</div>

<!-- Cards -->
<div class="row">
    <!-- Manage User -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-0 shadow h-100 text-center">
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3"
                     style="width:4.5rem;height:4.5rem;">
                    <i class="fas fa-user-cog fa-lg"></i>
                </div>
                <h3 class="h4 text-dark mb-2">Manage User</h3>
                <p class="mb-3 text-muted">Update your profile, password, and preferences.</p>
                <a class="stretched-link btn btn-success"
                   href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'edit', $user->id]) ?>"
                   aria-label="Manage your user settings">
                    Open
                </a>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-0 shadow h-100 text-center">
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3"
                     style="width:4.5rem;height:4.5rem;">
                    <i class="fas fa-users fa-lg"></i>
                </div>
                <h3 class="h4 text-dark mb-2">Assigned Patients</h3>
                <p class="mb-3 text-muted">View and manage patients assigned to your care.</p>
                <a class="stretched-link btn btn-success"
                   href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'assignedPatients']) ?>"
                   aria-label="View assigned patients">
                    Open
                </a>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-0 shadow h-100 text-center">
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3"
                     style="width:4.5rem;height:4.5rem;">
                    <i class="fas fa-envelope fa-lg"></i>
                </div>
                <h3 class="h4 text-dark mb-2">View Enquiries</h3>
                <p class="mb-3 text-muted">Review enquiries relevant to your account.</p>
                <a class="stretched-link btn btn-success"
                   href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'showEnquiry']) ?>"
                   aria-label="View enquiries">
                    Open
                </a>
            </div>
        </div>
    </div>
</div>
