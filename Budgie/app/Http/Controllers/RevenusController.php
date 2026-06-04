<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Income;
use Illuminate\Http\Request;

class RevenusController extends Controller
{
    public function create(Request $request)
    {
        $comptes = Account::where('user_id', auth()->id())->get();
        $selectedAccountId = $request->query('account_id');
        return view('revenus.create', compact('comptes', 'selectedAccountId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'            => 'required|string|max:100',
            'montant'        => 'required|numeric|min:0',
            'compte_id'      => 'required|exists:accounts,id',
            'date_reception' => 'required|date',
            'type'           => 'required|in:ponctuel,recurrent',
        ]);

        $isRecurring = $request->type === 'recurrent';

        // Convertir la fréquence en mois
        $recurrenceMonths = null;
        if ($isRecurring && $request->frequence_valeur) {
            $valeur = (int) $request->frequence_valeur;
            $recurrenceMonths = match($request->frequence_unite) {
                'semaine' => intval($valeur / 4) ?: 1,
                'annee'   => $valeur * 12,
                default   => $valeur,
            };
        }

        Income::create([
            'account_id'        => $request->compte_id,
            'short_name'        => $request->nom,
            'description'       => $request->description,
            'amount'            => $request->montant,
            'is_recurring'      => $isRecurring,
            'recurrence_months' => $recurrenceMonths,
            'start_date'        => $request->date_reception,
            'end_date'          => $request->date_fin,
        ]);

        return redirect()->route('account.show', $request->compte_id)
            ->with('success', 'Revenu ajouté avec succès.');
    }
}
