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
    <h4><?= __('Related Enquiries') ?></h4>
    <?php if (!empty($enquiries)) : ?>
    <div class="table-responsive">
        <table  class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
            <tr>
                <th><?= __('Id') ?></th>
                <th><?= __('Email') ?></th>
                <th><?= __('Body') ?></th>
                <th><?= __('Full Name') ?></th>
                <th><?= __('Created') ?></th>
                <th><?= __('Modified') ?></th>
                <th><?= __('Is Read') ?></th>
                <!-- <th><?= __('User Id') ?></th> -->
                <th class="actions"><?= __('Actions') ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($enquiries as $enquiry) : ?>
            <tr>
                <td><?= h($enquiry->id) ?></td>
                <td><?= h($enquiry->email) ?></td>
                <td><?= h($enquiry->body) ?></td>
                <td><?= h($enquiry->full_name) ?></td>
                <td><?= h($enquiry->created) ?></td>
                <td><?= h($enquiry->modified) ?></td>
                <td><?= h($enquiry->is_read ? __('Yes') : __('No')) ?></td>
                <!-- <td><?= h($enquiry->user_id) ?></td> -->
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Enquiries', 'action' => 'view', $enquiry->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Enquiries', 'action' => 'edit', $enquiry->id]) ?>
                    <?= $this->Form->postLink(
                        __('Delete'),
                        ['controller' => 'Enquiries', 'action' => 'delete', $enquiry->id],
                        [
                            'method' => 'delete',
                            'confirm' => __('Are you sure you want to delete # {0}?', $enquiry->id),
                        ]
                    ) ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <p>No enquiries found</p>
    <?php endif; ?>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();
        });
    </script>
</div>
