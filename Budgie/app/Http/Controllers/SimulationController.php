<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
// On a supprimé le "use Carbon\Carbon;" !

class SimulationController extends Controller
{
    public function index(Request $request)
    {
        $targetDateStr = $request->input('target_date', '2030-12');
        
        $targetDate = new \DateTime($targetDateStr . '-01');
        $now = new \DateTime();

        $interval = $now->diff($targetDate);

        $monthsDiff = ($interval->y * 12) + $interval->m;

        if ($interval->invert == 1) {
            $monthsDiff = 0; 
        }

        $accounts = Account::with(['incomes', 'expenses'])
                   ->where('user_id', auth()->id())
                   ->get();
        
        $totalCurrent = 0;
        $totalFuture = 0;

        foreach ($accounts as $account) {
            $currentBalance = $account->balance;
            $totalCurrent += $currentBalance;

            $futureBalance = $currentBalance;

            $monthlyIncome = $account->monthly_income ?? 0;
            $monthlyExpense = $account->monthly_expense ?? 0;

            $monthlyInterestRate = ($account->interest_rate / 100) / 12;
            $taxMultiplier = 1 - ($account->tax_rate / 100);

            for ($i = 0; $i < $monthsDiff; $i++) {
                $futureBalance += $monthlyIncome;
                $futureBalance -= $monthlyExpense;
                
                if ($monthlyInterestRate > 0 && $futureBalance > 0) {
                    $interest = $futureBalance * $monthlyInterestRate;
                    $netInterest = $interest * $taxMultiplier;
                    $futureBalance += $netInterest;
                }
            }

            $account->future_balance = $futureBalance;
            $totalFuture += $futureBalance;
        }

        $delta = $totalFuture - $totalCurrent;

        return view('simulation', compact('accounts', 'totalCurrent', 'totalFuture', 'delta', 'targetDateStr'));
    }
}