@extends('layouts.app', ['class' => 'bg-default'])

@section('content')

<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class="font-weight-bold">{{ __('Capital Funds') }}</label>
                    </div>
                    <div class="form-group mr-3 mt-5">
                        <div class="col-12 text-right">
                            <a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#add_capital" data-backdrop="static" data-keyboard="false">Add Capital</a>
                        </div>                        
                    </div>
                    <div class="col-md-12 mt-5">
                        <div class="col-md-12">
                            <div class="table align-items-center table-responsive">
                                <table class="dataTable-system-capital-lists table-bordered col-md-12">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Amount</th>
                                            <th>Date of Deposit</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-left text-default"></tbody>
                                    <tfoot>
                                        <tr>
                                            <th>#</th>
                                            <th>Amount</th>
                                            <th>Date of Deposit</th>
                                            <th>Action</th>
                                        </tr>
                                    </tfoot>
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

    <form method="POST" id="create-capital">
        @csrf
        <div class="modal fade" id="add_capital" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
            <div class="modal-dialog mw-70" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel">Add Capital</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group col-md-12" >
                            <label class="control-label text-sm">Capital Amount <strong class="text-danger">*</strong></label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="capital_amount"></label>
                            <div class="input-group input-group-sm">
                                <input type="number" name="capital_amount" id="capital_amount" placeholder="Capital Amount" class="form-control text-sm capital_amount"/>                                        
                            </div>                                    
                        </div>
                        <div class="form-group col-md-12" >
                            <label class="control-label text-sm">Date of Deposit</label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="date_of_deposit"></label>
                            <div class="input-group input-group-sm">
                                <input type="date" name="date_of_deposit" id="date_of_deposit" class="form-control text-sm date_of_deposit"/>                                        
                            </div>                                    
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <div hidden="true" class="separator separator-bottom separator-skew zindex-100">
        <svg x="0" y="0" viewBox="0 0 2560 100" preserveAspectRatio="none" version="1.1" xmlns="http://www.w3.org/2000/svg">
            <polygon class="fill-default" points="2560 0 2560 100 0 100"></polygon>
        </svg>
    </div>
</div>
@endsection


