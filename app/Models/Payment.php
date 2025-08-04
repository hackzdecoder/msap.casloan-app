<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'payments_id',        
        'loan_reference_no',
        'invoice_no',
        'principal',
        'due_date',
        'date_of_payment',
        'days_penalty',
        'penalty',
        'payment_amount',
        'remaining_balance',
        'created_by',
    ];

    public function client(){

        return $this->belongsTo(Client::class, 'client_id', 'client_id');

    }

    public function loan(){

        return $this->belongsTo(Loan::class, 'loan_reference_no', 'reference_no');

    }

    public function scopeFindByReferenceNo($query, $id){

        return $query->where('loan_reference_no', $id);

    }

    // public function client(){

    //     return $this->belongsTo(Loan::class, 'payments_id', 'client_id');

    // }
    
}
