<?php
/**
 * @var \App\View\AppView $this
 */
use Cake\Core\Configure;
$siteKey = (string)(Configure::read('Security.recaptcha.site') ?? '');
?>
<!-- <div class="users form content">
    <?= $this->Form->create() ?>
    <fieldset>
        <legend><?= __('Please enter your username and password') ?></legend>
        <?= $this->Form->control('username') ?>
        <?= $this->Form->control('password') ?>
    </fieldset>
    <?= $this->Form->button(__('Login')); ?>
    <?= $this->Form->end() ?>
</div> -->


<div class="d-flex justify-content-center align-items-start" style="min-height: 100vh;">
      <div class="bg-white shadow p-4 rounded" style="width: 100%; max-width: 500px;">
    <?= $this->Flash->render() ?>
    <h3 class= "text-center">Login</h3>
    <?= $this->Form->create() ?>
    <fieldset>
        <h6 class="mb-3 text-center"><?= __('Welcome to Zenith Telehealth') ?></h6>
    <?= $this->Form->control('email', ['required' => true,'class' => 'form-control mb-3 w-100', 
                              'label' => ['class' => 'form-label'],
                              'placeholder' => 'Enter your email']) ?>

    <?= $this->Form->control('password', ['required' => true,'class' => 'form-control mb-3 w-100',
                                        'label' => ['class' => 'form-label'],
                                        'placeholder' => 'Enter your password']) ?>

    </fieldset>
     <? if ($siteKey !== ''): ?>
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <div class="g-recaptcha mb-3" data-sitekey="<?= h($siteKey) ?>"></div>
      <? endif; ?>
    <?= $this->Form->button(__('Login'), ['class' => 'btn btn-primary w-100 mb-3']) ?>
    <?= $this->Form->end() ?>
    
    <p class="mb-3">
    Don't have an account? 
    <?= $this->Html->link('Create one here.', ['controller' => 'Users', 'action' => 'add']) ?>
    </p>
    <!-- <?= $this->Html->link("Don't have an account? Create one here.", ['class' => 'mb-3'], ['action' => 'add']) ?> -->
</div>
