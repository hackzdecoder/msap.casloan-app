<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penalty extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'payments_id',        
        'loan_reference_no',
        'cutoff_payment',
        'penalty',
        'status',
    ];

}
