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
                    <div class="col-sm-12 mb-5 col-xl-11">
                        <div class="col-md-12">
                            <div class="col-sm-12 col-xl-10">
                                <div class="row mt--4">
                                    <div class="col-md-6 db__box">
                                        <div class="dbox" >
                                            <div class="card bg-secondary rounded" style="border-color: #D3D3D3;">                                                        
                                                <div class="card-body text-left">
                                                    <img src="{{ URL::to('/img/wallet.png') }}" style="width:70px;">
                                                    <label class="font-weight-900 ml-0">E-Wallet : </label> <label class="font-weight-600">
                                                        <?php print '₱ '. number_format(abs($ewallet->ewallet_amount), 2, '.', ','); ?>
                                                    </label>
                                                    <hr class="my-3"></hr>
                                                    <button type="button" class="btn btn-success float-right btn-sm" id="btn_cashout" data-id="{{ auth()->user()->id }}" data-toggle="modal" data-target="#cashout_details">Cashout</button>
                                                </div>                                                
                                            </div>
                                        </div>                                        
                                    </div>
                                </div>                                
                            </div>                            
                        </div>                        
                    </div>
                    <div class="col-md-12 mb-5">
                        <div class="table align-items-center table-responsive">
                            <table class="dataTable-invesment table-bordered col-md-12">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        {{--<th>Transfer Type</th>--}}
                                        {{--<th>Deposit Slip</th>--}}                                        
                                        <th>Date of Deposit</th>
                                        <th>Date of Cashout</th>
                                        <th>Cashout Amount</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="text-left text-default"></tbody>
                                <tfoot>
                                    <tr>
                                        <th>#</th>
                                        {{--<th>Transfer Type</th>--}}
                                        {{--<th>Deposit Slip</th>--}}                                        
                                        <th>Date of Deposit</th>
                                        <th>Date of Cashout</th>
                                        <th>Cashout Amount</th>
                                        <th>Status</th>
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
        </div>
    </div>

    <!-- Modal -->
    <form method="POST">
        @csrf
        <div class="modal fade" id="view_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Transaction Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="table align-items-center table-responsive">
                            <table class="table-bordered col-md-12">
                                <tbody>
                                    <tr>
                                        <td colspan="2"><strong class="text-muted">Description</strong></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Transaction Type</strong></td>
                                        <td id="transfer_type"></td>                                    
                                    </tr>
                                    <tr id="transfer_name_field">
                                        <td><strong>Transfer Name</strong></td>
                                        <td id="bank_name"></td>
                                        <td id="money_transfer_name" hidden></td>
                                        <td id="gcash_no" hidden></td>
                                    </tr>
                                    <tr id="account_name_field">
                                        <td><strong>Account Name</strong></td>
                                        <td id="account_name"></td>                                    
                                    </tr>
                                    <tr id="account_no_field">
                                        <td><strong>Account No.</strong></td>
                                        <td id="account_no"></td>                                    
                                    </tr>
                                    <tr id="control_no_field">
                                        <td><strong>Control No.</strong></td>
                                        <td id="control_no"></td>                                    
                                    </tr>
                                    <tr>
                                        <td><strong>Valid ID.</strong></td>
                                        <td id="valid_id"></td>                                    
                                    </tr>
                                    <tr>
                                        <td><strong>Date of Cashout</strong></td>
                                        <td id="date_of_cashout"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Time of Cashout</strong></td>
                                        <td id="time_of_cashout"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Date of Deposit</strong></td>
                                        <td id="date_of_deposit"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Time of Deposit</strong></td>
                                        <td id="time_of_deposit"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Date of Claim</strong></td>
                                        <td id="date_of_claim"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Time of Claim</strong></td>
                                        <td id="time_of_claim"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Amount</strong></td>
                                        <td id="amount"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Remarks</strong></td>
                                        <td id="remarks"></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"><strong class="text-muted">Proof of Deposit</strong></td>
                                    </tr>
                                    <tr>
                                        <td id="proof_of_deposit" colspan="2"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>                   
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" id="btn_claim">Claim</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <form method="POST" id="cashout-create">
        @csrf
        <div class="modal fade" id="cashout_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Cashout Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-row col-md-11 center">
                            <div class="form-group col-md-12" >
                                <label class="control-label text-sm">Amount <strong class="text-danger">*</strong></label>
                                <label class="error text-danger font-weight-bold text-sm ml-2" for="amount"></label>
                                <div class="input-group input-group-sm">
                                    <input type="number" name="amount" id="amount" placeholder="Amount" class="form-control text-sm amount"/>                                        
                                </div>                                    
                            </div>
                            <div class="form-group col-md-12" hidden>
                                <div class="input-group input-group-sm">
                                    <input type="text" value="{{ auth()->user()->id }}" name="user_id" id="user_id" class="form-control text-sm user_id"/>                                    
                                </div>
                                <div class="input-group input-group-sm">
                                    <input type="text" value="{{ $cashout_data->transfer_type }}" name="transfer_type" id="transfer_type" class="form-control text-sm transfer_type"/>
                                </div>
                                <div class="input-group input-group-sm">
                                    <input type="text" value="{{ $cashout_data->transfer_name }}" name="transfer_name" id="transfer_name" class="form-control text-sm transfer_name"/>
                                </div>
                            </div>
                            <div class="form-group col-md-12" >
                                <h4 class="control-label">Transaction Details</strong>
                                <div class="input-group input-group-sm mt-2 ml-3">                                    
                                    <h5 class="text-muted">Transaction Type: 
                                        <span>
                                            <?php
                                            
                                                $transferType = array(1 => "Bank",
                                                                      2 => "Money Transfer",
                                                                      3 => "G-Cash");

                                                print $transferType[$cashout_data->transfer_type];
                                            
                                            ?>
                                        </span>
                                    </h5>
                                    <h5 class="text-muted">
                                        <?php

                                            if($cashout_data->transfer_type == null){

                                                print "G-Cash No :";

                                            } else {

                                                print "Transfer Name:";

                                            }
                                        
                                        
                                        ?>
                                        <span>
                                            <?php                                            

                                                if ($cashout_data->transfer_type == 1) {

                                                    $BankName = array(0 => "",
                                                                      1 =>  "MetroBank", 
                                                                      2 =>  "Banco De Oro (BDO)", 
                                                                      3 =>  "Land Bank",
                                                                      4 =>  "Philippine National Bank (PNB)",
                                                                      5 =>  "EastWest Bank",
                                                                      6 =>  "Union Bank",
                                                                      7 =>  "Security Bank",
                                                                      8 =>  "China Bank",
                                                                      9 =>  "BPI (Bank of the Philippine Islands)",
                                                                      10 =>  "UCPB (United Coconut Planters Bank)",
                                                                      11 =>  "PS Bank (Philippine Savings Bank");

                                                    print $BankName[$cashout_data->transfer_name];

                                                } else if($cashout_data->transfer_type == 3){

                                                    print $cashout_data->transfer_name;
    
                                                } else {

                                                    $moneyTransfer = array(0 => "",
                                                                           1 =>  "M Lhuillier", 
                                                                           2 =>  "Cebuana", 
                                                                           3 =>  "Palawan",
                                                                           4 =>  "Western Union");

                                                    print $moneyTransfer[$cashout_data->transfer_name];

                                                }
                                            
                                            ?>
                                        </span>                                
                                    </h5>
                                </div>
                                <div class="input-group input-group-sm mt-2">
                                    <h5 class="text-danger font-weight-700 font-italic text-center">"Important notice, charge will be apply upon claiming your cashout (If any)."</strong>
                                </div>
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