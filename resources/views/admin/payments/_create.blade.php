@extends('layouts.app', ['class' => 'bg-default'])

@section('content')

<?php

    $date_now = date('2021-10-15');

    $cutoff_date = App\Models\Loan::where('client_id', $payment_details->client_id)->first();

    $weekly = date('Y-m-d', strtotime($cutoff_date->weekly_cutoff_payment . '+ 1 week'));
    $monthly = date('Y-m-d', strtotime($cutoff_date->monthly_cutoff_payment . '+ 1 month'));
    $onetime = date('Y-m-d', strtotime($cutoff_date->one_time_cutoff_payment . '+ 1 month'));

    $insurance = 0;

    $existing_payment = App\Models\Payment::where('client_id', $cutoff_date->client_id)->where('penalty_status', 1)->sum('cutoff_payment');  

    function generateID($length = 12) {

        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
        $charactersLength = strlen($characters);
        $randomID = '';

        for ($i = 0; $i < $length; $i++) {
            $randomID .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomID;

    }

    if ($cutoff_date->first_cutoff_payment > $cutoff_date->second_cutoff_payment) {

        $date_today = new DateTime($date_now);
        
        $due_date = new DateTime($cutoff_date->second_cutoff_payment);

        $difference = $date_today->diff($due_date);

        $total_penalty = $difference->format("%a");

        // if($date_now > $cutoff_date->first_cutoff_payment) {

        //     $penalty = App\Models\Payment::create([
        //         'client_id'         =>  $cutoff_date->client_id,
        //         'payments_id'       =>  md5(generateID()),
        //         'loan_reference_no' =>  $cutoff_date->reference_no,
        //         'invoice_no'        =>  null,
        //         'date_of_payment'   =>  null,
        //         'due_date'          =>  $cutoff_date->second_cutoff_payment,
        //         'cutoff_payment'    =>  $cutoff_date->cutoff,
        //         'payment_amount'    =>  null,
        //         'penalty'           =>  number_format($total_penalty * $cutoff_date->penalty_count, 2, '.', ''),
        //         'days_penalty'      =>  $total_penalty,
        //         'remaining_principal' => number_format($cutoff_date->cutoff + ($total_penalty * $cutoff_date->penalty_count), 2, '.', ''),
        //         'penalty_status'    =>  1,
        //         'created_by'        =>  null
        //     ]);

        //     $cutoff_date->second_cutoff_payment = date('Y-m-d', strtotime($cutoff_date->second_cutoff_payment . '+ 1 month'));
        //     $cutoff_date->save();
    
        // }

    } else if ($cutoff_date->second_cutoff_payment > $cutoff_date->first_cutoff_payment) {

        $date_today = new DateTime($date_now);
        
        $due_date = new DateTime($cutoff_date->first_cutoff_payment);

        $difference = $date_today->diff($due_date);

        $total_penalty = $difference->format("%a");

        // if($date_now > $cutoff_date->second_cutoff_payment) {

        //     $penalty = App\Models\Payment::create([
        //         'client_id'         =>  $cutoff_date->client_id,
        //         'payments_id'       =>  md5(generateID()),
        //         'loan_reference_no' =>  $cutoff_date->reference_no,
        //         'invoice_no'        =>  null,
        //         'date_of_payment'   =>  null,
        //         'due_date'          =>  $cutoff_date->first_cutoff_payment,
        //         'cutoff_payment'    =>  $cutoff_date->cutoff,
        //         'payment_amount'    =>  null,
        //         'penalty'           =>  number_format($total_penalty * $cutoff_date->penalty_count, 2, '.', ''),
        //         'days_penalty'      =>  $total_penalty,
        //         'remaining_principal' => number_format($cutoff_date->cutoff + ($total_penalty * $cutoff_date->penalty_count), 2, '.', ''),
        //         'penalty_status'    =>  1,
        //         'created_by'        =>  null
        //     ]);

        //     $cutoff_date->first_cutoff_payment = date('Y-m-d', strtotime($cutoff_date->first_cutoff_payment . '+ 1 month'));
        //     $cutoff_date->save();
            
        // }

    } else if($cutoff_date->weekly_cutoff_payment > $weekly){

        if($date_now > $weekly){

            // $cutoff_date->weekly_cutoff_payment = date('Y-m-d', strtotime($cutoff_date->weekly_cutoff_payment . '+ 1 week'));
            // $cutoff_date->save();
            
        }

    } else if($cutoff_date->monthly_cutoff_payment > $monthly){

        if($date_now > $monthly){

            // $cutoff_date->monthly_cutoff_payment = date('Y-m-d', strtotime($cutoff_date->monthly_cutoff_payment . '+ 1 month'));
            // $cutoff_date->save();
            
        }

    } else if($cutoff_date->one_time_cutoff_payment > $onetime){

        if($date_now > $onetime){

            // $cutoff_date->one_time_cutoff_payment = date('Y-m-d', strtotime($cutoff_date->one_time_cutoff_payment . '+ 1 month'));
            // $cutoff_date->save();
            
        }

    }

?>

<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class="font-weight-bold"><span class="fas fa-file-alt"></span> {{ __('New Payment') }}</label>
                    </div>
                    <div class="card-body">
                        <form id="payment-create">
                            <div class="row col-md-12">
                                <div class="form-group col-md-6">
                                    <div class="row">                                        
                                        <div class="col-md-12">
                                            <label class="control-label text-sm">Reference No.</label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2"></label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" name="refno" value="{{ $cutoff_date->reference_no }}" class="form-control text-sm refno" id="refno" readOnly/>
                                                <input type="text" name="client_id" value="{{ $cutoff_date->client_id }}" class="form-control text-sm client_id" id="client_id" hidden/>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mt-3">
                                            <label class="control-label text-sm">Client Name</label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2"></label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" name="client_name" value="{{ $payment_details->client_name }}" class="form-control text-sm bg-transparent client_name" id="client_name" readOnly/>                                        
                                            </div>
                                        </div>
                                        @if($cutoff_date->first_cutoff_payment != null && $cutoff_date->second_cutoff_payment != null)
                                            <div class="col-md-12 mt-3">
                                                <label class="control-label text-sm">Cutoff Payment </label>
                                                <label class="error text-danger font-weight-bold text-sm ml-2"></label>                                                
                                                <div class="input-group input-group-sm">
                                                    <input type="text" name="fcp" value="Every Cutoff Payment" class="form-control text-sm fcp bg-transparent" id="fcp" readOnly/>
                                                </div>
                                            </div>
                                        @elseif($cutoff_date->weekly_cutoff_payment != null)
                                        <div class="col-md-6 mt-3">
                                            <label class="control-label text-sm">Weekly Cutoff Payment </label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2"></label>                                                
                                            <div class="input-group input-group-sm">
                                                <input type="text" name="wcp" value="Weekly Payment" class="form-control text-sm wcp bg-transparent" id="wcp" readOnly/>
                                            </div>
                                        </div>
                                        @elseif($cutoff_date->monthly_cutoff_payment != null)
                                        <div class="col-md-6 mt-3">
                                            <label class="control-label text-sm">Monthly Cutoff Payment </label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2"></label>                                                
                                            <div class="input-group input-group-sm">
                                                <input type="text" name="mcp" value="Monthly Payment" class="form-control text-sm mcp bg-transparent" id="mcp" readOnly/>
                                            </div>
                                        </div>
                                        @elseif($cutoff_date->one_time_cutoff_payment != null)
                                        <div class="col-md-6 mt-3">
                                            <label class="control-label text-sm">One Time Payment </label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2"></label>                                                
                                            <div class="input-group input-group-sm">
                                                <input type="text" name="otcp" value="One Time Payment"  class="form-control text-sm otcp bg-transparent" id="otcp" readOnly/>
                                            </div>
                                        </div>
                                        @endif
                                        <div class="col-md-12 mt-3">
                                            <label class="control-label text-sm">Invoice No. </label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2" for="invoice_no"></label>                                                
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="invoice_no" class="form-control text-sm" id="invoice_no" placeHolder="0"/>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mt-3">
                                            <label class="control-label text-sm">Amount to Pay </label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2" for="amount_to_pay"></label>                                                
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="amount_to_pay" class="form-control text-sm" id="amount_to_pay" placeHolder="0.00"/>
                                            </div>
                                        </div>                                        
                                        <div class="col-md-12 mt-3">
                                            <table class="table-borderless table-sm col-md-12 mb-3">
                                                <tr>
                                                    <td><strong>Total Payments</strong></td>
                                                    <td>:</td>
                                                    <td>₱ {{ number_format(0, 2, '.', ',') }}</td>
                                                </tr>                                               
                                                <tr>
                                                    <td><strong>Remaining Balance</strong></td>
                                                    <td>:</td>
                                                    <td>
                                                        <?php

                                                            $remaining_balance = '₱ ' . number_format(abs(App\Models\Payment::where('client_id', $cutoff_date->client_id)->sum('payment_amount') - $cutoff_date->loan_amount), 2, '.', ',');

                                                            print $remaining_balance;
                                                        
                                                        ?>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group col-md-6 bg-light rounded-bottom rounded-top">
                                    <div class="col-md-12 mt-3">
                                        <h4>Payment Details</h4>
                                    </div>
                                    <hr class="my-3"/>
                                    <table class="table-borderless table-sm col-md-12 text-sm">
                                        <tr>
                                            <td><strong>Loan Amortization</strong></td>
                                            <td>:</td>
                                            <td>₱ {{ number_format($cutoff_date->loan_amount, 2, '.', ',') }}</td>
                                            <td hidden><input type="text" value="{{ $cutoff_date->loan_amount }}" name="loan_amount" id="loan_amount"/></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Insurance</strong></td>
                                            <td>:</td>
                                            <td>₱ {{ number_format(0, 2, '.', ',') }}</td>
                                        </tr>
                                        @if($cutoff_date->first_cutoff_payment != null && $cutoff_date->second_cutoff_payment != null)
                                        <tr>
                                            <td><strong>Due Date</strong></td>
                                            <td>:</td>
                                            @if($date_now <= $cutoff_date->second_cutoff_payment)

                                                <td>{{ date('F d, Y', strtotime($cutoff_date->first_cutoff_payment)) }}</td>
                                                <td><input type="text" value="{{ $cutoff_date->first_cutoff_payment }}" name="first_cutoff_payment" hidden/></td>

                                            @elseif($date_now <= $cutoff_date->first_cutoff_payment)

                                                <td>{{ date('F d, Y', strtotime($cutoff_date->second_cutoff_payment)) }}</td>
                                                <td><input type="text" value="{{ $cutoff_date->second_cutoff_payment }}" name="second_cutoff_payment" hidden/></td>

                                            @endif
                                        </tr>
                                        @elseif($cutoff_date->weekly_cutoff_payment != null)
                                        <tr>
                                            <td><strong>Cutoff Payment</strong></td>
                                            <td>:</td>
                                            <td>Weekly Payment</td>
                                        </tr>
                                        @elseif($cutoff_date->monthly_cutoff_payment != null)
                                        <tr>
                                            <td><strong>Cutoff Payment</strong></td>
                                            <td>:</td>
                                            <td>Monthly Payment</td>
                                        </tr>One Time Payment
                                        @elseif($cutoff_date->one_time_cutoff_payment != null)
                                        <tr>
                                            <td><strong>Cutoff Payment</strong></td>
                                            <td>:</td>
                                            <td>One Time Payment</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td><strong>Days of Penalty</strong></td>
                                            <td>:</td>
                                            <td class="text-danger">
                                                <?php

                                                    if ($cutoff_date->first_cutoff_payment != null) {

                                                        if ($cutoff_date->first_cutoff_payment > $cutoff_date->second_cutoff_payment) {
                                                            
                                                            if($date_now > $cutoff_date->second_cutoff_payment){

                                                                $date_today = new DateTime($date_now);
    
                                                                $due_date = new DateTime($cutoff_date->second_cutoff_payment);
    
                                                                $difference = $date_today->diff($due_date);
    
                                                                $days = $difference->format("%a day(s)");
    
                                                                print $days;
    
                                                            } else {
    
                                                                print '0 day(s)';
    
                                                            }

                                                        } else if ($cutoff_date->second_cutoff_payment > $cutoff_date->first_cutoff_payment) {

                                                            if($date_now > $cutoff_date->first_cutoff_payment){

                                                                $date_today = new DateTime($date_now);
    
                                                                $due_date = new DateTime($cutoff_date->first_cutoff_payment);
    
                                                                $difference = $date_today->diff($due_date);
    
                                                                $days = $difference->format("%a day(s)");
    
                                                                print $days;
    
                                                            } else {
    
                                                                print '0 day(s)';
    
                                                            }

                                                        }

                                                    }
                                                
                                                ?>
                                            </td>
                                            <td hidden>
                                                <?php

                                                    if ($total_penalty == null) {

                                                        ?>
                                                            <input type="text" value="{{ number_format(0, 2, '.', '') }}" name="days_of_penalty" id="days_of_penalty"/>
                                                        <?php
                                                        
                                                    } else {

                                                        ?>
                                                            <input type="text" value="{{ $total_penalty }}" name="days_of_penalty" id="days_of_penalty"/>
                                                        <?php

                                                    }
                                                
                                                ?>                                                
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Total Penalty</strong></td>
                                            <td>:</td>
                                            <td class="text-danger">
                                                <?php

                                                    $remaining_penalty = App\Models\Payment::where('client_id', $cutoff_date->client_id)->where('penalty_status', 1)->sum('penalty');

                                                    if ($cutoff_date->first_cutoff_payment != null || $cutoff_date->second_cutoff_payment != null) {

                                                        if ($cutoff_date->first_cutoff_payment > $cutoff_date->second_cutoff_payment) {

                                                            if($date_now > $cutoff_date->second_cutoff_payment){

                                                                $date_today = new DateTime($date_now);
    
                                                                $due_date = new DateTime($cutoff_date->second_cutoff_payment);
    
                                                                $difference = $date_today->diff($due_date);
    
                                                                $total_penalty = $difference->format("%a");
    
                                                                print '₱ ' . number_format($remaining_penalty + ($total_penalty * $cutoff_date->penalty_count), 2, '.', ',');
    
                                                            } else {
    
                                                                print '₱ ' . number_format(0, 2, '.', ',');
    
                                                            }

                                                        } else if ($cutoff_date->second_cutoff_payment > $cutoff_date->first_cutoff_payment) {

                                                            if($date_now > $cutoff_date->first_cutoff_payment){

                                                                $date_today = new DateTime($date_now);
    
                                                                $due_date = new DateTime($cutoff_date->first_cutoff_payment);
    
                                                                $difference = $date_today->diff($due_date);
    
                                                                $total_penalty = $difference->format("%a");
    
                                                                print '₱ ' . number_format($remaining_penalty + ($total_penalty * $cutoff_date->penalty_count), 2, '.', ',');
    
                                                            } else {
    
                                                                print '₱ ' . number_format(0, 2, '.', ',');
    
                                                            }

                                                        }

                                                    }
                                                
                                                ?>
                                            </td>
                                            <td hidden><input type="text" value="{{ number_format($remaining_penalty + ($total_penalty * $cutoff_date->penalty_count), 2, '.', '') }}" name="total_penalty" id="total_penalty"/></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Cutoff Payment</strong></td>
                                            <td>:</td>
                                            <td>₱ {{ number_format($cutoff_date->cutoff + $existing_payment, 2, '.', ',') }}</td>
                                            <td hidden><input type="text" value="{{ $cutoff_date->cutoff }}" name="cutoff_amount" id="cutoff_amount"/></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Total Delayed</strong></td>
                                            <td>:</td>
                                            <td class="text-danger">
                                                <?php

                                                    $delayed_payment = App\Models\Payment::where('client_id', $cutoff_date->client_id)->where('penalty_status', 1)->sum('days_penalty');

                                                    if ($delayed_payment == null) {

                                                        print '0 day(s)';

                                                    } else {

                                                        if ($total_penalty == null) {

                                                            print "0 day(s)";

                                                        } else {

                                                            print $delayed_payment + $total_penalty . ' day(s)';

                                                        }

                                                    }                                              
                                                
                                                ?>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-muted"><hr class="my-1"/></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Total Amount</strong></td>
                                            <td>:</td>
                                            <td>
                                                <?php

                                                    if ($total_penalty == null) {

                                                        print '₱ ' . number_format($cutoff_date->cutoff + ($existing_payment + ($remaining_penalty + ($total_penalty * $cutoff_date->penalty_count))), 2, '.', ',');

                                                    } else {

                                                        print '₱ ' . number_format($cutoff_date->cutoff + ($existing_payment + ($remaining_penalty + ($total_penalty * $cutoff_date->penalty_count))), 2, '.', ',');

                                                    }
                                                
                                                ?>
                                            </td>
                                        </tr>
                                        
                                    </table>   
                                    <div class="row mb-4 mt-5">
                                        <div class="col-md-6">
                                            <div class="input-group input-group-sm">
                                                <button type="submit" class="btn btn-primary col-md-12" id="btn-pay"><i class="fas fa-money-bill-wave"></i> Submit</button>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group input-group-sm">
                                                <a href="#transactions" class="btn btn-secondary col-md-12"><i class="fas fa-file-alt"></i> View Transactions</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-md-12" id="transactions">
                                <h3>Transactions</h3>
                                <hr class="py-0"/>
                                <div class="table table-responsive">
                                    <table class="table-bordered col-md-12">
                                        <tr>
                                            <td>Amount Paid</td>
                                            <td>Date of Payment</td>
                                            <td>Due Date</td>
                                            <td>Penalty</td>
                                            <td>No. of Days</td>
                                            <td>Remaining Principal</td>
                                            <td>Total Amount</td>
                                        </tr>
                                        <?php
                                        
                                            $transactions = App\Models\Payment::where('client_id', $cutoff_date->client_id)->get();

                                            foreach($transactions as $lists) {

                                                ?>
                                                    <tr>
                                                        <td>
                                                            <?php

                                                                if ($lists->penalty_status == 1) {

                                                                    ?>
                                                                        <span class="badge badge-danger">Not yet paid</span>
                                                                    <?php
                                                                    
                                                                } else {

                                                                    print $lists->payment_amount;

                                                                }

                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?php

                                                                if ($lists->penalty_status == 1) {

                                                                    ?>
                                                                        <span class="badge badge-danger">Not yet paid</span>
                                                                    <?php
                                                                    
                                                                } else {

                                                                    print $lists->date_of_payment;

                                                                }

                                                            ?>
                                                        </td>
                                                        <td>{{ $lists->due_date }}</td>
                                                        <td>{{ $lists->penalty }}</td>
                                                        <td>{{ $lists->days_penalty }}</td>
                                                        <td>{{ $lists->cutoff_payment }}</td>
                                                        <td>{{ number_format($lists->cutoff_payment + $lists->penalty, 2, '.', ',') }}</td>
                                                    </tr>
                                                <?php

                                            }                                        
                                        
                                        ?>
                                    </table>
                                </div>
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

