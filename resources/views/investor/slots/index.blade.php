@extends('layouts.app', ['class' => 'bg-default'])

@section('content')

<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class="font-weight-bold">{{ __('Investments') }}</label>
                    </div>
                    {{--
                        <div class="form-group mr-3 mt-5">
                            <div class="col-12 text-right">
                                <a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addSlot">Add New Slot</a>
                            </div>                        
                        </div>
                    --}}
                    <div class="col-md-12 mt-5">
                        <div class="col-md-12 mb-3">
                            <strong>Total Invesments: 
                                <?php

                                    if (auth()->user()->investor_type == 1) {

                                        $amount = App\Models\Investment::where('user_id', auth()->user()->id)->where('invest_status', 1)->sum('slot_amount');

                                        print number_format($amount, 2, '.', ',');

                                    } elseif (auth()->user()->investor_type == 2) {

                                        $amount = App\Models\Investment::where('user_id', auth()->user()->id)->where('invest_status', 1)->sum('investment_amount');

                                        print number_format($amount, 2, '.', ',');

                                    } 
                                    
                                ?>
                            </strong>
                        </div>
                        <div class="table align-items-center table-responsive">
                            <table class="dataTable-investor-slot table-bordered col-md-12">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Effective Date</th>
                                        <th>Email</th>
                                        <th>Investment Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody class="text-left text-default"></tbody>
                                <tfoot>
                                    <tr>
                                        <th>#</th>
                                        <th>Effective Date</th>
                                        <th>Email</th>
                                        <th>Investment Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </tfoot>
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


