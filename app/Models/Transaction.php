<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'user_id',
        'transfer_type',
        'transfer_name',
        'account_number',
        'account_name',
        'control_no',
        'gcash_no',
        'valid_id',
        'remarks',
    ];

}
