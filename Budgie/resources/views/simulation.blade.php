@extends('layouts.app')

@section('title', 'Prévisions - Budgie')

@section('content')
<div class="container">
    <h1 class="page-title">Simulateur d'Avenir Financier</h1>

    <div class="control-bar">
        <div class="control-group">
            <label class="control-label">Projeter ma situation au :</label>
            <input type="month" value="2030-12">
        </div>
        <button class="btn-simulate">Calculer la simulation</button>
    </div>

    <div class="summary-box">
        <div class="summary-label">Patrimoine Total Estimé au 31 Décembre 2030</div>
        <div class="summary-amount">42 850,00 €</div>
        <div class="summary-delta">+ 15 200 € par rapport à aujourd'hui</div>
    </div>

    <div class="projection-list">

        <div class="proj-card positive">
            <div class="acc-info">
                <span class="acc-name">Livret A</span>
                <span class="acc-type">Épargne (3%)</span>
            </div>
            <div class="comparison">
                <div class="value-block">
                    <span class="val-label">Aujourd'hui</span>
                    <span class="val-amount">10 000 €</span>
                </div>
                <div class="arrow">➝</div>
                <div class="value-block">
                    <span class="val-label">En Déc 2030</span>
                    <span class="future-val">11 592 €</span>
                </div>
            </div>
        </div>

        <div class="proj-card positive">
            <div class="acc-info">
                <span class="acc-name">Société Générale</span>
                <span class="acc-type">Compte Courant</span>
            </div>
            <div class="comparison">
                <div class="value-block">
                    <span class="val-label">Aujourd'hui</span>
                    <span class="val-amount">1 250 €</span>
                </div>
                <div class="arrow">➝</div>
                <div class="value-block">
                    <span class="val-label">En Déc 2030</span>
                    <span class="future-val">5 400 €</span>
                </div>
            </div>
        </div>

        <div class="proj-card negative is-debt">
            <div class="acc-info">
                <span class="acc-name">Crédit Moto</span>
                <span class="acc-type">Emprunt</span>
            </div>
            <div class="comparison">
                <div class="value-block">
                    <span class="val-label">Aujourd'hui</span>
                    <span class="val-amount">- 5 400 €</span>
                </div>
                <div class="arrow">➝</div>
                <div class="value-block">
                    <span class="val-label">En Déc 2030</span>
                    <span class="future-val">0 €</span>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection