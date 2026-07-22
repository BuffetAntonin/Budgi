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

        $user = auth()->user();

        // 1. Compter uniquement les revenus pour le compte spécifique en cours d'utilisation
        $incomesCount = Income::where('account_id', $request->compte_id)->count();

        // 2. Vérification : Non-premium et déjà 7 revenus ou plus sur CE compte
        if (!$user->subscribed('default') && $incomesCount >= 2) {
            return redirect()->route('account.show', $request->compte_id)
                ->withErrors(['error' => 'Vous avez atteint la limite de 2 revenus sur ce compte. Passez Premium pour en ajouter en illimité !']);
        }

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

    public function edit($id)
    {
        $income = Income::findOrFail($id);

        // Vérifier que l'utilisateur est bien le propriétaire du compte lié
        if ($income->account->user_id !== auth()->id()) {
            return back()->with('error', 'Vous n\'avez pas les droits pour modifier ce revenu.');
        }

        return view('revenus.edit', compact('income'));
    }

    public function update(Request $request, $id)
    {
        $income = Income::findOrFail($id);

        if ($income->account->user_id !== auth()->id()) {
            return back()->with('error', 'Vous n\'avez pas les droits pour modifier ce revenu.');
        }

        $request->validate([
            'nom'            => 'required|string|max:100',
            'montant'        => 'required|numeric|min:0',
            'date_reception' => 'required|date',
            'type'           => 'required|in:ponctuel,recurrent',
        ]);

        $isRecurring = $request->type === 'recurrent';

        $recurrenceMonths = null;
        if ($isRecurring && $request->frequence_valeur) {
            $recurrenceMonths = (int) $request->frequence_valeur;
        }

        $income->update([
            'short_name'        => $request->nom,
            'description'       => $request->description,
            'amount'            => $request->montant,
            'is_recurring'      => $isRecurring,
            'recurrence_months' => $recurrenceMonths,
            'start_date'        => $request->date_reception,
            'end_date'          => $request->date_fin,
        ]);

        return redirect()->route('account.show', $income->account_id)
            ->with('success', 'Revenu modifié avec succès.');
    }

    public function destroy($id)
    {
        $income = Income::findOrFail($id);

        if ($income->account->user_id !== auth()->id()) {
            return back()->with('error', 'Vous n\'avez pas les droits pour supprimer ce revenu.');
        }

        $accountId = $income->account_id;
        $income->delete();

        return redirect()->route('account.show', $accountId)
            ->with('success', 'Revenu supprimé avec succès.');
    }
}
