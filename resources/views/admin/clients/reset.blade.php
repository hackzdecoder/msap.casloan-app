
@extends('layouts.app', ['class' => 'bg-default'])

@section('content')
<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class=" font-weight-900"><span class="fas fa-user-plus"></span> {{ __('Add New Client') }}</label>
                    </div>
                    <form id="renew-loan">
                        @csrf
                        <div class="row col-md-11 center mt-4">
                            <div class="container">
                                <ul class="nav nav-tabs">
                                    <li><h4>Client Details</h4></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-12 mt-3">
                            <div class="form-row col-md-11 center">
                                <div class="form-group col-md-4" >
                                    <label class="control-label text-sm">Fullname </label>
                                    <label class="error text-danger font-weight-bold text-sm ml-2" for="client_name"></label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="client_name" id="client_name" value="{{ $renew_data->client_name }}" placeholder="Name" class="form-control text-sm client_name"/>                                        
                                    </div>
                                    <input type="text" name="client_renew_id" id="client_renew_id" value="{{ $renew_data->client_id }}" class="form-control text-sm client_renew_id" hidden/>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label text-sm">Contact No. </label>
                                    <label class="error text-danger font-weight-bold text-sm ml-2" for="contact_no"></label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" name="contact_no" id="contact_no" value="{{ $renew_data->client_contact_no }}" placeholder="Contact No." class="form-control text-sm contact_no"/>
                                    </div>                                    
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label text-sm">Work </label>
                                    <label class="error text-danger font-weight-bold text-sm ml-2" for="work"></label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="work" id="work" placeholder="Work" value="{{ $renew_data->client_work }}" class="form-control text-sm work"/>
                                    </div>                                    
                                </div>
                                <div class="form-group col-md-8">
                                    <label class="control-label text-sm">Address </label>
                                    <label class="error text-danger font-weight-bold text-sm ml-2" for="address"></label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="address" id="address" value="{{ $renew_data->client_address }}" placeholder="Address" class="form-control text-sm address"/>
                                    </div>                                    
                                </div>
                                <div class="form-group col-md-4 mb-n3">
                                    <label class="control-label text-sm">Requirements <strong class="text-danger">*</strong></label>
                                    <label class="text-danger font-weight-bold text-sm ml-2" id="errorRequirements"></label><br/>
                                    <button type="button" class="btn btn-info select_requirements col-md-12" data-toggle="modal" data-target="#SelectRequirements" data-backdrop="static" data-keyboard="false">-- Select Requirements --</button>
                                </div>
                                <div class="form-group col-md-12 mb-n4">
                                    <label class="control-label text-sm">Add Insurance</label>
                                    <input type="checkbox" name="insurance" id="add_insurance"/>                                    
                                    <div class="row col-md-12 mt-n3" id="add-insurance-form">
                                        <div class="form-group col-md-4" >
                                            <label class="control-label text-sm">Fullname <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2" for="in_fullname"></label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" name="in_fullname" id="in_fullname" placeholder="Name" class="form-control text-sm in_fullname "/>                                        
                                            </div>                                    
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label text-sm">Contact No. <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2" for="in_contact_no"></label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="in_contact_no" id="in_contact_no" placeholder="Contact No." class="form-control text-sm in_contact_no"/>
                                            </div>                                    
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label text-sm">Address <strong class="text-danger">*</strong></label>
                                            <label class="error text-danger font-weight-bold text-sm ml-2" for="in_address"></label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" name="in_address" id="in_address" placeholder="Address" class="form-control text-sm in_address"/>
                                            </div>                                    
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
                                    <li><h4>Loan Details</h4></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-12 mt-3">
                            <div class="form-row col-md-11 center">
                                <div class="form-group col-md-6" >
                                    <label class="control-label font-weight-900 text-sm">Reference No. <strong class="text-danger">*</strong></label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" value="{{ $renew_data->reference_no . ' - ' . '(' . $renew_refno . ')' }}" name="reference_no" id="reference_no" class="form-control text-sm reference_no" readOnly/>
                                    </div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label text-sm">Type of Loan <strong class="text-danger">*</strong></label>
                                    <div class="input-group input-group-sm">
                                        <select name="type_of_loan" id="type_of_loan" class="form-control text-sm type_of_loan">
                                            <option value="0">-- Select --</option>
                                            <option value="1">Business Loan</option>
                                            <option value="2">Salary Loan</option>
                                            <option value="3">OR CR Loan</option>
                                            <option value="4">Property Loan</option>
                                            <option value="5">Teacher's Loan</option>
                                        </select>
                                    </div>
                                    <span class="errorTypeOfLoan text-sm">This field is required</span>
                                </div>                                
                            </div>                            
                        </div>

                        <div class="row col-md-11 center mt-2" id="payment_method_title">
                            <div class="container">
                                <ul class="nav nav-tabs">
                                    <li><h4>Payment Method</h4></li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-12 mt-3" id="payment_method">
                            <div class="form-row col-md-11 center">
                                <div class="form-group col-md-4">
                                    <label class="control-label text-sm">Application Date <strong class="text-danger">*</strong></label>
                                    <label class="error text-danger font-weight-bold text-sm ml-2" for="date_of_application"></label>
                                    <div class="input-group input-group-sm">
                                        <input type="date" name="date_of_application" id="date_of_application" class="form-control text-sm date_of_application"/>
                                    </div>                                    
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label text-sm">Release Date <strong class="text-danger">*</strong></label>
                                    <label class="error text-danger font-weight-bold text-sm ml-2" for="date_of_release"></label>
                                    <div class="input-group input-group-sm">
                                        <input type="date" name="date_of_release" id="date_of_release" class="form-control text-sm date_of_release"/>
                                    </div>                                    
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label text-sm">Maturity Date </label> <label class="control-label text-sm text-danger" id="el_date"></label>
                                    <label class="error text-danger font-weight-bold text-sm ml-2" for="date_of_end_loan"></label>
                                    <div class="input-group input-group-sm">
                                        <input type="date" name="date_of_end_loan" id="date_of_end_loan" class="form-control text-sm date_of_end_loan" readOnly/>
                                    </div>                                    
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label text-sm">Terms <strong class="text-danger">*</strong></label>
                                    <div class="input-group input-group-sm">
                                        <select name="terms" id="terms" class="form-control text-sm terms">
                                            <option value="0">-- Select --</option>
                                            <option value="1">1 Month to Pay (One Time Payment)</option>
                                            <option value="2" class="text-danger" disabled>2 Months to Pay (Temporarily Unavailable)</option>
                                            <option value="3">3 Months to Pay</option>
                                            <option value="4">4 Months to Pay</option>
                                            <option value="5">5 Months to Pay</option>
                                            <option value="6">6 Months to Pay</option>
                                            <option value="7">7 Months to Pay</option>
                                            <option value="8">8 Months to Pay</option>
                                            <option value="9" class="text-danger" disabled>9 Months to Pay (Temporarily Unavailable)</option>
                                            <option value="10">10 Months to Pay</option>
                                            <option value="11" class="text-danger" disabled>11 Months to Pay (Temporarily Unavailable)</option>
                                            <option value="12" class="text-danger" disabled>12 Months to Pay (Temporarily Unavailable)</option>
                                        </select>
                                    </div>
                                    <span class="errorTerms text-sm">This field is required</span>
                                </div>                                
                                <div class="form-group col-md-6">
                                    <label for="loan" class="control-label text-sm">Loan Amount <strong class="text-danger">*</strong></label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="loanAmount" id="loanAmount" placeHolder="Loan Amount" class="form-control text-sm loanAmount"/>
                                    </div>                                    
                                    <span class="errorLoanAmount text-sm">This field is required</span>
                                    <span class="errorRequiredLoanAmount text-sm">***Desired amount for 6 - 12 months is 25,000 or more than***</span>
                                    <span class="errorNumericAccept text-sm">Input digits (0 - 9)</span>
                                </div>                                
                            </div>                            
                            <div class="col-md-12 center">
                                <div class="form-row col-md-11 center">                                
                                    <div class="form-group col-md-6 mt-0">
                                        <div class="input-group input-group-sm">                                        
                                            <div class="form-check form-check-vertical">

                                                <div class="col-md-12">                                                
                                                    <input type="radio" name="radioPaymentType" class="form-check-input" id="check_0">
                                                    <label class="control-label text-sm form-check-label font-weight-600">Every Cut-off Payment</label><br/>
                                                    <div class="col-md-12 text-sm errorUncheckedRequirements" id="errorUncheckedRequirements">
                                                        <span>This field is required</span>
                                                    </div>                                                    
                                                </div>

                                                <div class="col-md-12 mt-2">
                                                    <input type="radio" name="radioPaymentType" class="form-check-input" id="check_1">
                                                    <label for="check_1" class="control-label text-sm form-check-label font-weight-600">Weekly Payment</label><br/>
                                                    <div class="col-md-12 text-sm errorUncheckedRequirements" id="errorUncheckedRequirements">
                                                        <span>This field is required</span>
                                                    </div>
                                                </div>

                                                <div class="col-md-12 mt-2">
                                                    <input type="radio" name="radioPaymentType" class="form-check-input" id="check_2">
                                                    <label for="check_2" class="control-label text-sm form-check-label font-weight-600">Monthly Payment</label><br/>
                                                    <div class="col-md-12 text-sm errorUncheckedRequirements" id="errorUncheckedRequirements">
                                                        <span>This field is required</span>
                                                    </div>
                                                </div>

                                                <div class="col-md-12 mt-2">
                                                    <input type="radio" name="radioPaymentType" class="form-check-input" id="check_3">
                                                    <label for="check_2" class="control-label text-sm form-check-label font-weight-600">One Time Payment </label><br/>
                                                    <div class="col-md-12 text-sm errorUncheckedRequirements" id="errorUncheckedRequirements">
                                                        <span>This field is required</span>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 center">
                                <div class="form-row col-md-11 center mt-0" id="select_every_cutoff">
                                    <div class="form-group col-md-6">
                                        <label class="control-label text-sm">Select First Cutoff <strong class="text-danger">*</strong></label>
                                        <div class="input-group input-group-sm">
                                            <input type="date" name="first_cutoff" id="first_cutoff" class="form-control text-sm first_cutoff"/>
                                            <div class="col-md-12 text-sm errorFirstCutoff" id="error1stCutoff">
                                                <span>This field is required</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="control-label text-sm">Select Second Cutoff <strong class="text-danger">*</strong></label>
                                        <div class="input-group input-group-sm">
                                            <input type="date" name="second_cutoff" id="second_cutoff" class="form-control text-sm second_cutoff"/>
                                            <div class="col-md-12 text-sm errorSecondCutoff" id="errorSecondCutoff">
                                                <span>This field is required</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-row col-md-11 center mt-0" id="select_weekly_cutoff">
                                    <div class="form-group col-md-6">
                                        <label class="control-label text-sm">Select Date <strong class="text-danger">*</strong></label>
                                        <input type="date" name="weekly_cutoff" id="weekly_cutoff" class="form-control text-sm weekly_cutoff"/>
                                        <div class="col-md-12 text-sm errorWeeklyCutoff" id="errorWeeklyCutoff">
                                            <span>This field is required</span>
                                        </div>
                                    </div>                                
                                    <div class="form-group col-md-6">
                                        <label class="control-label text-sm">(Day of the Week)</label>
                                        <input type="text" name="dayOfTheWeek" id="dayOfTheWeek" class="form-control text-sm dayOfTheWeek" readOnly/>
                                    </div>
                                </div>
                                <div class="form-row col-md-11 center mt-0" id="select_monthly_cutoff">
                                    <div class="form-group col-md-6">
                                        <label class="control-label text-sm">Select Date <strong class="text-danger">*</strong></label>
                                        <div class="input-group input-group-sm">
                                            <input type="date" name="monthly_cutoff" id="monthly_cutoff" class="form-control text-sm monthly_cutoff"/>                                        
                                        </div> 
                                        <div class="col-md-12 text-sm errorMonthlyCutoff" id="errorMonthlyCutoff">
                                            <span>This field is required</span>
                                        </div>                                   
                                    </div>
                                </div>
                                <div class="form-row col-md-11 center mt-0" id="select_one_time_payment">
                                    <div class="form-group col-md-6">
                                        <label class="control-label text-sm">Select Date (One time payment)<strong class="text-danger">*</strong></label>
                                        <div class="input-group input-group-sm">
                                            <input type="date" name="one_time_payment" id="one_time_payment" class="form-control text-sm one_time_payment"/>
                                        </div>
                                        <div class="col-md-12 text-sm errorOneTimePayment" id="errorOneTimePayment">
                                            <span>This field is required</span>
                                        </div>
                                        <div class="input-group input-group-sm mt-3 ml-5">
                                            <input type="radio" name="oneTimeInterest" id="oneTimeOpt1"/><span class="ml-1 mr-4"> 10% Interest</span> <input type="radio" name="oneTimeInterest" id="oneTimeOpt2"/><span class="ml-1">14% Interest</span>
                                            <div class="col-md-12 text-sm errorOneTimeInterest" id="errorOneTimeInterest">
                                                <span>Please Select Interest</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-10 mt-0 center">
                            <button type="button" class="btn btn-default btn-sm btn-calculate" id="btn-calculate">Calculate</button>
                        </div>

                        <div class="row col-md-11 center mt-5" id="totalComputationShow" style="display: none">
                            <div class="container">
                                <ul class="nav nav-tabs">
                                    <li><h3>Total Computation</h3></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-12 mt-4">
                            <div class="form-row col-md-11 center">
                                <div class="form-group col-md-12" >
                                    <div class="table table-responsive align-items-center">
                                        <div id="loadComputation"></div>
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
                        @include('admin.clients.button-submit')
                        <!-- Modal -->
                        <div class="modal fade mt-5" id="SelectRequirements" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h3 class="modal-title" id="exampleModalLabel">Requirements</h3>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <input class = "messageCheckbox" name = "requirements" type="checkbox" value = "PHOTOCOPY OF ID">&nbspPHOTOCOPY OF ID <br/>
                                        <input class = "messageCheckbox" name = "requirements" type="checkbox" value = "BRGY. CLEARANCE">&nbspBRGY. CLEARANCE<br/>
                                        <input class = "messageCheckbox" name = "requirements" type="checkbox" value = "COMPANY ID">&nbspCOMPANY ID<br/>
                                        <input class = "messageCheckbox" name = "requirements" type="checkbox" value = "ATM WITH PIC">&nbspPROOF OF ATM<br/>
                                        <input class = "messageCheckbox" name = "requirements" type="checkbox" value = "PROOF OF PAYSLIP">&nbspPROOF OF PAYSLIP<br/>
                                        <input class = "messageCheckbox" name = "requirements" type="checkbox" value = "SKETCH OF HOME ADDRESS">&nbspSKETCH OF HOME ADDRESS<br/>
                                        <input class = "messageCheckbox" name = "requirements" type="checkbox" value = "TITLE OF OWNERSHIP(OCT/TCT/CCT)">&nbspTITLE OF OWNERSHIP(OCT/TCT/CCT)<br/>
                                        <input class = "messageCheckbox" name = "requirements" type="checkbox" value = "REAL ESTATE TAX RECEIPT (RETR)">&nbspREAL ESTATE TAX RECEIPT (RETR)<br/>
                                        <input class = "messageCheckbox" name = "requirements" type="checkbox" value = "VICINITY MAP">&nbspVICINITY MAP<br/>
                                        <input class = "messageCheckbox" name = "requirements" type="checkbox" value = "PICTURE OF PROPERTY">&nbspPICTURE OF PROPERTY<br/>
                                        <input class = "messageCheckbox" name = "requirements" type="checkbox" value = "ORIGINAL COPY OF OR CR">&nbspORIGINAL COPY OF OR CR<br/>
                                        <input class = "messageCheckbox" name = "requirements" type="checkbox" value = "EVIDENCE THAT YOU OWN A BUSINESS">&nbspEVIDENCE THAT YOU OWN A BUSINESS<br/>
                                        <input class = "messageCheckbox" name = "requirements" type="checkbox" value = "PROOF OF INCOME">&nbspPROOF OF INCOME<br/>
                                        <input class = "messageCheckbox" name = "requirements" type="checkbox" value = "CO-MAKER WITH VALID ID">&nbspCO-MAKER WITH VALID ID<br/>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-primary" data-dismiss="modal">Save changes</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 mt-4" hidden>
                            <div class="form-row col-md-11 center">
                                <div class="form-group col-md-4" >
                                    <label class="control-label text-sm">Payable Amount </label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="totalPayableAmount" id="totalPayableAmount" class="form-control text-sm totalPayableAmount" ReadOnly/>
                                    </div>                                    
                                </div>                                
                            </div>
                            <div class="form-row col-md-11 center mt--2">
                                <div class="form-group col-md-4" >
                                    <label class="control-label text-sm">Interest </label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="totalInterest" id="totalInterest" class="form-control text-sm totalInterest" ReadOnly/>
                                    </div>                                    
                                </div>                                
                            </div>
                            <div class="form-row col-md-11 center mt--2">
                                <div class="form-group col-md-4" >
                                    <label class="control-label text-sm">Interest Percentage </label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="interestPercentage" id="interestPercentage" class="form-control text-sm interestPercentage" ReadOnly/>
                                    </div>                                    
                                </div>                                
                            </div>
                            <div class="form-row col-md-11 center mt--2">
                                <div class="form-group col-md-4" >
                                    <label class="control-label text-sm">CutOff Payment </label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="totalCutOffPayment" id="totalCutOffPayment" class="form-control text-sm totalCutOffPayment" ReadOnly/>
                                    </div>                                    
                                </div>                                
                            </div>
                            <div class="form-row col-md-11 center mt--2">
                                <div class="form-group col-md-4" >
                                    <label class="control-label text-sm">Weekly Payment </label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="totalWeeklyPayment" id="totalWeeklyPayment" class="form-control text-sm totalWeeklyPayment" ReadOnly/>
                                    </div>                                    
                                </div>                                
                            </div>
                            <div class="form-row col-md-11 center mt--2">
                                <div class="form-group col-md-4" >
                                    <label class="control-label text-sm">Monthly Payment </label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="totalMonthlyPayment" id="totalMonthlyPayment" class="form-control text-sm totalMonthlyPayment" ReadOnly/>
                                    </div>                                    
                                </div>                                
                            </div>
                            <div class="form-row col-md-11 center mt--2">
                                <div class="form-group col-md-4" >
                                    <label class="control-label text-sm">Penalty </label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="totalPenalty" id="totalPenalty" class="form-control text-sm totalPenalty" ReadOnly/>
                                    </div>                                    
                                </div>                                
                            </div>
                        </div>                        
                    </form>
                    <div class="card-footer mt-5">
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


