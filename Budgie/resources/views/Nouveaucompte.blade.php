<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau Compte – Budgie</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Nunito', sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar */
        nav {
            background: #fff;
            border-bottom: 1px solid #e8e8e8;
            padding: 0 40px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-logo {
            font-size: 1.25rem;
            font-weight: 800;
            color: #e53935;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-size: 0.9rem;
            font-weight: 600;
            transition: color 0.2s;
        }

        .nav-links a:hover { color: #1a73e8; }
        .nav-links a.deconnexion { color: #e53935; }
        .nav-links a.deconnexion:hover { color: #b71c1c; }

        /* Page content */
        main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 16px rgba(0,0,0,0.08);
            padding: 44px 48px;
            width: 100%;
            max-width: 560px;
        }

        .card-title {
            font-size: 1.4rem;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 6px;
        }

        .card-subtitle {
            font-size: 0.88rem;
            color: #777;
            margin-bottom: 32px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .row {
            display: flex;
            gap: 16px;
        }

        .row .form-group { flex: 1; }

        label {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #444;
            margin-bottom: 7px;
            text-transform: uppercase;
        }

        input[type="text"],
        input[type="date"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            background: #f6f7f9;
            font-size: 0.93rem;
            font-family: 'Nunito', sans-serif;
            color: #333;
            transition: border-color 0.2s;
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        input:focus, textarea:focus {
            border-color: #1565c0;
            background: #fff;
        }

        /* Champs avec unité % */
        .input-unit {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-unit input {
            padding-right: 36px;
        }

        .unit {
            position: absolute;
            right: 12px;
            color: #aaa;
            font-size: 0.9rem;
            pointer-events: none;
        }

        /* Boutons */
        .btn-row {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 10px;
        }

        .btn-cancel {
            padding: 11px 24px;
            border: 1.5px solid #d0d0d0;
            background: #fff;
            border-radius: 8px;
            font-size: 0.93rem;
            font-weight: 600;
            font-family: 'Nunito', sans-serif;
            color: #444;
            cursor: pointer;
            transition: background 0.2s, border-color 0.2s;
        }

        .btn-cancel:hover { background: #f5f5f5; border-color: #bbb; }

        .btn-save {
            padding: 11px 24px;
            background: #1a73e8;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 0.93rem;
            font-weight: 700;
            font-family: 'Nunito', sans-serif;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-save:hover { background: #1558b0; }

        .error-msg {
            background: #ffebee;
            border: 1px solid #ef9a9a;
            color: #c62828;
            border-radius: 6px;
            padding: 10px 14px;
            margin-bottom: 16px;
            font-size: 0.88rem;
        }

        .success-msg {
            background: #e8f5e9;
            border: 1px solid #a5d6a7;
            color: #2e7d32;
            border-radius: 6px;
            padding: 10px 14px;
            margin-bottom: 16px;
            font-size: 0.88rem;
        }
    </style>
</head>
<body>

    <nav>
        <a href="/" class="nav-logo">Budgie</a>
        <ul class="nav-links">
            <li><a href="{{ route('dashboard') }}">Mes Comptes</a></li>
            <li><a href="{{ route('simulation') }}">Simulation</a></li>
            <li><a href="{{ route('profil') }}">Profil</a></li>
            <li>
                <a href="#" class="deconnexion" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Déconnexion</a>
                <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none">@csrf</form>
            </li>
            
            <li>
                @auth
                @if(auth()->user()->subscribed('default'))
                    <div style="color:#2e7d32;font-size:14px;font-weight:600;display:flex;align-items:center;gap:6px;">
                        <span style="width:8px;height:8px;background:#2e7d32;border-radius:50%;display:inline-block;"></span>
                        Premium Actif
                    </div>
                @else
                    <a href="{{ route('subscription.checkout') }}"
                       style="background-color:#635bff;color:white;padding:6px 12px;font-size:14px;font-weight:bold;border-radius:4px;text-decoration:none;transition:background .2s;"
                       onmouseover="this.style.backgroundColor='#4b43d3'"
                       onmouseout="this.style.backgroundColor='#635bff'">
                        Devenir Premium
                    </a>
                @endif
            @endauth
            </li>
        </ul>
    </nav>

    <main>
        <div class="card">
            <h1 class="card-title">Nouveau Compte</h1>
            <p class="card-subtitle">Remplissez les informations ci-dessous pour créer un compte.</p>

            @if ($errors->any())
                <div class="error-msg">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if (session('success'))
                <div class="success-msg">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('comptes.store') }}">
                @csrf

                <div class="form-group">
                    <label for="short_name">Nom court</label>
                    <input type="text" id="short_name" name="short_name" placeholder="Ex: Livret A, Compte joint..." value="{{ old('short_name') }}" required>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Description optionnelle du compte...">{{ old('description') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="creation_date">Date de création</label>
                    <input type="date" id="creation_date" name="creation_date" value="{{ old('creation_date', date('Y-m-d')) }}" readonly onkeydown="return false;" required>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label for="interest_rate">Taux rémunération</label>
                        <div class="input-unit">
                            <input type="number" id="interest_rate" name="interest_rate" placeholder="0.00" step="0.01" min="0" max="100" value="{{ old('interest_rate', '0.00') }}">
                            <span class="unit">%</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="tax_rate">Taux imposition</label>
                        <div class="input-unit">
                            <input type="number" id="tax_rate" name="tax_rate" placeholder="0.00" step="0.01" min="0" max="100" value="{{ old('tax_rate', '0.00') }}">
                            <span class="unit">%</span>
                        </div>
                    </div>
                </div>

                <div class="btn-row">
                    <button type="button" class="btn-cancel" onclick="window.history.back()">Annuler</button>
                    <button type="submit" class="btn-save">Enregistrer</button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>