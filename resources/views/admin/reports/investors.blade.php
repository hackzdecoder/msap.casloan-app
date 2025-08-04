@extends('layouts.app')

@section('content')
<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class="font-weight-bold"><span class="fas fa-users"></span> {{ __('Investors Management') }}</label>
                    </div>
                    <div class="col-sm-12 mb-5 col-xl-12">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-4 db__box mt--3">
                                    <div class="dbox">
                                        <div class="card rounded" style="border-color: #D3D3D3;">
                                            <div class="card-header text-left">
                                                <i class="fas fa-chart-pie font-weight-600"></i><strong> 1st Quarter</strong>
                                            </div>
                                            <div class="card-body text-left">
                                                <table class="table-flush col-md-12 text-sm">
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <label class="font-weight-600">
                                                                    Gross Sales:
                                                                </label>                                                                    
                                                            </td>
                                                            <td>
                                                                <label>₱ {{ number_format(308400, 2, '.', ',') }}</label>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="font-weight-600">
                                                                    Expenses
                                                                </label>                                                                    
                                                            </td>
                                                            <td>
                                                                <label>₱ {{ number_format(0, 2, '.', ',') }}</label>
                                                            </td>
                                                        </tr> 
                                                        <tr>
                                                            <td>
                                                                <label class="font-weight-600">
                                                                    Net Profit
                                                                </label>                                                                    
                                                            </td>
                                                            <td>
                                                                <label>₱ {{ number_format(308400, 2, '.', ',') }}</label>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="font-weight-600">
                                                                    Profit
                                                                </label>                                                                    
                                                            </td>
                                                            <td>
                                                                <label>₱ {{ number_format(45220, 2, '.', ',') }}</label>
                                                            </td>
                                                        </tr>                                                        
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <br/>
                                    </div>
                                </div>
                                <div class="col-md-8 db__box">
                                    <div class="dbox" >
                                        <div class="card rounded" style="border-color: #D3D3D3;">
                                            <div class="card-header text-left">
                                                <i class="fas fa-file-alt font-weight-600"></i>
                                                <strong>Quarterly Break Down </strong>
                                            </div>
                                            <div class="card-body text-left table-responsive text-sm">
                                                <table class="table table-bordered table-sm">
                                                    <thead>
                                                        <tr>
                                                            <td>Months</td>
                                                            <td>Quarter</td>
                                                            <td>Total Profit</td>
                                                            <td>Total Claim</td>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>October - December (2021)</td>
                                                            <td>1st Quarter</td>
                                                            <td>₱ {{ number_format(45220, 2, '.', ',') }}</td>
                                                            <td>7</td>
                                                        </tr>
                                                        <tr>
                                                            <td>January - March (2022)</td>
                                                            <td>2nd Quarter</td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <br/>
                                    </div>
                                </div>
                                <div class="col-md-12 db__box">
                                    <div class="dbox" >
                                        <div class="card rounded" style="border-color: #D3D3D3;">
                                            <div class="card-header text-left">
                                                <i class="fas fa-users font-weight-600"></i><strong> Investors</strong>
                                            </div>
                                            <div class="card-body text-left table-responsive text-sm">
                                                <table class="dataTable-investor-management-lists table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <td>#</td>
                                                            <td>Investor</td>
                                                            <td>Investor Type</td>
                                                            <td>Investment Amount</td>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <br/>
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
    <div hidden="true" class="separator separator-bottom separator-skew zindex-100">
        <svg x="0" y="0" viewBox="0 0 2560 100" preserveAspectRatio="none" version="1.1" xmlns="http://www.w3.org/2000/svg">
            <polygon class="fill-default" points="2560 0 2560 100 0 100"></polygon>
        </svg>
    </div>
</div>

@endsection
