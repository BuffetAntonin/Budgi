@extends('layouts.app')

@section('title', 'Vérification de l\'email')

@section('content')
<div class="card mx-auto" style="max-width: 600px;">
    <div class="card-body">
        <h1 class="h4 mb-3">Vérifiez votre adresse e-mail</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <p>Un e-mail de vérification a été envoyé à votre adresse. Cliquez sur le lien dans ce message pour activer votre compte.</p>

        <p>Si vous n'avez pas reçu l'e-mail, cliquez sur le bouton ci-dessous pour en renvoyer un.</p>

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary">Renvoyer l'e-mail de vérification</button>
        </form>
    </div>
</div>
@endsection
