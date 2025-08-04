@extends('layouts.app', ['class' => 'bg-default'])

@section('content')

<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class="font-weight-bold"><span class="fas fa-users"></span> {{ __('Clients') }}</label>
                    </div>
                    <div class="form-group mr-4 mt-5">
                        <div class="col-12 text-right">
                            <a href="{{ route('accounting.create.client') }}" class="btn btn-primary btn-sm">Add New Client</a>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="table align-items-center">
                            <table class="dataTable-accounting-clients table-bordered table-responsive">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Reference No.</th>
                                        <th>Client Name</th>
                                        <th>Contact No</th>
                                        <th>Approval Status</th>
                                        <th>Released Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="text-left text-default"></tbody>
                                <tfoot>
                                    <tr>
                                        <th>#</th>
                                        <th>Reference No.</th>
                                        <th>Client Name</th>
                                        <th>Contact No</th>
                                        <th>Approval Status</th>
                                        <th>Released Date</th>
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
    <div class="modal fade" id="loan_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Loan Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table table-responsive">
                        <table class="table-bordered col-md-12">
                            <tbody>
                                <tr>
                                    <td colspan="2"><strong class="text-muted">Client Description</strong></td>
                                </tr>
                                <tr>
                                    <td><strong>Reference No.</strong></td>
                                    <td id="reference_no"></td>                                    
                                </tr>                                
                                <tr>
                                    <td><strong>Client Name</strong></td>
                                    <td id="client_name"></td>
                                </tr>
                                <tr>
                                    <td><strong>Address</strong></td>
                                    <td id="address"></td>
                                </tr>
                                <tr>
                                    <td><strong>Contact No.</strong></td>
                                    <td id="contact_no"></td>
                                </tr>
                                <tr>
                                    <td colspan="2"><strong class="text-muted">Loan Description</strong></td>
                                </tr>
                                <tr>
                                    <td><strong>Loan Type</strong></td>
                                    <td id="type_of_loan"></td>                                    
                                </tr>
                                <tr>
                                    <td><strong>Term</strong></td>
                                    <td id="term"></td>                                    
                                </tr>
                                <tr>
                                    <td><strong>Loan Amount</strong></td>
                                    <td id="loan_amount"></td>                                    
                                </tr>
                                <tr>
                                    <td><strong>Application Date</strong></td>
                                    <td id="application_date"></td>
                                </tr>
                                <tr>
                                    <td><strong>Released Date</strong></td>
                                    <td id="date_of_release"></td>                                    
                                </tr>
                                <tr>
                                    <td><strong>Date Granted</strong></td>
                                    <td id="date_of_first_payment"></td>
                                </tr>
                                <tr>
                                    <td><strong>Maturity Date</strong></td>
                                    <td id="date_of_end_loan"></td>
                                </tr>
                                <tr>
                                    <td><strong>Date of Settlement</strong></td>
                                    <td id="date_of_start"></td>
                                </tr>                                
                                <tr>
                                    <td><strong>Interests</strong></td>
                                    <td id="interests"></td>                                    
                                </tr>
                                <tr>
                                    <td><strong>Status</strong></td>
                                    <td id="status"></td>                                    
                                </tr>
                                <tr>
                                    <td colspan="2"><strong class="text-muted">Available Requirements</strong></td>
                                </tr>
                                <tr>
                                    <td colspan="2" id="requirements"></td>                                   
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

