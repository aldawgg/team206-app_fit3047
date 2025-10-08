<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user  // the patient
 * @var \Cake\Collection\CollectionInterface|array $clinicians
 */
?>

<?= $this->Flash->render() ?>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= __('Assign Clinician') ?></h1>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-7 col-md-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><?= __('Patient & Clinician') ?></h6>
                </div>
                <div class="card-body">
                    <dl class="mb-4">
                        <dt class="text-gray-700"><?= __('Patient') ?></dt>
                        <dd class="mb-3">
                            <?= h(trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''))) ?: h($user->email) ?>
                        </dd>

                        <dt class="text-gray-700"><?= __('Current Clinician') ?></dt>
                        <dd class="mb-0">
                            <?php if (!empty($user->clinician)): ?>
                                <?= h(trim(($user->clinician->first_name ?? '') . ' ' . ($user->clinician->last_name ?? ''))) ?: h($user->clinician->email) ?>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </dd>
                    </dl>

                    <?= $this->Form->create($user) ?>

                    <div class="form-group">
                        <?= $this->Form->label('clinician_id', __('Select Clinician'), ['class' => 'form-label']) ?>
                        <?= $this->Form->control('clinician_id', [
                            'type'    => 'select',
                            'label'   => false,
                            'options' => $clinicians,
                            'empty'   => '— ' . __('None') . ' —',
                            'required'=> false,
                            'class'   => 'form-control'
                        ]) ?>
                    </div>

                    <div class="d-flex justify-content-end">
                        <?= $this->Form->button(__('Assign'), ['class' => 'btn btn-primary']) ?>
                        <?= $this->Html->link(
                            __('Cancel'),
                            ['action' => 'allPatients'],
                            ['class' => 'btn btn-outline-secondary ml-2']
                        ) ?>
                    </div>

                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>
