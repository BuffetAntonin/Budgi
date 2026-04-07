<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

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
    
}