@extends('layouts.app', ['class' => 'bg-default'])

@section('content')

<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class="font-weight-bold"><span class="fas fa-cogs"></span> {{ __('Manage Investor') }}</label>
                    </div>
                    <div class="form-group mr-4 mt-5">
                        <div class="col-12 text-right">                            
                            <a href="#" class="btn btn-primary btn-sm" id="add_sub_receiver"><i class="fas fa-plus"></i> Add Sub Receiver</a>
                            <a href="#" class="btn btn-danger btn-sm"><i class="fas fa-ban"></i> Disable Account</a>
                        </div>
                    </div>
                    <div class="col-md-12 center">
                        <div class="col-md-12">
                            <div class="form-group col-md-12" id="investor_details">
                                <table class="table table-flush col-md-12 table-responsive center">
                                    <tr>
                                        <td><strong class="">Investor Details</strong></td>
                                        <td>
                                            <div class="text-right">
                                                <a href="#" class="btn_change" data-toggle="modal" data-target="#edit_investor_details" data-backdrop="static" data-keyboard="false"><i class="fas fa-edit"></i>Change</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong class="">Investor Type</strong></td>
                                        <td>
                                            <?php

                                                $transaction_details = DB::table('sub_receivers')
                                                                           ->leftJoin('sub_bank_transfers', 'sub_receivers.user_id', '=', 'sub_bank_transfers.sub_user_id')
                                                                           ->where('user_id', $manage->user_id)->first();

                                                $investorType = array(1 => "Adjustable", 
                                                                      2 => "Fix");

                                                print $investorType[$manage->investor_type] . " Investor";
                                            
                                            ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong class="">Investor Name</strong></td>
                                        <td>{{ $manage->name }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong class="">Contact Number</strong></td>
                                        <td>{{ $manage->phone_number }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong class="">Address</strong></td>
                                        <td>{{ $manage->address }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong class="">Valid ID</strong></td>
                                        <td>{{ $manage->valid_id }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong class="">E-mail Address</strong></td>
                                        <td>{{ $manage->email }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong class="">Password</strong></td>
                                        <td>
                                            <input type="password" class="border-0 border-0 bg-transparent text-muted" id="password" value="{{ $manage->generated_password }}" disabled/>
                                            <input type="checkbox" id="show_password"/>
                                            <span class="text-muted">Show Password</span>
                                        </td>
                                    </tr>                                    
                                </table>
                                <br/>
                                <table class="table table-flush col-md-12 table-responsive center">
                                    <?php
                                    
                                        if($transaction_details == true) {

                                            ?>
                                            <tr>
                                                <td><strong class="">Sub Receiver Details</strong></td>
                                                <td>
                                                    <div class="text-right">
                                                        <a href="#" class="" data-toggle="modal" data-target="#edit_sub_receiver_details" data-backdrop="static" data-keyboard="false"><i class="fas fa-edit"></i>Change</a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong class="">Name</strong></td>
                                                <td>{{ $transaction_details->sub_receiver_name }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong class="">Contact No.</strong></td>
                                                <td>{{ $transaction_details->sub_contact_no }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong class="">Address</strong></td>
                                                <td>{{ $transaction_details->sub_address }}</td>
                                            </tr>                                            
                                            <tr>
                                                <td><strong class="">Valid ID</strong></td>
                                                <td>
                                                    <?php print '<img src="'. asset('img/valid_ids/' . $transaction_details->sub_valid_id) .'" class="img-thumbnail" style="height:auto; width:auto;"/>';?>
                                                    <a href="#" data-toggle="modal" data-target="#edit_upload" data-backdrop="static" data-keyboard="false"><i class="fas fa-edit"></i> Change</a>
                                                </td>
                                            </tr>
                                            <?php
                                            
                                        }                                    
                                    
                                    ?>

                                </table>
                                <table class="table table-flush col-md-12 table-responsive center">
                                    <tr>
                                        <td><strong class="">Investment Details</strong></td>
                                        <td>
                                            <div class="text-right">
                                                <a href="#" class="btn_change" data-toggle="modal" data-target="#edit_transaction_details" data-backdrop="static" data-keyboard="false"><i class="fas fa-edit"></i>Change</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong class="">Invesment Amount</strong></td>
                                        <?php

                                            $date_now = date('Y-m-d');
                                            $date_upgrade = App\Models\UpgradeAccount::where('user_id', $manage->user_id)->where('upgrade_status', 0)->first();

                                            $amount_fix = App\Models\Investment::where('user_id', $manage->user_id)->where('invest_status', 1)->sum('investment_amount');
                                            $amount_adjustable = App\Models\Investment::where('user_id', $manage->user_id)->where('invest_status', 1)->sum('slot_amount');

                                            if ($date_upgrade == null) {

                                                if ($amount_adjustable == 0) {

                                                    ?><td>₱ {{ number_format($amount_fix, 2, '.', ',') }}</td><?php

                                                } else {

                                                    ?><td>₱ {{ number_format($amount_adjustable, 2, '.', ',') }}</td><?php

                                                }
                                                
                                            } else {

                                                if ($amount_adjustable == 0) {

                                                    ?><td>₱ {{ number_format($amount_fix, 2, '.', ',') }}</td><?php

                                                } else {

                                                    ?><td>₱ {{ number_format($amount_adjustable, 2, '.', ',') }}</td><?php

                                                }

                                                if ($date_now >= $date_upgrade->effective_date) {

                                                    $upgrade = App\Models\Investment::where('user_id', $manage->user_id)->orderBy('id', 'DESC')->first();
                                                    $upgrade->invest_status = 1;
                                                    $upgrade->save();
    
                                                }

                                            }
                                        
                                        ?>
                                        
                                        
                                    </tr>
                                    <tr>
                                        <td><strong class="">Date of Registration</strong></td>
                                        <td>{{ date("F d, Y", strtotime($manage->date_registration)) }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong class="">Year of Contract</strong></td>
                                        <td>{{ $manage->terms }} Years</td>
                                    </tr>
                                    <tr>
                                        <td><strong class="">Date of Start Contract</strong></td>
                                        <td>{{ date("F d, Y", strtotime($manage->date_of_start_contract)) }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong class="">Date of End Contract</strong></td>
                                        <td>{{ date("F d, Y", strtotime($manage->end_of_contract)) }}</td>
                                    </tr>
                                    <?php

                                        if($transaction_details == true) {

                                            ?>

                                            <tr>
                                                <td><strong class="">Transfer Type</strong></td>
                                                <td>
                                                    <?php

                                                        $transferType = array(
                                                                    1 => "Bank", 
                                                                    2 => "Money Transfer", 
                                                                    3 => "G-Cash");

                                                        print $transferType[$transaction_details->sub_transfer_type];
                                                    
                                                    ?>
                                                </td>
                                            </tr>
                                            
                                        <?php

                                            if($transaction_details->sub_transfer_type == 1) {

                                                ?>

                                                <tr>
                                                    <td><strong class="">Bank Transfer</strong></td>
                                                    <td>
                                                        <?php

                                                            $BankName = array(0 => "",
                                                                              1 =>  "MetroBank ", 
                                                                              2 =>  "Banco De Oro (BDO)", 
                                                                              3 =>  "Land Bank",
                                                                              4 =>  "Philippine National Bank (PNB)",
                                                                              5 =>  "EastWest Bank",
                                                                              6 =>  "Union Bank",
                                                                              7 =>  "Security Bank",
                                                                              8 =>  "China Bank",
                                                                              9 =>  "Bank of the Philippine Islands (BPI)",
                                                                              10 => "UCPB (United Coconut Planters Bank)",
                                                                              11 => "PS Bank (Philippine Savings Bank)");

                                                            print $BankName[$transaction_details->sub_transfer_name];  
                                                                                                                                            
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong class="">Account Name</strong></td>
                                                    <td>{{ $transaction_details->sub_account_name }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong class="">Account Number</strong></td>
                                                    <td>{{ $transaction_details->sub_account_number }}</td>
                                                </tr>
                                                <?php

                                            } else if($transaction_details->sub_transfer_type == 2) {

                                                $moneyTransfer = array(0 => "",
                                                                       1 =>  "M Lhuillier", 
                                                                       2 =>  "Cebuana", 
                                                                       3 =>  "Palawan",
                                                                       4 =>  "Western Union");
                                                ?>
                                                <tr>
                                                    <td><strong class="">Money Transfer</strong></td>
                                                    <td><?php  print $moneyTransfer[$transaction_details->sub_transfer_name]; ?></td>
                                                </tr>
                                                <?php

                                            } else if ($transaction_details->sub_transfer_type == 3) {

                                                ?>
                                                <tr>
                                                    <td>
                                                        <?php

                                                            if ($transaction_details->sub_transfer_type == 3) {

                                                                ?>
                                                                <strong class="">G Cash Number</strong>
                                                                <?php

                                                            } else {

                                                                ?>
                                                                <strong class="">Transfer Name</strong>
                                                                <?php

                                                            }
                                                        
                                                        ?>
                                                        
                                                    </td>
                                                    <td>
                                                        <?php

                                                            print $transaction_details->sub_transfer_name;
                                                        
                                                        ?>
                                                    </td>
                                                </tr>
                                                <?php

                                            }

                                        } else {

                                            if($manage->transfer_type == 1) {

                                                ?>

                                                <tr>
                                                    <td><strong class="">Bank Transfer</strong></td>
                                                    <td>
                                                        <?php
                                                            $BankName = array(0 => "",
                                                                            1 =>  "MetroBank ", 
                                                                            2 =>  "Banco De Oro (BDO)", 
                                                                            3 =>  "Land Bank",
                                                                            4 =>  "Philippine National Bank (PNB)",
                                                                            5 =>  "EastWest Bank",
                                                                            6 =>  "Union Bank",
                                                                            7 =>  "Security Bank",
                                                                            8 =>  "China Bank",
                                                                            9 =>  "Bank of the Philippine Islands (BPI)",
                                                                            10 => "UCPB (United Coconut Planters Bank)",
                                                                            11 => "PS Bank (Philippine Savings Bank)");

                                                            print $BankName[$manage->transfer_name];
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong class="">Account Name</strong></td>
                                                    <td>{{ $manage->account_name }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong class="">Account Number</strong></td>
                                                    <td>{{ $manage->account_number }}</td>
                                                </tr>
                                                <?php

                                            } if($manage->transfer_type == 2) {

                                                $moneyTransfer = array(0 => "",
                                                                    1 =>  "M Lhuillier", 
                                                                    2 =>  "Cebuana", 
                                                                    3 =>  "Palawan",
                                                                    4 =>  "Western Union");
                                                ?>
                                                <tr>
                                                    <td><strong class="">Money Transfer</strong></td>
                                                    <td><?php  print $moneyTransfer[$manage->transfer_name]; ?></td>
                                                </tr>
                                                <?php

                                            } else if ($manage->transfer_type == 3) {

                                                ?>
                                                <tr>
                                                    <td>
                                                        <?php

                                                            if ($manage->transfer_type == 3) {

                                                                ?>
                                                                <strong class="">G Cash Number</strong>
                                                                <?php

                                                            } else {

                                                                ?>
                                                                <strong class="">Transfer Name</strong>
                                                                <?php

                                                            }
                                                        
                                                        ?>
                                                        
                                                    </td>
                                                    <td>
                                                        <?php

                                                            print $manage->transfer_name;
                                                        
                                                        ?>
                                                    </td>
                                                </tr>
                                                <?php

                                            }

                                        }

                                    ?>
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
                    <form method="POST" id="edit-investor-details">
                        @csrf
                        <div class="modal fade" id="edit_investor_details" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalLabel">Edit Investor Details</h5>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-row col-md-11 center">
                                            <div class="form-group col-md-12">
                                                <label class="control-label text-sm">Fullname <strong class="text-danger">*</strong></label>
                                                <label class="error text-danger font-weight-bold text-sm ml-2 errorFullName" for="full_name"></label>
                                                <div class="input-group input-group-sm">                                                    
                                                    <input type="text" name="full_name" value="{{ $manage->name }}" class="form-control text-sm full_name" id="full_name" placeholder="Name"/>
                                                </div>
                                                <input type="text" name="user_id" value="{{ $manage->user_id }}" class="form-control text-sm user_id" id="user_id" hidden/>
                                            </div>
                                            <div class="form-group col-md-12">
                                                <label class="control-label text-sm">Contact No. <strong class="text-danger">*</strong></label>
                                                <label class="error text-danger font-weight-bold text-sm ml-2 errorContactNo" for="contact_no"></label>
                                                <div class="input-group input-group-sm">
                                                    <input type="number" name="contact_no" value="{{ $manage->phone_number }}" class="form-control text-sm contact_no" id="contact_no" placeholder="Contact No."/>                                        
                                                </div>
                                            </div>
                                            <div class="form-group col-md-12">
                                                <label class="control-label text-sm">E-mail <strong class="text-danger">*</strong></label>
                                                <label class="error text-danger font-weight-bold text-sm ml-2 errorEmailAddress" for="email_address"></label>
                                                <div class="input-group input-group-sm">
                                                    <input type="email" name="email_address" value="{{ $manage->email }}" class="form-control text-sm email_address" id="email_address" placeholder="E-mail Address"/>                                        
                                                </div>
                                            </div>
                                            <div class="form-group col-md-12">
                                                <label class="control-label text-sm">Address <strong class="text-danger">*</strong></label>
                                                <label class="error text-danger font-weight-bold text-sm ml-2 errorAddress" for="address"></label>
                                                <div class="input-group input-group-sm">
                                                    <input type="text" name="address" value="{{ $manage->address }}" class="form-control text-sm address" id="address" placeholder="Address"/>                                        
                                                </div>
                                            </div>                                
                                        </div>                                        
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary" data-id="{{ $manage->user_id }}">Save Changes</button>
                                        <a href="#" class="btn btn-secondary btn_close">Close</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <form method="POST" id="edit-transaction-details">
                        @csrf
                        <div class="modal fade" id="edit_transaction_details" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalLabel">Edit Transaction Details</h5>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-row col-md-11 center">
                                        <?php

                                            if ($manage->investor_type == 2) {

                                                ?>
                                                <div class="form-group col-md-12">
                                                    <label class="control-label text-sm">Invest Amount <strong class="text-danger">*</strong></label>
                                                    <label class="error text-danger font-weight-bold text-sm ml-2 errorInvestmentAmount" for="investment_amount"></label>
                                                    <div class="input-group input-group-sm mb-1">
                                                        <input type="number" name="investment_amount" value="{{ $manage->investment_amount }}" class="form-control text-sm investment_amount" id="investment_amount" placeholder="Investment Amount"/>
                                                    </div>
                                                </div>
                                                <?php

                                            } else {

                                                ?>
                                                <div class="form-group col-md-12">                                                    
                                                    <label class="control-label text-sm">Slot Amount <strong class="text-danger">*</strong></label>
                                                    <label class="error text-danger font-weight-bold text-sm ml-2 errorSlot" for="slot"></label>
                                                    <div class="input-group input-group-sm mb-1">
                                                        <input type="text" value="{{ $manage->slot_amount }}" name="slot_amount" class="form-control text-sm slot_amount" id="slot_amount"/>
                                                    </div>                                                    
                                                    <strong class="text-muted text-sm" id="slot_total"></strong>
                                                </div>
                                                <?php

                                            }

                                            ?>
                                            <div class="form-group col-md-12" id="transfer_type_field">
                                                <label class="control-label text-sm">Transfer Type <strong class="text-danger">*</strong></label>
                                                <label class="error text-danger font-weight-bold text-sm ml-2 errorTransferType" for="transfer_type"></label>                             
                                                <div class="input-group input-group-sm">                                                    
                                                    <select name="transfer_type" class="form-control text-sm transfer_type" id="transfer_type">
                                                        <?php

                                                            $transferType = array(
                                                                        1 => "Bank", 
                                                                        2 => "Money Transfer", 
                                                                        3 => "G-Cash");

                                                            if ($manage->transfer_type == 1) {

                                                            print '<option value="'.$manage->transfer_type.'">'.$transferType[$manage->transfer_type].'</option>
                                                                   <option value="2">Money Transfer</option>
                                                                   <option value="3">G-Cash</option>
                                                                   <option value="">Checque</option>';

                                                            } else if ($manage->transfer_type == 2){

                                                            print '<option value="'.$manage->transfer_type.'">'.$transferType[$manage->transfer_type].'</option>
                                                                   <option value="1">Bank</option>
                                                                   <option value="3">G-Cash</option>
                                                                   <option value="">Checque</option>';

                                                            } else if ($manage->transfer_type == 3){

                                                            print '<option value="'.$manage->transfer_type.'">'.$transferType[$manage->transfer_type].'</option>
                                                                   <option value="1">Bank</option>
                                                                   <option value="2">Money Transfer</option>
                                                                   <option value="">Checque</option>';

                                                            }
                                                        
                                                        
                                                        ?>
                                                    </select>
                                                </div>
                                                <input type="text" name="user_id" value="{{ $manage->user_id }}" class="form-control text-sm user_id" id="user_id" hidden/>
                                            </div>
                                            <div class="form-group col-md-12" id="gcash_field">
                                                <label class="control-label text-sm">G-Cash No <strong class="text-danger">*</strong></label>
                                                <label class="error text-danger font-weight-bold text-sm ml-2 errorGcash" for="gcash"></label>
                                                <div class="input-group input-group-sm mb-1">
                                                    <input type="number" name="gcash" class="form-control text-sm gcash" id="gcash" placeholder="G-Cash Number"/>                                        
                                                </div>
                                            </div>                                            
                                            <div class="form-group col-md-12" id="bank_account_field">
                                                <label class="control-label text-sm">Bank Account <strong class="text-danger">*</strong></label>
                                                <label class="error text-danger font-weight-bold text-sm ml-2 errorBankAccount" for="bank_account"></label>
                                                <div class="input-group input-group-sm">
                                                    <select name="bank_account" class="form-control text-sm bank_account" id="bank_account">
                                                        <?php

                                                            $BankName = array(0 => "",
                                                                              1 => "MetroBank ", 
                                                                              2 => "Banco De Oro (BDO)", 
                                                                              3 => "Land Bank",
                                                                              4 => "Philippine National Bank (PNB)",
                                                                              5 => "EastWest Bank",
                                                                              6 => "Union Bank",
                                                                              7 => "Security Bank",
                                                                              8 => "China Bank",
                                                                              9 => "Bank of the Philippine Islands (BPI)",
                                                                              10 => "UCPB (United Coconut Planters Bank)",
                                                                              11 => "PS Bank (Philippine Savings Bank)");
                                                        
                                                        ?>
                                                        {{--
                                                        <option value="">-- Select Here --</option>
                                                        <option value="1">MetroBank</option>
                                                        <option value="2">Banco De Oro (BDO)</option>
                                                        <option value="3">Land Bank</option>
                                                        <option value="4">Philippine National Bank (PNB)</option>
                                                        <option value="5">EastWest Bank</option>
                                                        <option value="6">Union Bank</option>
                                                        <option value="7">Security Bank</option>
                                                        <option value="8">China Bank</option>
                                                        <option value="9">Bank of the Philippine Islands (BPI)</option>
                                                        <option value="10">UCPB (United Coconut Planters Bank)</option>
                                                        <option value="11">PS Bank (Philippine Savings Bank)</option>
                                                        --}}
                                                        <?php

                                                            if ($manage->transfer_type == 1) {

                                                                if ($manage->transfer_name == 1) {

                                                                    ?>
                                                                    <option value="<?php print $manage->transfer_name?>"><?php print $BankName[$manage->transfer_name]; ?></option>
                                                                    <option value="">-- Select Here --</option>
                                                                    <option value="2">Banco De Oro (BDO)</option>
                                                                    <option value="3">Land Bank</option>
                                                                    <option value="4">Philippine National Bank (PNB)</option>
                                                                    <option value="5">EastWest Bank</option>
                                                                    <option value="6">Union Bank</option>
                                                                    <option value="7">Security Bank</option>
                                                                    <option value="8">China Bank</option>
                                                                    <option value="9">Bank of the Philippine Islands (BPI)</option>
                                                                    <option value="10">UCPB (United Coconut Planters Bank)</option>
                                                                    <option value="11">PS Bank (Philippine Savings Bank)</option>
                                                                    <?php

                                                                } else if ($manage->transfer_name == 2) {

                                                                    ?>
                                                                    <option value="<?php print $manage->transfer_name?>"><?php print $BankName[$manage->transfer_name]; ?></option>                                                                    
                                                                    <option value="">-- Select Here --</option>
                                                                    <option value="1">MetroBank</option>
                                                                    <option value="3">Land Bank</option>
                                                                    <option value="4">Philippine National Bank (PNB)</option>
                                                                    <option value="5">EastWest Bank</option>
                                                                    <option value="6">Union Bank</option>
                                                                    <option value="7">Security Bank</option>
                                                                    <option value="8">China Bank</option>
                                                                    <option value="9">Bank of the Philippine Islands (BPI)</option>
                                                                    <option value="10">UCPB (United Coconut Planters Bank)</option>
                                                                    <option value="11">PS Bank (Philippine Savings Bank)</option>
                                                                    <?php

                                                                } else if ($manage->transfer_name == 3) {

                                                                    ?>
                                                                    <option value="<?php print $manage->transfer_name?>"><?php print $BankName[$manage->transfer_name]; ?></option>
                                                                    <option value="">-- Select Here --</option>
                                                                    <option value="1">MetroBank</option>
                                                                    <option value="2">Banco De Oro (BDO)</option>
                                                                    <option value="4">Philippine National Bank (PNB)</option>
                                                                    <option value="5">EastWest Bank</option>
                                                                    <option value="6">Union Bank</option>
                                                                    <option value="7">Security Bank</option>
                                                                    <option value="8">China Bank</option>
                                                                    <option value="9">Bank of the Philippine Islands (BPI)</option>
                                                                    <option value="10">UCPB (United Coconut Planters Bank)</option>
                                                                    <option value="11">PS Bank (Philippine Savings Bank)</option>
                                                                    <?php

                                                                } else if ($manage->transfer_name == 4) {

                                                                    ?>
                                                                    <option value="<?php print $manage->transfer_name?>"><?php print $BankName[$manage->transfer_name]; ?></option>
                                                                    <option value="">-- Select Here --</option>
                                                                    <option value="1">MetroBank</option>
                                                                    <option value="2">Banco De Oro (BDO)</option>
                                                                    <option value="3">Land Bank</option>
                                                                    <option value="5">EastWest Bank</option>
                                                                    <option value="6">Union Bank</option>
                                                                    <option value="7">Security Bank</option>
                                                                    <option value="8">China Bank</option>
                                                                    <option value="9">Bank of the Philippine Islands (BPI)</option>
                                                                    <option value="10">UCPB (United Coconut Planters Bank)</option>
                                                                    <option value="11">PS Bank (Philippine Savings Bank)</option>
                                                                    <?php

                                                                } else if ($manage->transfer_name == 5) {

                                                                    ?>
                                                                    <option value="<?php print $manage->transfer_name?>"><?php print $BankName[$manage->transfer_name]; ?></option>
                                                                    <option value="">-- Select Here --</option>
                                                                    <option value="1">MetroBank</option>
                                                                    <option value="2">Banco De Oro (BDO)</option>
                                                                    <option value="3">Land Bank</option>
                                                                    <option value="4">Philippine National Bank (PNB)</option>
                                                                    <option value="6">Union Bank</option>
                                                                    <option value="7">Security Bank</option>
                                                                    <option value="8">China Bank</option>
                                                                    <option value="9">Bank of the Philippine Islands (BPI)</option>
                                                                    <option value="10">UCPB (United Coconut Planters Bank)</option>
                                                                    <option value="11">PS Bank (Philippine Savings Bank)</option>
                                                                    <?php

                                                                } else if ($manage->transfer_name == 6) {

                                                                    ?>
                                                                    <option value="<?php print $manage->transfer_name?>"><?php print $BankName[$manage->transfer_name]; ?></option>
                                                                    <option value="">-- Select Here --</option>
                                                                    <option value="1">MetroBank</option>
                                                                    <option value="2">Banco De Oro (BDO)</option>
                                                                    <option value="3">Land Bank</option>
                                                                    <option value="4">Philippine National Bank (PNB)</option>
                                                                    <option value="5">EastWest Bank</option>
                                                                    <option value="7">Security Bank</option>
                                                                    <option value="8">China Bank</option>
                                                                    <option value="9">Bank of the Philippine Islands (BPI)</option>
                                                                    <option value="10">UCPB (United Coconut Planters Bank)</option>
                                                                    <option value="11">PS Bank (Philippine Savings Bank)</option>
                                                                    <?php

                                                                } else if ($manage->transfer_name == 7) {

                                                                    ?>
                                                                    <option value="<?php print $manage->transfer_name?>"><?php print $BankName[$manage->transfer_name]; ?></option>
                                                                    <option value="">-- Select Here --</option>
                                                                    <option value="1">MetroBank</option>
                                                                    <option value="2">Banco De Oro (BDO)</option>
                                                                    <option value="3">Land Bank</option>
                                                                    <option value="4">Philippine National Bank (PNB)</option>
                                                                    <option value="5">EastWest Bank</option>
                                                                    <option value="6">Union Bank</option>
                                                                    <option value="8">China Bank</option>
                                                                    <option value="9">Bank of the Philippine Islands (BPI)</option>
                                                                    <option value="10">UCPB (United Coconut Planters Bank)</option>
                                                                    <option value="11">PS Bank (Philippine Savings Bank)</option>
                                                                    <?php

                                                                } else if ($manage->transfer_name == 8) {

                                                                    ?>
                                                                    <option value="<?php print $manage->transfer_name?>"><?php print $BankName[$manage->transfer_name]; ?></option>
                                                                    <option value="">-- Select Here --</option>
                                                                    <option value="1">MetroBank</option>
                                                                    <option value="2">Banco De Oro (BDO)</option>
                                                                    <option value="3">Land Bank</option>
                                                                    <option value="4">Philippine National Bank (PNB)</option>
                                                                    <option value="5">EastWest Bank</option>
                                                                    <option value="6">Union Bank</option>
                                                                    <option value="7">Security Bank</option>
                                                                    <option value="9">Bank of the Philippine Islands (BPI)</option>
                                                                    <option value="10">UCPB (United Coconut Planters Bank)</option>
                                                                    <option value="11">PS Bank (Philippine Savings Bank)</option>
                                                                    <?php

                                                                } else if ($manage->transfer_name == 9) {

                                                                    ?>
                                                                    <option value="<?php print $manage->transfer_name?>"><?php print $BankName[$manage->transfer_name]; ?></option>
                                                                    <option value="">-- Select Here --</option>
                                                                    <option value="1">MetroBank</option>
                                                                    <option value="2">Banco De Oro (BDO)</option>
                                                                    <option value="3">Land Bank</option>
                                                                    <option value="4">Philippine National Bank (PNB)</option>
                                                                    <option value="5">EastWest Bank</option>
                                                                    <option value="6">Union Bank</option>
                                                                    <option value="7">Security Bank</option>
                                                                    <option value="8">China Bank</option>
                                                                    <option value="10">UCPB (United Coconut Planters Bank)</option>
                                                                    <option value="11">PS Bank (Philippine Savings Bank)</option>
                                                                    <?php

                                                                } else if ($manage->transfer_name == 10) {

                                                                    ?>
                                                                    <option value="<?php print $manage->transfer_name?>"><?php print $BankName[$manage->transfer_name]; ?></option>
                                                                    <option value="">-- Select Here --</option>
                                                                    <option value="1">MetroBank</option>
                                                                    <option value="2">Banco De Oro (BDO)</option>
                                                                    <option value="3">Land Bank</option>
                                                                    <option value="4">Philippine National Bank (PNB)</option>
                                                                    <option value="5">EastWest Bank</option>
                                                                    <option value="6">Union Bank</option>
                                                                    <option value="7">Security Bank</option>
                                                                    <option value="8">China Bank</option>
                                                                    <option value="9">Bank of the Philippine Islands (BPI)</option>
                                                                    <option value="11">PS Bank (Philippine Savings Bank)</option>
                                                                    <?php

                                                                } else if ($manage->transfer_name == 11) {

                                                                    ?>
                                                                    <option value="<?php print $manage->transfer_name?>"><?php print $BankName[$manage->transfer_name]; ?></option>
                                                                    <option value="">-- Select Here --</option>
                                                                    <option value="1">MetroBank</option>
                                                                    <option value="2">Banco De Oro (BDO)</option>
                                                                    <option value="3">Land Bank</option>
                                                                    <option value="4">Philippine National Bank (PNB)</option>
                                                                    <option value="5">EastWest Bank</option>
                                                                    <option value="6">Union Bank</option>
                                                                    <option value="7">Security Bank</option>
                                                                    <option value="8">China Bank</option>
                                                                    <option value="9">Bank of the Philippine Islands (BPI)</option>
                                                                    <option value="10">UCPB (United Coconut Planters Bank)</option>
                                                                    <?php

                                                                }

                                                            }
                                                        
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-12" id="money_transfer_field">
                                                <label class="control-label text-sm">Money Transfer <strong class="text-danger">*</strong></label>
                                                <label class="error text-danger font-weight-bold text-sm ml-2 errorMoneyTransfer" for="money_transfer"></label>
                                                <div class="input-group input-group-sm">
                                                    <select name="money_transfer" class="form-control text-sm money_transfer" id="money_transfer">
                                                        <option value="">--Select Item--</option>
                                                        <option value="1">M Lhuillier</option>
                                                        <option value="2">Cebuana</option>
                                                        <option value="3">Palawan</option>
                                                        <option value="4">Western Union</option>
                                                    </select>
                                                </div>
                                            </div>                                
                                            <div class="form-group col-md-12" id="account_name_field">
                                                <label class="control-label text-sm">Account Name <strong class="text-danger">*</strong></label>
                                                <label class="error text-danger font-weight-bold text-sm ml-2 errorAccountName" for="account_name"></label>                                    
                                                <div class="input-group input-group-sm">
                                                    <input type="text" name="account_name" value="{{ $manage->account_name }}" class="form-control text-sm account_name" id="account_name" placeholder="Account Name"/>
                                                </div>                                    
                                            </div>
                                            <div class="form-group col-md-12" id="account_no_field">
                                                <label class="control-label text-sm">Account No. <strong class="text-danger">*</strong></label>
                                                <label class="error text-danger font-weight-bold text-sm ml-2 errorAccountNo" for="account_no"></label>                                    
                                                <div class="input-group input-group-sm">
                                                    <input type="number" name="account_no" value="{{ $manage->account_number }}" class="form-control text-sm account_no" id="account_no" placeholder="Account No."/>
                                                </div>                                    
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label class="control-label text-sm">Registration Date</label>
                                                <label class="error text-danger font-weight-bold text-sm ml-2 errorDateRegistration" for="date_of_registration"></label>
                                                <div class="input-group input-group-sm mb-1">
                                                    <input type="date" name="date_of_registration" value="{{ $manage->date_registration }}" class="form-control text-sm date_of_registration" id="date_of_registration"/>                                        
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label class="control-label text-sm">Years of Contract <strong class="text-danger">*</strong></label>
                                                <label class="error text-danger font-weight-bold text-sm ml-2 errorTerms" for="terms"></label>
                                                <div class="input-group input-group-sm mb-1">
                                                    <input type="number" name="terms" value="{{ $manage->terms }}" class="form-control text-sm terms" id="terms" placeholder="Years of Contract"/>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label class="control-label text-sm">Date of Start</label>
                                                <label class="error text-danger font-weight-bold text-sm ml-2 errorDateofStartContract" for="date_of_start_contract"></label>
                                                <div class="input-group input-group-sm mb-1">
                                                    <input type="date" name="date_of_start_contract" value="{{ $manage->date_of_start_contract }}" class="form-control text-sm date_of_start_contract" id="date_of_start_contract"/>                                        
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label class="control-label text-sm">End of Contract<strong class="text-danger">*</strong></label>
                                                <label class="error text-danger font-weight-bold text-sm ml-2 errorEndOfTerm" for="end_of_contract"></label>
                                                <div class="input-group input-group-sm mb-1">
                                                    <input type="date" name="end_of_contract" value="{{ $manage->end_of_contract }}" class="form-control text-sm end_of_contract" id="end_of_contract"/>                                        
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary" data-id="{{ $manage->user_id }}">Save Changes</button>
                                        <a href="#" class="btn btn-secondary btn_close">Close</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <form method="POST" id="edit-sub-receiver-details">
                        @csrf
                        <div class="modal fade" id="edit_sub_receiver_details" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalLabel">Edit Sub Receiver Details</h5>
                                    </div>
                                    <div class="modal-body">
                                    <?php 

                                        if($transaction_details == true){

                                            ?>
                                            <div class="form-row col-md-11 center mt-3">
                                                <div class="form-group col-md-12" id="">
                                                    <label class="control-label text-sm">Sub Receiver Name <strong class="text-danger">*</strong></label>
                                                    <label class="error text-danger font-weight-bold text-sm ml-2 errorAccountName" for="account_name"></label>
                                                    <div class="input-group input-group-sm">
                                                        <input type="text" value="{{ $transaction_details->sub_receiver_name }}" name="sub_receiver_name" class="form-control text-sm sub_receiver_name" id="sub_receiver_name"/>                                        
                                                    </div>
                                                    <input type="text" name="user_id" value="{{ $manage->user_id }}" class="form-control text-sm user_id" id="user_id" hidden/>
                                                </div>
                                                <div class="form-group col-md-12" id="">
                                                    <label class="control-label text-sm">Contact No <strong class="text-danger">*</strong></label>
                                                    <label class="error text-danger font-weight-bold text-sm ml-2" for="errorAccountNo"></label>
                                                    <div class="input-group input-group-sm">
                                                        <input type="text" value="{{ $transaction_details->sub_contact_no }}" name="sub_contact_no" class="form-control text-sm sub_contact_no" id="sub_contact_no"/>                                        
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-12" id="">
                                                    <label class="control-label text-sm">Address <strong class="text-danger">*</strong></label>
                                                    <label class="error text-danger font-weight-bold text-sm ml-2" for="errorAccountNo"></label>
                                                    <div class="input-group input-group-sm">
                                                        <input type="text" value="{{ $transaction_details->sub_address }}" name="sub_address" class="form-control text-sm sub_address" id="sub_address"/>                                        
                                                    </div>
                                                </div>
                                            </div>
                                            <?php

                                        }                                        

                                    ?>
                                                                            
                                    </div>                                    
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary" data-id="{{ $manage->user_id }}">Save Changes</button>
                                        <a href="#" class="btn btn-secondary btn_close" data-backdrop="static" data-keyboard="false">Close</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="modal fade" id="edit_upload" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalLabel">Upload Valid ID</h5>
                                </div>
                                <div class="modal-body">
                                    <div class="col-md-12">
                                        <form class="dropzone" id="dropzoneForm" action="{{ route('admin.slots.update_sub_valid_id') }}">
                                            @csrf
                                        </form>
                                        <input type="text" value="{{ $manage->user_id }}" name="user_id" id="user_id" hidden/>
                                    </div>                                                                                                                
                                </div>                                    
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-primary" id="btn_upload">Save Changes</button>
                                    <a href="#" class="btn btn-secondary btn_close" data-backdrop="static" data-keyboard="false">Close</a>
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

@push('js')
<script>

    $('#bank_account_field').attr('hidden', true);
    $('#money_transfer_field').attr('hidden', true);
    $('#account_name_field').attr('hidden', true);
    $('#account_no_field').attr('hidden', true);
    $('#control_no_field').attr('hidden', true);
    $('#gcash_field').attr('hidden', true);

    $('#btn_edit').attr('hidden', false);
    $('#btn_back').attr('hidden', true);

    // $('#slot_type').attr('hidden', true);
    // $('#invesment_amount_type').attr('hidden', true);

    // $('#edit-investor').attr('hidden', true);

    $(document).on('change', '#transfer_type', function() {

        var transfer_type = $('#transfer_type').val();

        if (transfer_type == 0) {

            $('#bank_account_field').attr('hidden', true);
            $('#money_transfer_field').attr('hidden', true);
            $('#account_name_field').attr('hidden', true);
            $('#account_no_field').attr('hidden', true);
            $('#valid_id_field').attr('hidden', true);
            $('#gcash_field').attr('hidden', true);

            // $('#bank_account').val("");
            // $('#money_transfer').val("");
            // $('#gcash').val("");
            // $('#bank_account').val("");
            // $('#account_name').val("");
            // $('#account_no').val("");
            // $('#control_no_field').attr('hidden', true);
            // $('.errorTransferType').css("display", "inline");

        } else if (transfer_type == 1) {

            $('#bank_account_field').attr('hidden', false);
            $('#money_transfer_field').attr('hidden', true);
            $('#account_name_field').attr('hidden', false);
            $('#account_no_field').attr('hidden', false);
            $('#gcash_field').attr('hidden', true);

            $('#money_transfer').val("");
            $('#gcash').val("");

        } else if (transfer_type == 2) {

            $('#bank_account_field').attr('hidden', true);
            $('#money_transfer_field').attr('hidden', false);
            $('#account_name_field').attr('hidden', true);
            $('#account_no_field').attr('hidden', true);
            $('#gcash_field').attr('hidden', true);

            $('#bank_account').val("");
            $('#account_name').val("");
            $('#account_no').val("");
            // $('#control_no_field').attr('hidden', false);

        } else if (transfer_type == 3) {

            $('#bank_account_field').attr('hidden', true);
            $('#money_transfer_field').attr('hidden', true);
            $('#account_name_field').attr('hidden', true);
            $('#account_no_field').attr('hidden', true);
            $('#valid_id_field').attr('hidden', true);
            $('#gcash_field').attr('hidden', false);

            $('#money_transfer').val("");
            $('#bank_account').val("");
            $('#account_name').val("");
            $('#account_no').val("");

        }

    });

    $(document).on('change', '#money_transfer', function() {

        $('.errorMoneyTransfer').css("display", "none");

    });

    $('#btn_change').click(function(event){

        event.preventDefault();

    });

    $('.btn_close').click(function(event){

        event.preventDefault();

    });

    $('#slot').on('keyup change', function() {

        var slot = $('#slot').val();
        var slot_result = slot * 10000;

        var result = "Total slot : " + slot_result.toFixed(2);
        var total_amount = slot_result.toFixed(2);

        $('#slot_total').text(result);
        $('#slot_amount').val(total_amount);

    });

    $('.btn_close').click(function(){

        Swal.fire({
            icon: 'question',
            text: 'Do you want close without saving?',
            showCancelButton: true,
            confirmButtonText: `Close`,
            denyButtonText: `Cancel`,
        }).then((result) => {

            /* Read more about isConfirmed, isDenied below */

            if (result.isConfirmed) {

                location.reload();

            } else {

                Swal.fire({
                    icon: "error",
                    html: 'Operation has been cancelled',
                    confirmButtonText: 'Close'
                })

            }

        })

    })

    Dropzone.options.dropzoneForm = {

        autoProcessQueue: false,
        acceptedFiles: ".png,.jpg,.gif,.bmp,.jpeg",
        addRemoveLinks: true,
        init: function(){

            var submitButton = document.querySelector("#btn_upload");
            myDropzone = this;
            

            this.on("addedfile", function(file) {

                if (this.files[1] != null) {

                    this.removeFile(this.files[0]);

                }

            }); 

            submitButton.addEventListener('click', function() {

                var files = myDropzone.files.length;

                if (files == 0) {

                    Swal.fire({
                        icon: "warning",
                        html: 'Please Attach File',
                        confirmButtonText: 'Close'
                    })
                    
                } else {

                    Swal.fire({
                        icon: 'question',
                        text: 'Do you want to save changes?',
                        showCancelButton: true,
                        confirmButtonText: `Save`,
                        denyButtonText: `Cancel`,
                    }).then((result) => {

                        /* Read more about isConfirmed, isDenied below */

                        if (result.isConfirmed) {

                            myDropzone.processQueue();

                        } else {

                            Swal.fire({
                                icon: "error",
                                html: 'Operation has been cancelled',
                                confirmButtonText: 'Close'
                            })

                        }

                    })

                }
                

            });

            this.on("sending", function(data, xhr, formData) {
                formData.append("user_id", $('#user_id').val());
                formData.append("_token", "{{ csrf_token() }}");
            });

            this.on("complete", function(file) {

                Swal.fire({
                    icon: "success",
                    html: 'Successfully Uploaded',
                    confirmButtonText: 'Close'
                }).then((result) => {
                    location.reload();
                });

            });

            this.on("error", function(file, response) {

                Swal.fire({
                    html: 'An error occurred while uploading deposit details. <br> Please try again. ',
                    icon: "info",
                    confirmButtonText: 'Close'
                });

                // this.removeFile(file);

            });

        },

    };

</script>

@endpush