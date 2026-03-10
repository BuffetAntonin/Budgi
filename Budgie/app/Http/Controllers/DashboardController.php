<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        // On récupère tous les comptes appartenant à l'utilisateur 1
        $accounts = Account::where('user_id', 1)->get();

        // On envoie la variable $accounts à la vue
        return view('dashboard', compact('accounts'));
    }
}