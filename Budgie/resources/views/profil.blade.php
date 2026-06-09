<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil – Budgie</title>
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
        }

        .nav-links a.deconnexion { color: #e53935; }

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
            max-width: 480px;
        }

        .card-title {
            font-size: 1.4rem;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 24px;
        }

        .info-row {
            margin-bottom: 16px;
        }

        .info-label {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #888;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 1rem;
            font-weight: 600;
            color: #1a1a1a;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            border-radius: 8px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: background 0.2s ease;
        }

        .btn-primary {
            background: #1d4ed8;
            color: #fff;
        }

        .btn-primary:hover {
            background: #1e40af;
        }

        .btn-danger {
            background: #dc2626;
            color: #fff;
        }

        .btn-danger:hover {
            background: #b91c1c;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }

        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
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
            <h1 class="card-title">Mon Profil</h1>
            <div class="info-row">
                <div class="info-label">Prénom</div>
                <div class="info-value">{{ Auth::user()->first_name }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Nom</div>
                <div class="info-value">{{ Auth::user()->last_name }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Email</div>
                <div class="info-value">{{ Auth::user()->email }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Date d'inscription</div>
                <div class="info-value">{{ Auth::user()->created_at->format('d/m/Y') }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Mes Comptes</div>
                <div class="info-value">{{ $accountCount }}</div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            <div class="button-group">
                <a href="{{ route('profil.edit') }}" class="btn btn-primary">Modifier mon profil</a>
                <form method="POST" action="{{ route('profil.destroy') }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.');" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Supprimer mon compte</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>