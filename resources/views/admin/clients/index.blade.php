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
                            <a href="{{ route('admin.client.create') }}" class="btn btn-primary btn-sm">Add New Client</a>
                        </div>
                    </div>
                    <div class="table align-items-center">
                        <table class="dataTable-admin-clients table-bordered table-responsive">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Reference No.</th>
                                    <th>Client Name</th>
                                    <th>Contact No</th>
                                    <th>Approval Status</th>
                                    <th>Processed By</th>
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
                                    <th>Processed By</th>
                                    <th>Action</th>
                                </tr>
                            </tfoot>
                        </table>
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
                                    <td><strong>Release Date</strong></td>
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
                    <div class="col-md-12 text-right">
                        <button type="button" class="btn btn-success" id="approved_loan">Approve</button>                    
                        <button type="button" class="btn btn-danger" id="decline_loan">Decline</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <form method="POST" id="edit-client">
        @csrf
        <div class="modal fade" id="edit_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Edit Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group col-md-12" >
                            <label class="control-label text-sm">Fullname </label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="edit_client_name"></label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="edit_client_name" id="edit_client_name" class="form-control text-sm edit_client_name"/>
                            </div>
                            <input type="text" name="client_id" id="client_id" class="form-control text-sm client_id" hidden/>
                        </div>
                        <div class="form-group col-md-12" >
                            <label class="control-label text-sm">Contact No. </label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="edit_contact_no"></label>
                            <div class="input-group input-group-sm">
                                <input type="number" name="edit_contact_no" id="edit_contact_no" class="form-control text-sm edit_contact_no"/>                                        
                            </div>                                    
                        </div>
                        <div class="form-group col-md-12" >
                            <label class="control-label text-sm">Address </label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="edit_address"></label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="edit_address" id="edit_address" class="form-control text-sm edit_address"/>                                        
                            </div>                                    
                        </div>
                        <div class="form-group col-md-12" >
                            <label class="control-label text-sm">Work </label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="edit_work"></label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="edit_work" id="edit_work" class="form-control text-sm edit_work"/>                                        
                            </div>                                    
                        </div>
                        <div class="form-group col-md-12" >
                            <label class="control-label text-sm">Date of Application </label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="edit_date_of_application"></label>
                            <div class="input-group input-group-sm">
                                <input type="date" name="edit_date_of_application" id="edit_date_of_application" class="form-control text-sm edit_date_of_application"/>                                        
                            </div>                                    
                        </div>
                        <div class="form-group col-md-12" >
                            <label class="control-label text-sm">Terms </label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="edit_terms"></label>
                            <div class="input-group input-group-sm">
                                <input type="number" name="edit_terms" id="edit_terms" class="form-control text-sm edit_terms"/>                                        
                            </div>                                    
                        </div>
                        <div id="transaction_data"></div>
                        {{--
                        <div class="form-group col-md-12" >
                            <label class="control-label text-sm">Released Date </label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="edit_date_of_release"></label>
                            <div class="input-group input-group-sm">
                                <input type="date" name="edit_date_of_release" id="edit_date_of_release" class="form-control text-sm edit_date_of_release"/>                                        
                            </div>                                    
                        </div>
                        --}}
                        <div class="form-group col-md-12" >
                            <label class="control-label text-sm">Maturity Date </label>
                            <label class="error text-danger font-weight-bold text-sm ml-2" for="edit_end_of_loan"></label>
                            <div class="input-group input-group-sm">
                                <input type="date" name="edit_end_of_loan" id="edit_end_of_loan" class="form-control text-sm edit_end_of_loan"/>                                        
                            </div>                                    
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" id="update_loan_details">Update</button>
                        <button type="button" class="btn btn-secondary" id="btn_close">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    
    <div hidden="true" class="separator separator-bottom separator-skew zindex-100">
        <svg x="0" y="0" viewBox="0 0 2560 100" preserveAspectRatio="none" version="1.1" xmlns="http://www.w3.org/2000/svg">
            <polygon class="fill-default" points="2560 0 2560 100 0 100"></polygon>
        </svg>
    </div>
</div>
@endsection

@push('js')
<script>

    $(document).ready(function(){
        
        $('#btn_close').click(function(){

            Swal.fire({
                icon: 'question',
                text: 'Do you want close without saving?',
                showCancelButton: true,
                confirmButtonText: `Close`,
                denyButtonText: `Cancel`,
            }).then((result) => {

                /* Read more about isConfirmed, isDenied below */

                if (result.isConfirmed) {

                    location.reload();

                } else {

                    Swal.fire({
                        icon: "error",
                        html: 'Operation has been cancelled',
                        confirmButtonText: 'Close'
                    })

                }

            })

        })

    });

</script>
@endpush

