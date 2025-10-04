<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
echo $this->Html->script('/vendor/jquery/jquery.min.js');
echo $this->Html->css('/vendor/datatables/dataTables.bootstrap4.min.css', ['block' => true]);
echo $this->Html->script('/vendor/datatables/jquery.dataTables.min.js', ['block' => true]);
echo $this->Html->script('/vendor/datatables/dataTables.bootstrap4.min.js', ['block' => true]);
?>

<div class="enquiries index content">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= __('My Enquiries') ?></h1>
        <a href="<?= $this->Url->build([ 'controller' => 'enquiries', 'action' => 'add'])?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-plus fa-sm text-white-50"></i> New Enquiry</a>
    </div>
    <div class="table-responsive">
        <table  class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
            <tr>

                <th><?= __('Body') ?></th>
                <th><?= __('Sent') ?></th>
                <th class="actions"><?= __('Actions') ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($enquiries as $enquiry) : ?>
            <tr>

                <td><?= h($enquiry->body) ?></td>
                <td><?= h($enquiry->created) ?></td>
                <td class="actions">
                    <?= $this->Html->link(
                        '<i class="bi bi-eye"></i>',
                        ['controller' => 'enquiries' ,  'action' => 'view', $enquiry->id],
                        [
                            'escape' => false,
                        ]
                    )?>
                    <?= $this->Html->link(
                        '<i class="bi bi-pencil-square"></i>',
                        ['controller' => 'enquiries' , 'action' => 'edit', $enquiry->id],
                        [
                            'escape' => false,
                        ]
                    ) ?>
                    <?= $this->Form->postLink(
                        '<i class="bi bi-trash"></i>',
                        ['controller' => 'enquiries' , 'action' => 'delete', $enquiry->id],
                        [
                            'method' => 'delete',
                            'escape' => false,
                            'confirm' => __('Are you sure you want to delete this user?', $enquiry->id),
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
        })
    </script>
</div>
