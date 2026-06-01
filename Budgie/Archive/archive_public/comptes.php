<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Comptes - Budgie</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }

        body { background-color: #F4F6F8; color: #374151; min-height: 100vh; }
        a { text-decoration: none; }

        /* --- NAVBAR --- */
        .navbar {
            background-color: #FFFFFF;
            height: 70px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-logo { font-size: 24px; font-weight: 800; color: #E63946; }
        .nav-links { display: flex; gap: 20px; align-items: center; }
        .nav-item {
            font-size: 14px; font-weight: 600; color: #374151;
            padding: 8px 12px; border-radius: 6px; transition: background 0.2s;
        }
        .nav-item:hover { background-color: #F4F6F8; }
        .nav-item.active { color: #007AFF; }
        .nav-item.logout { color: #E63946; }

        /* --- CONTENU --- */
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        h1 { font-size: 28px; font-weight: 700; }

        .btn-add {
            background-color: #007AFF;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            transition: opacity 0.3s;
        }
        .btn-add:hover { opacity: 0.9; }

        /* --- GRILLE --- */
        .accounts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }

        /* --- CARTE --- */
        .account-card {
            background-color: #FFFFFF;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            border: 1px solid transparent;
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
            cursor: pointer;
        }
        .account-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            border-color: #007AFF;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        .account-name { font-size: 18px; font-weight: 700; color: #374151; }
        .account-type {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #007AFF;
            font-weight: 700;
            background-color: rgba(0,122,255,0.1);
            padding: 4px 8px;
            border-radius: 4px;
        }
        .account-desc {
            font-size: 14px;
            color: #374151;
            opacity: 0.7;
            margin-bottom: 25px;
            line-height: 1.4;
        }
        .account-balance {
            border-top: 1px solid #F4F6F8;
            padding-top: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .balance-label { font-size: 12px; text-transform: uppercase; font-weight: 600; color: #374151; opacity: 0.6; }
        .balance-amount { font-size: 22px; font-weight: 800; color: #374151; }

        /* --- ÉTAT VIDE --- */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: #374151;
            opacity: 0.5;
        }
        .empty-icon { font-size: 48px; margin-bottom: 16px; }
        .empty-state p { font-size: 16px; margin-bottom: 24px; }
        .btn-add-empty {
            display: inline-block;
            background-color: #007AFF;
            color: white;
            padding: 12px 24px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            opacity: 1;
            transition: opacity 0.3s;
        }
        .btn-add-empty:hover { opacity: 0.9; }

        /* --- ALERT --- */
        .alert {
            display: none;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 24px;
            font-size: 14px;
        }
        .alert-ok { background: #f0fff4; border-left: 4px solid #27ae60; color: #1e8449; }
    </style>
</head>
<body>

    <div id="nav-placeholder"></div>

    <div class="container">
        <div class="page-header">
            <h1>Mes Comptes</h1>
            <a href="nouveau-compte.php" class="btn-add">+ Nouveau Compte</a>
        </div>

        <div id="success-alert" class="alert alert-ok"></div>
        <div id="accounts-list"></div>
    </div>

<script src="js/budgie.js"></script>
<script>
    if (!requireAuth()) { /* redirigé */ }
    else {
        injectNav('comptes');
        renderAccounts();

        var msg = sessionStorage.getItem('budgie_flash');
        if (msg) {
            showAlert('success-alert', msg, 'ok');
            sessionStorage.removeItem('budgie_flash');
            setTimeout(function() { hideAlert('success-alert'); }, 4000);
        }
    }

    function renderAccounts() {
        var sess     = DB.getSession();
        var users    = DB.getUsers();
        var user     = users.find(function(u) { return u.id === sess.id; }) || sess;
        var accounts = user.accounts || [];
        var cont     = document.getElementById('accounts-list');

        if (accounts.length === 0) {
            cont.innerHTML =
                '<div class="empty-state">' +
                  '<div class="empty-icon">🏦</div>' +
                  '<p>Vous n\'avez pas encore de compte.<br>Créez-en un pour commencer !</p>' +
                  '<a href="nouveau-compte.php" class="btn-add-empty">+ Créer mon premier compte</a>' +
                '</div>';
            return;
        }

        var html = '<div class="accounts-grid">';
        for (var i = 0; i < accounts.length; i++) {
            var a = accounts[i];
            html +=
                '<div class="account-card">' +
                  '<div class="card-header">' +
                    '<span class="account-name">' + esc(a.name) + '</span>' +
                    (a.interest > 0 ? '<span class="account-type">Taux ' + esc(a.interest) + '%</span>' : '') +
                  '</div>' +
                  (a.desc ? '<p class="account-desc">' + esc(a.desc) + '</p>' : '<p class="account-desc">—</p>') +
                  '<div class="account-balance">' +
                    '<span class="balance-label">Créé le</span>' +
                    '<span class="balance-amount" style="font-size:16px;color:#374151">' + esc(a.date) + '</span>' +
                  '</div>' +
                '</div>';
        }
        html += '</div>';
        cont.innerHTML = html;
    }
</script>
</body>
</html>
