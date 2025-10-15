<?php /** @var \Cake\Datasource\ResultSetInterface|\App\Model\Entity\User[] $patients */


echo $this->Html->script('/vendor/jquery/jquery.min.js');
echo $this->Html->css('/vendor/datatables/dataTables.bootstrap4.min.css', ['block' => true]);
echo $this->Html->script('/vendor/datatables/jquery.dataTables.min.js', ['block' => true]);
echo $this->Html->script('/vendor/datatables/dataTables.bootstrap4.min.js', ['block' => true]);
?>
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3"><?= __('My Assigned Patients') ?></h4>
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead><tr>
                    <th><?= __('First Name') ?></th>
                    <th><?= __('Last Name') ?></th>
                    <th><?= __('Email') ?></th>
                    <th><?= __('Created') ?></th>
                    <th><?= __('Actions') ?></th>
                </tr></thead>
                <tbody>
                <?php foreach ($patients as $p): ?>
                    <tr>
                        <td><?= h($p->first_name) ?></td>
                        <td><?= h($p->last_name) ?></td>
                        <td><?= h($p->email) ?></td>
                        <td><?= $p->created ? $p->created->format('d/m/Y') : '' ?></td>
                        <td> <?= $this->Html->link(
                                '<i class="bi bi-eye"></i>',
                                ['action' => 'view', $p->id],
                                [
                                    'escape' => false,
                                    'class' => ' btn btn-sm btn-outline-primary mr-1',
                                    'title' => 'View Patient',
                                ]
                            ) ?>
                            <?= $this->Html->link(
                                __('Health Readings'),
                                ['controller' => 'HealthReadings', 'action' => 'patientReadings', $p->id],
                                ['class' => 'btn btn-sm btn-outline-success mr-1']
                            ) ?>
                            <?= $this->Html->link(
                                __('Message Patient'),
                                ['controller' => 'Enquiries', 'action' => 'messagePatient', $p->id],
                                ['class' => 'btn btn-sm btn-secondary mr-1']
                            ) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();
        });
    </script>
</div>

