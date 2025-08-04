<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [

        'client_id',
        'loan_id',
        'application_date',
        'reference_no',
        'loan_amount',
        'date_of_release',
        'date_first_payment',
        'date_end_loan',
        'interest',
        'interest_percentage',
        'penalty_count',
        'loan_status',
        'remarks',
        'total_ammortization',
        'date_payment',
        'every_cutoff',
        'cutoff',
        'first_cutoff_payment',
        'second_cutoff_payment',
        'weekly_cutoff',
        'weekday_cutoff',
        'weekly_cutoff_payment',
        'monthly_cutoff',
        'monthly_cutoff_payment',
        'one_time_cutoff',
        'one_time_cutoff_payment',
        'month',
        'year',
        'updated_by',

    ];

    public function client(){

        return $this->belongsTo(Client::class, 'client_id', 'client_id');

    }

    public function payment(){

        return $this->belongsTo(Payment::class, 'reference_no', 'loan_reference_no');

    }

    public function scopeFindByLoanID($query, $id){

        return $query->where('loan_id', $id);

    }

    public function scopeFindByClientId($query, $id){

        return $query->where('client_id', $id);

    }

    public function scopeFindByReferenceNo($query, $id){

        return $query->where('reference_no', $id);

    }

}
