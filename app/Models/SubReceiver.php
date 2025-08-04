<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubReceiver extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'sub_receiver_name',
        'sub_contact_no',
        'sub_address',
        'sub_valid_id',
        'status',
    ];
}
