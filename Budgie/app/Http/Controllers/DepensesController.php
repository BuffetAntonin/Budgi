<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Expense;
use Illuminate\Http\Request;

class DepensesController extends Controller
{
    public function create(Request $request)
    {
        $comptes = Account::where('user_id', auth()->id())->get();
        $selectedAccountId = $request->query('account_id');
        return view('depenses.create', compact('comptes', 'selectedAccountId'));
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
        $user = auth()->user();

        // 1. Compter uniquement les dépenses pour le compte spécifique en cours d'utilisation
        $expensesCount = Expense::where('account_id', $request->compte_id)->count();

        // 2. Vérification : Non-premium et déjà 7 dépenses ou plus sur CE compte
        if (!$user->subscribed('default') && $expensesCount >= 7) {
            return redirect()->route('account.show', $request->compte_id)
                ->withErrors(['error' => 'Vous avez atteint la limite de 7 dépenses sur ce compte. Passez Premium pour en ajouter en illimité !']);
        }

        $isRecurring = $request->type === 'recurrent';

        $recurrenceMonths = null;
        if ($isRecurring && $request->frequence_valeur) {
            $valeur = (int) $request->frequence_valeur;
            $recurrenceMonths = match($request->frequence_unite) {
                'semaine' => intval($valeur / 4) ?: 1,
                'annee'   => $valeur * 12,
                default   => $valeur,
            };
        }

        Expense::create([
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
            ->with('success', 'Dépense ajoutée avec succès.');
    }

    public function edit($id)
    {
        $expense = Expense::findOrFail($id);

        // Vérifier que l'utilisateur est bien le propriétaire du compte lié
        if ($expense->account->user_id !== auth()->id()) {
            return back()->with('error', 'Vous n\'avez pas les droits pour modifier cette dépense.');
        }

        return view('depenses.edit', compact('expense'));
    }

    public function update(Request $request, $id)
    {
        $expense = Expense::findOrFail($id);

        if ($expense->account->user_id !== auth()->id()) {
            return back()->with('error', 'Vous n\'avez pas les droits pour modifier cette dépense.');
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

        $expense->update([
            'short_name'        => $request->nom,
            'description'       => $request->description,
            'amount'            => $request->montant,
            'is_recurring'      => $isRecurring,
            'recurrence_months' => $recurrenceMonths,
            'start_date'        => $request->date_reception,
            'end_date'          => $request->date_fin,
        ]);

        return redirect()->route('account.show', $expense->account_id)
            ->with('success', 'Dépense modifiée avec succès.');
    }

    public function destroy($id)
    {
        $expense = Expense::findOrFail($id);

        if ($expense->account->user_id !== auth()->id()) {
            return back()->with('error', 'Vous n\'avez pas les droits pour supprimer cette dépense.');
        }

        $accountId = $expense->account_id;
        $expense->delete();

        return redirect()->route('account.show', $accountId)
            ->with('success', 'Dépense supprimée avec succès.');
    }
}
