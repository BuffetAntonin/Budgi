@extends('layouts.app')

@section('title', 'Détails Compte - Budgie')

@section('content')

    <div class="header-section">
        <div class="account-title">
            <div class="account-meta"><?php echo $account->description; ?></div>
            <h1><?php echo $account->short_name; ?></h1>
        </div>
        <div class="account-balance">
            <span class="balance-label">Solde Net Actuel</span>
            <?php $color = ($account->balance < 0) ? '#E63946' : '#374151'; ?>
            <span class="balance-amount" style="color: <?php echo $color; ?>;">
                <?php echo number_format($account->balance, 2, ',', ' '); ?> €
            </span>
        </div>
    </div>

    <div class="grid-container">

        <main>
            <div class="card">
                <div class="card-title">
                    Historique des mouvements
                    <div style="display:flex; gap:10px; align-items:center;">
                        <a href="{{ route('revenus.create', ['account_id' => $account->id]) }}" style="font-size: 12px; color: #2E7D32;">+ Revenu</a>
                        <a href="{{ route('depenses.create', ['account_id' => $account->id]) }}" style="font-size: 12px; color: #C62828;">+ Dépense</a>
                        <a href="#" style="font-size: 12px; color: #007AFF;">+ Exception</a>
                    </div>
                </div>

                <div class="filters">
                    <input type="text" class="search-input" placeholder="Rechercher une transaction...">
                    <button class="filter-btn active">Tout</button>
                    <button class="filter-btn">Dépenses</button>
                    <button class="filter-btn">Revenus</button>
                </div>

                <div class="transactions-list">
                    
                    <?php if(count($transactions) > 0): ?>
                        <?php foreach($transactions as $t): ?>
                            <?php 
                                // On détermine si c'est un revenu ou une dépense en regardant la classe du modèle
                                $isIncome = (class_basename($t) === 'Income');
                                
                                // On adapte les couleurs et les signes
                                $amountClass = $isIncome ? 'amount-pos' : 'amount-neg';
                                $sign = $isIncome ? '+' : '-';
                                
                                // On formate la date pour extraire le jour et le mois
                                $timestamp = strtotime($t->start_date);
                                $day = date('d', $timestamp);
                                $month = date('M', $timestamp); // Donne Jan, Feb, Mar...
                            ?>

                            <div class="transaction-item">
                                <div class="t-info">
                                    <div class="t-date">
                                        <span class="day"><?php echo $day; ?></span>
                                        <span class="month"><?php echo $month; ?></span>
                                    </div>
                                    <div class="t-desc">
                                        <h3><?php echo $t->short_name; ?></h3>
                                        <span class="t-cat"><?php echo $isIncome ? 'Revenu' : 'Dépense'; ?></span>
                                    </div>
                                </div>
                                <span class="t-amount <?php echo $amountClass; ?>">
                                    <?php echo $sign; ?> <?php echo number_format($t->amount, 2, ',', ' '); ?> €
                                </span>
                            </div>

                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="padding: 15px; opacity: 0.6;">Aucun mouvement sur ce compte pour le moment.</p>
                    <?php endif; ?>

                </div>
            </div>
        </main>

        <aside>
            <div class="card">
                <div class="card-title">Informations</div>
                <div class="detail-row">
                    <span class="label">Date création</span>
                    <span class="value"><?php echo date('d/m/Y', strtotime($account->creation_date)); ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">Taux rémunération</span>
                    <span class="value" style="color:#007AFF;"><?php echo number_format($account->interest_rate, 2, ',', ' '); ?> %</span>
                </div>
                <div class="detail-row">
                    <span class="label">Imposition</span>
                    <span class="value"><?php echo number_format($account->tax_rate, 2, ',', ' '); ?> %</span>
                </div>
            </div>

            <div class="card">
                <div class="card-title">
                    Partagé avec
                    <a href="#" style="font-size: 20px; color: #007AFF; text-decoration: none;">+</a>
                </div>
                
                <?php if(count($sharedUsers) > 0): ?>
                    <?php foreach($sharedUsers as $user): ?>
                        <?php 
                            // On extrait la première lettre du prénom et du nom pour faire les initiales
                            $initials = strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1));
                        ?>
                        <div class="user-share">
                            <div class="avatar-circle"><?php echo $initials; ?></div>
                            <span style="font-size:14px; font-weight:600;">
                                <?php echo $user->first_name . ' ' . $user->last_name; ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="font-size: 13px; opacity: 0.6;">Ce compte n'est partagé avec personne.</p>
                <?php endif; ?>
                
            </div>

            <div class="sidebar-actions">
                <button class="btn-action btn-edit">Modifier le compte</button>
                <button class="btn-action btn-delete">Supprimer le compte</button>
            </div>
        </aside>

    </div>

@endsection