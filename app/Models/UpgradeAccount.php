<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpgradeAccount extends Model
{
    use HasFactory;

    protected $fillable = [

        'user_id',
        'slot_id',
        'investor_code',
        'slot_amount',
        'investment_amount',
        'effective_date',
        'date_requested',
        'upgrade_status',

    ];
}
