<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user  // the patient
 * @var \Cake\Collection\CollectionInterface|array $clinicians
 */
?>
<div class="container">
    <div class="account">
        <h2 class="heading"><?= __('Assign Clinician') ?></h2>

        <div class="body">
            <dl>
                <dt><?= __('Patient') ?></dt>
                <dd><?= h(trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''))) ?: h($user->email) ?></dd>

                <dt><?= __('Current Clinician') ?></dt>
                <dd>
                    <?= $user->clinician
                        ? h(trim(($user->clinician->first_name ?? '') . ' ' . ($user->clinician->last_name ?? ''))) ?: h($user->clinician->email)
                        : '—' ?>
                </dd>
            </dl>

            <?= $this->Form->create($user) ?>
            <?= $this->Form->control('clinician_id', [
                'label'   => __('Select Clinician'),
                'options' => $clinicians,
                'empty'   => '— None —',
                'required'=> false,
            ]) ?>
            <div style="margin-top: 1rem;">
                <?= $this->Form->button(__('Assign'), ['class' => 'btn']) ?>
                <?= $this->Html->link(__('Cancel'), ['action' => 'allPatients'], ['class' => 'btn secondary', 'style' => 'margin-left:.5rem']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<style>
    .container {
        display: flex; justify-content: center; align-items: center;
        background: #f3f4f6; margin: 0; padding: 2rem 1rem;
    }
    .account {
        background: #fff; padding: 2rem; border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,.1);
        width: 420px; font-family: "Segoe UI", sans-serif; text-align: center;
    }
    .heading { margin: 0 0 1rem 0; font-size: 1.6rem; font-weight: 500; color: #333; }
    .body { margin-top: 1.4rem; text-align: left; }
    .body dt { font-weight: 700; color: #333; margin-top: .5rem; }
    .body dd { margin: 0 0 .3rem 0; padding: 0 0 .3rem 0; color: #333; }
    .btn { display: inline-block; text-decoration: none; background: #2563eb; color: #fff !important;
        padding: .45rem .8rem; border-radius: 8px; font-size: .9rem; transition: transform .06s, box-shadow .06s;}
    .btn:hover { transform: translateY(-1px); box-shadow: 0 6px 12px rgba(37,99,235,.2); }
    .btn.secondary { background: #6b7280; }
</style>

