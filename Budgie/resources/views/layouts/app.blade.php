<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Budgie')</title>
    
    {{-- On garde le CSS si tu en as un, sinon le Dashboard sera un peu brut --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        /* Petit style rapide pour que ce ne soit pas trop moche en attendant */
        body { font-family: sans-serif; background: #f4f4f4; margin: 0; }
        .navbar { background: #fff; padding: 1rem 2rem; display: flex; justify-content: space-between; border-bottom: 1px solid #ddd; }
        .nav-logo { font-weight: bold; color: #1565C0; font-size: 1.2rem; }
        .nav-links { display: flex; gap: 15px; }
        .nav-item { text-decoration: none; color: #666; font-size: 14px; }
        .logout { color: #DC2626 !important; }
        @yield('styles')
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-logo">Budgie</div>
        <div class="nav-links">
            {{-- On utilise / ou route('dashboard') ici --}}
            <a href="{{ route('dashboard') }}" class="nav-item">Mes Comptes</a>
            <a href="{{ route('simulation') }}" class="nav-item">Simulation</a>
            <a href="{{ route('profil') }}" class="nav-item">Profil</a>
            
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="nav-item logout" style="background:none; border:none; cursor:pointer;">Déconnexion</button>
            </form>
        </div>
    </nav>

    <div class="container" style="padding: 2rem;">
        @yield('content')
    </div>

</body>
</html>