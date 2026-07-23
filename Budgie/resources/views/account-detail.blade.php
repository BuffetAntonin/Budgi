@extends('layouts.app')

@section('title', 'Détails Compte - Budgie')

@section('content')

    @if(session('success'))
        <div class="alert alert-success" role="alert" style="margin-bottom: 20px; background-color: #d4edda; color: #155724; padding: 12px; border-radius: 6px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->has('error'))
        <div class="alert alert-danger" role="alert" style="margin-bottom: 20px; background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 6px;">
            {{ $errors->first('error') }}
        </div>
    @endif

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
                    @if(auth()->id() == $account->user_id)
                        <div style="display:flex; gap:10px; align-items:center;">
                            <a href="{{ route('revenus.create', ['account_id' => $account->id]) }}" style="font-size: 12px; color: #2E7D32;">+ Revenu</a>
                            <a href="{{ route('depenses.create', ['account_id' => $account->id]) }}" style="font-size: 12px; color: #C62828;">+ Dépense</a>
                        </div>
                    @endif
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
                                $month = date('M', $timestamp); 
                                $year = date('Y', $timestamp);
                            ?>

                            <div class="transaction-item">
                                <div class="t-info">
                                    <div class="t-date">
                                        <span class="day"><?php echo $day; ?></span>
                                        <span class="month"><?php echo $month; ?> <?php echo $year; ?></span>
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
                    <?php if(auth()->id() == $account->user_id): ?>
                        <a href="#" onclick="document.getElementById('shareForm').style.display='block'; return false;" style="font-size: 20px; color: #007AFF; text-decoration: none;">+</a>
                    <?php endif; ?>
                </div>

                <form id="shareForm" action="{{ route('accounts.share', ['id' => $account->id]) }}" method="POST" style="display: none; margin-top: 10px; margin-bottom: 15px; padding: 10px; background: #f3f4f6; border-radius: 8px;">
                    @csrf
                    <input type="email" name="email" placeholder="Email de l'utilisateur" required style="width: 100%; box-sizing: border-box; padding: 8px; margin-bottom: 8px; border: 1px solid #d1d5db; border-radius: 4px; font-size: 13px;">
                    
                    <select name="permission_level" required style="width: 100%; box-sizing: border-box; padding: 8px; margin-bottom: 10px; border: 1px solid #d1d5db; border-radius: 4px; font-size: 13px;">
                        <option value="READ_ONLY">Lecture seule</option>
                    </select>
                    
                    <button type="submit" style="width: 100%; padding: 8px; background-color: #007AFF; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 13px; font-weight: 600;">Partager</button>
                    <button type="button" onclick="document.getElementById('shareForm').style.display='none';" style="width: 100%; padding: 8px; background-color: transparent; color: #6b7280; border: none; cursor: pointer; font-size: 12px; margin-top: 4px;">Annuler</button>
                </form>
                
                <?php if(count($sharedUsers) > 0): ?>
                    <?php foreach($sharedUsers as $user): ?>
                        <?php 
                            $initials = strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1));
                        ?>
                        
                        <div class="user-share" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="avatar-circle"><?php echo $initials; ?></div>
                                <span style="font-size:14px; font-weight:600;">
                                    <?php echo $user->first_name . ' ' . $user->last_name; ?>
                                </span>
                            </div>

                            <?php if(auth()->id() == $account->user_id): ?>
                                <form action="{{ route('accounts.share.remove', ['accountId' => $account->id, 'userId' => $user->id]) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir retirer l\'accès à <?php echo addslashes($user->first_name); ?> ?');" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: transparent; border: none; color: #E63946; font-weight: bold; cursor: pointer; font-size: 14px; padding: 5px;" title="Retirer l'accès">
                                        ✕
                                    </button>
                                </form>
                            <?php endif; ?>
                            
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="font-size: 13px; opacity: 0.6;">Ce compte n'est partagé avec personne.</p>
                <?php endif; ?>
                
            </div>

            @if(auth()->id() == $account->user_id)
                <div class="sidebar-actions">
                    <a href="{{ route('account.manage', $account->id) }}" style="text-decoration: none; width: 100%;">
                        <button class="btn-action" style="width: 100%; cursor: pointer;">Gérer les revenus et dépenses</button>
                    </a>
                    <a href="{{ route('account.edit', $account->id) }}" style="text-decoration: none; width: 100%;">
                        <button class="btn-action btn-edit" style="width: 100%; cursor: pointer;">Modifier le compte</button>
                    </a>
                    <form action="{{ route('account.destroy', $account->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce compte ? Cette action est irréversible.');" style="width: 100%; margin: 0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-action btn-delete" style="width: 100%; cursor: pointer;">Supprimer le compte</button>
                    </form>
                </div>
            @endif
        </aside>

    </div>
    
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('.search-input');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const transactions = document.querySelectorAll('.transaction-item');

    function filterTransactions() {
        // 1. Récupérer les critères de filtre
        const searchTerm = searchInput.value.toLowerCase();
        const activeFilter = document.querySelector('.filter-btn.active').textContent.trim();

        // 2. Parcourir toutes les transactions
        transactions.forEach(transaction => {
            // On cible le nom (h3) et la catégorie (.t-cat) générés par ton PHP
            const title = transaction.querySelector('h3').textContent.toLowerCase();
            const category = transaction.querySelector('.t-cat').textContent.trim();

            // 3. Vérifier les correspondances
            const matchesSearch = title.includes(searchTerm);
            let matchesCategory = true;

            if (activeFilter === 'Dépenses' && category !== 'Dépense') {
                matchesCategory = false;
            } else if (activeFilter === 'Revenus' && category !== 'Revenu') {
                matchesCategory = false;
            }

            // 4. Afficher ou masquer l'élément
            if (matchesSearch && matchesCategory) {
                transaction.style.display = ''; // Restaure l'affichage par défaut (flex)
            } else {
                transaction.style.display = 'none'; // Masque l'élément
            }
        });
    }

    // Écouteur pour la barre de recherche (se déclenche à chaque lettre tapée)
    searchInput.addEventListener('input', filterTransactions);

    // Écouteurs pour les boutons de filtre
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Retirer la classe 'active' de tous les boutons
            filterBtns.forEach(b => b.classList.remove('active'));
            
            // Ajouter la classe 'active' uniquement au bouton cliqué
            this.classList.add('active');
            
            // Relancer le filtrage avec les nouveaux paramètres
            filterTransactions();
        });
    });
});
</script>
@endsection