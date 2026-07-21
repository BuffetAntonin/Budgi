@extends('layouts.app')

@section('title', 'Modifier le Revenu')

@section('styles')
:root { --budgie-blue: #1565C0; }

.page-content {
    display: flex;
    align-items: flex-start;
    justify-content: center;
    padding: 3rem 1.5rem;
    min-height: calc(100vh - 56px);
}

.form-card {
    background: #fff;
    border: 1px solid #E0E0E0;
    border-top: 4px solid var(--budgie-blue);
    border-radius: 0 0 8px 8px;
    padding: 2rem 2.5rem 2.5rem;
    max-width: 640px;
    width: 100%;
}

.form-card-title {
    font-size: 1.375rem;
    font-weight: 700;
    color: #1F2937;
    margin-bottom: 0.25rem;
}

.form-card-subtitle {
    font-size: 13px;
    color: #9CA3AF;
    margin-bottom: 0;
}

.form-header {
    border-bottom: 1px solid #E0E0E0;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
}

.form-group {
    margin-bottom: 1rem;
}

.form-row {
    display: flex;
    gap: 1rem;
}

.form-row .form-group { flex: 1; }
.form-row .form-group.small { flex: 0 0 180px; }

.form-label-budgie {
    font-size: 12px;
    font-weight: 700;
    color: #374151;
    margin-bottom: 0.375rem;
    display: block;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.form-control-budgie,
.form-select-budgie {
    border: 1px solid #D1D5DB;
    border-radius: 6px;
    font-size: 14px;
    color: #1F2937;
    padding: 0.55rem 0.875rem;
    background: #fff;
    width: 100%;
    outline: none;
    box-sizing: border-box;
    transition: border-color 0.15s, box-shadow 0.15s;
    font-family: inherit;
}

.form-control-budgie::placeholder { color: #9CA3AF; }

.form-control-budgie:focus,
.form-select-budgie:focus {
    border-color: var(--budgie-blue);
    box-shadow: 0 0 0 3px rgba(21,101,192,0.12);
}

.input-currency { position: relative; }
.input-currency input { padding-right: 2.25rem; }
.input-currency-symbol {
    position: absolute;
    right: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    font-size: 14px;
    color: #6B7280;
    pointer-events: none;
}

.compte-display {
    font-size: 14px;
    font-weight: 600;
    color: #1F2937;
    margin: 6px 0 0;
}

.compte-display span {
    color: #9CA3AF;
    font-size: 13px;
}

.freq-box {
    border: 1px solid #E0E0E0;
    border-radius: 8px;
    background: #FAFAFA;
    padding: 1.25rem 1.5rem 1.5rem;
    margin-bottom: 1.5rem;
}

.freq-box-title {
    font-size: 12px;
    font-weight: 700;
    color: var(--budgie-blue);
    margin-bottom: 1rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 0.75rem;
    border-top: 1px solid #E0E0E0;
    padding-top: 1.5rem;
}

.btn-annuler {
    background: #fff;
    border: 1px solid #D1D5DB;
    border-radius: 6px;
    color: #374151;
    font-size: 14px;
    font-weight: 500;
    padding: 0.6rem 1.5rem;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

.btn-annuler:hover { background: #F9FAFB; }

.btn-submit {
    background: var(--budgie-blue);
    border: none;
    border-radius: 6px;
    color: #fff;
    font-size: 14px;
    font-weight: 600;
    padding: 0.6rem 1.75rem;
    cursor: pointer;
    transition: background 0.15s;
    font-family: inherit;
}

.btn-submit:hover { background: #1251A0; }

.alert-error {
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #B91C1C;
    border-radius: 6px;
    padding: 0.75rem 1rem;
    margin-bottom: 1rem;
    font-size: 13px;
}

.repeat-row { display: flex; gap: 0.5rem; align-items: center; }
.repeat-row input { width: 80px; flex-shrink: 0; }
.repeat-row select { flex: 1; }
@endsection

@section('content')
<div class="page-content">
    <div class="form-card">

        <div class="form-header">
            <h1 class="form-card-title">Modifier le Revenu</h1>
            <p class="form-card-subtitle">{{ $income->short_name }}</p>
        </div>

        @if ($errors->any())
            <div class="alert-error">
                <ul style="margin:0; padding-left:1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('revenus.update', $income->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group" style="flex:2;">
                    <label class="form-label-budgie">Nom court</label>
                    <input type="text"
                           name="nom"
                           class="form-control-budgie"
                           placeholder="Ex : Salaire Alternance, Vente Vinted…"
                           value="{{ old('nom', $income->short_name) }}"
                           required>
                </div>
                <div class="form-group small">
                    <label class="form-label-budgie">Montant</label>
                    <div class="input-currency">
                        <input type="number"
                               name="montant"
                               class="form-control-budgie"
                               placeholder="0.00"
                               step="0.01"
                               min="0"
                               value="{{ old('montant', $income->amount) }}"
                               required>
                        <span class="input-currency-symbol">€</span>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label-budgie">Compte</label>
                <p class="compte-display">{{ $income->account->short_name }} <span>🔒</span></p>
            </div>

            <div class="form-group">
                <label class="form-label-budgie">Description (Optionnel)</label>
                <textarea name="description"
                          class="form-control-budgie"
                          rows="3"
                          placeholder="Détails du revenu…"
                          style="resize:vertical;">{{ old('description', $income->description) }}</textarea>
            </div>

            <div class="freq-box">
                <div class="freq-box-title">Fréquence &amp; Durée</div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label-budgie">Type</label>
                        <select name="type" id="typeSelect" class="form-control-budgie form-select-budgie">
                            <option value="ponctuel" {{ old('type', $income->is_recurring ? 'recurrent' : 'ponctuel') == 'ponctuel' ? 'selected' : '' }}>Ponctuel (Une fois)</option>
                            <option value="recurrent" {{ old('type', $income->is_recurring ? 'recurrent' : 'ponctuel') == 'recurrent' ? 'selected' : '' }}>Récurrent</option>
                        </select>
                    </div>

                    <div class="form-group" id="repeatField" style="display:none;">
                        <label class="form-label-budgie">Répéter tous les (mois)</label>
                        <div class="repeat-row">
                            <input type="number"
                                   name="frequence_valeur"
                                   class="form-control-budgie"
                                   value="{{ old('frequence_valeur', $income->recurrence_months ?? 1) }}"
                                   min="1">
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label-budgie">Date de réception</label>
                        <input type="date"
                               name="date_reception"
                               class="form-control-budgie"
                               value="{{ old('date_reception', $income->start_date) }}"
                               required>
                    </div>

                    <div class="form-group" id="dateFinField" style="display:none;">
                        <label class="form-label-budgie">Date de fin</label>
                        <input type="date"
                               name="date_fin"
                               class="form-control-budgie"
                               value="{{ old('date_fin', $income->end_date) }}">
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('account.manage', $income->account_id) }}" class="btn-annuler">Annuler</a>
                <button type="submit" class="btn-submit">Enregistrer les modifications</button>
            </div>

        </form>
    </div>
</div>

<script>
    function toggleRecurrence() {
        var recurring = document.getElementById('typeSelect').value === 'recurrent';
        document.getElementById('repeatField').style.display = recurring ? 'flex' : 'none';
        document.getElementById('dateFinField').style.display = recurring ? 'block' : 'none';
    }
    document.getElementById('typeSelect').addEventListener('change', toggleRecurrence);
    toggleRecurrence();
</script>
@endsection
