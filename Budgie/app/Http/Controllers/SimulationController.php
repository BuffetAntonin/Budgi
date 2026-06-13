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
        $currentBalance = $account->balance; // Calculé parfaitement par ton modèle jusqu'à aujourd'hui
        $totalCurrent += $currentBalance;

        $futureBalance = $currentBalance;

        $monthlyInterestRate = ($account->interest_rate / 100) / 12;
        $taxMultiplier = 1 - ($account->tax_rate / 100);

        // Création du curseur temporel pour avancer mois par mois dans le futur
        $simulatedDate = clone clone $now;

        for ($i = 0; $i < $monthsDiff; $i++) {
            $simulatedDate->modify('+1 month');
            
            $stepIncome = 0;
            $stepExpense = 0;

            // 1. Évaluation des Revenus pour CE mois précis
            foreach ($account->incomes as $income) {
                $start = new \DateTime($income->start_date);
                $end = $income->end_date ? new \DateTime($income->end_date) : null;

                if ($income->is_recurring) {
                    // Si récurrent : est-il actif ce mois-ci ?
                    if ($start <= $simulatedDate && (!$end || $end >= $simulatedDate)) {
                        $monthsSinceStart = ($start->diff($simulatedDate)->y * 12) + $start->diff($simulatedDate)->m;
                        // Tombe-t-il ce mois-ci selon sa fréquence (ex: tous les 1 mois, 3 mois...) ?
                        if ($income->recurrence_months > 0 && $monthsSinceStart % $income->recurrence_months === 0) {
                            $stepIncome += $income->amount;
                        }
                    }
                } else {
                    // Si ponctuel : a-t-il lieu EXACTEMENT ce mois-ci dans le futur ?
                    if ($start->format('Y-m') === $simulatedDate->format('Y-m')) {
                        $stepIncome += $income->amount;
                    }
                }
            }

            // 2. Évaluation des Dépenses pour CE mois précis
            foreach ($account->expenses as $expense) {
                $start = new \DateTime($expense->start_date);
                $end = $expense->end_date ? new \DateTime($expense->end_date) : null;

                if ($expense->is_recurring) {
                    if ($start <= $simulatedDate && (!$end || $end >= $simulatedDate)) {
                        $monthsSinceStart = ($start->diff($simulatedDate)->y * 12) + $start->diff($simulatedDate)->m;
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

            // 3. Mise à jour du solde AVANT intérêts
            $futureBalance += $stepIncome;
            $futureBalance -= $stepExpense;
            
            // 4. Calcul des intérêts composés (seulement si le solde est positif)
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