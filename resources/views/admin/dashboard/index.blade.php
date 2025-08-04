@extends('layouts.app')

@section('content')
<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class="font-weight-bold"><span class="fas fa-tachometer-alt"></span> {{ __('Dashboard') }}</label>
                    </div>
                    <div class="col-sm-12 mb-5 col-xl-12">
                        <div class="col-md-12">
                            <div class="row mt--4">
                                <div class="col-md-4 db__box">
                                    <div class="dbox" >
                                        <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                            <div class="card-body text-left">
                                                <div>
                                                    <img src="{{ URL::to('/img/gross_income.png') }}" style="width:22.6%;">
                                                    <label class="font-weight-600 ml-2">Gross Sales : </label><br/>
                                                </div>
                                                <h3 class="" style="margin-left: 30%;">₱ {{ number_format($gross_sales, 2, '.', ',') }}</label><br/>                                                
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
                                                    <img src="{{ URL::to('/img/net_income.png') }}" style="width:20%;">
                                                    <label class="font-weight-600 ml-2">Net Sales : </label><br/>                                                
                                                </div>
                                                <h3 class="" style="margin-left: 30%;">₱ {{ number_format($net_sales, 2, '.', ',') }}</label><br/>                                                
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
                                                    <img src="{{ URL::to('/img/capital.png') }}" style="width:19.8%;">
                                                    <label class="font-weight-600 ml-2">Capital Fund : </label><br/>                                                
                                                </div>
                                                <h3 class="" style="margin-left: 30%;">₱ {{ number_format($capital, 2, '.', ',') }}</label><br/>                                                
                                                <a href="{{ route('admin.dashboard.capital') }}" class="btn btn-primary btn-sm float-right mt-4 mr-2">Manage</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 db__box">
                                    <div class="dbox" >
                                        <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                            <div class="card-body text-left">
                                                <div>
                                                    <img src="{{ URL::to('/img/total_loans.png') }}" style="width:25%;">
                                                    <label class="font-weight-600 ml-2">Loans : </label><br/>                                                
                                                </div>
                                                <h3 class="" style="margin-left: 18%;">₱ {{ number_format($loans, 2, '.', ',') }}</label><br/>                                                
                                                <a href="{{ route('admin.clients') }}" class="btn btn-primary btn-sm float-right mt-4 mr-2">View</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 db__box">
                                    <div class="dbox" >
                                        <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                            <div class="card-body text-left">
                                                <div>
                                                    <img src="{{ URL::to('/img/expenses.png') }}" style="width:19%;">
                                                    <label class="font-weight-600 ml-2">Expenses : </label><br/>                                                
                                                </div>
                                                <h3 class="" style="margin-left: 25%;">₱ {{ number_format($expenses, 2, '.', ',') }}</label><br/>                                                
                                                <a href="{{ route('admin.expenses') }}" class="btn btn-primary btn-sm float-right mt-4 mr-2">View</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 db__box">
                                    <div class="dbox" >
                                        <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                            <div class="card-body text-left">
                                                <div>
                                                    <img src="{{ URL::to('/img/penalty.jpg') }}" style="width:23%;">
                                                    <label class="font-weight-600 ml-2">Penalties : </label><br/>                                                
                                                </div>
                                                <h3 class="" style="margin-left: 30%;">₱ {{ number_format($penalties, 2, '.', ',') }}</label><br/>                                                
                                                <a href="#" class="btn btn-primary btn-sm float-right mt-4 mr-2">View</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 db__box">
                                    <div class="dbox" >
                                        <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                            <div class="card-body text-left">
                                                <div>
                                                    <img src="{{ URL::to('/img/fund.png') }}" style="width:23%;">
                                                    <label class="font-weight-600 ml-2">Total Fund : </label><br/>                                                
                                                </div>
                                                <h3 class="" style="margin-left: 15%;">₱ {{ number_format($total_fund, 2, '.', ',') }}</label><br/>                                                
                                                <a href="#" class="btn btn-primary btn-sm float-right mt-4 mr-2">View</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 db__box">
                                    <div class="dbox" >
                                        <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                            <div class="card-body text-left">
                                                <div>
                                                    <img src="{{ URL::to('/img/gross_income.png') }}" style="width:22%;">
                                                    <label class="font-weight-600 ml-2">Total Payment Collections : </label><br/>
                                                </div>
                                                <h3 class="" style="margin-left: 30%;">₱ {{ number_format($principal_collections, 2, '.', ',') }}</label><br/>                                                
                                                {{--<button type="button" class="btn btn-primary btn-sm float-right mt-4 mr-2">Manage</button>--}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 db__box">
                                    <div class="dbox" >
                                        <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                            <div class="card-body text-left">
                                                <div>
                                                    <img src="{{ URL::to('/img/net_income.png') }}" style="width:20%;">
                                                    <label class="font-weight-600 ml-2">Total Remaining Collections : </label><br/>                                                
                                                </div>
                                                <h3 class="" style="margin-left: 30%;">₱ {{ number_format($remaining_collections, 2, '.', ',') }}</label><br/>                                                
                                                {{--<button type="button" class="btn btn-primary btn-sm float-right mt-4 mr-2">Manage</button>--}}
                                            </div>
                                        </div>
                                    </div>
                                </div>                                
                                <div class="col-md-4 db__box">
                                    <div class="dbox" >
                                        <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                            <div class="card-body text-left">
                                                <div>
                                                    <img src="{{ URL::to('/img/approved.png') }}" style="width:25%;">
                                                    <label class="font-weight-600 ml-2">Approved : </label><br/>                                                
                                                </div>
                                                <h3 class="" style="margin-left: 30%;">{{ $approved }}</label><br/>                                                
                                                {{--<button type="button" class="btn btn-primary btn-sm float-right mt-4 mr-2">Manage</button>--}}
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
                                                <h3 class="" style="margin-left: 33%;">{{ $cancelled }}</label><br/>                                                
                                                {{--<button type="button" class="btn btn-primary btn-sm float-right mt-4 mr-2">Manage</button>--}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 db__box">
                                    <div class="dbox" >
                                        <div class="card rounded" style="border-color: #D3D3D3;">                                                        
                                            <div class="card-body text-left">
                                                <div>
                                                    <img src="{{ URL::to('/img/pending.jpg') }}" style="width:34%;">
                                                    <label class="font-weight-600 ml-2">Pending : </label><br/>                                                
                                                </div>
                                                <h3 class="" style="margin-left: 35%;">{{ $pending }}</label><br/>                                                
                                                {{--<button type="button" class="btn btn-primary btn-sm float-right mt-4 mr-2">Manage</button>--}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
                                <td><label>₱ {{ number_format($interest, 2, '.', ',') }}</label></td>
                            </tr>
                            <tr>    
                                <td><strong>Accumulated Penalties : </strong></td>
                                <td><label>₱ {{ number_format($penalties, 2, '.', ',') }}</label></td>
                            </tr>
                            <tr>    
                                <td><strong>Gross Income : </strong></td>
                                <td><label>₱ {{ number_format($interest + $penalties, 2, '.', ',') }}</label></td>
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
                                <td><label>₱ {{ number_format($interest, 2, '.', ',') }}</label></td>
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
                                <td><label>₱ {{ number_format(abs($interest + $penalties - ($expenses)), 2, '.', ',') }}</label></td>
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
    <div hidden="true" class="separator separator-bottom separator-skew zindex-100">
        <svg x="0" y="0" viewBox="0 0 2560 100" preserveAspectRatio="none" version="1.1" xmlns="http://www.w3.org/2000/svg">
            <polygon class="fill-default" points="2560 0 2560 100 0 100"></polygon>
        </svg>
    </div>
</div>
@endsection
