<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Budgie')</title>
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar">
        <div class="nav-logo">Budgie</div>
        <div class="nav-links">
            <a href="/" class="nav-item">Mes Comptes</a>
            <a href="<?php echo route('simulation'); ?>" class="nav-item">Simulation</a>
            <a href="#" class="nav-item">Profil</a>
            <a href="#" class="nav-item logout">Déconnexion</a>
        </div>
    </nav>

    @yield('content')


</body>
</html>