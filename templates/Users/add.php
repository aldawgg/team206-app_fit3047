<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<!-- <div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Users'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside> -->
    <div class="d-flex justify-content-center align-items-start", style="min-height: 100vh";>
        <div class="bg-white shadow p-4 rounded", style="width: 100%; max-width: 500px";>
            <?= $this->Form->create($user) ?>
            <fieldset>
                <h3 class= "text-center">Create an Account</h3>
                <?php
                    echo $this->Form->control('email', ['required' => true,'class' => 'form-control mb-3 w-100', 'label' => ['class' => 'form-label']]);
                    echo $this->Form->control('password', ['required' => true,'id' => 'inputPassword', 'class' => 'form-control mb-3 w-100', 'label' => ['class' => 'form-label']]);
                ?>
                <div class="d-flex align-items-center gap-2">
                    <p class="mr-3">Strength:</p>
                    <progress class="mb-3 w-100" value="0" max="100" id="meter"></progress>
                </div>
                <?php
                    echo $this->Form->control('password_confirm', ['required' => true, 'type' => 'password', 'class' => 'form-control mb-3 w-100', 'label' => ['class' => 'form-label']]);
                ?>
                <?php
                    echo $this->Form->control('first_name', ['required' => true,'class' => 'form-control mb-3 w-100', 'label' => ['class' => 'form-label']]);
                    echo $this->Form->control('last_name', ['required' => true,'class' => 'form-control mb-3 w-100', 'label' => ['class' => 'form-label']]);
                    echo $this->Form->control('role', ['required' => true,'class' => 'form-control mb-3 w-100', 'type' => 'select', 'options' => 
                    ['user' => 'Patient', 'admin' => 'Admin', 'clinician' => 'Clinician']]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary w-100 mb-3']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
<!-- </div> -->
