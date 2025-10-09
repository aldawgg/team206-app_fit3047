<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */

?>
<div class="d-flex justify-content-center align-items-start" style="min-height: 100vh;">
    <div class="bg-white shadow p-4 rounded" style="width: 100%; max-width: 500px;">
        <?= $this->Flash->render() ?>
        <h3 class="text-center">Reset Password</h3>
        <?= $this->Form->create($user) ?>
        <fieldset>
            <h6 class="mb-3 text-center"><?= __('Enter your new password') ?></h6>

            <?= $this->Form->control('password', [
                'type' => 'password',
                'required' => true,
                'id' => 'inputPassword',
                'class' => 'form-control mb-3 w-100',
                'label' => ['class' => 'form-label'],
                'placeholder' => 'New password'
            ]) ?>

            <?= $this->Form->control('password_confirm', [
                'type' => 'password',
                'required' => true,
                'class' => 'form-control mb-3 w-100',
                'label' => ['class' => 'form-label'],
                'placeholder' => 'Confirm new password'
            ]) ?>

            <div class="d-flex align-items-center gap-2 mb-3">
                <p class="mb-0">Strength:</p>
                <progress class="w-100" value="0" max="100" id="meter"></progress>
            </div>

            <?= $this->Form->button(__('Reset Password'), ['class' => 'btn btn-primary w-100 mb-3']) ?>
            <?= $this->Html->link(__('Back to Login'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn btn-secondary w-100 mb-3']) ?>
        </fieldset>
        <?= $this->Form->end() ?>
    </div>
</div>

<!-- Include the password strength JS -->
<?= $this->Html->script('/js/password-strength.js') ?>


