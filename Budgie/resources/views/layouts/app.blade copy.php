<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Budgie')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        :root {
            --budgie-blue: #1565C0;
            --budgie-red:  #DC2626;
        }

        body {
            background: #F3F4F6;
            font-family: system-ui, -apple-system, sans-serif;
            margin: 0;
        }

        .budgie-navbar {
            background: #fff;
            border-bottom: 1px solid #E0E0E0;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between; /* Permet de séparer le menu de gauche et les boutons de droite */
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-group {
            display: flex;
            align-items: center;
        }

        .budgie-navbar-brand {
            font-size: 1.125rem;
            font-weight: 800;
            color: var(--budgie-blue);
            text-decoration: none;
            letter-spacing: -0.02em;
            margin-right: 2rem;
        }

        .budgie-nav-links {
            display: flex;
            gap: 0.25rem;
            list-style: none;
            margin: 0;
            padding: 0;
            align-items: center;
        }

        .budgie-nav-links a, .budgie-nav-links button {
            font-size: 14px;
            font-weight: 500;
            color: #6B7280;
            text-decoration: none;
            padding: 0.4rem 0.875rem;
            border-radius: 6px;
            transition: background 0.15s, color 0.15s;
            background: none;
            border: none;
        }

        .budgie-nav-links a:hover,
        .budgie-nav-links a.active {
            background: #EFF6FF;
            color: var(--budgie-blue);
        }

        .budgie-nav-links button.text-danger:hover {
            background: #FEF2F2;
            color: var(--budgie-red);
        }

        @yield('styles')
    </style>
</head>
<body>

    <nav class="budgie-navbar">
        <div class="nav-group">
            <a href="{{ url('/') }}" class="budgie-navbar-brand">Budgie</a>
            <ul class="budgie-nav-links">
                <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
                <li><a href="{{ route('depenses.index') }}" class="{{ request()->routeIs('depenses.*') ? 'active' : '' }}">Dépenses</a></li>
                <li><a href="{{ route('revenus.index') }}" class="{{ request()->routeIs('revenus.*') ? 'active' : '' }}">Revenus</a></li>
                <li><a href="{{ route('simulation') }}" class="{{ request()->routeIs('simulation') ? 'active' : '' }}">Simulation</a></li>
            </ul>
        </div>
        
        <div class="nav-group">
            <ul class="budgie-nav-links">
                @auth
                    <li><a href="{{ route('profil') }}">Profil</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                            @csrf
                            <button type="submit" class="text-danger" style="color: var(--budgie-red);">Déconnexion</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}">Connexion</a></li>
                @endauth
            </ul>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
--}}