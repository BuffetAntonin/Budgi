<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Budgie</title>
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
            max-width: 450px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        .header { text-align: center; margin-bottom: 30px; }
        .logo { font-size: 32px; font-weight: 800; color: #E63946; margin-bottom: 5px; }
        .subtitle { font-size: 14px; color: #374151; opacity: 0.8; }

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

        .forgot-password {
            display: block;
            text-align: right;
            margin-top: -10px;
            margin-bottom: 20px;
            font-size: 13px;
        }
        .forgot-password a { color: #374151; text-decoration: none; opacity: 0.7; }
        .forgot-password a:hover { color: #E63946; opacity: 1; text-decoration: underline; }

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
        }
        .btn:hover { opacity: 0.9; }

        .footer { margin-top: 25px; text-align: center; font-size: 14px; }
        .footer a { color: #E63946; text-decoration: none; font-weight: 600; }
        .footer a:hover { text-decoration: underline; }

        /* Alert */
        .alert {
            display: none;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-err { background: #fff0f0; border-left: 4px solid #E63946; color: #c0392b; }
        .alert-ok  { background: #f0fff4; border-left: 4px solid #27ae60; color: #1e8449; }
    </style>
</head>
<body>

    <div class="card">
        <div class="header">
            <div class="logo">Budgie</div>
            <p class="subtitle">Connectez-vous à votre espace</p>
        </div>

        <div id="login-alert" class="alert alert-err"></div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="votre@email.com" autofocus>
        </div>

        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" placeholder="••••••••">
        </div>

        <div class="forgot-password">
            <a href="#">Mot de passe oublié ?</a>
        </div>

        <button type="button" class="btn" onclick="doLogin()">Se connecter</button>

        <div class="footer">
            Pas encore de compte ? <a href="inscription.php">S'inscrire</a>
        </div>
    </div>

<script src="js/budgie.js"></script>
<script>
    redirectIfAuth();

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') doLogin();
    });

    function doLogin() {
        hideAlert('login-alert');
        var email = document.getElementById('email').value.trim();
        var pwd   = document.getElementById('password').value;

        if (!email || !pwd) {
            showAlert('login-alert', 'Veuillez remplir tous les champs.');
            return;
        }

        var users = DB.getUsers();
        var user  = users.find(function(u) { return u.email === email && u.password === pwd; });

        if (!user) {
            showAlert('login-alert', 'Email ou mot de passe incorrect.');
            return;
        }

        DB.saveSession(user);
        window.location.href = 'comptes.php';
    }
</script>
</body>
</html>
