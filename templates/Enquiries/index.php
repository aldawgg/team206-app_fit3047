<?php

/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Enquiry> $enquiries
 */
echo $this->Html->css('/vendor/datatables/dataTables.bootstrap4.min.css', ['block' => true]);
echo $this->Html->script('/vendor/datatables/jquery.dataTables.min.js', ['block' => true]);
echo $this->Html->script('/vendor/datatables/dataTables.bootstrap4.min.js', ['block' => true]);
?>
<div class="enquiries index content">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= __('Enquiries') ?></h1>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <!-- <th><?= $this->Paginator->sort('id') ?></th> -->
                    <th><?= $this->Paginator->sort('email') ?></th>
                    <th><?= $this->Paginator->sort('body') ?></th>
                    <th><?= $this->Paginator->sort('full_name') ?></th>
                    <th><?= $this->Paginator->sort('sent') ?></th>
                    <!-- <th><?= $this->Paginator->sort('modified') ?></th> -->
                    <th><?= $this->Paginator->sort(__('Read')) ?></th>
                    <th><?= $this->Paginator->sort('user_id') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($enquiries as $enquiry): ?>
                    <tr class="<?= $enquiry->is_read ? 'read' : 'unread' ?>">
                        <!-- <td><?= h($enquiry->id) ?></td> -->
                        <td><?= h($enquiry->email) ?></td>
                        <td><?= h($enquiry->body) ?></td>
                        <td><?= h($enquiry->full_name) ?></td>
                        <td><?= h($enquiry->created) ?></td>
                        <!-- <td><?= h($enquiry->modified) ?></td> -->
                        <td>
                            <?= $this->Form->create(null, [
                                'url' => ['action' => 'toggleRead', $enquiry->id],
                                'type' => 'post',
                            ])
                            ?>
                            <?= $this->Form->checkbox('is_read', [
                                'checked' => $enquiry->is_read,
                                'onchange' => 'this.form.submit();'
                            ])
                            ?>
                            <?= $this->Form->end() ?>
                        </td>
                        <td><?= $enquiry->hasValue('user') ? $this->Html->link($enquiry->user->email, ['controller' => 'Users', 'action' => 'view', $enquiry->user->id]) : '' ?></td>
                        <td class="actions">
                            <?= $this->Html->link(
                                '<i class="bi bi-eye"></i>',
                                ['action' => 'view', $enquiry->id],
                                [
                                    'escape' => false,
                                ]
                            )?>

                            <?= $this->Form->postLink(
                                '<i class="bi bi-trash"></i>',
                                ['action' => 'delete', $enquiry->id],
                                [
                                    'method' => 'delete',
                                    'escape' => false,
                                    'confirm' => __('Are you sure you want to delete this enquiry?', $enquiry->id),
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
            $('#dataTable').DataTable();
        });
    </script>
</div>
<style>
tr.read {
background-color: #f1f1f1;
color: #6c757d;
}
</style>
