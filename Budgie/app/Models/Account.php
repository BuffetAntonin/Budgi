<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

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
}