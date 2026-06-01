@extends('layouts.app')

@section('title', 'Dépenses')

@section('styles')
.page-content {
    max-width: 1100px;
    margin: 0 auto;
    padding: 2.5rem 1.5rem;
}

.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.5rem;
    flex-wrap: wrap;
    gap: 1rem;
}
.page-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1F2937;
    margin: 0;
}

.toolbar {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
}
.filter-wrap {
    position: relative;
    display: inline-flex;
    align-items: center;
}
.filter-input {
    border: 1px solid #D1D5DB;
    border-radius: 6px;
    font-size: 14px;
    color: #1F2937;
    padding: 0.5rem 4.5rem 0.5rem 0.875rem;
    min-width: 300px;
    outline: none;
    background: #fff;
    transition: border-color 0.15s;
}
.filter-input::placeholder { color: #9CA3AF; }
.filter-input:focus {
    border-color: var(--budgie-blue);
    box-shadow: 0 0 0 3px rgba(21,101,192,0.12);
}
.btn-filter {
    position: absolute;
    right: 0.75rem;
    background: none;
    border: none;
    font-size: 14px;
    font-weight: 600;
    color: var(--budgie-blue);
    cursor: pointer;
    padding: 0;
}
.btn-new-depense {
    background: var(--budgie-blue);
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    color: #fff;
    padding: 0.5rem 1.25rem;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    transition: background 0.15s;
}
.btn-new-depense:hover { background: #1251A0; color: #fff; }

.table-card {
    background: #fff;
    border: 1px solid #E0E0E0;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0,0,0,.06);
    overflow: hidden;
}
.depenses-table {
    width: 100%;
    border-collapse: collapse;
}
.depenses-table thead tr {
    background: #F9FAFB;
    border-bottom: 1px solid #E0E0E0;
}
.depenses-table thead th {
    font-size: 12px;
    font-weight: 700;
    color: #6B7280;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    padding: 0.875rem 1rem;
    text-align: left;
    white-space: nowrap;
}
.depenses-table tbody tr { border-bottom: 1px solid #F3F4F6; }
.depenses-table tbody tr:last-child { border-bottom: none; }
.depenses-table tbody tr:hover { background: #F9FAFB; }
.depenses-table td {
    font-size: 14px;
    color: #374151;
    padding: 0.875rem 1rem;
    vertical-align: middle;
}

.col-date { color: #6B7280; font-size: 13px; white-space: nowrap; }
.col-nom { font-weight: 600; color: #1F2937; }
.col-desc { color: #6B7280; max-width: 280px; }
.col-montant { font-weight: 700; text-align: right; color: var(--budgie-red); white-space: nowrap; }
.col-actions { text-align: right; white-space: nowrap; }

.compte-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
    padding: 0.2rem 0.6rem;
    white-space: nowrap;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}
.compte-badge-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    flex-shrink: 0;
}
.badge-courant { background: #EFF6FF; color: #1D4ED8; }
.badge-courant .compte-badge-dot { background: #1D4ED8; }
.badge-epargne { background: #F5F3FF; color: #6D28D9; }
.badge-epargne .compte-badge-dot { background: #6D28D9; }
.badge-carte { background: #F0FDF4; color: #065F46; }
.badge-carte .compte-badge-dot { background: #065F46; }

.btn-action {
    border: 1px solid #E5E7EB;
    border-radius: 5px;
    background: #fff;
    color: #6B7280;
    font-size: 13px;
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    text-decoration: none;
    margin-left: 4px;
}
.btn-action:hover { background: #F3F4F6; color: #374151; }
.btn-action-delete:hover { background: #FEF2F2; color: var(--budgie-red); border-color: #FECACA; }

.empty-state {
    text-align: center;
    padding: 3rem 1rem;
    color: #9CA3AF;
    font-size: 15px;
}
@endsection

@section('content')
<div class="page-content">

    <div class="page-header">
        <h1 class="page-title">Liste des Dépenses</h1>

        <form method="GET" action="{{ route('depenses.index') }}" class="toolbar">
            <div class="filter-wrap">
                <input type="text"
                       name="q"
                       class="filter-input"
                       placeholder="Filtrer par nom ou description…"
                       value="{{ request('q') }}">
                <button type="submit" class="btn-filter">Filtrer</button>
            </div>
            <a href="{{ route('depenses.create') }}" class="btn-new-depense">
                + Nouvelle Dépense
            </a>
        </form>
    </div>

    @if (session('success'))
        <div class="alert alert-success py-2 mb-3" style="font-size:.85rem; border-radius:8px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-card">
        <table class="depenses-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Nom Court</th>
                    <th>Description</th>
                    <th>Compte</th>
                    <th style="text-align:right;">Montant</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($depenses as $depense)
                    <tr>
                        <td class="col-date">
                            {{ \Carbon\Carbon::parse($depense->date_debut)->format('d/m/Y') }}
                        </td>
                        <td class="col-nom">{{ $depense->nom }}</td>
                        <td class="col-desc">{{ $depense->description ?? '—' }}</td>
                        <td>
                            @php
                                $type = $depense->compte->type ?? '';
                                $badgeClass = match($type) {
                                    'epargne' => 'badge-epargne',
                                    'carte'   => 'badge-carte',
                                    default   => 'badge-courant',
                                };
                            @endphp
                            <span class="compte-badge {{ $badgeClass }}">
                                <span class="compte-badge-dot"></span>
                                {{ $depense->compte->nom ?? '—' }}
                            </span>
                        </td>
                        <td class="col-montant">
                            - {{ number_format($depense->montant, 2, ',', ' ') }} €
                        </td>
                        <td class="col-actions">
                            <a href="{{ route('depenses.edit', $depense) }}"
                               class="btn-action"
                               title="Modifier">✎</a>

                            <form action="{{ route('depenses.destroy', $depense) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Supprimer cette dépense ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-action-delete" title="Supprimer">✕</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            Aucune dépense enregistrée pour le moment.<br>
                            <a href="{{ route('depenses.create') }}" class="btn-new-depense mt-3 d-inline-flex">
                                + Ajouter une dépense
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($depenses->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $depenses->links() }}
        </div>
    @endif

</div>
@endsection