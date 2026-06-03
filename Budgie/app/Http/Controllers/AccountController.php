<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\AccountShare;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function showAccountHistory($id)
    {
        $account = Account::findOrFail($id);
        
        $incomes = $account->incomes()->get();
        $expenses = $account->expenses()->get();
        $transactions = $incomes->concat($expenses)->sortByDesc('start_date');

        $sharedUsers = $account->sharedUsers()->get();

        return view('account-detail', compact('account', 'transactions', 'sharedUsers'));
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
}