<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\User> $users
 */
echo $this->Html->script('/vendor/jquery/jquery.min.js');
echo $this->Html->css('/vendor/datatables/dataTables.bootstrap4.min.css', ['block' => true]);
echo $this->Html->script('/vendor/datatables/jquery.dataTables.min.js', ['block' => true]);
echo $this->Html->script('/vendor/datatables/dataTables.bootstrap4.min.js', ['block' => true]);
?>


<div class="users index content">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= __('Patients') ?></h1>

    </div>
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('first_name') ?></th>
                    <th><?= $this->Paginator->sort('last_name') ?></th>
                    <th><?= $this->Paginator->sort('email') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= h($user->first_name) ?></td>
                    <td><?= h($user->last_name) ?></td>
                    <td><?= h($user->email) ?></td>
                    <td><?= h($user->created) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(
                            '<i class="bi bi-eye"></i>',
                            ['action' => 'view', $user->id],
                            [
                                'escape' => false,
                            ]
                        )?>
                        <!-- UNCOMMENT TO ALLOW EDIT USER -->
                        <!-- <?= $this->Html->link(
                            '<i class="bi bi-pencil-square"></i>',
                            ['action' => 'edit', $user->id],
                            [
                                'escape' => false,
                            ]
                        ) ?> -->
                        <?= $this->Form->postLink(
                            '<i class="bi bi-trash"></i>',
                            ['action' => 'delete', $user->id],
                            [
                                'method' => 'delete',
                                'escape' => false,
                                'confirm' => __('Are you sure you want to delete this user?', $user->id),
                            ]
                        ) ?>
                        <?php if (!empty($user->clinician_id)) : ?>
                            <?= $this->Html->link(
                                __('Assign'),
                                ['action' => 'assign', $user->id],
                                ['class' => 'btn btn-secondary btn-outline-secondary shadow-sm text-white', 'escapeTitle' => false]
                            ) ?>
                        <?php else : ?>
                        <?= $this->Html->link(
                            __('Assign'),
                            ['action' => 'assign', $user->id],
                            ['class' => 'btn btn-sm btn-outline-success shadow-sm', 'escapeTitle' => false]
                        ) ?>
                        <?php endif; ?> 
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();
        });
    </script>
</div>
