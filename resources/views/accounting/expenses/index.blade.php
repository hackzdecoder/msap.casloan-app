@extends('layouts.app')

@section('content')
<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container col-11">
        <div class="card shadow border-0 login-box">
            <div class="card-header">
                <label class="font-weight-bold"><span class="fas fa-coins"></span> {{ __('Expenses') }}</label>
            </div>
            <div class="form-group mr-4 mt-5">
                <div class="col-12 text-right">
                    <a href="" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addExpenses">Add Expenses</a>
                </div>
            </div>
            <div class="form-group">
                <div class="table align-items-center">
                    <table class="dataTable-accounting-expenses table-bordered table-responsive">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Tin No.</th>
                                <th>Invoice No.</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-left text-default"></tbody>
                        <tfoot>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Tin No.</th>
                                <th>Invoice No.</th>
                                <th>Action</th>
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
    <div hidden="true" class="separator separator-bottom separator-skew zindex-100">
        <svg x="0" y="0" viewBox="0 0 2560 100" preserveAspectRatio="none" version="1.1" xmlns="http://www.w3.org/2000/svg">
            <polygon class="fill-default" points="2560 0 2560 100 0 100"></polygon>
        </svg>
    </div>
</div>

<form id="create-expenses">
    @csrf
    <!-- Modal -->
    <div class="modal fade mt-5" id="addExpenses" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Expenses</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group ">
                        <div class="col-md-12 mb-3">
                            <label>Type of Expenses</label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="type_expenses"></label>
                            <select class="form-control" name="type_expenses" id="type_expenses">
                                <option value="">--Select Here--</option>
                                <option value="1">Voucher</option>
                                <option value="2">With Tax Receipt</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label>Date Expense</label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="date_expenses"></label>
                            <input type="date" class="form-control" name="date_expenses" id="date_expenses">                            
                        </div>
                        <div class="col-md-12 mb-3" id="field-tin-no">
                            <label>Tin No.</label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="tin_no"></label>
                            <input type="text" class="form-control" name="tin_no" id="tin_no">                            
                        </div>
                        <div class="col-md-12 mb-3" id="field-invoice-no">
                            <label>Invoice No.</label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="invoice_no"></label>
                            <input type="text" class="form-control" name="invoice_no" id="invoice_no">                            
                        </div>
                        <div class="col-md-12 mb-3">
                            <label>Description</label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="description"></label>
                            <input type="text" class="form-control description" value="" name="description" id="description">                            
                        </div>
                        <div class="col-md-12 mb-3">
                            <label>Amount</label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="amount"></label>
                            <input type="number" class="form-control amount" value="" name="amount" id="amount">                        
                        </div>
                    </div> 
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary p-2 float-right btn-cashout-request" id="btn1" data-id="1">Submit</button>
                </div>
            </div>
        </div>
    </div>
</form>
<form id="edit-expenses">
    @csrf
    <!-- Modal -->
    <div class="modal fade mt-5" id="editExpenses" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit Expenses</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group ">
                        <div class="col-md-12">
                            <label>Name</label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="edit_name"></label>
                            <input type="text" class="form-control name" name="id" id="id" hidden>      
                            <input type="text" class="form-control name" name="edit_name" id="edit_name">                            
                        </div>
                        <br/>
                        <div class="col-md-12">
                            <label>Description</label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="edit_description"></label>
                            <input type="text" class="form-control edit_description" name="edit_description" id="edit_description">                            
                        </div>
                        <br/>
                        <div class="col-md-12">
                            <label>Amount</label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="edit_amount"></label>
                            <input type="number" class="form-control edit_amount" name="edit_amount" id="edit_amount">                        
                        </div>
                        <div class="invalid-feedback invalid-feedback-description">Please Fill all the fields.</div>
                    </div> 
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary p-2 float-right" id="btn-expenses">Save changes</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
