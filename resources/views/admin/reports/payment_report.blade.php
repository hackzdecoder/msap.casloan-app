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
                    <div class="col-md-12 mt-3">
                        <div class="form-group col-md-12 table-responsive">
                            <div class="col-md-12">
                                <table class="table table-flush col-md-9">
                                    <tr>
                                        <td>Client Name</td>
                                        <td>:</td>
                                        <td>{{ $payments->client_name }}</td>
                                    </tr>
                                    <tr>
                                        <td>Loan Amount</td>
                                        <td>:</td>
                                        <td>&#8369 {{ number_format($payments->loan_amount, 2, '.', ',') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Terms</td>
                                        <td>:</td>
                                        <td>{{ $payments->terms }} month(s)</td>
                                    </tr>
                                    <tr>
                                        <td>Total Remaining</td>
                                        <td>:</td>
                                        <td>{{ $payments->loan_amount }}</td>
                                    </tr>
                                    <tr>
                                        <td>Interest Percentage</td>
                                        <td>:</td>
                                        <td> {{ $payments->interest_percentage }}</td>
                                    </tr>
                                    <tr>
                                        <td>Interest Amount</td>
                                        <td>:</td>
                                        <td>&#8369 {{ number_format($payments->interest, 2, '.', ',') }}</td>
                                    </tr>
                                </table>
                                <hr/>
                            </div>                            
                            <div class="col-md-12">
                                <table class="table table-bordered col-md-12">
                                    <tr>
                                        <td>Total Payment</td>
                                        <td>Remaining</td>
                                        <td>{{ $payments->client_name }}</td>
                                    </tr>
                                </table>
                            </div>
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
