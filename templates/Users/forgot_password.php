<?php
/**
 * @var \App\View\AppView $this
 */
use Cake\Core\Configure;
?>


<div class="d-flex justify-content-center align-items-start" style="min-height: 100vh;">
      <div class="bg-white shadow p-4 rounded" style="width: 100%; max-width: 500px;">
    <?= $this->Flash->render() ?>
    <h3 class= "text-center">Forgot Password?</h3>
    <?= $this->Form->create() ?>
    <fieldset>
        <h6 class="mb-3 text-center"><?= __('Enter your registered email address') ?></h6>
    <?= $this->Form->control('email', ['required' => true, 'class' => 'form-control mb-3 w-100',
                              'label' => ['class' => 'form-label'],
                              'placeholder' => 'Enter your email']) ?>
      <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary w-100 mb-3']) ?>
     <?= $this->Html->link(__('Back to Login'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn btn-secondary w-100 mb-3']) ?>
    </fieldset>
</div>
