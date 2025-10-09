<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Enquiry $enquiry
 */
?>
<div class="card shadow mb-4">

    <div class="card-header py-3 d-flex align-items-center justify-content-between">
        <div>
            <!-- Buttons -->
            <?= $this->Html->link(
                '<i class="bi bi-arrow-left"></i>',
                'javascript:history.back()',
                ['class' => 'btn btn-light btn-sm mr-2', 'escape' => false, 'title' => 'Back']
            ) ?>

            <?= $this->Form->postLink(
                '<i class="bi bi-trash"></i>',
                ['action' => 'delete', $enquiry->id],
                [
                    'class' => 'btn btn-light btn-sm mr-2',
                    'escape' => false,
                    'title' => 'Delete',
                    'confirm' => 'Are you sure you want to delete this enquiry?'
                ]
            ) ?>


        </div>
        <span class="text-muted small">
            <?= h($enquiry->created) ?>
        </span>
    </div>
    <div class="card-body">
        <!-- User info -->
        <div class="d-flex align-items-center mb-5">

            <div>
                <h6 class="mb-0"><?= h($enquiry->full_name) ?></h6>
                <small class="text-muted"><?= h($enquiry->email) ?></small>
            </div>
        </div>

        <!-- Message -->
        <div class="border rounded p-3" style="min-height:150px;">
            <?= nl2br(h($enquiry->body)) ?>
        </div>

        <!-- Status and User(if exist) -->
        <div class="mt-4">
            <span class="badge badge-<?= $enquiry->is_read ? 'success' : 'secondary' ?>">
                <?= $enquiry->is_read ? 'Read' : 'Unread' ?>
            </span>
            <?php if ($enquiry->hasValue('user')): ?>
                <span class="ml-3 text-muted small">
                    Assigned to: <?= $this->Html->link(
                        $enquiry->user->email,
                        ['controller' => 'Users', 'action' => 'view', $enquiry->user->id]
                    ) ?>
                </span>
            <?php endif; ?>
        </div>
    </div>
</div>
