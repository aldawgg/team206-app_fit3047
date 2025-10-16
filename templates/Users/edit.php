<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>

<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7">
        <?= $this->Form->create($user, ['class' => 'needs-validation']) ?>
        <div class="card shadow mb-4 border-0">
            <div class="card-header py-3 d-flex align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary"><?= __('Edit User') ?></h6>
                <small class="text-muted"><?= __('Update your profile details') ?></small>
            </div>

            <div class="card-body">
                <div class="form-group">
                    <?= $this->Form->label('email', __('Email')) ?>
                    <?= $this->Form->control('email', [
                        'label' => false,
                        'type' => 'email',
                        'class' => 'form-control',
                        'placeholder' => 'name@example.com',
                        'autocomplete' => 'email',
                        'templates' => ['inputContainer' => '{{content}}'],
                    ]) ?>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <?= $this->Form->label('first_name', __('First Name')) ?>
                        <?= $this->Form->control('first_name', [
                            'label' => false,
                            'class' => 'form-control',
                            'placeholder' => __('First name'),
                            'autocomplete' => 'given-name',
                            'templates' => ['inputContainer' => '{{content}}'],
                        ]) ?>
                    </div>
                    <div class="form-group col-md-6">
                        <?= $this->Form->label('last_name', __('Last Name')) ?>
                        <?= $this->Form->control('last_name', [
                            'label' => false,
                            'class' => 'form-control',
                            'placeholder' => __('Last name'),
                            'autocomplete' => 'family-name',
                            'templates' => ['inputContainer' => '{{content}}'],
                        ]) ?>
                    </div>
                </div>

                <div class="form-group mb-0">
                    <?= $this->Form->label('password', __('New Password (optional)')) ?>
                    <?= $this->Form->control('password', [
                        'label' => false,
                        'type' => 'password',
                        'class' => 'form-control',
                        'id' => 'inputPassword',
                        'placeholder' => __(''),
                        'value' => '',
                        'autocomplete' => 'new-password',
                        'templates' => ['inputContainer' => '{{content}}'],
                    ]) ?>
                    <small class="form-text text-muted">
                        <?= __('Leave blank if you don’t want to change it.') ?>
                    </small>
                </div>
                <div class="form-group mb-0">
                    <p class="mr-3">Strength:</p>
                    <progress class="mb-3 w-100" value="0" max="100" id="meter"></progress>
                </div>
                <div class="form-group mb-0">
                    <?= $this->Form->label('password_confirm', __('Confirm Password')) ?>
                    <?= $this->Form->control('password_confirm', [
                        'label' => false,
                        'type' => 'password',
                        'class' => 'form-control',
                        'placeholder' => __(''),
                        'value' => '',
                        'autocomplete' => 'new-password',
                        'templates' => ['inputContainer' => '{{content}}'],
                    ]) ?> 
                </div>
            </div>

            <div class="card-footer bg-white d-flex align-items-center">
                <?= $this->Form->button(__('Save Changes'), ['class' => 'btn btn-primary mr-2']) ?>
                <?= $this->Html->link(
                    __('Cancel'),
                    $this->request->referer(),
                    ['class' => 'btn btn-light border mr-auto']
                ) ?>
                <!-- UNCOMMMEMT TO ALLOW DELETE USER -->
                <!-- <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $user->id],
                            [
                                'confirm' => __('Are you sure you want to delete this user?', $user->id),
                                'class' => 'btn btn-danger'
                            ]
                        ) ?> -->
            </div>
        </div>

        <?= $this->Form->end() ?>
    </div>
</div>