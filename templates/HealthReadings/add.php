<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\HealthReading $healthReading
 * @var \Cake\Collection\CollectionInterface|string[] $users
 */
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
        <?= $this->Form->create($healthReading) ?>
        <fieldset>
            <h3 class="text-center">Submit Health Readings</h3>
            <?php
echo $this->Form->control('forced_vital_capacity');
            echo $this->Form->control('forced_expiratory_volume');
            echo $this->Form->control('oxygen_saturation_level');
            echo $this->Form->control('respiratory_rate');
            echo $this->Form->control('blood_pressure');
            echo $this->Form->control('blood_oxygen_saturation');
            echo $this->Form->control('heart_rate');
            echo $this->Form->control('fatigue', ['type' => 'checkbox']);
            echo $this->Form->control('chest_tightness', ['type' => 'checkbox']);
            echo $this->Form->control('wheezing', ['type' => 'checkbox']);
            echo $this->Form->control('trouble_breathing', ['type' => 'checkbox']);
            ?>
        </fieldset>
        <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary w-100 mb-3']) ?>
        <?= $this->Form->end() ?>
    </div>
</div>
<!-- </div> -->
