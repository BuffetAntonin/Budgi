<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model {
    protected $table = 'expenses';
    public $timestamps = false;

    protected $fillable = [
        'account_id', 'short_name', 'description',
        'amount', 'is_recurring', 'recurrence_months',
        'start_date', 'end_date',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}