@extends('layouts.app')

@section('title', 'Mes Comptes - Budgie')

@section('content')
<div class="container">
    
    <div class="page-header">

        <h1 class="page-title">Mes Comptes</h1>
        <a href="{{ route('comptes.create') }}" class="btn-new">+ Nouveau compte</a>
    </div>

    <div class="accounts-grid">

    <?php if (count($accounts) > 0): ?>
        
        <?php foreach($accounts as $account): ?>
            <div class="account-card" onclick="window.location.href='<?php echo route('account.show', $account->id); ?>'">
                <div class="card-header">
                    <span class="account-name"><?php echo $account->short_name; ?></span>
                    <span class="account-type">Compte</span>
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
        
        <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
            <p>Vous n'avez pas encore de compte bancaire.</p>
        </div>

    <?php endif; ?>

</div>
</div>
</div>
@endsection