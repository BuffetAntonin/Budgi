<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Budgie')</title>
    
    {{-- On garde le CSS si tu en as un, sinon le Dashboard sera un peu brut --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>

        body { font-family: sans-serif; background: #f4f4f4; margin: 0; }
        .navbar { background: #fff; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ddd; }
        .nav-logo { font-weight: bold; color: #1565C0; font-size: 1.2rem; }
        /* Ajout de align-items: center pour bien aligner le texte et le bouton */
        .nav-links { display: flex; gap: 15px; align-items: center; } 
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
            
            <form action="{{ route('logout') }}" method="POST" style="display:inline; margin-right: 10px;">
                @csrf
                <button type="submit" class="nav-item logout" style="background:none; border:none; cursor:pointer;">Déconnexion</button>
            </form>

            @auth
                @if(auth()->user()->subscribed('default'))
                    <div style="color: #2e7d32; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 6px;">
                        <span style="display: inline-block; width: 8px; height: 8px; background-color: #2e7d32; border-radius: 50%;"></span>
                        Premium Actif
                    </div>
                @else
                    <a href="{{ route('subscription.checkout') }}" 
                       style="background-color: #635bff; color: white; padding: 6px 12px; font-size: 14px; font-weight: bold; border-radius: 4px; text-decoration: none; transition: background 0.2s;"
                       onmouseover="this.style.backgroundColor='#4b43d3'"
                       onmouseout="this.style.backgroundColor='#635bff'">
                        Devenir Premium
                    </a>
                @endif
            @endauth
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