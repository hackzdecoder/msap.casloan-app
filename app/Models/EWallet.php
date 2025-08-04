<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EWallet extends Model
{
    use HasFactory;

    protected $fillable = [

        'user_id',
        'ewallet_amount',
        'profit_date',

    ];
    
}
