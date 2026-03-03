@extends('layouts.app')

@section('title', 'Mes Comptes - Budgie')

@section('content')
<div class="container">
    
    <div class="page-header">
        <h1>Mes Comptes</h1>
        <a href="#" class="btn-add">+ Nouveau Compte</a>
    </div>

    <div class="accounts-grid">
        
        <div class="account-card">
            <div class="card-header">
                <span class="account-name">Société Générale</span>
                <span class="account-type">Courant</span>
            </div>
            <p class="account-desc">Compte courant individuel pour les dépenses quotidiennes.</p>
            <div class="account-balance">
                <span class="balance-label">Solde actuel</span>
                <span class="balance-amount">1 250,00 €</span>
            </div>
        </div>

        <div class="account-card">
            <div class="card-header">
                <span class="account-name">Livret A</span>
                <span class="account-type">Épargne</span>
            </div>
            <p class="account-desc">Épargne de précaution (Taux 3%).</p>
            <div class="account-balance">
                <span class="balance-label">Solde actuel</span>
                <span class="balance-amount">10 000,00 €</span>
            </div>
        </div>

        <div class="account-card">
            <div class="card-header">
                <span class="account-name">Crédit Moto</span>
                <span class="account-type">Prêt</span>
            </div>
            <p class="account-desc">Remboursement Triumph Tiger 660 Sport.</p>
            <div class="account-balance">
                <span class="balance-label">Restant dû</span>
                <span class="balance-amount" style="color: #E63946;">- 5 400,00 €</span>
            </div>
        </div>

    </div>
</div>
@endsection