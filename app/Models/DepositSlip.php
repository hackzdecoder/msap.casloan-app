<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepositSlip extends Model
{
    use HasFactory;

    protected $fillable = [
        
        'user_id',
        'transaction_code',
        'image',
        'control_number',
        'remarks',
        'deposit_status',
    ];

}
