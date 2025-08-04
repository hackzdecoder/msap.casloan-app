<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'payments_id',        
        'loan_reference_no',
        'invoice_no',
        'date_of_payment',
        'payment_amount',
        'total_ammortization',
        'penalty',
        'mode_payment',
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
    
}
