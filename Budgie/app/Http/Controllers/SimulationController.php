<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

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

            $monthlyInterestRate = ($account->interest_rate / 100) / 12;
            $taxMultiplier = 1 - ($account->tax_rate / 100);

            // Correction de la double frappe "clone clone"
            $simulatedDate = clone $now;

            for ($i = 0; $i < $monthsDiff; $i++) {
                $simulatedDate->modify('+1 month');
                
                // 1. On met à jour le Ym de la simulation À CHAQUE MOIS de la boucle
                $simYm = (int)$simulatedDate->format('Ym'); // Ex: 202608, puis 202609...
                
                $stepIncome = 0;
                $stepExpense = 0;

                // --- ÉVALUATION DES REVENUS ---
                foreach ($account->incomes as $income) {
                    $start = new \DateTime($income->start_date);
                    $end = $income->end_date ? new \DateTime($income->end_date) : null;

                    // 2. On calcule les Ym de la transaction ICI
                    $startYm = (int)$start->format('Ym');
                    $endYm = $end ? (int)$end->format('Ym') : null;

                    if ($income->is_recurring) {
                        // Utilisation des Ym pour la vérification
                        if ($startYm <= $simYm && (!$endYm || $endYm >= $simYm)) {
                            
                            $startTotalMonths = ((int)$start->format('Y') * 12) + (int)$start->format('m');
                            $simTotalMonths = ((int)$simulatedDate->format('Y') * 12) + (int)$simulatedDate->format('m');

                            $monthsSinceStart = $simTotalMonths - $startTotalMonths;
                            
                            if ($income->recurrence_months > 0 && $monthsSinceStart % $income->recurrence_months === 0) {
                                $stepIncome += $income->amount;
                            }
                        }
                    } else {
                        if ($start->format('Y-m') === $simulatedDate->format('Y-m')) {
                            $stepIncome += $income->amount;
                        }
                    }
                }

                // --- ÉVALUATION DES DÉPENSES ---
                foreach ($account->expenses as $expense) {
                    $start = new \DateTime($expense->start_date);
                    $end = $expense->end_date ? new \DateTime($expense->end_date) : null;

                    // 3. Pareil pour les dépenses, on calcule les Ym ICI
                    $startYm = (int)$start->format('Ym');
                    $endYm = $end ? (int)$end->format('Ym') : null;

                    if ($expense->is_recurring) {
                        // Utilisation des Ym pour la vérification
                        if ($startYm <= $simYm && (!$endYm || $endYm >= $simYm)) {
                            
                            $startTotalMonths = ((int)$start->format('Y') * 12) + (int)$start->format('m');
                            $simTotalMonths = ((int)$simulatedDate->format('Y') * 12) + (int)$simulatedDate->format('m');

                            $monthsSinceStart = $simTotalMonths - $startTotalMonths;
                            
                            if ($expense->recurrence_months > 0 && $monthsSinceStart % $expense->recurrence_months === 0) {
                                $stepExpense += $expense->amount;
                            }
                        }
                    } else {
                        if ($start->format('Y-m') === $simulatedDate->format('Y-m')) {
                            $stepExpense += $expense->amount;
                        }
                    }
                }

                $futureBalance += $stepIncome;
                $futureBalance -= $stepExpense;
                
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