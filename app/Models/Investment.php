<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Investment extends Model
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
        'invest_status',

    ];

    public function users(){

        return $this->belongsTo(User::class, 'user_id', 'id');

    }
}
