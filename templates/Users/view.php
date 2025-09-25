<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
// patient view (view from other user types)
?>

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

                <dt><?= __('Assigned Clinician') ?></dt>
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
