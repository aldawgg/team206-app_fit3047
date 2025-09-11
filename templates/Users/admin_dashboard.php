<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="container">
    <div class="account">
        <h2 class="heading"><?= __('Account Details') ?></h2>

        <div class="body">
            <dl>
                <dt><?= __('Id') ?></dt>
                <dd><?= h($user->id) ?></dd>

                <dt><?= __('Email') ?></dt>
                <dd><?= h($user->email) ?></dd>

                <dt><?= __('First Name') ?></dt>
                <dd><?= h($user->first_name) ?></dd>

                <dt><?= __('Last Name') ?></dt>
                <dd><?= h($user->last_name) ?></dd>

                <dt><?= __('Created') ?></dt>
                <dd><?= $user->created ? $user->created->format('d/m/Y') : '' ?></dd>

                <dt><?= __('Modified') ?></dt>
                <dd><?= $user->modified ? $user->modified->format('d/m/Y') : '' ?></dd>
            </dl>
        </div>

        <div class="actions">
            <h4 class="actions-heading"><?= __('Actions') ?></h4>
            <div class="actions-links">
                <?= $this->Html->link(__('Edit User'), ['action' => 'edit', $user->id], ['class' => 'btn']) ?>
                <?= $this->Form->postLink(
                    __('Delete User'),
                    ['action' => 'delete', $user->id],
                    ['confirm' => __('Are you sure you want to delete # {0}?', $user->id), 'class' => 'btn danger']
                ) ?>
                <?= $this->Html->link(__('List Users'), ['action' => 'index'], ['class' => 'btn secondary']) ?>
                <?= $this->Html->link(__('New User'), ['action' => 'add'], ['class' => 'btn secondary']) ?>
            </div>
        </div>
    </div>
</div>

<style>

    .container {
        display: flex;
        justify-content: center;
        align-items: center;
        background: #f3f4f6;
        margin: 0;
        padding: 2rem 1rem;
    }

    .account {
        background: #fff;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        width: 400px;
        font-family: "Segoe UI", sans-serif;
        text-align: center;
    }

    .heading {
        margin: 0 0 1rem 0;
        font-size: 1.6rem;
        font-weight: 500;
        color: #333;
        text-align: center;
    }

    .body {
        margin-top: 1.4rem;
        text-align: left;
    }

    .body dt {
        font-weight: bold;
        color: #333;
        margin-top: 0.5rem;
    }

    .body dd {
        margin: 0 0 0.3rem 0;
        padding: 0 0 0.3rem 0;
        color: #333;
    }

    /* Actions block styled to fit the same card look */
    .actions {
        margin-top: 1.5rem;
        text-align: left;
        border-top: 1px solid #eee;
        padding-top: 1rem;
    }

    .actions-heading {
        margin: 0 0 0.75rem 0;
        font-size: 1rem;
        font-weight: 600;
        color: #333;
    }

    .actions-links {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .btn {
        display: inline-block;
        text-decoration: none;
        background: #2563eb; /* primary */
        color: #fff !important;
        padding: 0.45rem 0.8rem;
        border-radius: 8px;
        font-size: 0.9rem;
        transition: transform 0.06s ease, box-shadow 0.06s ease;
    }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 12px rgba(37, 99, 235, 0.2);
    }

    .btn.secondary {
        background: #6b7280; /* gray */
    }

    .btn.danger {
        background: #dc2626; /* red */
    }
</div> -->

<div class="container-fluid d-flex justify-content-center align-items-start">
    <div class="account">
        <h2 class="heading">Account Details</h2>
        <div class="body">
            <dl>
                <dt><?= __('First Name') ?></dt>
                <dd><?= h($user->first_name) ?></dd>

                <dt><?= __('Last Name') ?></dt>
                <dd><?= h($user->last_name) ?></dd>

                <dt><?= __('Email') ?></dt>
                <dd><?= h($user->email) ?></dd>

                <dt><?= __('Created') ?></dt>
                <dd><?= $user->created ? $user->created->format('d/m/Y') : '' ?></dd>
            </dl>
        </div>
    </div>
</div>

<style>
.container {
    display: flex;
    justify-content: center;
    align-items: center; 
    background: #f3f4f6;
    margin: 0;
}


.account {
    background: #fff;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    width: 400px;
    font-family: "Segoe UI", sans-serif;
    text-align: center;
}


.heading {
    margin: 0 0 1rem 0;
    font-size: 1.6rem;
    font-weight: 500;
    color: #333;
    text-align: center;
}


.body {
    margin-top: 1.4rem;
    text-align: left;
}

.body dt {
    font-weight: bold;
    color: #333;
    margin-top: 0.5rem;
}

.body dd {
    margin: 0 0 0.3rem 0;
    padding: 0 0 0.3rem 0;
    color: #333;
}
</style>
