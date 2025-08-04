@extends('layouts.app')

@section('content')
<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class="font-weight-bold">{{ __('Dashboard') }}</label>
                    </div>
                    <div class="col-sm-12 mb-5 col-xl-12">
                        <div class="col-md-12">
                            @if(auth()->user()->investor_type == 1)
                                <div class="row mt--4">
                                    <div class="col-md-4 db__box">
                                        <div class="dbox" >
                                            <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                                <div class="card-body text-left">
                                                    <div>
                                                        <img src="{{ URL::to('/img/gross_income.png') }}" style="width:21.7%;">
                                                        <label class="font-weight-600 ml-2">Gross Sales Income : </label><br/>
                                                    </div>
                                                    <h3 class="" style="margin-left: 30%;">₱ {{ number_format(397899, 2, '.', ',') }}</label><br/>                                                
                                                    <button type="button" class="btn btn-primary btn-sm float-right mt-4 mr-2" data-toggle="modal" data-target="#gross_income_breakdown" data-backdrop="static" data-keyboard="false">View</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 db__box">
                                        <div class="dbox" >
                                            <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                                <div class="card-body text-left">
                                                    <div>
                                                        <img src="{{ URL::to('/img/net_income.png') }}" style="width:19.8%;">
                                                        <label class="font-weight-600 ml-2">Net Sales Income : </label><br/>
                                                    </div>
                                                    <h3 class="" style="margin-left: 30%;">₱ {{ number_format(373887, 2, '.', ',') }}</label><br/>                                                
                                                    <button type="button" class="btn btn-primary btn-sm float-right mt-4 mr-2" data-toggle="modal" data-target="#net_income_breakdown" data-backdrop="static" data-keyboard="false">View</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 db__box">
                                        <div class="dbox" >
                                            <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                                <div class="card-body text-left">
                                                    <div>
                                                        <img src="{{ URL::to('/img/profit_income.png') }}" style="width:19.7%;">
                                                        <label class="font-weight-600 ml-2">Total Profit : </label><br/>
                                                    </div>
                                                    <h3 class="" style="margin-left: 30%;">₱ {{ number_format($total_profit, 2, '.', ',') }}</label><br/>                                                
                                                    <button type="button" class="btn btn-primary btn-sm float-right mt-4 mr-2" data-toggle="modal" data-target="#profit_income_breakdown" data-backdrop="static" data-keyboard="false">View</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 db__box">
                                        <div class="dbox" >
                                            <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                                <div class="card-body text-left">
                                                    <div>
                                                        <img src="{{ URL::to('/img/invesment.png') }}" style="width:20%;">
                                                        <label class="font-weight-600 ml-2">Invesment Amount : </label><br/>
                                                    </div>
                                                    <h3 class="" style="margin-left: 30%;">₱ {{ number_format($adjustable_investment, 2, '.', ',') }}</label><br/>                                                
                                                    <a href="{{route('investor.slots')}}" class="btn btn-primary btn-sm float-right mt-4 mr-2"> View</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>                                    
                                    <div class="col-md-4 db__box">
                                        <div class="dbox" >
                                            <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                                <div class="card-body text-left">
                                                    <div>
                                                        <img src="{{ URL::to('/img/total_loans.png') }}" style="width:22%;">
                                                        <label class="font-weight-600 ml-2">Total Cashout : </label><br/>
                                                    </div>
                                                    <h3 class="" style="margin-left: 30%;">₱ {{ number_format($total_cashout, 2, '.', ',') }}</label><br/>                                                
                                                    <a href="{{ route('investor.investments') }}" class="btn btn-primary btn-sm float-right mt-4 mr-2">Request Cashout</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 db__box">
                                        <div class="dbox" >
                                            <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                                <div class="card-body text-left">
                                                    <div>
                                                        <img src="{{ URL::to('/img/wallet2.jpg') }}" style="width:19.8%;">
                                                        <label class="font-weight-600 ml-2">E Wallet Amount: </label><br/>
                                                    </div>
                                                    <h3 class="" style="margin-left: 30%;">₱ {{ number_format(abs($ewallet->ewallet_amount), 2, '.', ',') }}</label><br/>                                                
                                                    <button type="button" class="btn btn-primary btn-sm float-right mt-4 mr-2" data-toggle="modal" data-target="#quarter_income" data-backdrop="static" data-keyboard="false">View</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 db__box">
                                        <div class="dbox" >
                                            <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                                <div class="card-body text-left">
                                                    <div>
                                                        <img src="{{ URL::to('/img/quarterly.png') }}" style="width:22%;">
                                                        <label class="font-weight-600 ml-2">Total Commision : </label><br/>
                                                    </div>
                                                    <h3 class="" style="margin-left: 30%;">₱ {{ number_format(0, 2, '.', ',') }}</label><br/>                                                
                                                    <button type="button" class="btn btn-primary btn-sm float-right mt-4 mr-2" > View</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 db__box">
                                        <div class="dbox" >
                                            <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                                <div class="card-body text-left">
                                                    <div>
                                                        <img src="{{ URL::to('/img/emergency_loan.png') }}" style="width:18%;">
                                                        <label class="font-weight-600 ml-2">Emergency Loan : </label><br/>
                                                    </div>
                                                    <h3 class="" style="margin-left: 30%;">₱ {{ number_format(0, 2, '.', ',') }}</label><br/>                                                
                                                    <button type="button" class="btn btn-primary btn-sm float-right mt-4 mr-2" data-toggle="modal" data-target="#emergency_loan_form">Request Form</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 db__box">
                                        <div class="dbox" >
                                            <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                                <div class="card-body text-left">
                                                    <div>
                                                        <img src="{{ URL::to('/img/expenses.png') }}" style="width:15%;">
                                                        <label class="font-weight-600 ml-2">Expenses : </label><br/>                                                </div>
                                                    <h3 class="" style="margin-left: 30%;">₱ {{ number_format($expenses, 2, '.', ',') }}</label><br/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 db__box">
                                        <div class="dbox" >
                                            <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                                <div class="card-body text-left">
                                                    <div>
                                                        <img src="{{ URL::to('/img/approved.png') }}" style="width:21.5%;">
                                                        <label class="font-weight-600 ml-2">Approved : </label><br/>                                                
                                                    </div>
                                                    <h3 class="" style="margin-left: 35%;">{{ $approved }}</label><br/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 db__box">
                                        <div class="dbox" >
                                            <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                                <div class="card-body text-left">
                                                    <div>
                                                        <img src="{{ URL::to('/img/cancelled.png') }}" style="width:26%;">
                                                        <label class="font-weight-600 ml-2">Cancelled : </label><br/>                                                
                                                    </div>
                                                    <h3 class="" style="margin-left: 36%;">{{ $cancelled }}</label><br/>
                                                </div>
                                            </div>
                                        </div>
                                    </div> 
                                    <div class="col-md-4 db__box">
                                        <div class="dbox" >
                                            <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                                <div class="card-body text-left">
                                                    <div>
                                                        <img src="{{ URL::to('/img/penalty.jpg') }}" style="width:20%;">
                                                        <label class="font-weight-600 ml-2">Penalties : </label><br/>
                                                    </div>
                                                    <h3 class="" style="margin-left: 30%;">₱ {{ number_format($penalties, 2, '.', '') }}</label><br/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                            @elseif(auth()->user()->investor_type == 2)
                                
                                <div class="row mt--4">
                                    <div class="col-md-4 db__box">
                                        <div class="dbox" >
                                            <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                                <div class="card-body text-left">
                                                    <div>
                                                        <img src="{{ URL::to('/img/profit_income.png') }}" style="width:22%;">
                                                        <label class="font-weight-600 ml-2">Total Profit : </label><br/>
                                                    </div>
                                                    <h3 class="" style="margin-left: 30%;">₱ {{ number_format($total_profit, 2, '.', ',') }}</label><br/>                                                
                                                    <button type="button" class="btn btn-primary btn-sm float-right mt-4 mr-2" data-toggle="modal" data-target="#profit_income_breakdown" data-backdrop="static" data-keyboard="false">View</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 db__box">
                                        <div class="dbox" >
                                            <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                                <div class="card-body text-left">
                                                    <div>
                                                        <img src="{{ URL::to('/img/invesment.png') }}" style="width:22%;">
                                                        <label class="font-weight-600 ml-2">Invesment Amount : </label><br/>
                                                    </div>
                                                    <h3 class="" style="margin-left: 30%;">₱ {{ number_format($fix_investment, 2, '.', ',') }}</label><br/>                                                
                                                    <a href="{{route('investor.slots')}}" class="btn btn-primary btn-sm float-right mt-4 mr-2"> View</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 db__box">
                                        <div class="dbox" >
                                            <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                                <div class="card-body text-left">
                                                    <div>
                                                        <img src="{{ URL::to('/img/wallet2.jpg') }}" style="width:21.5%;">
                                                        <label class="font-weight-600 ml-2">E Wallet Amount: </label><br/>
                                                    </div>
                                                    <h3 class="" style="margin-left: 30%;">₱ {{ number_format(abs($ewallet->ewallet_amount), 2, '.', ',') }}</label><br/>                                                
                                                    <button type="button" class="btn btn-primary btn-sm float-right mt-4 mr-2" data-toggle="modal" data-target="#quarter_income" data-backdrop="static" data-keyboard="false">View</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 db__box">
                                        <div class="dbox" >
                                            <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                                <div class="card-body text-left">
                                                    <div>
                                                        <img src="{{ URL::to('/img/quarterly.png') }}" style="width:20.7%;">
                                                        <label class="font-weight-600 ml-2">Total Commision : </label><br/>
                                                    </div>
                                                    <h3 class="" style="margin-left: 30%;">₱ {{ number_format(0, 2, '.', ',') }}</label><br/>                                                
                                                    <button type="button" class="btn btn-primary btn-sm float-right mt-4 mr-2" > View</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 db__box">
                                        <div class="dbox" >
                                            <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                                <div class="card-body text-left">
                                                    <div>
                                                        <img src="{{ URL::to('/img/total_loans.png') }}" style="width:20.5%;">
                                                        <label class="font-weight-600 ml-2">Total Cashout : </label><br/>
                                                    </div>
                                                    <h3 class="" style="margin-left: 30%;">₱ {{ number_format($total_cashout, 2, '.', ',') }}</label><br/>                                                
                                                    <a href="{{ route('investor.investments') }}" class="btn btn-primary btn-sm float-right mt-4 mr-2">Request Cashout</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 db__box">
                                        <div class="dbox" >
                                            <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                                <div class="card-body text-left">
                                                    <div>
                                                        <img src="{{ URL::to('/img/emergency_loan.png') }}" style="width:18%;">
                                                        <label class="font-weight-600 ml-2">Emergency Loan : </label><br/>
                                                    </div>
                                                    <h3 class="" style="margin-left: 30%;">₱ {{ number_format(0, 2, '.', '') }}</label><br/>                                                
                                                    <button type="button" class="btn btn-primary btn-sm float-right mt-4 mr-2" data-toggle="modal" data-target="#emergency_loan_form">Request Form</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>            
                                </div>
                            @endif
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

    <div class="modal fade" id="emergency_loan_form" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Requests Form</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-row col-md-11 center">
                        <div class="form-group col-md-12" id="">
                            <label class="control-label text-sm">Fullname <strong class="text-danger">*</strong></label>
                            <label class="error text-danger font-weight-bold text-sm ml-2 errorFullName" for="fullname"></label>
                            <div class="input-group input-group-sm">
                                <input type="text" value="<?php print auth()->user()->name; ?>" name="fullname" class="form-control text-sm fullname" id="fullname"/>                                        
                            </div>
                        </div>
                    </div>
                    <div class="form-row col-md-11 center">
                        <div class="form-group col-md-12" id="">
                            <label class="control-label text-sm">E-mail <strong class="text-danger">*</strong></label>
                            <label class="error text-danger font-weight-bold text-sm ml-2 errorFullName" for="email_address"></label>
                            <div class="input-group input-group-sm">
                                <input type="text" value="" name="email_address" class="form-control text-sm email_address" id="email_address"/>                                        
                            </div>
                        </div>
                    </div>
                    <div class="form-row col-md-11 center">
                        <div class="form-group col-md-12" id="">
                            <label class="control-label text-sm">Type of Business <strong class="text-danger">*</strong></label>
                            <label class="error text-danger font-weight-bold text-sm ml-2 errorFullName" for="type_of_business"></label>
                            <div class="input-group input-group-sm">
                                <input type="text" value="" name="type_of_business" class="form-control text-sm type_of_business" id="type_of_business"/>                                        
                            </div>
                        </div>
                    </div>
                    <div class="form-row col-md-11 center">
                        <div class="form-group col-md-12" id="">
                            <label class="control-label text-sm">Monthly Income / Salary <strong class="text-danger">*</strong></label>
                            <label class="error text-danger font-weight-bold text-sm ml-2 errorFullName" for="type_of_business"></label>
                            <div class="input-group input-group-sm">
                                <input type="text" value="" name="type_of_business" class="form-control text-sm type_of_business" id="type_of_business"/>                                        
                            </div>
                        </div>
                    </div>              
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary">Submit</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="gross_income_breakdown" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog mw-70" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Gross Income Breakdown</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group col-md-12 table table-sm table-responsive">
                        <table class=" table-borderless ">
                            <tr>    
                                <td><strong>Accumulated Interest : </strong></td>
                                <td><label>₱ {{ number_format($interest_collection, 2, '.', ',') }}</label></td>
                            </tr>
                            <tr>    
                                <td><strong>Accumulated Penalties : </strong></td>
                                <td><label>₱ {{ number_format($penalties, 2, '.', ',') }}</label></td>
                            </tr>
                            <tr>    
                                <td><strong>Gross Income : </strong></td>
                                <td><label>₱ {{ number_format($gross_sales, 2, '.', ',') }}</label></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="net_income_breakdown" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog mw-70" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Net Income Breakdown</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group col-md-12 table table-sm table-responsive">
                        <table class=" table-borderless ">
                            <tr>    
                                <td><strong>Accumulated Interest : </strong></td>
                                <td><label>₱ {{ number_format($interest_collection, 2, '.', ',') }}</label></td>
                            </tr>
                            <tr>    
                                <td><strong>Accumulated Penalties : </strong></td>
                                <td><label>₱ {{ number_format($penalties, 2, '.', ',') }}</label></td>
                            </tr>
                            <tr>    
                                <td><strong>Total Expenses : </strong></td>
                                <td><label>₱ {{ number_format($expenses, 2, '.', ',') }}</label></td>
                            </tr>
                            <tr>    
                                <td><strong>Net Income : </strong></td>
                                <td><label>₱ {{ number_format($net_sales, 2, '.', ',') }}</label></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="profit_income_breakdown" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog mw-70" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Profit Income</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group col-md-12 table-sm table-responsive">
                        <table class="table table-borderless">
                            <tr>
                                <td>Profit Income</td>
                                <td>Date Profit</td>
                                <td>Total Cashout</td>
                            </tr>
                            @foreach($profit_income as $details)
                                <tr>                                    
                                    <td>₱ {{ number_format(abs($details->profit_amount), 2, '.', ',') }}</td>
                                    <td>{{ date('F d, Y', strtotime($details->profit_date)) }}</td>
                                    <td>₱ {{ number_format($details->cashout_amount, 2, '.', ',') }}</td>                                    
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="quarter_income" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog mw-70" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Quarterly Income</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group col-md-12 table-sm table-responsive">
                        <table class="table table-borderless">
                            <tr>
                                <td>Date</td>
                                <td>Quarter</td>
                                <td>Profit Income</td>
                            </tr>
                            @foreach($profit_income as $details)
                                <tr>
                                    <td>{{ $details->profit_date }}</td>
                                    <td>{{ $details->quarter }}</td>
                                    <td>₱ {{ number_format($details->profit_amount, 2, '.', ',') }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
