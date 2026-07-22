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

    @if ($errors->has('error'))
        <div class="alert alert-danger" role="alert" style="margin-bottom: 20px; background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 6px;">
            {{ $errors->first('error') }}
        </div>
    @endif

    <div class="accounts-grid">
        <?php if (count($myAccounts) > 0): ?>
            @php
                $isPremium = auth()->user()->subscribed('default');
                $freeLimit = 2; // Doit correspondre à la constante du Controller
            @endphp

            <?php foreach($myAccounts as $index => $account): ?>
                @php
                    // On détermine si cette itération spécifique est verrouillée
                    $isLocked = !$isPremium && $index >= $freeLimit;
                    
                    // Styles dynamiques si verrouillé
                    $cardStyle = $isLocked 
                        ? 'filter: grayscale(100%); opacity: 0.6; cursor: not-allowed; position: relative;' 
                        : 'cursor: pointer;';
                @endphp

                <div class="account-card" style="{{ $cardStyle }}" @if(!$isLocked) onclick="window.location.href='<?php echo route('account.show', $account->id); ?>'" @endif>
                    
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

                    @if($isLocked)
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; background: rgba(255,255,255,0.4); border-radius: inherit; z-index: 10;">
                            <span style="font-size: 24px; margin-bottom: 8px;">🔒</span>
                            <span style="background: #111827; color: white; padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: bold;">
                                Débloquer (Premium)
                            </span>
                        </div>
                    @endif
                    
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; background: #f9fafb; border-radius: 8px;">
                <p style="color: #6b7280;">Vous n'avez pas encore de compte bancaire personnel.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="page-header" style="margin-top: 40px;">
        <h2 class="page-title" style="font-size: 20px;">Comptes partagés avec moi</h2>
    </div>

    @if(auth()->user()->subscribed('default'))
        {{-- L'utilisateur est PREMIUM --}}
        
        @if(count($sharedAccounts) > 0)
            <div class="accounts-grid">
                @foreach($sharedAccounts as $account)
                    <div class="account-card" onclick="window.location.href='{{ route('account.show', $account->id) }}'" style="border-left: 4px solid #007AFF;">
                        <div class="card-header">
                            <span class="account-name">{{ $account->short_name }}</span>
                            <span class="account-type" style="background-color: #e0f2fe; color: #0284c7; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                                Partagé par {{ $account->owner_first_name }} {{ substr($account->owner_last_name, 0, 1) }}.
                            </span>
                        </div>
                        
                        <p class="account-desc">{{ $account->description }}</p>
                        
                        <div class="account-balance">
                            <span class="balance-label">Solde actuel</span>
                            @php $color = ($account->balance < 0) ? '#E63946' : '#374151'; @endphp
                            <span class="balance-amount" style="color: {{ $color }};">
                                {{ number_format($account->balance, 2, ',', ' ') }} €
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            {{-- Premium, mais aucun compte partagé --}}
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; background: #f9fafb; border-radius: 8px;">
                <p style="color: #6b7280;">Personne n'a encore partagé de compte avec vous.</p>
            </div>
        @endif

    @else
        {{-- L'utilisateur est FREE (Non-Premium) --}}
        
        <div style="grid-column: 1 / -1; text-align: center; padding: 40px; background: #fff5f5; border: 1px dashed #feb2b2; border-radius: 8px;">
            <p style="font-weight: 700; color: #9b2c2c; margin-bottom: 8px;">🔒 Fonctionnalité Premium</p>
            <p style="color: #c53030; margin-bottom: 16px;">L'accès aux comptes partagés est réservé aux abonnés Premium.</p>
            <a href="{{ route('subscription.checkout') }}" class="btn-new" style="background-color: #e53e3e; text-decoration: none; display: inline-block;">
                Débloquer l'accès
            </a>
        </div>
    @endif

</div>
@endsection