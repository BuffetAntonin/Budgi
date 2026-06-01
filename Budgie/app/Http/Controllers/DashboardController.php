<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {

        //dump(session()->all());
        // On récupère tous les comptes appartenant à l'utilisateur 1
        $accounts = Account::where('user_id', auth()->id())->get();
        
        // On envoie la variable $accounts à la vue
        return view('dashboard', compact('accounts'));
    }
}