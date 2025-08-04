<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankTransfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bank_transfer_id',
        'transfer_type',
        'transfer_name',
        'account_number',
        'account_name',
        'valid_id',
    ];

    public function user(){

        return $this->belongsTo(User::class, 'id', 'user_id');

    }

    public function depositSlips(){

        return $this->hasMany(DepositSlip::class, 'user_id', 'user_id');

    }

    // public function deposit_slip(){

    //     return $this->belongsTo(DepositSlip::class, 'user_id', 'user_id');

    // }

    // public function e_wallet(){

    //     return $this->belongsTo(EWallet::class, 'user_id', 'user_id');

    // }
}
