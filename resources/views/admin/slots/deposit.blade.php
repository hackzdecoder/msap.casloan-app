@extends('layouts.app', ['class' => 'bg-default'])

@section('content')

<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class="font-weight-bold">{{ __('Deposit') }}</label>
                    </div>
                    <div class="col-md-12 mt-4 mb-5">                                
                        <div class="form-row col-md-11 center">
                            <div class="container mb-2">
                                <h4>Transaction Details</h4>
                            </div>
                            
                            <div class="col-md-6 mb-3 mr-3">
                                <div class="table align-items-center table-responsive">
                                    <table class="table-bordered col-md-12">
                                        <tr>
                                            <td><strong>Investor Name</strong></td>
                                            <td>{{ $edit_data->user->name }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>E-mail Address</strong></td>
                                            <td>{{ $edit_data->user->email }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Contact No.</strong></td>
                                            <td>{{ $edit_data->user->phone_number }}</td>
                                        </tr>
                                        <?php

                                            if($edit_data->transfer_type == 1) { ?>

                                                <tr>
                                                    <td><strong>Transfer Type</strong></td>
                                                    <td>
                                                        <?php

                                                            $transferType = array(1 => "Bank",
                                                                                    2 => "Money Transfer",
                                                                                    3 => "Checque");
                                                                                
                                                            print $transferType[$edit_data->transfer_type];
                                                        
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Transfer Name</strong></td>
                                                    <td>
                                                        <?php

                                                            if ($edit_data->transfer_type == 1) {

                                                                $BankName = array(0 => "",
                                                                                1 => "MetroBank ", 
                                                                                2 => "Banco De Oro (BDO)", 
                                                                                3 => "Land Bank",
                                                                                4 => "Philippine National Bank (PNB)",
                                                                                5 => "EastWest Bank",
                                                                                6 => "Union Bank",
                                                                                7 => "Security Bank",
                                                                                8 => "China Bank",
                                                                                9 => "BPI (Bank of the Philippine Islands)",
                                                                                10 => "UCPB (United Coconut Planters Bank)",
                                                                                11 => "PS Bank (Philippine Savings Bank)");

                                                                print $BankName[$edit_data->transfer_name];
                                      

                                                            }
                                                        
                                                        ?>

                                                    </td>
                                                </tr> 
                                                <tr>
                                                    <td><strong>Account No.</strong></td>
                                                    <td>{{$edit_data->account_number . $edit_data->sub_account_number }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Account Name.</strong></td>
                                                    <td>{{$edit_data->account_name . $edit_data->sub_account_name }}</td>
                                                </tr> <?php
                                                
                                            } else if ($edit_data->transfer_type == 2) { ?>

                                                <tr>
                                                    <td><strong>Transfer Type</strong></td>
                                                    <td>
                                                        <?php

                                                            $transferType = array(1 => "Bank",
                                                                                2 => "Money Transfer",
                                                                                3 => "Checque");
                                                                                
                                                            print $transferType[$edit_data->transfer_type];
                                                        
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Transfer Name</strong></td>
                                                    <td>
                                                        <?php

                                                            if ($edit_data->transfer_type == 1) {

                                                                $BankName = array(0 => "",
                                                                                    1 => "MetroBank ", 
                                                                                    2 => "Banco De Oro (BDO)", 
                                                                                    3 => "Land Bank",
                                                                                    4 => "Philippine National Bank (PNB)",
                                                                                    5 => "EastWest Bank",
                                                                                    6 => "Union Bank",
                                                                                    7 => "Security Bank",
                                                                                    8 => "China Bank",
                                                                                    9 => "BPI (Bank of the Philippine Islands)",
                                                                                    10 => "UCPB (United Coconut Planters Bank)",
                                                                                    11 => "PS Bank (Philippine Savings Bank)");
                                      

                                                                print $BankName[$edit_data->transfer_name];

                                                            } else {

                                                                $moneyTransfer = array(0 => "",
                                                                                    1 =>  "M Lhuillier", 
                                                                                    2 =>  "Cebuana", 
                                                                                    3 =>  "Palawan",
                                                                                    4 => "Western Union");

                                                                print $moneyTransfer[$edit_data->transfer_name];

                                                            }
                                                        
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Control Number</strong></td>
                                                    <td>
                                                        
                                                        <?php

                                                            if ($edit_data->control_number == null) {

                                                                print 'Control No. is not available';                                                                

                                                            } else {

                                                                print $edit_data->control_number;

                                                            }                                                            
                                                        
                                                        ?>
                                                    </td>
                                                </tr>

                                            <?php }

                                            else if ($edit_data->transfer_type == 3) { ?>

                                                <tr>
                                                    <td><strong>Transfer Type</strong></td>
                                                    <td>
                                                        <?php

                                                            $transferType = array(1 => "Bank",
                                                                                  2 => "Money Transfer",
                                                                                  3 => "G Cash");
                                                                                
                                                            print $transferType[$edit_data->transfer_type];
                                                        
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>G Cash No.</strong></td>
                                                    <td>
                                                        <?php print $edit_data->transfer_name; ?>
                                                    </td>
                                                </tr>

                                            <?php }

                                        ?>
                                        <tr>
                                            <td><strong>Investment Amount</strong></td>
                                            <td> ₱
                                                <?php
                                                    print number_format($edit_data->slot_amount . $edit_data->investment_amount, 2, '.', ',');
                                                ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Remarks</strong></td>
                                            <td>
                                                <?php
                                                    if ($edit_data->remarks == null) {

                                                        print '<span class="badge badge-info text-capitalized">NO REMARKS</span>';

                                                    } else {

                                                        print $edit_data->remarks;

                                                    }
                                                    
                                                ?>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-5 mt-0">
                                <hr class="my-0 mb-3"/>
                                <?php

                                    if($edit_data->status == 0){

                                        ?>

                                            <label class="text-sm font-weight-700">Upload the picture of transaction/payment receipt below</label>
                                            <form class="dropzone" id="dropzoneForm" data-id="{{$edit_data->user_id}}">{{ csrf_field() }}</form>
                                            <input type="text" value="{{$edit_data->user_id}}" id="user_id" hidden>
                                            <input type="text" value="{{$edit_data->transaction_id}}" id="transaction_id" hidden>
                                            <h3 class="mt-2">Cashout Amount: <?php print '₱ ' . number_format($edit_data->cashout_amount, 2, '.', ',') ?></h3>
                                            <?php

                                                if($edit_data->transfer_type == 2){ ?>

                                                    <input type="text" name="control_no" placeholder="Control No." class="form-control mt-2 control_no" id="control_no"/>

                                                    <?php 

                                                }
                                            
                                            ?>
                                            
                                            <textarea placeholder="Remarks" class="form-control mt-2" id="remarks"></textarea>
                                            <button type="button" class="btn btn-primary btn-sm mt-3 col-md-12" id="submit_deposit">Deposit</button>

                                        <?php
                                        
                                    } else if($edit_data->status == 1 || $edit_data->status == 2){

                                        ?>
                                            <h3 class="ml-2">Deposit Details</h3>
                                            <div class="ml-3">
                                                <small>Date of deposit : {{ date('F d, Y', strtotime($edit_data->date_of_deposit)) }}</small><br/>
                                                <small>Time of deposit : {{ $edit_data->time_of_deposit }}</small><br/>
                                                <small>Date Claim : {{ $edit_data->date_claim }}</small><br/>
                                                <small>Time Claim : {{ $edit_data->time_claim }}</small><br/>
                                                <small>Cashout Amount: <?php print '₱ ' . number_format($edit_data->cashout_amount, 2, '.', ',') ?></small><br/>
                                            </div>
                                            <h4 class="ml-2 mt-2">Deposit Slip</h4>
                                        <?php
                                        
                                            print '<img src="'. asset('img/deposit_slips/' . $edit_data->deposit_slip) .'" class="img-thumbnail" style="height:auto; width:auto;"/>';
                                        
                                        ?>
                                            
                                        <?php
                                        
                                        }
                                
                                ?>                                
                                <hr class="my-0 mt-4 mb-2"/>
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

@push('js')

<script>
    Dropzone.options.dropzoneForm = {

        url: '../deposit-slip',
        autoProcessQueue: false,
        acceptedFiles: ".png,.jpg,.gif,.bmp,.jpeg",
        addRemoveLinks: true,
        init: function() {

            var submitButton = document.querySelector("#submit_deposit");
            myDropzone = this;

            this.on("addedfile", function() {
                if (this.files[1] != null) {
                    this.removeFile(this.files[0]);
                }
            });

            submitButton.addEventListener('click', function() {

                var files = myDropzone.files.length;

                var control_no = $('#control_no').val();

                if (files == 0) {

                    Swal.fire({
                        icon: "warning",
                        html: 'Please upload a proof of payment',
                        confirmButtonText: 'Close'
                    })

                } else if (control_no == 0) {

                    Swal.fire({
                        icon: "warning",
                        html: 'Control Number is Required',
                        confirmButtonText: 'Close'
                    });

                } else {

                    Swal.fire({
                        icon: 'question',
                        text: 'Do you want to deposit?',
                        showCancelButton: true,
                        confirmButtonText: `Deposit`,
                        denyButtonText: `Cancel`,
                    }).then((result) => {

                        /* Read more about isConfirmed, isDenied below */

                        // Swal.fire({
                        //     icon: "warning",
                        //     html: 'Sorry you cannot proceed the process yet',
                        //     confirmButtonText: 'Close'
                        // })

                        if (result.isConfirmed) {

                            // Swal.fire({
                            //     icon: "warning",
                            //     html: 'Deposit is temporarily unavailable, please contact administrator',
                            //     confirmButtonText: 'Close'
                            // })

                            myDropzone.processQueue();

                        } else {

                            Swal.fire({
                                icon: "error",
                                html: 'Transaction has been cancelled',
                                confirmButtonText: 'Close'
                            })

                        }

                    })

                }

            });

            this.on("sending", function(data, xhr, formData) {

                var user_id = $('#user_id').val();
                var transaction_id = $('#transaction_id').val();
                var remarks = $("#remarks").val();
                var control_no = $('#control_no').val();

                formData.append("user_id", user_id);
                formData.append("remarks", remarks);
                formData.append("control_no", control_no);
                formData.append("transaction_id", transaction_id);
                formData.append("_token", "{{ csrf_token() }}");

            });

            this.on("complete", function() {

                Swal.fire({
                    html: 'Successfully Deposited!',
                    icon: "success",
                    confirmButtonText: 'Close'
                }).then((result) => {
                    location.reload();
                });

                if (this.getQueuedFiles().length == 0 && this.getUploadingFiles().length == 0) {
                    var _this = this;
                    _this.removeAllFiles();
                }

            });

            this.on("error", function(file, response) {
                Swal.fire({
                    html: 'An error occurred while uploading deposit details. <br> Please try again. ',
                    icon: "info",
                    confirmButtonText: 'Close'
                });
                this.removeFile(file);
            });

        }

    };
</script>

@endpush


