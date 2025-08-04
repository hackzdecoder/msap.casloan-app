<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slot extends Model
{
    use HasFactory;

    protected $fillable = [

        'user_id',
        'slot_id',
        'investor_code',
        'address',
        'slot_amount',
        'investment_amount',
        'date_registration',
        'terms',
        'date_of_start_contract',
        'end_of_contract',
        'account_status',

    ];

    public function users(){

        return $this->belongsTo(User::class, 'user_id', 'id');

    }

}
