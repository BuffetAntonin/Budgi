<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Budgie</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }

        body {
            background-color: #F4F6F8;
            color: #374151;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .card {
            background-color: #FFFFFF;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        .header { text-align: center; margin-bottom: 30px; }
        .logo { font-size: 32px; font-weight: 800; color: #E63946; margin-bottom: 5px; }
        .subtitle { font-size: 14px; color: #374151; opacity: 0.8; }

        .form-row { display: flex; gap: 15px; }
        .form-group { margin-bottom: 20px; width: 100%; }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 15px;
            background-color: #F4F6F8;
            color: #374151;
            transition: all 0.2s;
        }
        input:focus {
            background-color: #FFFFFF;
            border-color: #007AFF;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0,122,255,0.1);
        }

        .btn {
            width: 100%;
            padding: 14px;
            background-color: #007AFF;
            color: #FFFFFF;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity 0.3s;
            margin-top: 10px;
        }
        .btn:hover { opacity: 0.9; }

        .footer { margin-top: 25px; text-align: center; font-size: 14px; }
        .footer a { color: #E63946; text-decoration: none; font-weight: 600; }
        .footer a:hover { text-decoration: underline; }

        .alert {
            display: none;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-err { background: #fff0f0; border-left: 4px solid #E63946; color: #c0392b; }

        @media (max-width: 480px) {
            .form-row { flex-direction: column; gap: 0; }
        }
    </style>
</head>
<body>

    <div class="card">
        <div class="header">
            <div class="logo">Budgie</div>
            <p class="subtitle">Créer un nouveau compte</p>
        </div>

        <div id="reg-alert" class="alert alert-err"></div>

        <div class="form-row">
            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" placeholder="Dupont" autofocus>
            </div>
            <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" placeholder="Jean">
            </div>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="jean@exemple.com">
        </div>

        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" placeholder="•••••••• (min. 8 caractères)">
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirmation</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="••••••••">
        </div>

        <button type="button" class="btn" onclick="doRegister()">S'inscrire</button>

        <div class="footer">
            Déjà un compte ? <a href="login.php">Se connecter</a>
        </div>
    </div>

<script src="js/budgie.js"></script>
<script>
    redirectIfAuth();

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') doRegister();
    });

    function doRegister() {
        hideAlert('reg-alert');

        var ln    = document.getElementById('nom').value.trim();
        var fn    = document.getElementById('prenom').value.trim();
        var email = document.getElementById('email').value.trim();
        var pwd   = document.getElementById('password').value;
        var pwd2  = document.getElementById('confirm_password').value;

        if (!ln || !fn || !email || !pwd || !pwd2) {
            showAlert('reg-alert', 'Tous les champs sont obligatoires.');
            return;
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showAlert('reg-alert', "L'email n'est pas valide.");
            return;
        }
        if (pwd.length < 8) {
            showAlert('reg-alert', 'Le mot de passe doit faire au moins 8 caractères.');
            return;
        }
        if (pwd !== pwd2) {
            showAlert('reg-alert', 'Les mots de passe ne correspondent pas.');
            return;
        }

        var users = DB.getUsers();
        if (users.find(function(u) { return u.email === email; })) {
            showAlert('reg-alert', 'Cet email est déjà utilisé.');
            return;
        }

        var user = {
            id: Date.now(),
            first_name: fn,
            last_name: ln,
            email: email,
            password: pwd,
            accounts: []
        };
        users.push(user);
        DB.saveUsers(users);
        DB.saveSession(user);
        window.location.href = 'comptes.php';
    }
</script>
</body>
</html>
