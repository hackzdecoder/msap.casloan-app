@extends('layouts.app', ['class' => 'bg-default'])

@section('content')

<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class="font-weight-bold"><span class="fas fa-money-bill-wave"></span> {{ __('Payments') }}</label>
                    </div>
                    <div class="form-group mr-4 mt-5">
                        {{--
                            <div class="col-12 text-right">
                                <a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#create_payment" data-backdrop="static" data-keyboard="false">Add Payment</a>
                            </div>
                        --}}
                    </div>
                    <div class="table align-items-center table-responsive">
                        <table class="dataTable-admin-payments table-bordered col-md-12">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Reference No.</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Processed By</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-left text-default"></tbody>
                            <tfoot>
                                <tr>
                                    <th>#</th>
                                    <th>Reference No.</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Processed By</th>
                                    <th>Action</th>
                                </tr>
                            </tfoot>
                        </table>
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

    <!-- Modal -->
    <!-- <div class="modal fade" id="create_payment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog mw-100" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Client_Lists</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table table-responsive align-items-center col-md-12">
                        <table class="dataTable-admin-payments-client-lists table-striped col-md-12">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Client Name</th>
                                    <th>Mode of Payment</th>
                                    <th>Loan Amount</th>
                                    <th>Remaining Balance</th>
                                    <th>Total Paid</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-left text-default"></tbody>
                            <tfoot>
                                <tr>
                                    <th>#</th>
                                    <th>Client Name</th>
                                    <th>Mode of Payment</th>
                                    <th>Loan Amount</th>
                                    <th>Remaining Balance</th>
                                    <th>Total Paid</th>
                                    <th>Action</th>
                                </tr>
                            </tfoot>
                        </table>                        
                    </div>                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div> -->

    <div hidden="true" class="separator separator-bottom separator-skew zindex-100">
        <svg x="0" y="0" viewBox="0 0 2560 100" preserveAspectRatio="none" version="1.1" xmlns="http://www.w3.org/2000/svg">
            <polygon class="fill-default" points="2560 0 2560 100 0 100"></polygon>
        </svg>
    </div>
</div>
@endsection


