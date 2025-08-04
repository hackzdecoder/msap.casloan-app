<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [

        'client_id',
        'client_name',
        'client_contact_no',
        'client_address',
        'client_work',
        'type_of_loan',
        'terms',
        'requirements',
        'application_loan_status',
        'created_by',
        'updated_by',

    ];

    public function loan(){

        return $this->belongsTo(Loan::class, 'client_id', 'client_id');

    }
    
}
