@extends('layouts.app', ['class' => 'bg-default'])

@section('content')

<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class="font-weight-bold"><span class="fas fa-file-alt"></span> {{ __('New Payment') }}</label>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="payment-create">
                            @csrf
                            <div class="col-md-12 table table-responsive">
                                <input type="date" value="{{ date('Y-m-d') }}" class="form-control form-control-sm" name="date_today" id="date_today" hidden/>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <table class="table-borderless table-md">
                                            <tr>
                                                <td class="font-weight-900">Client Name : </td>
                                                <td>{{ $client_details->client_name }}</td>
                                                <input type="text" value="{{ $payment_details->client_id }}" name="client_id" id="client_id" hidden/>
                                            </tr>
                                            <tr>
                                                <td class="font-weight-900">Reference No. : </td>
                                                <td>{{ $payment_details->reference_no }}</td>
                                                <input type="text" value="{{ $payment_details->reference_no }}" name="ref_no" id="ref_no" hidden/>
                                            </tr>
                                            <tr>
                                                <td class="font-weight-900">Mode of Payment. : </td>
                                                @if($payment_details->first_cutoff_payment != null || $payment_details->second_cutoff_payment != null)
                                                    <td>Every Cutoff Payment</td>
                                                @elseif($payment_details->weekly_cutoff_payment != null)
                                                    <td>Weekly Payment</td>
                                                @elseif($payment_details->monthly_cutoff_payment != null)
                                                    <td>Monthly Payment</td>
                                                @elseif($payment_details->one_time_cutoff_payment != null)
                                                    <td>One Time Payment</td>
                                                @endif
                                            </tr>
                                            <tr>
                                                <td class="font-weight-900">Terms : </td>
                                                <td>{{ $client_details->terms }} Month(s)</td>
                                            </tr>
                                            <tr>
                                                <td class="font-weight-900">Release Date : </td>
                                                <td>{{ date('F d, Y', strtotime($payment_details->date_of_release)) }}</td>
                                            </tr>
                                            <tr>
                                                <td class="font-weight-900">Maturity Date : </td>
                                                <td>{{ date('F d, Y', strtotime($payment_details->date_end_loan)) }}</td>
                                            </tr>
                                            <tr>
                                                <td class="font-weight-900">Status : </td>
                                                @if($payment_details->loan_status == 1)
                                                    <td><span class="badge badge-info">On Going</span></td>
                                                @elseif($payment_details->loan_status == 2)
                                                    <td><span class="badge badge-success">Matured</span></td>
                                                @endif
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            
                                            <div class="mt-2 col-md-6">
                                                <span class="font-weight-900 text-sm">Principal Amount</span>
                                                <input type="text" name="principal" id="principal" class="form-control form-control-sm bg-transparent" value="{{ number_format(abs($payment_details->cutoff), 2, '.', '') }}" readOnly/>
                                            </div>
                                            <div class="mt-2 col-md-6">
                                                <span class="font-weight-900 text-sm">Remaining Principal</span>
                                                <input type="text" name="remaining_principal" id="remaining_principal" class="form-control form-control-sm bg-transparent" value="{{ number_format(abs($remaining_principal), 2, '.', '') }}" readOnly/>
                                            </div>
                                            <div class="mt-2 col-md-12">
                                                <span class="font-weight-900 text-sm">Cutoff</span>
                                                <input type="number" name="cutoff_count" value="<?php print $payment_details->every_cutoff ?>" id="cutoff_count" class="form-control form-control-sm bg-transparent" min="0" readOnly/>
                                            </div>                                            
                                            <div class="mt-2 col-md-6">
                                                <span class="font-weight-900 text-sm">Penalty</span>
                                                <input type="text" name="penalty" id="penalty" class="form-control form-control-sm bg-transparent" placeHolder="0.00" readOnly/>
                                            </div>
                                            <div class="mt-2 col-md-6">
                                                <span class="font-weight-900 text-sm">Days Penalty</span>
                                                <input type="text" name="days_delayed" id="days_delayed" class="form-control form-control-sm bg-transparent" placeHolder="0" readOnly/>                                                
                                            </div>
                                            <div class="mt-2 col-md-6">
                                                <span class="font-weight-900 text-sm">Due Date</span>
                                                @if($payment_details->second_cutoff_payment > $payment_details->first_cutoff_payment)
                                                    <input type="date" value="{{ $payment_details->first_cutoff_payment }}" name="due_date" id="due_date" class="form-control form-control-sm bg-transparent" readOnly/>
                                                @elseif($payment_details->first_cutoff_payment > $payment_details->second_cutoff_payment)
                                                    <input type="date" value="{{ $payment_details->second_cutoff_payment }}" name="due_date" id="due_date" class="form-control form-control-sm bg-transparent" readOnly/>
                                                @endif
                                            </div>
                                            <div class="mt-2 col-md-6">
                                                <span class="font-weight-900 text-sm">Date Payment</span>
                                                <input type="date" value="{{ $payment_details->date_payment }}" class="form-control form-control-sm" name="date_payment" id="date_payment" />
                                                <small class="text-danger">
                                                    Last Paid :
                                                    <?php
                                                        
                                                        if ($last_paid != null) {

                                                            print date('F d, Y', strtotime($last_paid));

                                                        } else {

                                                            print "Not yet paid";

                                                        }
                                                    
                                                    ?>
                                                </small>
                                                <input type="date" value="{{ $payment_details->date_payment }}" name="last_paid" id="last_paid" class="form-control form-control-sm bg-transparent" hidden/>
                                            </div>
                                            <div class="mt-2 col-md-12">
                                                <span class="font-weight-900 text-sm">Add Payment</span>
                                                <label class="error text-danger font-weight-bold text-sm ml-2" for="amount_to_pay"></label> 
                                                <input type="text" name="add_payment" id="add_payment" class="form-control form-control-sm" placeHolder="0.00"/>
                                            </div>
                                            <div class="mt-2 col-md-12">
                                                <span class="font-weight-900 text-sm">Invoice No. </span>
                                                <label class="error text-danger font-weight-bold text-sm ml-2" for="invoice_no"></label> 
                                                <input type="text" name="invoice_no" id="invoice_no" class="form-control form-control-sm" placeHolder="0000"/>
                                            </div>
                                            <div class="mt-2 col-md-12">
                                                <span class="font-weight-900 text-sm">Amount to Pay</span>
                                                <input type="text" name="amount_to_pay" id="amount_to_pay" class="form-control form-control-sm bg-transparent" placeHolder="0.00" readOnly/>
                                            </div>
                                            <div class="mt-2 col-md-12">
                                                <span class="font-weight-900 text-sm">Remaining Balance</span>
                                                <input type="text" name="remaining_balance" id="remaining_balance" class="form-control form-control-sm bg-transparent" placeHolder="0.00" readOnly/>
                                            </div>                                            
                                        </div>
                                        <div class="row float-right mt-3">
                                            <div class="form-group col-md-12">
                                                <button type="submit" class="btn btn-primary">Submit</button>
                                            </div>
                                        </div>                                        
                                    </div>
                                </div>
                            </div>
                            <hr class="my-1"/>
                            <div class=" table table-responsive">
                                <div class="text-left mt-3">
                                    <label class="font-weight-900">Transactions</label>
                                </div>
                                <table class="table-bordered table-sm col-md-12">
                                    <tr>                                        
                                        <td>Date Paid</td>
                                        <td>Due Date</td>
                                        <td>Invoice #</td>
                                        <td># of Delayed</td>
                                        <td>Principal</td>
                                        <td>Penalty</td>
                                        <td>Total Payment</td>
                                        <td>Remaining Principal</td>                                        
                                    </tr>
                                    @foreach($transaction_details as $details)
                                        <tr>                                        
                                            <td>{{ $details->date_of_payment }}</td>
                                            <td>{{ $details->due_date }}</td>
                                            <td>{{ $details->invoice_no }}</td>
                                            <td>{{ $details->days_penalty }}</td>
                                            <td>&#8369 {{ number_format($details->cutoff_payment - $details->remaining_principal, 2, '.', ',') }}</td>
                                            <td>&#8369 {{ number_format($details->penalty, 2, '.', ',') }}</td>
                                            @if($details->date_of_payment == null)
                                                <td>&#8369 {{ number_format(abs(0), 2, '.', ',') }}</td>
                                            @else
                                                <td>&#8369 {{ number_format(abs(($details->payment_amount)), 2, '.', ',') }}</td>
                                            @endif
                                            <td>&#8369 {{ number_format(abs($details->remaining_principal), 2, '.', ',') }}</td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="6"></td>                                        
                                        <td class="font-weight-900">Total Payments: </td>
                                        <td class="font-weight-900">&#8369 {{ number_format(0, 2, '.', ',') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer">
                        <div class="row align-items-center">
                            <div class="col-xl-12 text-sm">
                                <div class="copyright text-center text-muted" style="margin-top: -12px">
                                    &copy; {{ now()->year }} <a href="#" class="font-weight-bold" target="_blank">CAS Loan & Financial Support Services</a>
                                    <a hidden href="#" class="font-weight-bold" target="_blank">Team</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div hidden="true" class="separator separator-bottom separator-skew zindex-100">
        <svg x="0" y="0" viewBox="0 0 2560 100" preserveAspectRatio="none" version="1.1" xmlns="http://www.w3.org/2000/svg">
            <polygon class="fill-default" points="2560 0 2560 100 0 100"></polygon>
        </svg>
    </div>
</div>
@endsection

