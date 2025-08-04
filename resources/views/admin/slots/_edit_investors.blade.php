@extends('layouts.app', ['class' => 'bg-default'])

@section('content')

<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class="font-weight-bold">{{ __('Edit Investor') }}</label>
                    </div>
                    <div class="col-md-12 center">
                        <form method="POST" id="edit-investor">
                            @csrf
                            <div class="row col-md-11 center mt-4">
                                <div class="container">
                                    <ul class="nav nav-tabs">
                                        <li><h4>Investor Details</h4></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-12">                                
                                <div class="col-md-12 mt-3">
                                    <div class="form-row col-md-11 center">
                                        <div class="form-group col-md-12" id="">
                                            <label class="control-label text-sm">Fullname <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorFullName" for="full_name"></label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" value="{{ $edit_data->name }}" name="full_name" class="form-control text-sm full_name" id="full_name"/>                                        
                                            </div>
                                        </div>
                                        <div class="form-group col-md-12" id="">
                                            <label class="control-label text-sm">Contact No. <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorContactNo" for="contact_no"></label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" value="{{ $edit_data->phone_number }}" name="contact_no" class="form-control text-sm contact_no" id="contact_no"/>                                        
                                            </div>
                                        </div>                                
                                        <div class="form-group col-md-12" id="">
                                            <label class="control-label text-sm">Address <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorAddress" for="address"></label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" value="{{ $edit_data->address }}" name="address" class="form-control text-sm address" id="address"/>                                        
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
                                        <li><h4>Account Details</h4></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-12">                                
                                <div class="col-md-12 mt-3">
                                    <div class="form-row col-md-11 center">
                                        <div class="form-group col-md-6" id="">
                                            <label class="control-label text-sm">E-mail Address <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorEmailAddress" for="email_address"></label>
                                            <div class="input-group input-group-sm">
                                                <input type="email" value="{{ $edit_data->email }}" name="email_address" class="form-control text-sm email_address" id="email_address" ReadOnly/>                                        
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6" id="">
                                            <label class="control-label text-sm">Password <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorPassword" for="full_name"></label>
                                            <div class="input-group input-group-sm">
                                                <input type="password" value="{{ $edit_data->generated_password }}" name="password" class="form-control text-sm password" id="password" ReadOnly/>
                                            </div>
                                            <input type="checkbox" class="mt-2" name="show_password" id="show_password"/> <span>Show Password</span>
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
                                        <?php

                                            if ($edit_data->transfer_type == null) {

                                                ?>

                                                <div class="form-group col-md-12" hidden>
                                                    <label class="control-label text-sm">Transfer Type <strong class="text-danger">*</strong></label>
                                                    <div class="input-group input-group-sm">
                                                        <select name="transfer_type" class="form-control text-sm transfer_type" id="transfer_type">
                                                            <?php

                                                                if ($edit_data->transfer_type == null) {

                                                                    print '<option>No transfer type has been set</option>                                                                    
                                                                           <option value="1">Bank</option>
                                                                           <option value="2">Money Transfer</option>
                                                                           <option value="3">G-Cash</option>
                                                                           <option value="4">Checque</option>';

                                                                } else {

                                                                    $transferType = array(
                                                                                1 => "Bank", 
                                                                                2 => "Money Transfer", 
                                                                                3 => "G-Cash");

                                                                    if ($edit_data->transfer_type == 1) {

                                                                        print '<option value="'.$edit_data->transfer_type.'">'.$transferType[$edit_data->transfer_type].'</option>
                                                                               <option value="2">Money Transfer</option>
                                                                               <option value="3">G-Cash</option>
                                                                               <option value="">Checque</option>';

                                                                    } else if ($edit_data->transfer_type == 2){

                                                                        print '<option>'.$transferType[$edit_data->transfer_type].'</option>
                                                                               <option value="1">Bank</option>
                                                                               <option value="3">G-Cash</option>
                                                                               <option value="">Checque</option>';

                                                                    } else if ($edit_data->transfer_type == 3){

                                                                        print '<option>'.$transferType[$edit_data->transfer_type].'</option>
                                                                               <option value="1">Bank</option>
                                                                               <option value="2">Money Transfer</option>
                                                                               <option value="">Checque</option>';

                                                                    }

                                                                }
                                                            
                                                            ?>
                                                        </select>
                                                    </div>                                    
                                                </div>

                                                <?php

                                            } else {

                                                ?>

                                                <div class="form-group col-md-12">
                                                    <label class="control-label text-sm">Transfer Type <strong class="text-danger">*</strong></label>
                                                    <div class="input-group input-group-sm">
                                                        <select name="transfer_type" class="form-control text-sm transfer_type" id="transfer_type">
                                                            <?php

                                                                if ($edit_data->transfer_type == null) {

                                                                    print '<option>No transfer type has been set</option>                                                                    
                                                                           <option value="1">Bank</option>
                                                                           <option value="2">Money Transfer</option>
                                                                           <option value="3">G-Cash</option>
                                                                           <option value="4">Checque</option>';

                                                                } else {

                                                                    $transferType = array(
                                                                                1 => "Bank", 
                                                                                2 => "Money Transfer", 
                                                                                3 => "G-Cash");

                                                                    if ($edit_data->transfer_type == 1) {

                                                                        print '<option value="'.$edit_data->transfer_type.'">'.$transferType[$edit_data->transfer_type].'</option>
                                                                               <option value="2">Money Transfer</option>
                                                                               <option value="3">G-Cash</option>
                                                                               <option value="">Checque</option>';

                                                                    } else if ($edit_data->transfer_type == 2){

                                                                        print '<option>'.$transferType[$edit_data->transfer_type].'</option>
                                                                               <option value="1">Bank</option>
                                                                               <option value="3">G-Cash</option>
                                                                               <option value="">Checque</option>';

                                                                    } else if ($edit_data->transfer_type == 3){

                                                                        print '<option>'.$transferType[$edit_data->transfer_type].'</option>
                                                                               <option value="1">Bank</option>
                                                                               <option value="2">Money Transfer</option>
                                                                               <option value="">Checque</option>';

                                                                    }

                                                                }
                                                            
                                                            ?>
                                                        </select>
                                                    </div>                                    
                                                </div>

                                                <?php

                                            }
                                        
                                        ?>
                                        
                                        <?php

                                            if ($edit_data->transfer_type == 1) {

                                                ?>
                                                <div class="form-group col-md-12" >
                                                    <label class="control-label text-sm">Transfer Name <strong class="text-danger">*</strong></label>
                                                    <div class="input-group input-group-sm">
                                                        <select name="transfer_type" class="form-control text-sm transfer_type" id="transfer_type">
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
                                                                                  10 =>  "UCPB (United Coconut Planters Bank)",
                                                                                  11 =>  "PS Bank (Philippine Savings Bank)");                                                            
                                                            
                                                            ?>
                                                            <option value="<?php $edit_data->transfer_type == 1?>">

                                                                <?php
                                                                
                                                                    if ($edit_data->transfer_type == 1) {

                                                                        print $BankName[$edit_data->transfer_name];

                                                                    } else {

                                                                        $moneyTransfer = array(0 => "",
                                                                                               1 =>  "M Lhuillier", 
                                                                                               2 =>  "Cebuana", 
                                                                                               3 =>  "Palawan",
                                                                                               4 =>  "Western Union");

                                                                        print $moneyTransfer[$edit_data->transfer_name];

                                                                    }
                                                                
                                                                ?>

                                                            </option>

                                                            <?php

                                                                if ($edit_data->transfer_type == 1) {

                                                                    if ($edit_data->transfer_name == 1) {

                                                                        ?>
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

                                                                    } else if ($edit_data->transfer_name == 2) {

                                                                        ?>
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

                                                                    } else if ($edit_data->transfer_name == 3) {

                                                                        ?>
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

                                                                    } else if ($edit_data->transfer_name == 4) {

                                                                        ?>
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

                                                                    } else if ($edit_data->transfer_name == 5) {

                                                                        ?>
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

                                                                    } else if ($edit_data->transfer_name == 6) {

                                                                        ?>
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

                                                                    } else if ($edit_data->transfer_name == 7) {

                                                                        ?>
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

                                                                    } else if ($edit_data->transfer_name == 8) {

                                                                        ?>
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

                                                                    } else if ($edit_data->transfer_name == 9) {

                                                                        ?>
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

                                                                    } else if ($edit_data->transfer_name == 10) {

                                                                        ?>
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

                                                                    } else if ($edit_data->transfer_name == 11) {

                                                                        ?>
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
                                                <div class="form-group col-md-12" id="">
                                                    <label class="control-label text-sm">Account Name <strong class="text-danger">*</strong></label>
                                                    <label class="error text-danger font-weight-bold text-sm ml-2 errorAccountName" for="account_name"></label>
                                                    <div class="input-group input-group-sm">
                                                        <input type="text" value="{{ $edit_data->account_name }}" name="account_name" class="form-control text-sm account_name" id="account_name"/>                                        
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-12" id="">
                                                    <label class="control-label text-sm">Account Number <strong class="text-danger">*</strong></label>
                                                    <label class="error text-danger font-weight-bold text-sm ml-2" for="errorAccountNo"></label>
                                                    <div class="input-group input-group-sm">
                                                        <input type="text" value="{{ $edit_data->account_number }}" name="account_no" class="form-control text-sm account_no" id="account_no"/>                                        
                                                    </div>
                                                </div>
                                                <?php

                                            } else if($edit_data->transfer_type == 2) {

                                                ?>
                                                <div class="form-group col-md-12">
                                                    <label class="control-label text-sm">Money Transfer <strong class="text-danger">*</strong></label>
                                                    <label class="error text-danger font-weight-bold text-sm ml-2 errorMoneyTransfer" for="money_transfer"></label>
                                                    <div class="input-group input-group-sm">
                                                        <select name="money_transfer" class="form-control text-sm money_transfer" id="money_transfer">
                                                            <option value="">
                                                                <?php

                                                                    $moneyTransfer = array(0 => "",
                                                                                        1 =>  "M Lhuillier", 
                                                                                        2 =>  "Cebuana", 
                                                                                        3 =>  "Palawan",
                                                                                        4 =>  "Western Union");

                                                                    print $moneyTransfer[$edit_data->transfer_name];

                                                                ?>
                                                            </option>
                                                            
                                                            <?php

                                                                    if ($edit_data->transfer_name == 1) {

                                                                        ?>
                                                                        <option value="2">Cebuana</option>
                                                                        <option value="3">Palawan</option>
                                                                        <option value="4">Western Union</option>
                                                                        <?php                                                                

                                                                    } else if($edit_data->transfer_name == 2) {

                                                                        ?>
                                                                        <option value="1">M Lhuillier</option>
                                                                        <option value="3">Palawan</option>
                                                                        <option value="4">Western Union</option>
                                                                        <?php

                                                                    } else if($edit_data->transfer_name == 3) {

                                                                        ?>
                                                                        <option value="1">M Lhuillier</option>
                                                                        <option value="2">Cebuana</option>
                                                                        <option value="4">Western Union</option>
                                                                        <?php

                                                                    } else if($edit_data->transfer_name == 4) {

                                                                        ?>
                                                                        <option value="1">M Lhuillier</option>
                                                                        <option value="2">Cebuana</option>
                                                                        <option value="3">Palawan</option>
                                                                        <?php

                                                                    }
                                                                
                                                                ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <?php

                                            } else if($edit_data->transfer_type == 3) {

                                                ?>
                                                <div class="form-group col-md-12">
                                                    <label class="control-label text-sm">G-Cash Number <strong class="text-danger">*</strong></label>
                                                    <label class="error text-danger font-weight-bold text-sm ml-2 errorGCash" for="gcash_no"></label>
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" value="{{ $edit_data->transfer_name }}" class="form-control text-sm gcash_no" id="gcash_no"/>
                                                    </div>
                                                </div>
                                                <?php

                                            }
                                        
                                        ?>
                                        <div class="form-group col-md-12" id="">
                                            <label class="control-label text-sm">Valid ID <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2" for="errorValidId"></label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" value="{{ $edit_data->valid_id }}" name="valid_id" class="form-control text-sm valid_id" id="valid_id"/>                                        
                                            </div>
                                        </div>  
                                        
                                        <div class="form-group col-md-12">
                                            <label class="control-label text-sm">Investment Amount<strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorEndOfTerm" for="end_of_contract"></label>
                                            <div class="input-group input-group-sm mb-1">
                                                <input type="text" value="₱ {{ number_format($edit_data->investment_amount . $edit_data->slot_amount) }}" name="end_of_contract" class="form-control text-sm end_of_contract" id="end_of_contract" readOnly/>                                        
                                            </div>
                                        </div>                                        
                                        
                                        <div class="form-group col-md-4">
                                            <label class="control-label text-sm">Start of Contract<strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorEndOfTerm" for="end_of_contract"></label>
                                            <div class="input-group input-group-sm mb-1">
                                                <input type="text" value="<?php print date("F d, Y", strtotime($edit_data->date_of_start_contract)); ?>" name="end_of_contract" class="form-control text-sm end_of_contract" id="end_of_contract" readOnly/>                                        
                                            </div>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label text-sm">End of Contract<strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorEndOfTerm" for="end_of_contract"></label>
                                            <div class="input-group input-group-sm mb-1">
                                                <input type="text" value="<?php print date("F d, Y", strtotime($edit_data->end_of_contract)); ?>" name="end_of_contract" class="form-control text-sm end_of_contract" id="end_of_contract" readOnly/>                                        
                                            </div>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label class="control-label text-sm">Years of Contract </label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2 errorTerms" for="terms"></label>
                                            <div class="input-group input-group-sm mb-1">
                                                <input type="text" name="terms" value="<?php print $edit_data->terms; ?> Years" class="form-control text-sm terms" id="terms" readOnly/>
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
                            <div id="add_receiver">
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
                                                <label class="control-label text-sm">Valid ID <strong class="text-danger">*</strong></label>
                                                <label class="error text-danger font-weight-bold text-sm ml-2 errorUploadImage" for="filename"></label>
                                                <div class="dropzone" id="dropzoneForm"></div>
                                            </div>
                                        </div>                                                                                    
                                    </div>                                    
                                </div>
                            </div>
                            <div class="col-md-10 mt-0 mb-5 center">
                                <button type="button" class="col-md-12 btn btn-primary" id="btn_update">Update</button>
                            </div>
                        </form>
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
    {{--
    <form method="POST" id="create-sub-receiver">
        @csrf
        <div class="modal fade" id="add-sub-receiver" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel">Sub Receiver Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body form-row">                        
                        <div class="form-group col-md-7">
                            <label class="control-label text-sm"> Name <strong class="text-danger">*</strong></label>
                            <label class="text-danger font-weight-bold text-sm ml-2 errorSubFullname" for="sub_name"></label>
                            <div class="input-group input-group-sm mb-1">
                                <input type="text" name="sub_name" class="form-control text-sm sub_name" id="sub_name" placeholder="Sub Receiver Name"/>
                                <input type="text" name="sub_user_id" value="<?php print $edit_data->user_id; ?>" class="form-control text-sm sub_user_id" id="sub_user_id" hidden/>                                        
                            </div>
                        </div>
                        <div class="form-group col-md-5">
                            <label class="control-label text-sm">Contact No <strong class="text-danger">*</strong></label>
                            <label class="text-danger font-weight-bold text-sm ml-2 errorSubContact" for="sub_contact_no"></label>                            
                            <div class="input-group input-group-sm mb-1">
                                <input type="number" name="sub_contact_no" class="form-control text-sm sub_contact_no" id="sub_contact_no" placeholder="Contact No."/>                                        
                            </div>
                        </div>
                        <div class="form-group col-md-12">
                            <label class="control-label text-sm">Address <strong class="text-danger">*</strong></label>
                            <label class="text-danger font-weight-bold text-sm ml-2 errorSubAddress" for="sub_address"></label>
                            <div class="input-group input-group-sm mb-1">
                                <input type="text" name="sub_address" class="form-control text-sm sub_address" id="sub_address" placeholder="Address"/>                                        
                            </div>
                        </div>
                        <div class="form-group col-md-5" >
                            <label class="control-label text-sm">Transfer Type <strong class="text-danger">*</strong></label>
                            <label class="text-danger font-weight-bold text-sm ml-2 errorSubTransferType" for="sub_transfer_type"></label>                             
                            <div class="input-group input-group-sm">
                                <select name="sub_transfer_type" class="form-control text-sm sub_transfer_type" id="sub_transfer_type">
                                    <option value="0">--Select Transfer Type--</option>
                                    <option value="1">Bank</option>
                                    <option value="2">Money Transfer</option>
                                    <option value="3">G-Cash</option>
                                    <option value="4">Checque</option>
                                </select>
                            </div>                                    
                        </div>
                        <div class="form-group col-md-7" id="sub_gcash_field">
                            <label class="control-label text-sm">G-Cash No <strong class="text-danger">*</strong></label>
                            <label class="text-danger font-weight-bold text-sm ml-2 errorSubGcash" for="sub_gcash"></label>
                            <div class="input-group input-group-sm mb-1">
                                <input type="number" name="sub_gcash" class="form-control text-sm sub_gcash" id="sub_gcash" placeholder="G-Cash Number"/>                                        
                            </div>
                        </div>
                        <div class="form-group col-md-7" id="sub_bank_account_field">
                            <label class="control-label text-sm">Bank Account <strong class="text-danger">*</strong></label>
                            <label class="text-danger font-weight-bold text-sm ml-2 errorSubBankAccount" for="sub_bank_account"></label>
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
                                </select>
                            </div>
                        </div>
                        <div class="form-group col-md-7" id="sub_money_transfer_field">
                            <label class="control-label text-sm">Money Transfer <strong class="text-danger">*</strong></label>
                            <label class="text-danger font-weight-bold text-sm ml-2 errorSubMoneyTransfer" for="sub_money_transfer"></label>
                            <div class="input-group input-group-sm">
                                <select name="sub_money_transfer" class="form-control text-sm sub_money_transfer" id="sub_money_transfer">
                                    <option value="0">--Select Item--</option>
                                    <option value="1">M Lhuillier</option>
                                    <option value="2">Cebuana</option>
                                    <option value="3">Palawan</option>
                                    <option value="4">Western Union</option>
                                </select>
                            </div>
                        </div>                                
                        <div class="form-group col-md-6" id="sub_account_name_field">
                            <label class="control-label text-sm">Account Name <strong class="text-danger">*</strong></label>
                            <label class="text-danger font-weight-bold text-sm ml-2 errorSubAccountName" for="sub_account_name"></label>                                    
                            <div class="input-group input-group-sm">
                                <input type="text" name="sub_account_name" class="form-control text-sm sub_account_name" id="sub_account_name" placeholder="Account Name"/>
                            </div>                                    
                        </div>
                        <div class="form-group col-md-6" id="sub_account_no_field">
                            <label class="control-label text-sm">Account No. <strong class="text-danger">*</strong></label>
                            <label class="text-danger font-weight-bold text-sm ml-2 errorSubAccountNo" for="sub_account_no"></label>                                    
                            <div class="input-group input-group-sm">
                                <input type="number" name="sub_account_no" class="form-control text-sm sub_account_no" id="sub_account_no" placeholder="Account No."/>
                            </div>                                    
                        </div>                        
                        <div class="form-group col-md-6">
                            <label class="control-label text-sm">Upload Valid ID <strong class="text-danger">*</strong></label>
                            <label class="text-danger font-weight-bold text-sm ml-2 errorUploadImage"></label>                            
                            <div class="dropzone" id="dropzoneForm"></div>
                        </div>
                        
                        {{--
                        <div class="col-12 text-right mb-5">
                            <button type="button" class="btn btn-primary btn-sm mt-3" id="btn_add">Add Sub Receiver</button>
                            <button type="button" class="btn btn-danger btn-sm mt-3" id="btn_remove">Remove</button>
                        </div>
                        --}}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" id="btn_submit">Add Sub Receiver</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    --}}
    <div hidden="true" class="separator separator-bottom separator-skew zindex-100">
        <svg x="0" y="0" viewBox="0 0 2560 100" preserveAspectRatio="none" version="1.1" xmlns="http://www.w3.org/2000/svg">
            <polygon class="fill-default" points="2560 0 2560 100 0 100"></polygon>
        </svg>
    </div>
</div>
@endsection