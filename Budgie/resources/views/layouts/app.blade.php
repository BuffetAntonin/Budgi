<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Budgie')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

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
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 100;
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
        }

        .budgie-nav-links a {
            font-size: 14px;
            font-weight: 500;
            color: #6B7280;
            text-decoration: none;
            padding: 0.4rem 0.875rem;
            border-radius: 6px;
            transition: background 0.15s, color 0.15s;
        }

        .budgie-nav-links a:hover,
        .budgie-nav-links a.active {
            background: #EFF6FF;
            color: var(--budgie-blue);
        }

        @yield('styles')
    </style>
</head>
<body>

    <nav class="budgie-navbar">
        <a href="{{ url('/') }}" class="budgie-navbar-brand">Budgie</a>
        <ul class="budgie-nav-links">
            <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Accueil</a></li>
            <li><a href="{{ route('depenses.index') }}" class="{{ request()->routeIs('depenses.*') ? 'active' : '' }}">Dépenses</a></li>
            <li><a href="{{ route('revenus.index') }}" class="{{ request()->routeIs('revenus.*') ? 'active' : '' }}">Revenus</a></li>
        </ul>
    </nav>

    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
