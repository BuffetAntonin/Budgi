@extends('layouts.app')

@section('title', 'Profil – Budgie')

@section('styles')
<style>
    /* On garde uniquement le CSS spécifique à la carte du profil */
    .profil-container {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 16px;
    }

    .profil-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 16px rgba(0,0,0,0.08);
        padding: 44px 48px;
        width: 100%;
        max-width: 480px;
        margin: 0 auto;
    }

    .profil-card .card-title {
        font-size: 1.4rem;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 24px;
    }

    .profil-card .info-row {
        margin-bottom: 16px;
    }

    .profil-card .info-label {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #888;
        margin-bottom: 4px;
    }

    .profil-card .info-value {
        font-size: 1rem;
        font-weight: 600;
        color: #1a1a1a;
    }

    /* --- Styles récupérés du serveur (boutons et alertes) --- */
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
@endsection

@section('content')
<div class="profil-container">
    <div class="profil-card">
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
</div>
@endsection