<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Budgie</title>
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
        .container { max-width: 520px; margin: 40px auto; padding: 0 20px; }

        /* --- CARTE PROFIL --- */
        .card {
            background-color: #FFFFFF;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }

        /* Avatar */
        .avatar-wrapper { text-align: center; margin-bottom: 20px; }
        .avatar {
            width: 80px; height: 80px;
            border-radius: 50%;
            background-color: rgba(0,122,255,0.1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 800;
            color: #007AFF;
        }

        .profile-name { text-align: center; font-size: 22px; font-weight: 800; margin-bottom: 4px; }
        .profile-email { text-align: center; font-size: 14px; color: #374151; opacity: 0.6; margin-bottom: 30px; }

        /* Tableau infos */
        .info-table { width: 100%; border-collapse: collapse; }
        .info-table tr { border-bottom: 1px solid #F4F6F8; }
        .info-table tr:last-child { border-bottom: none; }
        .info-table td { padding: 14px 0; font-size: 14px; }
        .info-table td:first-child { color: #374151; opacity: 0.6; font-weight: 600; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; }
        .info-table td:last-child { font-weight: 700; text-align: right; }

        /* Bouton déconnexion */
        .logout-btn {
            display: block;
            width: 100%;
            margin-top: 30px;
            padding: 12px;
            background-color: transparent;
            color: #E63946;
            border: 1px solid #E63946;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
        .logout-btn:hover { background-color: #E63946; color: #FFFFFF; }
    </style>
</head>
<body>

    <div id="nav-placeholder"></div>

    <div class="container">
        <div class="card">
            <div class="avatar-wrapper">
                <div class="avatar" id="avatar">--</div>
            </div>
            <div class="profile-name" id="profile-name"></div>
            <div class="profile-email" id="profile-email"></div>

            <table class="info-table">
                <tr>
                    <td>Prénom</td>
                    <td id="p-firstname"></td>
                </tr>
                <tr>
                    <td>Nom</td>
                    <td id="p-lastname"></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td id="p-email"></td>
                </tr>
                <tr>
                    <td>Comptes</td>
                    <td id="p-accounts"></td>
                </tr>
            </table>

            <button class="logout-btn" onclick="doLogout()">Se déconnecter</button>
        </div>
    </div>

<script src="js/budgie.js"></script>
<script>
    if (!requireAuth()) { /* redirigé */ }
    else {
        injectNav('profil');

        var sess  = DB.getSession();
        var users = DB.getUsers();
        var user  = users.find(function(u) { return u.id === sess.id; }) || sess;

        var initials = (user.first_name.charAt(0) + user.last_name.charAt(0)).toUpperCase();
        var fullName = user.first_name + ' ' + user.last_name;

        document.getElementById('avatar').textContent       = initials;
        document.getElementById('profile-name').textContent = fullName;
        document.getElementById('profile-email').textContent= user.email;
        document.getElementById('p-firstname').textContent  = user.first_name;
        document.getElementById('p-lastname').textContent   = user.last_name;
        document.getElementById('p-email').textContent      = user.email;
        document.getElementById('p-accounts').textContent   = (user.accounts || []).length + ' compte(s)';
    }
</script>
</body>
</html>
