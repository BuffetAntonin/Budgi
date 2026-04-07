<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Comptes – Budgie</title>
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
            transition: color 0.2s;
        }

        .nav-links a:hover { color: #1a73e8; }
        .nav-links a.deconnexion { color: #e53935; }
        .nav-links a.deconnexion:hover { color: #b71c1c; }

        main {
            flex: 1;
            padding: 40px;
            max-width: 960px;
            margin: 0 auto;
            width: 100%;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #1a1a1a;
        }

        .btn-new {
            padding: 10px 22px;
            background: #1a73e8;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 0.93rem;
            font-weight: 700;
            font-family: 'Nunito', sans-serif;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-new:hover { background: #1558b0; }

        .success-msg {
            background: #e8f5e9;
            border: 1px solid #a5d6a7;
            color: #2e7d32;
            border-radius: 6px;
            padding: 10px 14px;
            margin-bottom: 20px;
            font-size: 0.88rem;
        }

        .accounts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .account-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            padding: 24px;
            border-top: 4px solid #1a73e8;
        }

        .account-name {
            font-size: 1.05rem;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 8px;
        }

        .account-desc {
            font-size: 0.85rem;
            color: #777;
            margin-bottom: 16px;
        }

        .account-meta {
            display: flex;
            gap: 16px;
            font-size: 0.82rem;
            color: #555;
        }

        .account-meta span strong {
            color: #1a73e8;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #888;
        }

        .empty-state p {
            font-size: 1rem;
            margin-bottom: 20px;
        }

        .account-date {
            font-size: 0.78rem;
            color: #aaa;
            margin-top: 12px;
        }
    </style>
</head>
<body>

    <nav>
        <a href="/" class="nav-logo">Budgie</a>
        <ul class="nav-links">
            <li><a href="{{ route('comptes.index') }}">Mes Comptes</a></li>
            <li><a href="{{ route('profil') }}">Profil</a></li>
            <li>
                <a href="#" class="deconnexion" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Déconnexion</a>
                <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none">@csrf</form>
            </li>
        </ul>
    </nav>

    <main>
        <div class="page-header">
            <h1 class="page-title">Mes Comptes</h1>
            <a href="{{ route('comptes.create') }}" class="btn-new">+ Nouveau compte</a>
        </div>

        @if (session('success'))
            <div class="success-msg">{{ session('success') }}</div>
        @endif

        @if ($accounts->isEmpty())
            <div class="empty-state">
                <p>Vous n'avez pas encore de compte. Créez-en un pour commencer !</p>
                <a href="{{ route('comptes.create') }}" class="btn-new">+ Créer mon premier compte</a>
            </div>
        @else
            <div class="accounts-grid">
                @foreach ($accounts as $account)
                    <div class="account-card">
                        <div class="account-name">{{ $account->short_name }}</div>
                        @if ($account->description)
                            <div class="account-desc">{{ $account->description }}</div>
                        @endif
                        <div class="account-meta">
                            <span>Rémunération : <strong>{{ $account->interest_rate }}%</strong></span>
                            <span>Imposition : <strong>{{ $account->tax_rate }}%</strong></span>
                        </div>
                        <div class="account-date">Créé le {{ \Carbon\Carbon::parse($account->creation_date)->format('d/m/Y') }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

</body>
</html>
