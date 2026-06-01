<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Budgie')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --budgie-blue: #1565C0;
            --budgie-red: #DC2626;
        }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #f4f4f4;
            margin: 0;
        }

        .navbar {
            background: #fff;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ddd;
        }

        .nav-logo {
            font-weight: bold;
            color: var(--budgie-blue);
            font-size: 1.2rem;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .nav-item {
            text-decoration: none;
            color: #666;
            font-size: 14px;
        }

        .nav-item:hover {
            color: var(--budgie-blue);
        }

        .logout {
            color: var(--budgie-red) !important;
        }

        @yield('styles')
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('dashboard') }}" class="nav-logo">Budgie</a>

        <div class="nav-links">
            <a href="{{ route('dashboard') }}" class="nav-item">Mes Comptes</a>
            <a href="{{ route('simulation') }}" class="nav-item">Simulation</a>
            <a href="{{ route('profil') }}" class="nav-item">Profil</a>

            <form action="{{ route('logout') }}" method="POST" style="display:inline; margin-right:10px;">
                @csrf
                <button type="submit"
                        class="nav-item logout"
                        style="background:none;border:none;cursor:pointer;">
                    Déconnexion
                </button>
            </form>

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
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>