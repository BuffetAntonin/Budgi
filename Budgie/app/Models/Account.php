<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $table = 'accounts';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'short_name',
        'description',
        'creation_date',
        'interest_rate',
        'tax_rate',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function incomes()
    {
        return $this->hasMany(Income::class, 'account_id');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class, 'account_id');
    }

    public function getBalanceAttribute()
    {
        $balance = 0;
        $now = new \DateTime(); // La date d'aujourd'hui

        // 1. CALCUL DES REVENUS PASSÉS JUSQU'À AUJOURD'HUI
        foreach ($this->incomes as $income) {
            $startDate = new \DateTime($income->start_date);
            $endDate = $income->end_date ? new \DateTime($income->end_date) : null;

            // Si le revenu n'a pas encore commencé (ex: commence le mois prochain), on l'ignore
            if ($startDate > $now) {
                continue;
            }

            // On arrête de compter soit aujourd'hui, soit à la date de fin du revenu s'il est terminé
            $calcEndDate = ($endDate && $endDate < $now) ? $endDate : $now;

            if ($income->is_recurring) {
                // Calcul du nombre de mois écoulés depuis le début
                $interval = $startDate->diff($calcEndDate);
                $monthsActive = ($interval->y * 12) + $interval->m;
                
                if ($income->recurrence_months > 0) {
                    // On calcule combien de fois le revenu est tombé
                    // (+1 pour inclure le tout premier versement à la start_date)
                    $occurrences = floor($monthsActive / $income->recurrence_months) + 1;
                    $balance += ($income->amount * $occurrences);
                }
            } else {
                // Si c'est un revenu ponctuel (une seule fois), on l'ajoute simplement
                $balance += $income->amount;
            }
        }

        // 2. CALCUL DES DÉPENSES PASSÉES JUSQU'À AUJOURD'HUI
        foreach ($this->expenses as $expense) {
            $startDate = new \DateTime($expense->start_date);
            $endDate = $expense->end_date ? new \DateTime($expense->end_date) : null;

            if ($startDate > $now) {
                continue;
            }

            $calcEndDate = ($endDate && $endDate < $now) ? $endDate : $now;

            if ($expense->is_recurring) {
                $interval = $startDate->diff($calcEndDate);
                $monthsActive = ($interval->y * 12) + $interval->m;
                
                if ($expense->recurrence_months > 0) {
                    $occurrences = floor($monthsActive / $expense->recurrence_months) + 1;
                    $balance -= ($expense->amount * $occurrences);
                }
            } else {
                $balance -= $expense->amount;
            }
        }

        return $balance;
    }

    public function sharedUsers()
    {
        return $this->belongsToMany(User::class, 'account_shares', 'account_id', 'viewer_user_id');
    }
    
}