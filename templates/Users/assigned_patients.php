<?php /** @var \Cake\Datasource\ResultSetInterface|\App\Model\Entity\User[] $patients */ ?>
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3"><?= __('My Assigned Patients') ?></h4>
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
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
                        <td><?= $this->Html->link(__('View'), ['action' => 'view', $p->id], ['class' => 'btn btn-sm btn-primary']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            <?= $this->Paginator->prev('« ' . __('Previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('Next') . ' »') ?>
        </div>
    </div>
    //
</div>

