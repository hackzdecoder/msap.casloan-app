@extends('layouts.app', ['class' => 'bg-default'])

@section('content')

<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class="font-weight-bold">{{ __('Collateral Report') }}</label>
                    </div>
                    <div class="form-group mr-4 mt-5">
                        <div class="col-12 text-right">                            
                            <a href="{{ route('accounting.payments.summary') }}" class="btn btn-default btn-sm">Summary</a>
                        </div>
                    </div>
                    <div class="form-group mt-4">
                        <div class="col-md-12 center">
                            <div class="table align-items-center">
                                <table class="table-bordered table-responsive">
                                    <thead>
                                        <tr>
                                            <th><strong>Client's Name</strong></th>
                                            <th><strong>Amount Approved</strong></th>
                                            <th><strong>Date of Released</strong></th>
                                            <th><strong>Terms</strong></th>
                                            <th><strong>Interest Rate</strong></th>
                                            <th><strong>Principal Interest</strong></th>
                                            <th><strong>Released Amount</strong></th>
                                            <th><strong>Action</strong></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>JOMARIE M. CARLOS</td>
                                            <td>9000.00</td>
                                            <td>30/06/2020</td>
                                            <td>3 Months</td>
                                            <td>14%</td>
                                            <td>1,260.00</td>
                                            <td>7,740.00</td>
                                            <td>
                                                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#viewPayments1">View Payments</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>REGGIE QUERIDO</td>
                                            <td>10000.00</td>
                                            <td>06/07/2020</td>
                                            <td>3 Months</td>
                                            <td>14%</td>
                                            <td>1,400.00</td>
                                            <td>8,600.00</td>
                                            <td>
                                                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#viewPayments2">View Payments</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>SHERILYN MAGALLANES</td>
                                            <td>6000.00</td>
                                            <td>06/31/2020</td>
                                            <td>3 Months</td>
                                            <td>14%</td>
                                            <td>840</td>
                                            <td>5,160.00</td>
                                            <td>
                                                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#viewPayments3">View Payments</button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div> 
                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="viewPayments1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Payments Details</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="table align-items-center text-center">
                                        <table class="table-bordered table-responsive">
                                            <thead>
                                                <tr>
                                                    <th colspan="12"><h4>Payments</h4></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td><strong>July 10, 2020</strong></td>
                                                    <td><strong>July 25, 2020</strong></td>
                                                    <td><strong>August 10, 2020</strong></td>
                                                    <td><strong>August 25, 2020</strong></td>
                                                    <td><strong>September 10, 2020</strong></td>
                                                    <td><strong>September 25, 2020</strong></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>                                                    
                                                </tr>
                                                <tr>
                                                    <td>1,500.00</td>
                                                    <td>1,500.00</td>
                                                    <td>1,500.00</td>
                                                    <td>1,500.00</td>
                                                    <td>1,500.00</td>
                                                    <td>1,500.00</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>                                                    
                                                </tr>
                                                <tr>
                                                    <th colspan="12"><h4>DATE OF SETTLEMENT</h4></th>
                                                </tr>
                                                <tr>
                                                    <td><strong>July 10, 2020</strong></td>
                                                    <td><strong>July 25, 2020</strong></td>
                                                    <td><strong>August 10, 2020</strong></td>
                                                    <td><strong>August 25, 2020</strong></td>
                                                    <td><strong>September 10, 2020</strong></td>
                                                    <td><strong>September 25, 2020</strong></td>
                                                    <td></td>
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

                    <div class="modal fade" id="viewPayments2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Payments Details</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="table align-items-center text-center">
                                        <table class="table-bordered table-responsive">
                                            <thead>
                                                <tr>
                                                    <th colspan="12"><h4>Payments</h4></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td><strong>July 20, 2020</strong></td>
                                                    <td><strong>August 5, 2020</strong></td>
                                                    <td><strong>August 20, 2020</strong></td>
                                                    <td><strong>September 5, 2020</strong></td>
                                                    <td><strong>September 20, 2020</strong></td>
                                                    <td><strong>October 5, 2020</strong></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>                                                    
                                                </tr>
                                                <tr>
                                                    <td>1,500.00</td>
                                                    <td>1,500.00</td>
                                                    <td>1,500.00</td>
                                                    <td>1,500.00</td>
                                                    <td>1,500.00</td>
                                                    <td>1,500.00</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>                                                    
                                                </tr>
                                                <tr>
                                                    <th colspan="12"><h4>DATE OF SETTLEMENT</h4></th>
                                                </tr>
                                                <tr>
                                                    <td><strong>July 20, 2020</strong></td>
                                                    <td><strong>August 5, 2020</strong></td>
                                                    <td><strong>August 20, 2020</strong></td>
                                                    <td><strong>September 5, 2020</strong></td>
                                                    <td><strong>September 20, 2020</strong></td>
                                                    <td><strong>October 5, 2020</strong></td>
                                                    <td></td>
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

                    <div class="modal fade" id="viewPayments3" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Payments Details</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="table align-items-center text-center">
                                        <table class="table-bordered table-responsive">
                                            <thead>
                                                <tr>
                                                    <th colspan="12"><h4>Payments</h4></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td><strong>August 20, 2020</strong></td>
                                                    <td><strong>September 5, 2020</strong></td>
                                                    <td><strong>September 20, 2020</strong></td>
                                                    <td><strong>October 5, 2020</strong></td>
                                                    <td><strong>October 20, 2020</strong></td>
                                                    <td><strong>November 5, 2020</strong></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>                                                    
                                                </tr>
                                                <tr>
                                                    <td>1,500.00</td>
                                                    <td>1,500.00</td>
                                                    <td>1,500.00</td>
                                                    <td>1,500.00</td>
                                                    <td>1,500.00</td>
                                                    <td>1,500.00</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>                                                    
                                                </tr>
                                                <tr>
                                                    <th colspan="12"><h4>DATE OF SETTLEMENT</h4></th>
                                                </tr>
                                                <tr>
                                                    <td><strong>August 20, 2020</strong></td>
                                                    <td><strong>September 5, 2020</strong></td>
                                                    <td><strong>September 20, 2020</strong></td>
                                                    <td><strong>October 5, 2020</strong></td>
                                                    <td><strong>October 20, 2020</strong></td>
                                                    <td><strong>November 5, 2020</strong></td>
                                                    <td></td>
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


