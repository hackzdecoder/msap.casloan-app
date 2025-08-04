@extends('layouts.app')

@section('content')
<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class="font-weight-bold"><span class="fas fa-cogs"></span> {{ __('System Management') }}</label>
                    </div>
                    <div class="col-sm-12 mb-5 col-xl-12">
                        <div class="col-md-12">
                            <div class="tab">
                                <button class="tablinks loan_management" onclick="openTab(event, 'Loan')" id="loan_management">Loan Management</button>                                
                                <button class="tablinks sales_management" onclick="openTab(event, 'Sales')">Sales Management</button>
                                <button class="tablinks investment_management" onclick="openTab(event, 'Invesment')">Investment Management</button>
                                <button class="tablinks system_user_management" onclick="openTab(event, 'Tokyo')">System User Management</button>
                            </div>

                            <div id="Loan" class="tabcontent">
                                <h3>Loan Management</h3>
                                <p>No preview available</p>
                            </div>

                            <div id="Sales" class="tabcontent">
                                <h3>Sales Management</h3>
                                <p>No preview available</p>
                            </div>

                            <div id="Invesment" class="tabcontent">
                                <div class="col-md-12 mt-3">
                                    <h3>Investment Management</h3>
                                    <hr class="my-3"/>
                                </div>
                                
                            </div>

                            <div id="Tokyo" class="tabcontent">
                                <h3>System User Management</h3>
                                <p>No preview available</p>
                            </div>
                            
                            {{--
                            <div class="row mt--4">
                                <div class="col-md-5 db__box">
                                    <div class="dbox" >
                                        <div class="card rounded" style="border-color: #D3D3D3;">
                                            <div class="card-header text-left">
                                                <i class="fas fa-edit font-weight-600"></i><strong> Breakdown</strong>
                                            </div>
                                            <div class="card-body text-left mt--4">
                                                <div class="table align-items-center">
                                                    <table class="table-flush col-md-12">
                                                        <tbody>
                                                            <tr>
                                                                <td>
                                                                    <p class="font-weight-600">
                                                                        Gross Income: 
                                                                        <label class="ml-5">₱ {{ number_format(10000, 2, '.', '') }}</label><br/>

                                                                        Net Income: 
                                                                        <label style="margin-left: 26%">₱ {{ number_format(10000, 2, '.', '') }}</label>
                                                                    </p>                                                                    
                                                                </td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            --}}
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
@push('js')
<?php

    ?>

        <script>
            Swal.fire({
                icon: 'question',
                html: 'You cannot preview other tabs in the system management, but you can still access them, <br/><br/> Do you still proceed?',
                showCancelButton: true,
                confirmButtonText: `Proceed`,
                cancelButtonText: `Return to dashboard`,
            }).then((result) => {

                /* Read more about isConfirmed, isDenied below */

                if (result.isConfirmed) {

                    return false;


                } else {

                    window.location="dashboard/"

                }

            })
        </script>

    <?php


?>
@endpush
@endsection
