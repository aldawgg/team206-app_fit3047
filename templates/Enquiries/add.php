<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Enquiry $enquiry
 * @var \Cake\Collection\CollectionInterface|string[] $users
 */

use Cake\Core\Configure;

$siteKey = (string)(Configure::read('Security.recaptcha.site') ?? '');
?>
<!-- <div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Enquiries'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside> -->
<div class="d-flex justify-content-center align-items-start" , style="min-height: 100vh" ;>
    <div class="bg-white shadow p-4 rounded" , style="width: 100%; max-width: 500px" ;>
        <?= $this->Form->create($enquiry) ?>
        <fieldset>
            <h3 class="text-center">Get in touch with us!</h3>
            <?php
            $user = $this->request->getAttribute('identity');
            if (!$user) {
                echo $this->Form->control('email', ['required' => true, 'class' => 'form-control mb-3 w-100', 'label' => ['class' => 'form-label']]);
            }
            echo $this->Form->control('body', [
                'type' => 'textarea',
                'rows' => 6,
                'required' => true,
                'class' => 'form-control mb-3 w-100',
                'label' => ['class' => 'form-label', 'text' => 'Message'],
                'style' => 'resize:none; overflow:auto;'
            ]);
            if (!$user) {
                echo $this->Form->control('full_name', ['required' => true, 'class' => 'form-control mb-3 w-100', 'label' => ['class' => 'form-label']]);
            }
            ?>
        </fieldset>
        <? if ($siteKey !== ''): ?>
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <div class="g-recaptcha mb-3" data-sitekey="<?= h($siteKey) ?>"></div>
        <? endif; ?>
        <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary w-100 mb-3']) ?>
        <?= $this->Form->end() ?>
    </div>
</div>
<!-- </div> -->
