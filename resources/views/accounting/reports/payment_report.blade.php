@extends('layouts.app')

@section('content')
<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class="font-weight-bold"><span class="fas fa-book-open"></span> {{ __('Loans Report') }}</label>
                    </div>
                    <div class="form-group mt-3">
                        <div class="table col-md-11 center table-responsive">
                            <table class="table-borderless col-md-8">
                                <tbody>
                                    <tr>
                                        <td colspan="6" class="text-left"><strong>LOAN DETAILS</strong></td>                                    
                                    </tr>
                                    <tr>
                                        <td colspan="1"><strong>Client Name :</strong></td>
                                        <td colspan="5">{{ $payments[0]->client_name }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="1"><strong>Loan Amount :</strong></td>
                                        <td colspan="5">₱ {{ $payments[0]->loan_amount }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="1"><strong>Released Date :</strong></td>
                                        <td colspan="5">{{ date('F d, Y', strtotime($payments[0]->date_of_release)) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="1"><strong>Terms :</strong></td>
                                        <td colspan="5">
                                            {{ $payments[0]->terms }} Month(s) <br/>

                                            (

                                                <?php

                                                    if ($payments[0]->first_cutoff_payment != null) {

                                                    print 'Every Cut Off Payment';

                                                    } else if ($payments[0]->weekly_cutoff_payment != null) {

                                                        print 'Weekly Cut Off Payment';
    
                                                    } else if ($payments[0]->monthly_cutoff_payment != null) {

                                                        print 'Monthly Cut Off Payment';
    
                                                    } else if ($payments[0]->one_time_cutoff_payment != null) {

                                                        print 'One Time Cut Off Payment';
    
                                                    }
                                                
                                                
                                                ?>

                                            )

                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="1"><strong>Interest :</strong></td>
                                        <td colspan="5">{{ $payments[0]->interest_percentage }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="1"><strong>Principal Interest :</strong></td>
                                        <td colspan="5">₱ {{ $payments[0]->interest }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="1"><strong>Total Ammortization :</strong></td>
                                        <td colspan="5">₱ {{ $payments[0]->loan_amount }}</td>
                                    </tr>                                    
                                </tbody>
                            </table>
                        </div>
                        <div class="table col-md-11 center table-responsive mt-3">
                            <table class="table-bordered col-md-12">
                                <tbody>
                                    <tr>
                                        <td colspan="6" class="text-center"><strong class="">PAYMENTS DETAILS</strong></td>                                    
                                    </tr>
                                    <tr>
                                        <td><strong>Date of Settlement</strong></td>
                                        <td><strong>Payment Amount</strong></td>
                                        <td><strong>Date of Payment</strong></td>
                                        <td><strong>No. days of penalty</strong></td>
                                        <td><strong>Total Penalty Amount</strong></td>
                                    </tr>
                                    @foreach ($payments as $payment)
                                        <?php
                                            if ($payment->date_of_payment == null) {

                                                ?>

                                                <tr>
                                                    <td colspan="5">
                                                        <strong>

                                                        <?php print '<span class="badge badge-danger">Not yet paid</span>'; ?>

                                                        </strong>
                                                    </td>
                                                </tr>
                                                
                                                <?php

                                            } else {

                                                ?>

                                                <tr>
                                                    <td>{{ date('F d,Y', strtotime($payment->mode_payment)) }}</td>                                                    
                                                    <td>₱ {{ $payment->payment_amount }}</td>
                                                    <td>{{ date('F d, Y', strtotime($payment->date_of_payment)) }}</td>
                                                    <td>
                                                        <strong class="text-danger">
                                                        <?php

                                                            if ($payment->date_of_payment > $payment->mode_payment) {

                                                                $date_settlement = new DateTime($payment->mode_payment);
                                                                $date_pay = new DateTime($payment->date_of_payment);
                                                                $interval = $date_settlement->diff($date_pay);
                                                                echo abs($interval->format('%R%a'));

                                                            } else {

                                                                echo 0;
                                                                
                                                            }

                                                        ?>                                                            
                                                        </strong>
                                                    </td>
                                                    <td><strong class="text-danger">₱ {{ $payment->penalty }}</strong></td>
                                                </tr>

                                                <?php

                                            }
                                        ?>                                        
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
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
