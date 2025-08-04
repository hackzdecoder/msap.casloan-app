@extends('layouts.app', ['class' => 'bg-default'])

@section('content')

<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class="font-weight-bold">{{ __('Add Investor') }}</label>
                    </div>
                    <div class="col-md-12 center">
                        <div class="row col-md-11 center mt-4">
                            <div class="container">
                                <ul class="nav nav-tabs">
                                    <li><h4>Investor Details</h4></li>
                                </ul>
                            </div>
                        </div>
                        <form method="POST" id="create-investor" enctype="multipart/form-data">
                            @csrf
                            <div class="col-md-12">                                
                                <div class="col-md-12 mt-3">
                                    <div class="form-row col-md-11 center">
                                        <div class="form-group col-md-12">
                                            <label class="control-label text-sm">Fullname <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorFullName" for="full_name"></label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" name="full_name" class="form-control text-sm full_name" id="full_name" placeholder="Name"/>
                                                <input type="text" name="status_update" class="status_update" id="status_update" value="1" hidden/>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label class="control-label text-sm">Contact No. <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorContactNo" for="contact_no"></label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="contact_no" class="form-control text-sm contact_no" id="contact_no" placeholder="Contact No."/>                                        
                                            </div>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label class="control-label text-sm">E-mail <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorEmailAddress" for="email_address"></label>
                                            <div class="input-group input-group-sm">
                                                <input type="email" name="email_address" class="form-control text-sm email_address" id="email_address" placeholder="E-mail Address"/>                                        
                                            </div>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label class="control-label text-sm">Address <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorAddress" for="address"></label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" name="address" class="form-control text-sm address" id="address" placeholder="Address"/>                                        
                                            </div>
                                        </div>                                
                                    </div>                            
                                </div>
                            </div>
                            <div class="row col-md-11 center mb-4">
                                <div class="container">
                                    <ul class="nav nav-tabs">
                                        <li></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="row col-md-11 center">
                                <div class="container">
                                    <ul class="nav nav-tabs">
                                        <li><h4>Transaction Details</h4></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="col-md-12 mt-3">
                                    <div class="form-row col-md-11 center">
                                        <div class="form-group col-md-12">
                                            <label class="control-label text-sm">Investor Code</label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" value="<?php print "INVSTR00"?>{{ $investor_code }}" name="investor_code" class="form-control text-sm investor_code" id="investor_code" ReadOnly/>                                        
                                            </div>
                                        </div>
                                        <div class="form-group col-md-12" >
                                            <label class="control-label text-sm">Investor Type <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorInvestorType" for="investor_type"></label>                             
                                            <div class="input-group input-group-sm">
                                                <select name="investor_type" class="form-control text-sm investor_type" id="investor_type">
                                                    <option value="">--Select Investor Type--</option>
                                                    <option value="1">Adjustable</option>
                                                    <option value="2">Fix</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-12" id="transfer_type_field">
                                            <label class="control-label text-sm">Transfer Type {{--<strong class="text-danger">*</strong>--}}</label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorTransferType" for="transfer_type"></label>                             
                                            <div class="input-group input-group-sm">
                                                <select name="transfer_type" class="form-control text-sm transfer_type" id="transfer_type">
                                                    <option value="">--Select Transfer Type--</option>
                                                    <option value="1">Bank</option>
                                                    <option value="2">Money Transfer</option>
                                                    <option value="3">G-Cash</option>
                                                    <option value="">Checque</option>
                                                </select>
                                            </div>                                    
                                        </div>
                                        <div class="form-group col-md-12" id="gcash_field">
                                            <label class="control-label text-sm">G-Cash No <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorGcash" for="gcash"></label>
                                            <div class="input-group input-group-sm mb-1">
                                                <input type="number" name="gcash" class="form-control text-sm gcash" id="gcash" placeholder="G-Cash Number"/>                                        
                                            </div>
                                        </div>
                                        <div class="form-group col-md-12" id="slot_type">
                                            <label class="control-label text-sm">Slot <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorSlot" for="slot"></label>
                                            <div class="input-group input-group-sm mb-1">
                                                <input type="number" name="slot" class="form-control text-sm slot" id="slot" placeholder="Number of slot"/>                                        
                                            </div>
                                            <input type="text" name="slot_amount" class="form-control text-sm slot_amount" id="slot_amount" hidden/>
                                            <strong class="text-muted text-sm" id="slot_total"></strong>
                                        </div>
                                        <div class="form-group col-md-12" id="invesment_amount_type">
                                            <label class="control-label text-sm">Invest Amount <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorInvestmentAmount" for="investment_amount"></label>
                                            <div class="input-group input-group-sm mb-1">
                                                <input type="number" name="investment_amount" class="form-control text-sm investment_amount" id="investment_amount" placeholder="Investment Amount"/>
                                            </div>
                                            <strong class="text-muted text-sm" id="slot_total"></strong>
                                        </div>
                                        <div class="form-group col-md-12" id="bank_account_field">
                                            <label class="control-label text-sm">Bank Account <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorBankAccount" for="bank_account"></label>
                                            <div class="input-group input-group-sm">
                                                <select name="bank_account" class="form-control text-sm bank_account" id="bank_account">
                                                    <option value="">--Select Bank Name--</option>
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
                                                <input type="text" name="account_name" class="form-control text-sm account_name" id="account_name"/>
                                            </div>                                    
                                        </div>
                                        <div class="form-group col-md-12" id="account_no_field">
                                            <label class="control-label text-sm">Account No. <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorAccountNo" for="account_no"></label>                                    
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="account_no" class="form-control text-sm account_no" id="account_no"/>
                                            </div>                                    
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label class="control-label text-sm">Valid ID Card <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorValidID" for="valid_id"></label>                                    
                                            <div class="input-group input-group-sm">
                                                <input type="text" name="valid_id" class="form-control text-sm valid_id" id="valid_id" placeholder="Valid ID"/>
                                            </div>                                    
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="control-label text-sm">Registration Date</label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorDateRegistration" for="date_of_registration"></label>
                                            <div class="input-group input-group-sm mb-1">
                                                <input type="date" name="date_of_registration" class="form-control text-sm date_of_registration" id="date_of_registration"/>                                        
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="control-label text-sm">Years of Contract <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorTerms" for="terms"></label>
                                            <div class="input-group input-group-sm mb-1">
                                                <input type="number" name="terms" class="form-control text-sm terms" id="terms" placeholder="Years of Contract"/>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="control-label text-sm">Date of Start</label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorDateofStartContract" for="date_of_start_contract"></label>
                                            <div class="input-group input-group-sm mb-1">
                                                <input type="date" name="date_of_start_contract" class="form-control text-sm date_of_start_contract" id="date_of_start_contract"/>                                        
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="control-label text-sm">End of Contract<strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorEndOfTerm" for="end_of_contract"></label>
                                            <div class="input-group input-group-sm mb-1">
                                                <input type="date" name="end_of_contract" class="form-control text-sm end_of_contract" id="end_of_contract"/>                                        
                                            </div>
                                        </div>
                                        <div class="col-md-12 mt-0" id="sub_receiver_status">
                                            <div class="form-row col-md-11 center mt-3">
                                                <div class="col-md-12">
                                                    <div class="form-group col-md-12">
                                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                                            <span class="alert-icon"><i class="fa fa-check"></i></span>
                                                            <span class="alert-text"><strong>Sub Receiver has been added</strong></span>
                                                            <button type="button" class="close" data-id="0" id="remove_sub_receiver_data">
                                                                <span class="fa fa-trash" aria-hidden="true"></span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mt-4 mb-4 text-right">
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </div>
                                    </div>                                    
                                </div>
                            </div>                            
                        </form>                        
                        <div id="form_sub_receiver">

                            <?php

                                $remove_sub_receiver = App\Models\SubReceiver::where('status', 0)->delete();
                                $remove_sub_bank_transfer = App\Models\SubBankTransfer::where('status', 0)->delete();

                                if ($sub_receiver == true) {

                                    ?>
                                    <div class="mt-4" id="sub_receiver_details">
                                        <div class="row col-md-11 center">
                                            <div class="container">
                                                <ul class="nav nav-tabs">
                                                    <li><h4>Sub Receiver Details</h4></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mt-0">
                                            <div class="form-row col-md-11 center mt-3">
                                                <div class="col-md-12">
                                                    <div class="form-group col-md-12">
                                                        
                                                        <div class="table table-responsive">
                                                            <table class="table-bordered col-md-12">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Sub Receiver Name</th>
                                                                        <th>Address</th>
                                                                        <th>Contact No</th>
                                                                        <th>Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td><?php print $sub_receiver->sub_receiver_name; ?></td>
                                                                        <td><?php print $sub_receiver->sub_address; ?></td>
                                                                        <td><?php print $sub_receiver->sub_contact_no; ?> </td>
                                                                        <td><button type="button" class="btn btn-danger btn-sm" data-id="{{ $sub_receiver->user_id }}" id="remove_sub_receiver">Remove</button></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>                                        
                                                </div>                                            
                                            </div>                                    
                                        </div>
                                    </div>
                                    <?php

                                } else {

                                    ?>

                                    <div class="row col-md-11 center mb-3 mt-0">
                                        <div class="container">
                                            <h4><input type="checkbox" id="chkAddReceiver"/> Add Sub Receiver</h4>
                                        </div>
                                    </div>
                                    <div id="add_receiver">
                                        <form method="POST" id="add-sub-receiver">
                                            @csrf
                                            <div class="row col-md-11 center">
                                                <div class="container">
                                                    <ul class="nav nav-tabs">
                                                        <li><h4>Sub Receiver Details</h4></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt-0">
                                                <div class="form-row col-md-11 center mt-3">
                                                    <div class="col-md-12">
                                                        <div class="form-group col-md-12">
                                                            <label class="control-label text-sm">Fullname <strong class="text-danger">*</strong></label>
                                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorSubFullname" for="sub_name"></label>
                                                            <div class="input-group input-group-sm mb-1">
                                                                <input type="text" name="sub_name" class="form-control text-sm sub_name" id="sub_name" placeholder="Sub Receiver Name"/>
                                                            </div>
                                                        </div>
                                                        <div class="form-group col-md-12" id="sub_contact_no_field">
                                                            <label class="control-label text-sm">Contact No <strong class="text-danger">*</strong></label>
                                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorSubContact" for="sub_contact_no"></label>                            
                                                            <div class="input-group input-group-sm mb-1">
                                                                <input type="number" name="sub_contact_no" class="form-control text-sm sub_contact_no" id="sub_contact_no" placeholder="Contact No."/>                                        
                                                            </div>
                                                        </div>
                                                        <div class="form-group col-md-12" id="sub_address_field">
                                                            <label class="control-label text-sm">Address <strong class="text-danger">*</strong></label>
                                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorSubAddress" for="sub_address"></label>
                                                            <div class="input-group input-group-sm mb-1">
                                                                <input type="text" name="sub_address" class="form-control text-sm sub_address" id="sub_address" placeholder="Address"/>                                        
                                                            </div>
                                                        </div>
                                                    </div>                                            
                                                </div>                                    
                                            </div>
                                            <div class="row col-md-11 center">
                                                <div class="container">
                                                    <ul class="nav nav-tabs">
                                                        <li><h4>Transaction Details</h4></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt-0">
                                                <div class="form-row col-md-11 center mt-3">
                                                    <div class="col-md-12">
                                                        <div class="form-group col-md-12" >
                                                            <label class="control-label text-sm">Transfer Type <strong class="text-danger">*</strong></label>
                                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorSubTransferType" for="sub_transfer_type"></label>                             
                                                            <div class="input-group input-group-sm">
                                                                <select name="sub_transfer_type" class="form-control text-sm sub_transfer_type" id="sub_transfer_type">
                                                                    <option value="">--Select Transfer Type--</option>
                                                                    <option value="1">Bank</option>
                                                                    <option value="2">Money Transfer</option>
                                                                    <option value="3">G-Cash</option>
                                                                    <option value="4">Checque</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="form-group col-md-12" id="sub_gcash_field">
                                                            <label class="control-label text-sm">G-Cash No <strong class="text-danger">*</strong></label>
                                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorSubGcash" for="sub_gcash"></label>
                                                            <div class="input-group input-group-sm mb-1">
                                                                <input type="number" name="sub_gcash" class="form-control text-sm sub_gcash" id="sub_gcash" placeholder="G-Cash Number"/>                                        
                                                            </div>
                                                        </div>
                                                        <div class="form-group col-md-12" id="sub_bank_account_field">
                                                            <label class="control-label text-sm">Bank Account <strong class="text-danger">*</strong></label>
                                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorSubBankAccount" for="sub_bank_account"></label>
                                                            <div class="input-group input-group-sm">
                                                                <select name="sub_bank_account" class="form-control text-sm sub_bank_account" id="sub_bank_account">
                                                                    <option value="">--Select Bank Name--</option>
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
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="form-group col-md-12" id="sub_money_transfer_field">
                                                            <label class="control-label text-sm">Money Transfer <strong class="text-danger">*</strong></label>
                                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorSubMoneyTransfer" for="sub_money_transfer"></label>
                                                            <div class="input-group input-group-sm">
                                                                <select name="sub_money_transfer" class="form-control text-sm sub_money_transfer" id="sub_money_transfer">
                                                                    <option value="">--Select Item--</option>
                                                                    <option value="1">M Lhuillier</option>
                                                                    <option value="2">Cebuana</option>
                                                                    <option value="3">Palawan</option>
                                                                    <option value="4">Western Union</option>
                                                                </select>
                                                            </div>
                                                        </div>                                
                                                        <div class="form-group col-md-12" id="sub_account_name_field">
                                                            <label class="control-label text-sm">Account Name <strong class="text-danger">*</strong></label>
                                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorSubAccountName" for="sub_account_name"></label>                                    
                                                            <div class="input-group input-group-sm">
                                                                <input type="text" name="sub_account_name" class="form-control text-sm sub_account_name" id="sub_account_name" placeholder="Account Name"/>
                                                            </div>                                    
                                                        </div>
                                                        <div class="form-group col-md-12" id="sub_account_no_field">
                                                            <label class="control-label text-sm">Account No. <strong class="text-danger">*</strong></label>
                                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorSubAccountNo" for="sub_account_no"></label>                                    
                                                            <div class="input-group input-group-sm">
                                                                <input type="number" name="sub_account_no" class="form-control text-sm sub_account_no" id="sub_account_no" placeholder="Account No."/>
                                                            </div>
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label class="control-label text-sm">Upload Valid ID <strong class="text-danger">*</strong></label>
                                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorUploadImage" for="filename"></label>
                                                            <div class="dropzone" id="dropzoneForm"></div>                                        
                                                            <div class="col-md-12 text-right">
                                                                <table class="mt-0 col-md-12">
                                                                    <tr>
                                                                        <td><label class="mt-2 text-sm">Filename: </label></td>                                            
                                                                        <td><input type="text" name="filename" class="form-control border-0 bg-transparent col-md-12 filename" id="filename" readOnly/></td>
                                                                        <td></td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 mt-4 mb-4 text-right">
                                                            <button type="submit" class="btn btn-primary" id="btn_add_sub_receiver">Add</button>
                                                        </div>
                                                    </div>                                                                                    
                                                </div>                                    
                                            </div> 
                                        </form>
                                    </div>

                                    <?php

                                }

                            ?>
                        </div>
                    </div>
                    <div class="row col-md-11 center mb-4">
                        <div class="container">
                            <ul class="nav nav-tabs">
                                <li></li>
                            </ul>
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

@push('js')

<script>

    $(function() {

        $(document).ready(function(){

            $('#sub_bank_account_field').attr('hidden', true);
            $('#sub_money_transfer_field').attr('hidden', true);
            $('#sub_account_name_field').attr('hidden', true);
            $('#sub_account_no_field').attr('hidden', true);
            $('#sub_control_no_field').attr('hidden', true);
            $('#sub_gcash_field').attr('hidden', true);

            $('#sub_receiver_status').attr('hidden', true);

            $('#add_receiver').attr('hidden', true);

            $('#chkAddReceiver').click(function(){

                if ($('#chkAddReceiver').prop('checked')) {

                    $('#bank_account_field').attr('hidden', true);
                    $('#money_transfer_field').attr('hidden', true);
                    $('#account_name_field').attr('hidden', true);
                    $('#account_no_field').attr('hidden', true);
                    $('#valid_id_field').attr('hidden', true);
                    $('#gcash_field').attr('hidden', true);
                    $('#transfer_type').val("");
                    $('#status_update').val(1);

                    $('#add_receiver').attr('hidden', false);
                    $('#transfer_type_field').attr('hidden', true);

                    $('#sub_transfer_type').val("");
                    $('#sub_gcash').val("");
                    $('#slot').val("");
                    $('#sub_gcash').val("");
                    
                } else {
                    
                    $('#add_receiver').attr('hidden', true);
                    $('#transfer_type_field').attr('hidden', false);
                    $('#sub_bank_account_field').attr('hidden', true);
                    $('#sub_money_transfer_field').attr('hidden', true);
                    $('#sub_account_name_field').attr('hidden', true);
                    $('#sub_account_no_field').attr('hidden', true);
                    $('#sub_control_no_field').attr('hidden', true);
                    $('#sub_gcash_field').attr('hidden', true);

                    $('#sub_transfer_type').val("");

                }

            });

            $(document).on('change', '#sub_transfer_type', function() {

                var sub_transfer_type = $('#sub_transfer_type').val();

                if (sub_transfer_type == 0) {

                    $('#sub_bank_account_field').attr('hidden', true);
                    $('#sub_money_transfer_field').attr('hidden', true);
                    $('#sub_account_name_field').attr('hidden', true);
                    $('#sub_account_no_field').attr('hidden', true);
                    $('#sub_valid_id_field').attr('hidden', true);
                    $('#sub_gcash_field').attr('hidden', true);
                    // $('#control_no_field').attr('hidden', true);
                    // $('.errorTransferType').css("display", "inline");

                } else if (sub_transfer_type == 1) {

                    $('#sub_bank_account_field').attr('hidden', false);
                    $('#sub_money_transfer_field').attr('hidden', true);
                    $('#sub_account_name_field').attr('hidden', false);
                    $('#sub_account_no_field').attr('hidden', false);
                    $('#sub_gcash_field').attr('hidden', true);
                    // $('#control_no_field').attr('hidden', true);

                    // $('.errorTransferType').css("display", "inline");

                } else if (sub_transfer_type == 2) {

                    $('#sub_bank_account_field').attr('hidden', true);
                    $('#sub_money_transfer_field').attr('hidden', false);
                    $('#sub_account_name_field').attr('hidden', true);
                    $('#sub_account_no_field').attr('hidden', true);
                    $('#sub_gcash_field').attr('hidden', true);
                    // $('#sub_contact_no_field').attr('hidden', true);
                    // $('#control_no_field').attr('hidden', false);

                } else if (sub_transfer_type == 3) {

                    $('#sub_address_field').attr('hidden', true);
                    $('#sub_bank_account_field').attr('hidden', true);
                    $('#sub_money_transfer_field').attr('hidden', true);
                    $('#sub_account_name_field').attr('hidden', true);
                    $('#sub_account_no_field').attr('hidden', true);
                    $('#sub_valid_id_field').attr('hidden', true);
                    $('#sub_gcash_field').attr('hidden', false);                    

                }

            });

            $('#remove_sub_receiver_data').click(function(){

                Swal.fire({
                    icon: 'question',
                    text: 'Do you want to remove sub receiver?',
                    showCancelButton: true,
                    confirmButtonText: `Remove`,
                    confirmButtonColor: "#f5365c",
                    denyButtonText: `Cancel`,
                }).then((result) => {

                    /* Read more about isConfirmed, isDenied below */

                    if (result.isConfirmed) {

                        var remove_data_id = $(this).data('id');

                        var get_url = '../slots/remove-sub-data';

                        $.ajax({

                            data: { remove_data_id: remove_data_id},
                            url: get_url,
                            method: 'POST',
                            dataType: 'json',

                        });

                        $('#form_sub_receiver').attr('hidden', false);
                        $('#sub_receiver_status').attr('hidden', true);

                    } else {

                        Swal.fire({
                            icon: "error",
                            html: 'Process has been cancelled',
                            confirmButtonText: 'Close'
                        })

                    }

                })

            });

            $(document).on('change', '#sub_account_name_field', function() {

                $('.errorMoneyTransfer').css("display", "none");

            });

        });

    });

    Dropzone.options.dropzoneForm = {

        url: '../slots/sub-receiver',
        autoProcessQueue: false,
        acceptedFiles: ".png,.jpg,.gif,.bmp,.jpeg",
        addRemoveLinks: true,
        init: function() {

            myDropzone = this;

            var submitButton = document.querySelector("#btn_add_sub_receiver");

            var files = myDropzone.files.length;

            this.on("addedfile", function(file) {

                if (this.files[1] != null) {

                    this.removeFile(this.files[0]);

                }

                // $(".dz-remove").html("<i class='fa fa-trash text-danger mt-1' style='font-size: 1.5em' id='remove_file'></i>");

                var preview = document.getElementsByClassName('dz-preview');
                    
                preview = preview[preview.length - 1];

                var ImgfileName = $('#filename').val(file.name);

                $('.errorUploadImage').html("");

                $('.dz-remove').html("<i class='fa fa-trash text-danger mt-1' style='font-size: 1.5em' id='remove_file'></i>").click(function(){

                    $('#filename').val("");

                    if ($('#filename').val() == "") {

                        $('.errorUploadImage').html("Please upload valid id");

                    }

                });

            });

            submitButton.addEventListener('click', function() {

                $('#add-sub-receiver').validate({

                    errorPlacement: function(error, element) {

                        element.after(error);

                    },

                    rules: {

                        sub_name: {
                            required: true
                        },

                        sub_contact_no: {
                            required: true,
                            maxlength: 11,
                            minlength: 11
                        },

                        sub_address: {
                            required: true
                        },

                        // sub_transfer_type: {
                        //     required: true
                        // },

                        sub_gcash: {
                            required: true,
                            maxlength: 11,
                            minlength: 11
                        },

                        sub_bank_account: {
                            required: true
                        },

                        sub_account_name: {
                            required: true
                        },

                        sub_account_no: {
                            required: true
                        },

                        sub_money_transfer: {
                            required: true
                        },

                        filename: {
                            required: true
                        },

                    },

                    messages: {

                        sub_name: {
                            required: "Field is Required"
                        },

                        sub_contact_no: {
                            required: "Field is Required",
                            maxlength: "11 digits is required",
                            minlength: "11 digits is required"
                        },

                        sub_address: {
                            required: "Field is Required"
                        },

                        // sub_transfer_type: {
                        //     required: "Field is Required"
                        // },

                        sub_gcash: {
                            required: "Field is Required",
                            maxlength: "11 digits is required",
                            minlength: "11 digits is required"
                        },

                        sub_bank_account: {
                            required: "Field is Required"
                        },

                        sub_money_transfer: {
                            required: "Field is Required"
                        },

                        sub_account_name: {
                            required: "Field is Required"
                        },

                        sub_account_no: {
                            required: "Field is Required"
                        },

                        filename: {
                            required: "Please upload valid id"
                        },

                    },

                    submitHandler: function() {

                        Swal.fire({
                            icon: 'question',
                            text: 'Do you want to add receiver?',
                            showCancelButton: true,
                            confirmButtonText: `Add`,
                            denyButtonText: `Cancel`,
                        }).then((result) => {

                            if (result.isConfirmed) {

                                // $('#btn_add_sub_receiver').attr('disabled', true);
                                $('.dz-remove').attr('hidden', true);

                                myDropzone.processQueue();

                            } else {

                                Swal.fire({
                                    icon: "error",
                                    html: 'Process has been cancelled',
                                    confirmButtonText: 'Close'
                                })

                            }

                        })

                    },

                });

            });

            this.on("sending", function(data, xhr, formData) {
                formData.append("sub_name", $('#sub_name').val());
                formData.append("sub_contact_no", $('#sub_contact_no').val());
                formData.append("sub_address", $('#sub_address').val());
                formData.append("sub_transfer_type", $('#sub_transfer_type').val());
                formData.append("sub_gcash", $('#sub_gcash').val());
                formData.append("sub_bank_account", $('#sub_bank_account').val());
                formData.append("sub_account_name", $('#sub_account_name').val());
                formData.append("sub_account_no", $('#sub_account_no').val());
                formData.append("sub_money_transfer", $('#sub_money_transfer').val());
                formData.append("_token", "{{ csrf_token() }}");
            });

            this.on("complete", function(file) {

                Swal.fire({
                    icon: "success",
                    html: 'Sub Receiver has been added',
                    confirmButtonText: 'Close'
                }).then((result) => {
                    // location.reload();
                    $('#sub_receiver_status').attr('hidden', false);
                    $('#form_sub_receiver').attr('hidden', true);
                    $('#filename').val("");
                });

                this.removeFile(file);

                $('.dz-remove').html("<i class='fa fa-trash text-danger mt-1' style='font-size: 1.5em' id='remove_file'></i>");

            });

            this.on("error", function(file, response) {

                Swal.fire({
                    html: 'An error occurred while uploading deposit details. <br> Please try again. ',
                    icon: "info",
                    confirmButtonText: 'Close'
                });

                // this.removeFile(file);

            });

        }

    };

</script>

@endpush
