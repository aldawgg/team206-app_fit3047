<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\HealthReading> $healthReadings
 */

echo $this->Html->script('/vendor/jquery/jquery.min.js');
echo $this->Html->css('/vendor/datatables/dataTables.bootstrap4.min.css', ['block' => true]);
echo $this->Html->script('/vendor/datatables/jquery.dataTables.min.js', ['block' => true]);
echo $this->Html->script('/vendor/datatables/dataTables.bootstrap4.min.js', ['block' => true]);
?>


<div class="users index content">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= __('My Health Readings') ?></h1>
        <a href="<?= $this->Url->build([ 'controller' => 'HealthReadings', 'action' => 'add'])?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-plus fa-sm text-white-50"></i> New Health Reading</a>

    </div>
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
            <tr>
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
<!--                <th>--><?php //= __('Created') ?><!--</th>-->
<!--                <th>--><?php //= __('Modified') ?><!--</th>-->
                <th class="actions"><?= __('Actions') ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($healthReadings as $healthReading): ?>
                <tr>
                    <td><?= h($healthReading->forced_vital_capacity) ?></td>
                    <td><?= h($healthReading->forced_expiratory_volume) ?></td>
                    <td><?= h($healthReading->oxygen_saturation_level) ?></td>
                    <td><?= h($healthReading->respiratory_rate) ?></td>
                    <td><?= h($healthReading->blood_pressure) ?></td>
                    <td><?= h($healthReading->blood_oxygen_saturation) ?></td>
                    <td><?= h($healthReading->heart_rate) ?></td>
                    <td><?= $healthReading->fatigue ? __('Yes') : __('No') ?></td>
                    <td><?= $healthReading->chest_tightness ? __('Yes') : __('No') ?></td>
                    <td><?= $healthReading->wheezing ? __('Yes') : __('No') ?></td>
                    <td><?= $healthReading->trouble_breathing ? __('Yes') : __('No') ?></td>
<!--                    <td>--><?php //= h($healthReading->created) ?><!--</td>-->
<!--                    <td>--><?php //= h($healthReading->modified) ?><!--</td>-->
                    <td class="actions">
                        <?= $this->Html->link(
                            '<i class="bi bi-pencil-square"></i>',
                            ['action' => 'edit', $healthReading->id],
                            [
                                'escape' => false,
                            ]
                        ) ?>
                        <?= $this->Form->postLink(
                            '<i class="bi bi-trash"></i>',
                            ['action' => 'delete', $healthReading->id],
                            [
                                'method' => 'delete',
                                'escape' => false,
                                'confirm' => __('Are you sure you want to delete this entry?', $healthReading->id),
                            ]
                        ) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                scrollX: true,
                autoWidth: false
            });
        });
    </script>
</div>
