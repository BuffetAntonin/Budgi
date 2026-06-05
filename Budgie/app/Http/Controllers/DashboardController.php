<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {

        $userId = Auth::id();

        // 1. Tes propres comptes
        $myAccounts = Account::where('user_id', $userId)->get();

        // 2. Les comptes partagés AVEC toi
        // On fait une jointure avec la table users pour récupérer le prénom et nom du propriétaire
        $sharedAccounts = Account::select('accounts.*', 'users.first_name as owner_first_name', 'users.last_name as owner_last_name')
        ->join('account_shares', 'accounts.id', '=', 'account_shares.account_id')
        ->join('users', 'accounts.user_id', '=', 'users.id') // On relie au propriétaire du compte
        ->where('account_shares.viewer_user_id', $userId)
        ->get();

        // On envoie les deux variables à la vue
        return view('dashboard', compact('myAccounts', 'sharedAccounts'));

    }
}