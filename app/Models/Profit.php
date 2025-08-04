<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profit extends Model
{
    use HasFactory;

    protected $fillable = [

        'transaction_id',
        'user_id',
        'deposit_slip',
        'profit_date',
        'date_of_deposit',
        'time_of_deposit',
        'profit_amount',
        'cashout_date',
        'cashout_amount',
        'cashout_time',
        'date_claim',
        'time_claim',
        'status',
        'quarter',

    ];

    public function user(){

        return $this->belongsTo(User::class, 'user_id', 'id');

    }
}
