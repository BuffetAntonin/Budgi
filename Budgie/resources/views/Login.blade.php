<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion – Budgie</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Nunito', sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 16px rgba(0,0,0,0.10);
            padding: 48px 40px 40px;
            width: 100%;
            max-width: 440px;
        }

        .logo {
            font-size: 2rem;
            font-weight: 800;
            color: #e53935;
            text-align: center;
            margin-bottom: 6px;
        }

        .subtitle {
            text-align: center;
            color: #555;
            font-size: 0.95rem;
            margin-bottom: 32px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #333;
            margin-bottom: 6px;
            text-transform: uppercase;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            background: #f6f7f9;
            font-size: 0.95rem;
            font-family: 'Nunito', sans-serif;
            color: #333;
            transition: border-color 0.2s;
            outline: none;
        }

        input:focus {
            border-color: #1565c0;
            background: #fff;
        }

        .forgot {
            text-align: right;
            margin-top: 6px;
        }

        .forgot a {
            font-size: 0.85rem;
            color: #777;
            text-decoration: none;
        }

        .forgot a:hover { text-decoration: underline; }

        .btn-primary {
            width: 100%;
            padding: 14px;
            background: #1a73e8;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 700;
            font-family: 'Nunito', sans-serif;
            cursor: pointer;
            margin-top: 8px;
            transition: background 0.2s;
        }

        .btn-primary:hover { background: #1558b0; }

        .footer-link {
            text-align: center;
            margin-top: 22px;
            font-size: 0.9rem;
            color: #555;
        }

        .footer-link a {
            color: #e53935;
            font-weight: 700;
            text-decoration: none;
        }

        .footer-link a:hover { text-decoration: underline; }

        .error-msg {
            background: #ffebee;
            border: 1px solid #ef9a9a;
            color: #c62828;
            border-radius: 6px;
            padding: 10px 14px;
            margin-bottom: 16px;
            font-size: 0.88rem;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">Budgie</div>
        <p class="subtitle">Connectez-vous à votre espace</p>

        @if ($errors->any())
            <div class="error-msg">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('error'))
            <div class="error-msg">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="votre@email.com" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
                <div class="forgot">
                    <a href="#">Mot de passe oublié ?</a>
                </div>
            </div>

            <button type="submit" class="btn-primary">Se connecter</button>
        </form>

        <p class="footer-link">Pas encore de compte ? <a href="{{ route('inscription') }}">S'inscrire</a></p>
    </div>
</body>
</html>