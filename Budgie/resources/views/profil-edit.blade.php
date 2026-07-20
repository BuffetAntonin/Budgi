<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier mon profil – Budgie</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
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
            max-width: 520px;
        }
        .card-title {
            font-size: 1.4rem;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 24px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.85rem;
            font-weight: 700;
            color: #4b5563;
        }
        .form-input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            font-size: 1rem;
            color: #111827;
            background: #f9fafb;
        }
        .form-input:focus {
            border-color: #2563eb;
            outline: none;
            background: #fff;
        }
        .button-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 20px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-weight: 700;
            transition: background 0.2s ease;
            text-decoration: none;
        }
        .btn-primary {
            background: #1d4ed8;
            color: #fff;
        }
        .btn-primary:hover { background: #1e40af; }
        .btn-secondary {
            background: #f3f4f6;
            color: #111827;
        }
        .btn-secondary:hover { background: #e5e7eb; }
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
                    @if(auth()->user()->subscription('default') && auth()->user()->subscription('default')->onGracePeriod())
                        <div style="color:#b45309;font-size:14px;font-weight:600;display:flex;align-items:center;gap:6px;">
                            <span style="width:8px;height:8px;background:#b45309;border-radius:50%;display:inline-block;"></span>
                            Premium jusqu'au {{ auth()->user()->subscription('default')->ends_at->format('d/m/Y') }}
                        </div>

                    @elseif(auth()->user()->subscribed('default'))
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div style="color:#2e7d32;font-size:14px;font-weight:600;display:flex;align-items:center;gap:6px;">
                                <span style="width:8px;height:8px;background:#2e7d32;border-radius:50%;display:inline-block;"></span>
                                Premium Actif
                            </div>
                            
                            <form action="{{ route('subscription.cancel') }}" method="POST" style="margin: 0;" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler votre abonnement Premium ?');">
                                @csrf
                                <button type="submit" 
                                        style="background-color:#fee2e2;color:#991b1b;border:1px solid #fecaca;padding:4px 10px;font-size:12px;font-weight:bold;border-radius:4px;cursor:pointer;transition:background .2s;"
                                        onmouseover="this.style.backgroundColor='#fca5a5'"
                                        onmouseout="this.style.backgroundColor='#fee2e2'">
                                    Se désabonner
                                </button>
                            </form>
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
            <h1 class="card-title">Modifier mon profil</h1>

            @if($errors->any())
                <div class="alert alert-error">
                    <ul style="margin:0; padding-left: 18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('profil.update') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label" for="first_name">Prénom</label>
                    <input id="first_name" name="first_name" type="text" class="form-input" value="{{ old('first_name', Auth::user()->first_name) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="last_name">Nom</label>
                    <input id="last_name" name="last_name" type="text" class="form-input" value="{{ old('last_name', Auth::user()->last_name) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input id="email" name="email" type="email" class="form-input" value="{{ old('email', Auth::user()->email) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Nouveau mot de passe <span style="font-weight:400;">(laisser vide si inchangé)</span></label>
                    <input id="password" name="password" type="password" class="form-input" autocomplete="new-password">
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirmation du mot de passe</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="form-input" autocomplete="new-password">
                </div>

                <div class="button-row">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <a href="{{ route('profil') }}" class="btn btn-secondary">Retour au profil</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
