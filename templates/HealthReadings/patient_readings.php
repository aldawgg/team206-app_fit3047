<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\HealthReading> $healthReadings
 * @var \App\Model\Entity\User|null $patient
 */

// DataTables core
echo $this->Html->script('/vendor/jquery/jquery.min.js');
echo $this->Html->css('/vendor/datatables/dataTables.bootstrap4.min.css', ['block' => true]);
echo $this->Html->script('/vendor/datatables/jquery.dataTables.min.js', ['block' => true]);
echo $this->Html->script('/vendor/datatables/dataTables.bootstrap4.min.js', ['block' => true]);

echo $this->Html->css('https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css', ['block' => true]);
echo $this->Html->script('https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js', ['block' => true]);
echo $this->Html->script('https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js', ['block' => true]);

// Context
$viewer = $this->request->getAttribute('identity');
$viewerRole = $viewer->role ?? null;
$isClinician = ($viewerRole === 'clinician');
$isPatient   = ($viewerRole === 'user');

$isClinicianContext = isset($patient); // clinician viewing a specific patient's readings
$patientLabel = '';
if ($isClinicianContext) {
    $name = trim(($patient->first_name ?? '') . ' ' . ($patient->last_name ?? ''));
    $patientLabel = $name !== '' ? $name : ($patient->email ?? '');
}
$heading = $isClinicianContext ? sprintf(__("%s's Health Readings"), h($patientLabel)) : __('My Health Readings');

// Yes/No badge helper
$ynBadge = function ($val) {
    return $val
        ? '<span class="badge badge-success">'.__('Yes').'</span>'
        : '<span class="badge badge-secondary">'.__('No').'</span>';
};
?>

<div class="users index content">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $heading ?></h1>

        <?php if ($isPatient): ?>
            <a href="<?= $this->Url->build(['controller' => 'HealthReadings', 'action' => 'add']) ?>"
               class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> <?= __('New Health Reading') ?>
            </a>
        <?php endif; ?>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered dt-responsive nowrap" id="dataTable" width="100%">
                    <thead>
                    <tr>
                        <th><?= __('Date') ?></th>
                        <th><?= __('Forced Vital Capacity') ?></th>
                        <th><?= __('Forced Expiratory Volume') ?></th>
                        <th><?= __('Oxygen Saturation Level') ?></th>
                        <th><?= __('Respiratory Rate') ?></th>
                        <th><?= __('Blood Pressure') ?></th>
                        <th><?= __('Blood Oxygen Saturation') ?></th>
                        <th><?= __('Heart Rate') ?></th>
                        <th><?= __('Fatigue') ?></th>
                        <th><?= __('Chest Tightness') ?></th>
                        <th><?= __('Wheezing') ?></th>
                        <th><?= __('Trouble Breathing') ?></th>
                        <th class="actions text-center"><?= __('Actions') ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($healthReadings as $healthReading): ?>
                        <tr>
                            <td><?= h($healthReading->created ? $healthReading->created->format('d/m/Y') : '') ?></td>
                            <td><?= h($healthReading->forced_vital_capacity) ?></td>
                            <td><?= h($healthReading->forced_expiratory_volume) ?></td>
                            <td><?= h($healthReading->oxygen_saturation_level) ?></td>
                            <td><?= h($healthReading->respiratory_rate) ?></td>
                            <td><?= h($healthReading->blood_pressure) ?></td>
                            <td><?= h($healthReading->blood_oxygen_saturation) ?></td>
                            <td><?= h($healthReading->heart_rate) ?></td>
                            <td><?= $ynBadge((bool)$healthReading->fatigue) ?></td>
                            <td><?= $ynBadge((bool)$healthReading->chest_tightness) ?></td>
                            <td><?= $ynBadge((bool)$healthReading->wheezing) ?></td>
                            <td>
                                <?= $ynBadge((bool)$healthReading->trouble_breathing) ?>
                                <?php if ($isClinician && $isClinicianContext && !empty($patient->id)): ?>
                                    <div class="mt-2">
                                        <?= $this->Html->link(
                                            '<i class="fas fa-comment-dots"></i> ' . __('Message Patient'),
                                            ['controller' => 'Enquiries', 'action' => 'messagePatient', $patient->id],
                                            ['class' => 'btn btn-sm btn-outline-success', 'escape' => false]
                                        ) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="actions text-center">
                                <?php if ($isClinician || $isPatient): ?>
                                    <?= $this->Html->link(
                                        '<i class="bi bi-pencil-square"></i>',
                                        ['action' => 'edit', $healthReading->id],
                                        ['escape' => false, 'class' => 'btn btn-sm btn-outline-primary']
                                    ) ?>
                                    <?= $this->Form->postLink(
                                        '<i class="bi bi-trash"></i>',
                                        ['action' => 'delete', $healthReading->id],
                                        [
                                            'method'  => 'delete',
                                            'escape'  => false,
                                            'class'   => 'btn btn-sm btn-outline-danger ml-1',
                                            'confirm' => __('Are you sure you want to delete this entry?'),
                                        ]
                                    ) ?>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <small class="text-muted d-block mt-2">
                <?= __('Tip: on mobile, tap a row to reveal more fields.') ?>
            </small>
        </div>
    </div>
</div>

<script>
    $(function () {
        $('#dataTable').DataTable({
            order: [[0, 'desc']],
            pageLength: 10,
            responsive: {
                details: { type: 'inline', target: 'tr' }
            },
            columnDefs: [
                { targets: [0,1,2], className: 'all' },
                { targets: [3,4,7], className: 'min-tablet' },
                { targets: [5,6,8,9,10,11], className: 'none' },
                { targets: 12, orderable: false }
            ]
        });
    });
</script>

<style>
    #dataTable th { white-space: normal; }
    .badge { font-size: 85%; }
</style>
