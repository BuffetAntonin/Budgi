<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        // On récupère l'objet User complet pour pouvoir utiliser la méthode subscribed()
        $user = Auth::user();
        $userId = $user->id;

        // 1. Tes propres comptes (Toujours accessibles, Premium ou non)
        $myAccounts = Account::where('user_id', $userId)->get();

        // 2. Les comptes partagés AVEC toi (Réservé aux Premium)
        $sharedAccounts = collect(); // On initialise une collection vide par défaut

        // Si l'utilisateur a un abonnement actif (ou est en période de grâce)
        if ($user->subscribed('default')) {
            $sharedAccounts = Account::select('accounts.*', 'users.first_name as owner_first_name', 'users.last_name as owner_last_name')
                ->join('account_shares', 'accounts.id', '=', 'account_shares.account_id')
                ->join('users', 'accounts.user_id', '=', 'users.id') // On relie au propriétaire du compte
                ->where('account_shares.viewer_user_id', $userId)
                ->get();
        }

        // On envoie les deux variables à la vue
        return view('dashboard', compact('myAccounts', 'sharedAccounts'));
    }
}