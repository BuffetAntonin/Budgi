<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $table = 'accounts';
    public $timestamps = false;
    protected $fillable = ['user_id', 'short_name', 'description', 'creation_date', 'interest_rate', 'tax_rate'];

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
        $totalIncomes = $this->incomes()->sum('amount');
        $totalExpenses = $this->expenses()->sum('amount');

        return $totalIncomes - $totalExpenses;
    }

    public function sharedUsers()
    {
        return $this->belongsToMany(User::class, 'account_shares', 'account_id', 'viewer_user_id');
    }
}