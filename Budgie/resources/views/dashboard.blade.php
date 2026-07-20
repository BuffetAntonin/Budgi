@extends('layouts.app')

@section('title', 'Mes Comptes - Budgie')

@section('content')
<div class="container">
    @if(session('success'))
        <div class="alert alert-success" role="alert" style="margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="page-header">
        <h1 class="page-title">Mes Comptes</h1>
        <a href="{{ route('comptes.create') }}" class="btn-new">+ Nouveau compte</a>
    </div>

    <div class="accounts-grid">
        <?php if (count($myAccounts) > 0): ?>
            <?php foreach($myAccounts as $account): ?>
                <div class="account-card" onclick="window.location.href='<?php echo route('account.show', $account->id); ?>'">
                    <div class="card-header">
                        <span class="account-name"><?php echo $account->short_name; ?></span>
                        <span class="account-type">Compte personnel</span>
                    </div>
                    
                    <p class="account-desc"><?php echo $account->description; ?></p>
                    
                    <div class="account-balance">
                        <span class="balance-label">Solde actuel</span>
                        <?php $color = ($account->balance < 0) ? '#E63946' : '#374151'; ?>
                        <span class="balance-amount" style="color: <?php echo $color; ?>;">
                            <?php echo number_format($account->balance, 2, ',', ' '); ?> €
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; background: #f9fafb; border-radius: 8px;">
                <p style="color: #6b7280;">Vous n'avez pas encore de compte bancaire personnel.</p>
            </div>
        <?php endif; ?>
    </div>

    <?php if (count($sharedAccounts) > 0): ?>
        <div class="page-header" style="margin-top: 40px;">
            <h2 class="page-title" style="font-size: 20px;">Comptes partagés avec moi</h2>
        </div>

        <div class="accounts-grid">
            <?php foreach($sharedAccounts as $account): ?>
                <div class="account-card" onclick="window.location.href='<?php echo route('account.show', $account->id); ?>'" style="border-left: 4px solid #007AFF;">
                    <div class="card-header">
                        <span class="account-name"><?php echo $account->short_name; ?></span>
                        <span class="account-type" style="background-color: #e0f2fe; color: #0284c7; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                            Partagé par <?php echo $account->owner_first_name . ' ' . substr($account->owner_last_name, 0, 1) . '.'; ?>
                        </span>
                    </div>
                    
                    <p class="account-desc"><?php echo $account->description; ?></p>
                    
                    <div class="account-balance">
                        <span class="balance-label">Solde actuel</span>
                        <?php $color = ($account->balance < 0) ? '#E63946' : '#374151'; ?>
                        <span class="balance-amount" style="color: <?php echo $color; ?>;">
                            <?php echo number_format($account->balance, 2, ',', ' '); ?> €
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>
@endsection