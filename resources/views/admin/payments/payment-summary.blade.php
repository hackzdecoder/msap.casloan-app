@extends('layouts.app', ['class' => 'bg-default'])

@section('content')

<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class="font-weight-bold">{{ __('Payment Summary Reports') }}</label>
                    </div>
                    <div class="form-group mr-4 mt-5">
                        <div class="col-12 text-right">                            
                            <a href="" class="btn btn-primary btn-sm">1st Quarter</a>
                            <a href="" class="btn btn-info btn-sm">2nd Quarter</a>
                            <a href="" class="btn btn-success btn-sm">3rd Quarter</a>
                            <a href="" class="btn btn-warning btn-sm">4th Quarter</a>
                        </div>
                    </div>
                    <div class="form-group mt-4">
                        <div class="col-md-12 center">
                            <div class="table align-items-center">
                                <table class="table-bordered table-responsive">
                                    <thead>
                                        <tr>
                                            <th><strong>Name</strong></th>
                                            <th><strong>Loan Amount</strong></th>
                                            <th><strong>Date of Released</strong></th>
                                            <th><strong>Terms</strong></th>
                                            <th><strong>Loan Interest</strong></th>
                                            <th><strong>Penalty</strong></th>
                                            <th><strong>Interest Amount</strong></th>
                                            <th><strong>Total Ammortization</strong></th>
                                            <th><strong>Remarks</strong></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>JOMARIE M. CARLOS</td>
                                            <td>9000.00</td>
                                            <td>30/06/2020</td>
                                            <td>3 Months</td>
                                            <td>14%</td>
                                            <td>-</td>
                                            <td>1,260.00</td>
                                            <td>9000.00</td>
                                            <td><strong class="text-danger text-sm">PAID</strong></td>
                                        </tr>
                                        <tr>
                                            <td>REGGIE QUERIDO</td>
                                            <td>10000.00</td>
                                            <td>06/07/2020</td>
                                            <td>3 Months</td>
                                            <td>14%</td>
                                            <td>75.00</td>
                                            <td>1,400.00</td>
                                            <td>9000.00</td>
                                            <td><strong class="text-danger text-sm">PAID</strong></td>
                                        </tr>
                                        <tr>
                                            <td>SHERILYN MAGALLANES</td>
                                            <td>6000.00</td>
                                            <td>06/31/2020</td>
                                            <td>3 Months</td>
                                            <td>14%</td>
                                            <td>-</td>
                                            <td>840</td>
                                            <td>6000.00</td>
                                            <td><strong class="text-danger text-sm">PAID</strong></td>
                                        </tr>
                                    </tbody>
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
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="view_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Summary</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <div class="modal-body">
                    <div class="table table-responsive">
                        <table class="table-bordered col-md-12">
                            <thead>
                                <tr>
                                    <th>data</th>
                                    <th>data</th>                                    
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th>data</th>
                                    <th>data</th>                                    
                                </tr>
                            </tbody>
                        </table>
                    </div>                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="view_payments" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Payments</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <div class="modal-body">
                    <div class="table table-responsive">
                        <table class="table-bordered col-md-12">
                            <thead>
                                <tr>                                    
                                    <th>Next Payment</th>
                                    <th>Loan Amount</th>
                                    <th>Amount Paid</th>
                                    <th>Balance</th>
                                    <th>Penalties</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tbody>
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


