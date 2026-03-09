<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    // La méthode 'show' prend l'ID du compte dans l'URL
    public function show($id)
    {
        // 1. On récupère le compte grâce à son ID (findOrFail renvoie une erreur 404 si l'ID n'existe pas)
        $account = Account::findOrFail($id);

        // 2. On récupère les revenus et les dépenses liés à ce compte
        $incomes = $account->incomes()->get();
        $expenses = $account->expenses()->get();

        // 3. On fusionne les deux listes pour créer un historique unique, 
        // et on les trie par date de la plus récente à la plus ancienne
        $transactions = $incomes->concat($expenses)->sortByDesc('start_date');

        // 4. On envoie tout ça à notre vue
        return view('account-detail', compact('account', 'transactions'));
    }
}