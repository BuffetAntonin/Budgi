<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $table = 'accounts';
    public $timestamps = false;
    protected $fillable = ['user_id', 'short_name', 'description', 'creation_date', 'interest_rate', 'tax_rate'];

    // Relation vers les revenus
    public function incomes()
    {
        return $this->hasMany(Income::class, 'account_id');
    }

    // Relation vers les dépenses
    public function expenses()
    {
        return $this->hasMany(Expense::class, 'account_id');
    }

    // --- LOGIQUE DU SOLDE ---
    // Cette fonction (Accessor) permet d'appeler $account->balance
    public function getBalanceAttribute()
    {
        $totalIncomes = $this->incomes()->sum('amount');
        $totalExpenses = $this->expenses()->sum('amount');

        return $totalIncomes - $totalExpenses;
    }
}