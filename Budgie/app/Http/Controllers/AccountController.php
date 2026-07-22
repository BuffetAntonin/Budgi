<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\AccountShare;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AccountController extends Controller
{

    // Définition de la limite gratuite
    private const FREE_ACCOUNT_LIMIT = 2; 

    /**
     * Vérifie si ce compte spécifique est verrouillé car l'utilisateur 
     * a dépassé sa limite gratuite.
     */
    private function isAccountLockedForFreeUser($account)
    {
        $user = Auth::user();
        
        // Si Premium, aucun compte n'est verrouillé
        if ($user->subscribed('default')) {
            return false;
        }

        // Si ce n'est pas son compte (compte partagé), on laisse passer 
        // (la sécurité des comptes partagés se gère séparément)
        if ($account->user_id !== $user->id) {
            return false;
        }

        // On récupère les IDs des premiers comptes autorisés (triés par date de création)
        $allowedAccountIds = Account::where('user_id', $user->id)
                                    ->orderBy('id', 'asc') 
                                    ->limit(self::FREE_ACCOUNT_LIMIT)
                                    ->pluck('id')
                                    ->toArray();

        // Si l'ID du compte actuel n'est pas dans les autorisés, il est verrouillé
        return !in_array($account->id, $allowedAccountIds);
    }

    public function showAccountHistory($id)
    {
        $account = Account::findOrFail($id);
        $userId = Auth::id();

        // 1. Vérifier si l'utilisateur connecté est le propriétaire
        $isOwner = $account->user_id === $userId;

        // 2. Vérifier si le compte a été partagé avec cet utilisateur
        $isShared = AccountShare::where('account_id', $id)
                        ->where('viewer_user_id', $userId)
                        ->exists();

        // 3. Bloquer l'accès si ni propriétaire ni invité
        if (!$isOwner && !$isShared) {
            // On redirige vers une route sûre (comme le dashboard) au lieu de back() 
            // au cas où l'utilisateur a tapé l'URL directement dans un nouvel onglet.
            return redirect('/')->with('error', 'Vous n\'avez pas l\'autorisation de voir ce compte.');
        }

        if ($isOwner && $this->isAccountLockedForFreeUser($account)) {
            return redirect()->route('dashboard')->with('error', 'Ce compte est verrouillé. Passez Premium pour débloquer vos comptes supplémentaires.');
        }
        
        $incomes = $account->incomes()->get();
        $expenses = $account->expenses()->get();
        $allBaseTransactions = $incomes->concat($expenses);
        // $toDate = Aujourd'hui
        // $fromDate = Le 1er jour du mois, il y a 3 mois
        $toDate = Carbon::now();
        $fromDate = Carbon::now()->subMonths(3)->startOfMonth(); 

        $transactions = $this->generateVirtualTransactions($allBaseTransactions, $fromDate, $toDate)
                             ->sortByDesc('start_date')
                             ->values();
        $sharedUsers = $account->sharedUsers()->get();

        return view('account-detail', compact('account', 'transactions', 'sharedUsers'));
    }

    /**
     * Génère les occurrences visuelles des transactions dans une fenêtre de temps donnée
     */
    private function generateVirtualTransactions($baseTransactions, Carbon $fromDate, Carbon $toDate)
    {
        $generated = collect();

        foreach ($baseTransactions as $t) {
            $startDate = Carbon::parse($t->start_date);

            // Cas 1 : Transaction ponctuelle
            if (!$t->is_recurring) {
                // On l'ajoute uniquement si elle est dans nos 3 derniers mois
                if ($startDate->between($fromDate, $toDate)) {
                    $generated->push($t);
                }
                continue; // On passe à la transaction suivante
            }

            // Cas 2 : Transaction récurrente
            $currentDate = $startDate->copy();
            $endDate = $t->end_date ? Carbon::parse($t->end_date) : null;
            $monthsInterval = $t->recurrence_months ?: 1;

            // Étape A : Avancer la date jusqu'à ce qu'elle rentre dans notre fenêtre des 3 derniers mois
            while ($currentDate->lt($fromDate)) {
                $currentDate->addMonthsNoOverflow($monthsInterval);
            }

            // Étape B : Générer les occurrences tant qu'on ne dépasse pas aujourd'hui (ou la date de fin)
            while ($currentDate->lte($toDate)) {
                // Si la transaction a une date de fin absolue en base de données et qu'on la dépasse, on stop
                if ($endDate && $currentDate->gt($endDate)) {
                    break;
                }

                // On clone l'objet pour injecter la nouvelle date calculée
                $occurrence = clone $t; 
                $occurrence->start_date = $currentDate->toDateString(); 
                
                $generated->push($occurrence);

                // On prépare l'occurrence du mois suivant
                $currentDate->addMonthsNoOverflow($monthsInterval);
            }
        }

        return $generated;
    }

    public function manageTransactions($id)
    {
        $account = Account::findOrFail($id);

        // Vérifier que l'utilisateur est bien le propriétaire
        if ($account->user_id !== Auth::id()) {
            return back()->with('error', 'Vous n\'avez pas les droits pour gérer ce compte.');
        }

        if ($this->isAccountLockedForFreeUser($account)) {
            return redirect()->route('dashboard')->with('error', 'Ce compte est verrouillé. Passez Premium pour débloquer vos comptes supplémentaires.');
        }

        $incomes = $account->incomes()->get();
        $expenses = $account->expenses()->get();
        $transactions = $incomes->concat($expenses)->sortByDesc('start_date');

        return view('transactions-manage', compact('account', 'transactions'));
    }

    public function shareAccount(Request $request, $id)
    {
        // 1. On valide que l'email a été soumis et qu'il existe dans la table users
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'permission_level' => 'required|string'
        ]);

        // 2. On récupère l'utilisateur correspondant à l'email
        $userToAdd = User::where('email', $request->email)->first();

        // 3. On vérifie que le compte n'est pas déjà partagé avec cette personne
        $alreadyShared = AccountShare::where('account_id', $id)
                                    ->where('viewer_user_id', $userToAdd->id)
                                    ->exists();

        if (!$alreadyShared) {
            // 4. On insère dans la base de données
            AccountShare::create([
                'account_id' => $id,
                'viewer_user_id' => $userToAdd->id,
                'permission_level' => $request->permission_level // ex: 'read', 'edit'
            ]);
            
            return back()->with('success', 'Le compte a été partagé avec succès.');
        }

        return back()->with('error', 'Ce compte est déjà partagé avec cet utilisateur.');
    }
    public function removeShare($accountId, $userId)
    {
        // 1. On récupère le compte
        $account = Account::findOrFail($accountId);

        // 2. Sécurité : On vérifie que l'utilisateur connecté est bien le PROPRIÉTAIRE du compte
        if ($account->user_id !== Auth::id()) {
            return back()->with('error', 'Vous n\'avez pas les droits pour faire cela.');
        }

        // 3. On supprime l'accès dans la base de données
        AccountShare::where('account_id', $accountId)
                    ->where('viewer_user_id', $userId)
                    ->delete();

        return back()->with('success', 'L\'accès a été retiré à cet utilisateur.');
    }

    public function edit($id)
    {
        $account = Account::findOrFail($id);
        
        // Vérifier que l'utilisateur est bien le propriétaire
        if ($account->user_id !== Auth::id()) {
            return back()->with('error', 'Vous n\'avez pas les droits pour modifier ce compte.');
        }
        
        return view('account-edit', compact('account'));
    }

    public function update(Request $request, $id)
    {
        $account = Account::findOrFail($id);
        
        // Vérifier que l'utilisateur est bien le propriétaire
        if ($account->user_id !== Auth::id()) {
            return back()->with('error', 'Vous n\'avez pas les droits pour modifier ce compte.');
        }
        
        $request->validate([
            'short_name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'interest_rate' => 'required|numeric|min:0|max:100',
            'tax_rate' => 'required|numeric|min:0|max:100',
        ]);
        
        $account->update([
            'short_name' => $request->short_name,
            'description' => $request->description,
            'interest_rate' => $request->interest_rate,
            'tax_rate' => $request->tax_rate,
        ]);
        
        return redirect()->route('account.show', $id)->with('success', 'Compte modifié avec succès.');
    }

    public function destroy($id)
    {
        $account = Account::findOrFail($id);
        
        // Vérifier que l'utilisateur est bien le propriétaire
        if ($account->user_id !== Auth::id()) {
            return back()->with('error', 'Vous n\'avez pas les droits pour supprimer ce compte.');
        }
        
        // Supprimer tous les partages associés
        AccountShare::where('account_id', $id)->delete();
        
        // Supprimer le compte
        $account->delete();
        
        return redirect()->route('dashboard')->with('success', 'Compte supprimé avec succès.');
    }
}