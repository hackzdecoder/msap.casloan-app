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
                        <div class="col-12 text-right">
                            <a href="#" class="btn btn-primary btn-sm" id="openModeOfPayment">Add New Payment</a>
                        </div>
                    </div>
                    <div class="col-md-11 center">
                        <div id="mode_of_payment">
                            <div class="jumbotron bg-lighter">
                                <button type="button" class="close" id="closeModeOfPayment">
                                    <span><i class="fas fa-times text-sm"></i></span>
                                </button><br/>
                                <div class="form-group form-inline">                            
                                    <label class="control-label text-sm"><strong>REFERENCE NO :</strong></label>&nbsp;
                                    <div class="input-group input-group-sm">
                                        <input type="text" class="form-control" id="client_reference_no" placeholder="Search Reference No." aria-label="Small">
                                    </div>
                                </div>
                                <hr/>
                                <div class="table table-responsive mt--3" id="form_payment">
                                    <div class="col-md-12 align-items-center center">
                                        <div class="col-md-12">
                                            <table class="table-borderless">
                                                <tr>
                                                    <td><strong>Client Name </strong></td>
                                                    <td><strong>:</strong></td>
                                                    <td><strong class="text-line" id="for_client_name"></strong></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Loan Type </strong></td>
                                                    <td><strong>:</strong></td>
                                                    <td><strong class="text-line" id="for_loan_type"></strong></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Loan Amount </strong></td>
                                                    <td><strong>:</strong></td>
                                                    <td><strong class="text-line" id="for_loan_amount"></strong></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Terms </strong></td>
                                                    <td><strong>:</strong></td>
                                                    <td><strong class="text-line" id="for_terms"></strong></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Interest </strong></td>
                                                    <td><strong>:</strong></td>
                                                    <td><strong class="text-line" id="for_interest_percentage"></strong></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Principal Interest </strong></td>
                                                    <td><strong>:</strong></td>
                                                    <td><strong class="text-line" id="for_interest"></strong></td>
                                                </tr>                                                
                                                <tr>
                                                    <td><strong>Date Released </strong></td>
                                                    <td><strong>:</strong></td>
                                                    <td><strong class="text-line" id="for_date_released"></strong></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Due Date </strong></td>
                                                    <td><strong>:</strong></td>
                                                    <td><strong class="text-line" id="for_due_date"></strong></td>
                                                </tr>

                                                <tr id="row_first_cutoff">
                                                    <td><strong>First CutOff </strong></td>
                                                    <td><strong>:</strong></td>
                                                    <td><strong class="text-line" id="for_first_cutoff"></strong></td>
                                                </tr>
                                                <tr id="row_second_cutoff">
                                                    <td><strong>Second CutOff </strong></td>
                                                    <td><strong>:</strong></td>
                                                    <td><strong class="text-line" id="for_second_cutoff"></strong></td>
                                                </tr>
                                                <tr id="row_weekly_cutoff">
                                                    <td><strong>Weekly CutOff </strong></td>
                                                    <td><strong>:</strong></td>
                                                    <td><strong class="text-line" id="for_weekly_cutoff"></strong></td>
                                                </tr>
                                                <tr id="row_monthly_cutoff">
                                                    <td><strong>Monthly CutOff </strong></td>
                                                    <td><strong>:</strong></td>
                                                    <td><strong class="text-line" id="for_monthly_cutoff"></strong></td>
                                                </tr>
                                                <tr id="row_one_time_cutoff">
                                                    <td><strong>One Time CutOff </strong></td>
                                                    <td><strong>:</strong></td>
                                                    <td><strong class="text-line" id="for_one_time_cutoff"></strong></td>
                                                </tr>

                                                <tr id="row_every_cutoff_payment">
                                                    <td><strong>Per Cutoff Payment </strong></td>
                                                    <td><strong>:</strong></td>
                                                    <td><strong class="text-line" id="for_cutoff_payment"></strong></td>
                                                </tr>
                                                <tr id="row_weekly_cutoff_payment">
                                                    <td><strong>Weekly Cutoff Payment </strong></td>
                                                    <td><strong>:</strong></td>
                                                    <td><strong class="text-line" id="for_weekly_cutoff_payment"></strong></td>
                                                </tr>
                                                <tr id="row_monthly_cutoff_payment">
                                                    <td><strong>Monthly Cutoff Payment </strong></td>
                                                    <td><strong>:</strong></td>
                                                    <td><strong class="text-line" id="for_monthly_cutoff_payment"></strong></td>
                                                </tr>
                                                <tr id="row_one_time_cutoff_payment">
                                                    <td><strong>One Time CutOff Payment</strong></td>
                                                    <td><strong>:</strong></td>
                                                    <td><strong class="text-line" id="for_one_time_cutoff_payment"></strong></td>
                                                </tr>

                                                <tr>
                                                    <td><strong>Maturity Date </strong></td>
                                                    <td><strong>:</strong></td>
                                                    <td><strong class="text-line" id="for_date_end_loan"></strong></td>
                                                </tr>
                                            </table>
                                            <hr/>
                                            <div class="form-group col-md-12 mt--2">
                                                <div class="input-group input-group-sm">
                                                    <div class="form-check form-check-inline" id="option1_Payment">
                                                        <input class="form-check-input" type="radio" name="checkPayment" id="chkAdvancePay">
                                                        <label class="control-label form-check-label ml-2">Payment <h5>(for payment method)</h5></label>                                        
                                                    </div>
                                                    <div class="form-check form-check-inline" id="option2_OneTime">
                                                        <input class="form-check-input" type="radio" name="checkPayment" id="chkOneTime">
                                                        <label class="control-label form-check-label ml-2">One Time Payment <h5>(due at maturity date)</h5></label>                                        
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 align-items-center center mt--3 mb-4" id="payment_method">
                                                <div class="col-md-12">
                                                    <table class="table-borderless">
                                                        <tr>
                                                            <td><strong>Total Payments </strong></td>
                                                            <td><strong>:</strong></td>
                                                            <td><strong class="text-line" id="for_total_payments"></strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Total Balance </strong></td>
                                                            <td><strong>:</strong></td>
                                                            <td><strong class="text-line" id="for_total_balance"></strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Days of Penalty </strong></td>
                                                            <td><strong>:</strong></td>
                                                            <td><strong class="text-line text-danger" id="for_days_penalty"></strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Total Penalty </strong></td>
                                                            <td><strong>:</strong></td>
                                                            <td><strong class="text-line text-danger" id="for_penalty_amount"></strong></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="col-md-12 align-items-center center mb-4" id="one_time_payment_method">
                                                <div class="col-md-12">
                                                    <div class="form-group col-md-12 mb--0 ml-5">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="oneTimeMethod" id="oneTimePenalty">
                                                            <label class="control-label form-check-label ml-2"><h5>Penalty</h5></label>                                        
                                                        </div>
                                                        <div class="ml-5 form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="oneTimeMethod" id="oneTimeRenewable">
                                                            <label class="control-label form-check-label ml-2"><h5>Renewable</h5></label>                                        
                                                        </div>
                                                    </div>
                                                    <div id="onetime_payment">
                                                        <table class="table-borderless">
                                                            <tr>
                                                                <td><strong>Total Payments </strong></td>
                                                                <td><strong>:</strong></td>
                                                                <td><strong class="text-line" id="for_oneTimeTotalPayments"></strong></td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Total Balance </strong></td>
                                                                <td><strong>:</strong></td>
                                                                <td><strong class="text-line" id="for_oneTimeTotalBalance"></strong></td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Days of Penalty </strong></td>
                                                                <td><strong>:</strong></td>
                                                                <td><strong class="text-line text-danger" id="for_oneTimeDaysPenalty"></strong></td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Total Penalty </strong></td>
                                                                <td><strong>:</strong></td>
                                                                <td><strong class="text-line text-danger" id="for_oneTimeTotalPenalty"></strong></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-row" id="date_payment">
                                                <div class="form-group col-md-4">
                                                    <strong class="control-label text-sm">DATE</strong> <span class="required"></span>
                                                    <div class="input-group input-group-sm">
                                                        <input type="date" name="date_of_payment" class="form-control date_of_payment" id="date_of_payment" value="<?php print date('Y-m-d'); ?>" />
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <strong class="control-label text-sm">PAYMENT AMOUNT </strong> <span class="required"></span>
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" name="payment_amount" id="payment_amount" class="form-control payment_amount" placeholder="0.00" />
                                                    </div>                                                    
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <strong class="control-label text-sm">INVOICE NUMBER </strong> <span class="required"></span>
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" name="invoice_no" id="invoice_no" class="form-control invoice_no" placeholder="Invoice No."/>
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-6" hidden>
                                                    <strong class="control-label text-sm">PENALTY AMOUNT </strong>
                                                    <div class="input-group input-group-sm">
                                                        <input type="text" name="penalty_amount" id="penalty_amount" class="form-control penalty_amount"/>
                                                    </div>
                                                </div>                                                
                                            </div>
                                            <div class="form-group col-md-6">
                                                <button type="button" class="btn btn-sm btn-primary col-md-4" id="btn_submit" disabled>Submit</button>
                                            </div>
                                            <hr/>
                                        </div>
                                    </div>
                                </div>                            
                            </div>                                
                        </div>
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
    <div class="modal fade" id="view_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Payment Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table align-items-center table-responsive">                        
                        <table class="dataTable-admin-payments-history table-bordered" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date of last payment</th>
                                    <th>Last payment amount</th>
                                </tr>
                            </thead>
                            <tbody class="text-left text-default"></tbody>
                            <tfoot>
                                <tr>
                                    <th>#</th>
                                    <th>Date of last payment</th>
                                    <th>Last payment amount</th>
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
    </div>

    <form method="POST" id="edit-payment-details">
        <div class="modal fade" id="edit_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog mw-50" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Edit Payment Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group col-md-12">
                            <input type="text" name="reference_id" id="reference_id" class="form-control text-sm reference_id" hidden/>
                            <label class="text-sm font-weight-600">Reference No. :</label> <span class="text-sm" id="reference_no"></span><br/>
                            <label class="text-sm font-weight-600">Client Name :</label> <span class="text-sm" id="client_name"></span><br/>
                            <label class="text-sm font-weight-600">Loan Amount :</label> <span class="text-sm" id="loan_amount"></span><br/>
                            <label class="text-sm font-weight-600">Total Balance :</label> <span class="text-sm" id="total_balance"></span><br/>
                            <label class="text-sm font-weight-600">Total Payments :</label> <span class="text-sm" id="total_payment_amount"></span>                            
                        </div>
                        <div class="form-group col-md-12">
                            <label class="control-label text-sm">Add/Edit Amount </label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="edit_payment_amount"></label>
                            <div class="input-group input-group-sm">
                                <input type="number" name="edit_payment_amount" id="edit_payment_amount" class="form-control text-sm edit_payment_amount" Placeholder="0.00"/>
                            </div>                                    
                        </div>
                        <div class="form-group col-md-12">
                            <label class="control-label text-sm">Edit Date of Payment </label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="edit_date_of_payment"></label>
                            <div class="input-group input-group-sm">
                                <input type="date" name="edit_date_of_payment" id="edit_date_of_payment" class="form-control text-sm edit_date_of_payment"/>
                            </div>                                    
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" data-id="" class="btn btn-success">Update</button>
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


