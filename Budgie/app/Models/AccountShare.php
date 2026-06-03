<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountShare extends Model
{
    // On précise le nom exact de la table
    protected $table = 'account_shares';

    // On désactive les timestamps s'ils ne sont pas dans ta table
    public $timestamps = false; 

    // On autorise l'insertion sur ces colonnes
    protected $fillable = [
        'account_id', 
        'viewer_user_id', 
        'permission_level'
    ];
}