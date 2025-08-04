<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubBankTransfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'sub_bank_transfer_id',
        'sub_user_id',
        'sub_transfer_type',
        'sub_transfer_name',
        'sub_account_number',
        'sub_account_name',
        'status',
    ];
    
}
