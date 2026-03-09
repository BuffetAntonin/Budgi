@extends('layouts.app')

@section('title', 'Détails Compte - Budgie')

@section('content')

    <div class="header-section">
        <div class="account-title">
            <div class="account-meta">Compte Épargne</div>
            <h1>Livret A</h1>
        </div>
        <div class="account-balance">
            <span class="balance-label">Solde Net Actuel</span>
            <span class="balance-amount">10 000,00 €</span>
        </div>
    </div>

    <div class="grid-container">

        <main>
            <div class="card">
                <div class="card-title">
                    Historique des mouvements
                    <a href="#" style="font-size: 12px; color: #007AFF;">+ Ajouter Exception</a>
                </div>

                <div class="filters">
                    <input type="text" class="search-input" placeholder="Rechercher une transaction...">
                    <button class="filter-btn active">Tout</button>
                    <button class="filter-btn">Dépenses</button>
                    <button class="filter-btn">Revenus</button>
                </div>

                <div class="transactions-list">
                    
                    <div class="transaction-item">
                        <div class="t-info">
                            <div class="t-date">
                                <span class="day">31</span>
                                <span class="month">Dec</span>
                            </div>
                            <div class="t-desc">
                                <h3>Intérêts Annuels</h3>
                                <span class="t-cat">Revenu Automatique</span>
                            </div>
                        </div>
                        <span class="t-amount amount-pos">+ 300,00 €</span>
                    </div>

                    <div class="transaction-item">
                        <div class="t-info">
                            <div class="t-date">
                                <span class="day">15</span>
                                <span class="month">Nov</span>
                            </div>
                            <div class="t-desc">
                                <h3>Virement vers Compte Courant</h3>
                                <span class="t-cat">Virement interne</span>
                            </div>
                        </div>
                        <span class="t-amount amount-neg">- 500,00 €</span>
                    </div>

                     <div class="transaction-item">
                        <div class="t-info">
                            <div class="t-date">
                                <span class="day">01</span>
                                <span class="month">Oct</span>
                            </div>
                            <div class="t-desc">
                                <h3>Apport Personnel</h3>
                                <span class="t-cat">Virement entrant</span>
                            </div>
                        </div>
                        <span class="t-amount amount-pos">+ 1 200,00 €</span>
                    </div>

                </div>
            </div>
        </main>

        <aside>
            <div class="card">
                <div class="card-title">Informations</div>
                <div class="detail-row">
                    <span class="label">Date création</span>
                    <span class="value">01/01/2010</span>
                </div>
                <div class="detail-row">
                    <span class="label">Taux rémunération</span>
                    <span class="value" style="color:#007AFF;">3.00 %</span>
                </div>
                <div class="detail-row">
                    <span class="label">Imposition</span>
                    <span class="value">0 %</span>
                </div>
            </div>

            <div class="card">
                <div class="card-title">
                    Partagé avec
                    <a href="#" style="font-size: 20px; color: #007AFF; text-decoration: none;">+</a>
                </div>
                <div class="user-share">
                    <div class="avatar-circle">JD</div>
                    <span style="font-size:14px; font-weight:600;">Jean Dupont</span>
                </div>
                <div class="user-share">
                    <div class="avatar-circle" style="background-color: #E63946;">AL</div>
                    <span style="font-size:14px; font-weight:600;">Alice L.</span>
                </div>
            </div>

            <div class="sidebar-actions">
                <button class="btn-action btn-edit">Modifier le compte</button>
                <button class="btn-action btn-delete">Supprimer le compte</button>
            </div>
        </aside>

    </div>

@endsection