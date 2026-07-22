@extends('layouts.app')

@section('title', 'Gérer les revenus et dépenses - Budgie')

@section('content')

    <div style="max-width: 800px; margin: 40px auto; padding: 0 20px;">

        <div class="header-section" style="margin-bottom: 20px;">
            <div class="account-title">
                <div class="account-meta">Gestion des transactions</div>
                <h1>{{ $account->short_name }}</h1>
            </div>
        </div>

        <div class="card">
            <div class="card-title">
                Revenus et dépenses
                <div style="display:flex; gap:10px; align-items:center;">
                    <a href="{{ route('revenus.create', ['account_id' => $account->id]) }}" style="font-size: 12px; color: #2E7D32;">+ Revenu</a>
                    <a href="{{ route('depenses.create', ['account_id' => $account->id]) }}" style="font-size: 12px; color: #C62828;">+ Dépense</a>
                </div>
            </div>

            <div class="transactions-list">

                @if(count($transactions) > 0)
                    @foreach($transactions as $t)
                        @php
                            $isIncome = (class_basename($t) === 'Income');
                            $amountClass = $isIncome ? 'amount-pos' : 'amount-neg';
                            $sign = $isIncome ? '+' : '-';
                            
                            $timestamp = strtotime($t->start_date);
                            $day = date('d', $timestamp);
                            $month = date('M', $timestamp);
                            $year = date('Y', $timestamp); // Ajout de l'année pour la clarté
                            
                            $editRoute = $isIncome ? route('revenus.edit', $t->id) : route('depenses.edit', $t->id);
                            $deleteRoute = $isIncome ? route('revenus.destroy', $t->id) : route('depenses.destroy', $t->id);

                            // Logique des transactions récurrentes
                            $isRecurring = isset($t->is_recurring) && $t->is_recurring == 1;
                            $tName = addslashes($t->short_name);

                            $editMsg = $isRecurring 
                                ? "ℹ️ Cette transaction est RÉCURRENTE.\\n\\nLa modifier réécrira l\'historique de TOUS les mois passés et à venir.\\n\\n💡 Conseil : Si le montant a changé, il est préférable d\'ajouter une Date de fin à celle-ci, puis d\'en créer une nouvelle.\\n\\nVoulez-vous quand même modifier l\'originale ?" 
                                : "";
                                
                            $deleteMsg = $isRecurring 
                                ? "⚠️ ATTENTION : Transaction récurrente !\\n\\nLa supprimer effacera DÉFINITIVEMENT tout son historique comptable.\\n\\n💡 Conseil : Pour simplement l\'arrêter, annulez et modifiez-la pour lui définir une Date de fin.\\n\\nÊtes-vous vraiment sûr de vouloir supprimer $tName ?" 
                                : "Êtes-vous sûr de vouloir supprimer $tName ?";
                        @endphp

                        <div class="transaction-item">
                            <div class="t-info">
                                <div class="t-date">
                                    <span class="day">{{ $day }}</span>
                                    <span class="month">{{ $month }} {{ $year }}</span>
                                </div>
                                <div class="t-desc">
                                    <h3>
                                        {{ $t->short_name }}
                                        @if($isRecurring)
                                            <span title="Transaction récurrente" style="font-size: 14px; margin-left: 5px; opacity: 0.7;">🔁</span>
                                        @endif
                                    </h3>
                                    <span class="t-cat">{{ $isIncome ? 'Revenu' : 'Dépense' }}</span>
                                </div>
                            </div>

                            <div style="display: flex; align-items: center; gap: 14px;">
                                <span class="t-amount {{ $amountClass }}">
                                    {{ $sign }} {{ number_format($t->amount, 2, ',', ' ') }} €
                                </span>

                                <a href="{{ $editRoute }}" 
                                   style="text-decoration: none; color: #007AFF; font-size: 13px; font-weight: 600;"
                                   @if($isRecurring)
                                       onclick="return confirm('{!! $editMsg !!}')"
                                   @endif
                                >Modifier</a>

                                <form action="{{ $deleteRoute }}" method="POST" onsubmit="return confirm('{!! $deleteMsg !!}');" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: transparent; border: none; color: #E63946; font-weight: 600; cursor: pointer; font-size: 13px; padding: 0;">Supprimer</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p style="padding: 15px; opacity: 0.6;">Aucun mouvement sur ce compte pour le moment.</p>
                @endif

            </div>

        <div style="margin-top: 20px;">
            <a href="{{ route('account.show', $account->id) }}" style="text-decoration: none;">
                <button class="btn-action" style="width: auto; padding: 12px 24px; cursor: pointer;">Retour au compte</button>
            </a>
        </div>

    </div>

@endsection
