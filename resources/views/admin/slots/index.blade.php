@extends('layouts.app', ['class' => 'bg-default'])

@section('content')

<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">    
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class="font-weight-bold"><span class="fas fa-briefcase"></span> {{ __('Investments') }}</label>                        
                    </div>
                    <div class="form-group mr-4 mt-5">
                        <div class="col-12 text-right">                            
                            <a href="{{ route('admin.slots.add') }}" class="btn btn-primary btn-sm">Add New Investor</a>
                            <a href="#" class="btn btn-default btn-sm" data-id="" data-toggle="modal" data-target="#view-investors">View All Investors</a>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="align-items-center table">
                            <table class="dataTable-admin-slots table-bordered table-responsive">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Investor Name</th>
                                        <th>Contact No</th>
                                        <th>Email</th>
                                        <th>Cashout Date</th>
                                        <th>Transaction Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="text-left text-default"></tbody>
                                <tfoot>
                                    <tr>
                                        <th>#</th>
                                        <th>Investor Name</th>
                                        <th>Contact No</th>
                                        <th>Email</th>
                                        <th>Cashout Date</th>
                                        <th>Transaction Status</th>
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
    <div class="modal fade" id="edit_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Manage Account</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table table-responsive">
                        <table class="table-bordered col-md-12">
                            <tbody>
                                <tr>
                                    <td colspan="2"><strong class="text-muted">Account Details</strong></td>
                                </tr>
                                <tr>                                    
                                    <td><strong>You cannot manage account</strong></td>
                                    <td id="reference_no"></td>
                                </tr>                                
                            </tbody>
                        </table>
                    </div>                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="approved_loan">Update</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="view-investors" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog mw-100" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Investor Lists</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table table-responsive">
                        <table class="dataTable-admin-investors table-bordered col-md-12">
                            <thead>
                                <tr>
                                    <td>#</td>
                                    <td>Investor Code</td>
                                    <td>Investor Name</td>
                                    <td>Contact Number</td>
                                    <td>Email Address</td>
                                    <td>Account Status</td>
                                    <td>Date of Registration</td>
                                    <td>Action</td>
                                </tr>
                            </thead>
                            <tbody class="text-left text-default"></tbody>
                            <tfoot>
                                <tr>
                                    <td>#</td>
                                    <td>Investor Code</td>
                                    <td>Investor Name</td>
                                    <td>Contact Number</td>
                                    <td>Email Address</td>
                                    <td>Account Status</td>
                                    <td>Date of Registration</td>
                                    <td>Action</td>
                                </tr>
                            </tfoot>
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




