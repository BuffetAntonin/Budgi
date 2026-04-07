<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau Compte - Budgie</title>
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

        /* --- CONTENEUR --- */
        .container { max-width: 600px; margin: 40px auto; padding: 0 20px; }

        /* --- CARTE FORMULAIRE --- */
        .card {
            background-color: #FFFFFF;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }

        .form-header {
            margin-bottom: 30px;
            border-bottom: 1px solid #F4F6F8;
            padding-bottom: 20px;
        }
        .form-header h1 { font-size: 24px; font-weight: 800; color: #374151; }
        .form-header p { font-size: 14px; color: #374151; opacity: 0.7; margin-top: 5px; }

        .form-group { margin-bottom: 20px; }
        .form-row { display: flex; gap: 20px; }
        .col-half { width: 50%; }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #374151;
        }

        input[type="text"],
        input[type="date"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 15px;
            background-color: #F4F6F8;
            color: #374151;
            transition: all 0.2s;
            resize: vertical;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
        input:focus, textarea:focus {
            background-color: #FFFFFF;
            border-color: #007AFF;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0,122,255,0.1);
        }

        .input-suffix { position: relative; }
        .input-suffix input { padding-right: 30px; }
        .suffix { position: absolute; right: 12px; top: 12px; font-size: 14px; color: #9ca3af; font-weight: 600; }

        /* --- BOUTONS --- */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #F4F6F8;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.3s;
            border: none;
        }
        .btn-cancel {
            background-color: transparent;
            color: #374151;
            border: 1px solid #d1d5db;
        }
        .btn-cancel:hover {
            background-color: #f3f4f6;
            color: #E63946;
            border-color: #E63946;
        }
        .btn-save { background-color: #007AFF; color: white; }
        .btn-save:hover { opacity: 0.9; }

        /* --- ALERT --- */
        .alert {
            display: none;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-err { background: #fff0f0; border-left: 4px solid #E63946; color: #c0392b; }

        @media (max-width: 600px) {
            .form-row { flex-direction: column; gap: 0; }
            .col-half { width: 100%; }
        }
    </style>
</head>
<body>

    <div id="nav-placeholder"></div>

    <div class="container">
        <div class="card">
            <div class="form-header">
                <h1>Nouveau Compte</h1>
                <p>Remplissez les informations ci-dessous pour créer un compte.</p>
            </div>

            <div id="nc-alert" class="alert alert-err"></div>

            <div class="form-group">
                <label for="name">Nom court *</label>
                <input type="text" id="name" name="name" placeholder="Ex: Livret A, Compte joint..." autofocus>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3" placeholder="Description optionnelle du compte..."></textarea>
            </div>

            <div class="form-group">
                <label for="date_creation">Date de création *</label>
                <input type="date" id="date_creation" name="date_creation">
            </div>

            <div class="form-row">
                <div class="form-group col-half">
                    <label for="rate">Taux rémunération</label>
                    <div class="input-suffix">
                        <input type="number" id="rate" name="rate" step="0.01" min="0" placeholder="0.00">
                        <span class="suffix">%</span>
                    </div>
                </div>
                <div class="form-group col-half">
                    <label for="tax">Taux imposition</label>
                    <div class="input-suffix">
                        <input type="number" id="tax" name="tax" step="0.01" min="0" placeholder="0.00">
                        <span class="suffix">%</span>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="comptes.php" class="btn btn-cancel">Annuler</a>
                <button type="button" class="btn btn-save" onclick="doSave()">Enregistrer</button>
            </div>
        </div>
    </div>

<script src="js/budgie.js"></script>
<script>
    if (!requireAuth()) { /* redirigé */ }
    else { injectNav('comptes'); }

    function doSave() {
        hideAlert('nc-alert');

        var name     = document.getElementById('name').value.trim();
        var desc     = document.getElementById('description').value.trim();
        var date     = document.getElementById('date_creation').value;
        var interest = parseFloat(document.getElementById('rate').value || '0').toFixed(2);
        var tax      = parseFloat(document.getElementById('tax').value  || '0').toFixed(2);

        if (!name) { showAlert('nc-alert', 'Le nom court est obligatoire.'); return; }
        if (!date) { showAlert('nc-alert', 'La date de création est obligatoire.'); return; }

        var sess  = DB.getSession();
        var users = DB.getUsers();
        var idx   = users.findIndex(function(u) { return u.id === sess.id; });
        if (idx === -1) { window.location.href = 'login.php'; return; }

        if (!users[idx].accounts) users[idx].accounts = [];

        var fmt = new Date(date).toLocaleDateString('fr-FR');
        users[idx].accounts.push({ name: name, desc: desc, date: fmt, interest: interest, tax: tax });

        DB.saveUsers(users);
        DB.saveSession(users[idx]);

        sessionStorage.setItem('budgie_flash', 'Le compte "' + name + '" a été créé avec succès.');
        window.location.href = 'comptes.php';
    }
</script>
</body>
</html>
