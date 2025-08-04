
@extends('layouts.printer', ['class' => 'bg-default'])

@section('content')        
<div class="container text-center bg-white">
    <div class="col-md-12">
        <div class="form-group">
            <div class="col-12 text-right">
                <a href="" class="btn btn-primary btn-sm" id="btn_print"><i class="fas fa-print"></i> Print</a>
            </div>
        </div>
        <div class="col-md-12 col-lg-12">
            <img src="{{ URL::to('/img/brand/CASLOANLOGO.png') }}" style="width:35%; margin-top:-4.5%;"/>
            <div class="mt-1" style="width:90%; margin: auto;">
                <p style="font-size:100%; color:black;">Alexander St. Brgy. Poblacion Urdaneta PANGASINAN 2428 <br/>Business Hours – 07:00AM – 05:00PM (Mon to Sat) <br/> Contact #: +639156655526 | Non VAT Reg. TIN 439-906-266-001</p>
            </div>
            <h1 class="font-weight-700 text-center" style="color:black; margin-top:-1%; margin:auto;">Loan Agreement <hr style="border: 2px solid black; margin: auto;"/></h1>
            <p class="text-justify" style="color:black; margin-top: 1.5%; font-size: 115%;">                            
                On this <strong class="font-weight-700"><?php print date('jS', strtotime($print_data->date_of_release)); ?>  day</strong> of  <strong class="font-weight-700" style="text-decoration: underline;"><?php print date('Y') . ' ' . date('F'); ?>,</strong> I  <strong class="font-weight-700" style="text-decoration: underline;">{{ $print_data->client_name }}</strong> with an address at <strong class="font-weight-700" style="text-decoration: underline;">{{ $print_data->client_address }}</strong> herein after referred to as the <strong class="font-weight-700">“Borrower”</strong> promises to pay <strong class="font-weight-700">“Cas Loan & Financial Support Services”</strong> herein after referred to as the <strong class="font-weight-700">“Lender”</strong> , the principal amount of <strong class="font-weight-700"><?php print '₱' . $print_data->loan_amount; ?></strong> with <strong class="font-weight-700"><?php print $print_data->interest_percentage; ?> interest</strong>.
            </p>
            <table class="text-left text-darker">
                <tr>
                    <td><strong>Loan Amount </strong></td>
                    <td><strong>: <?php print '₱' . $print_data->loan_amount; ?></strong></td>
                </tr>
                <tr>
                    <td><strong>Interest </strong></td>
                    <td><strong>: <?php print $print_data->interest_percentage; ?></strong></td>
                </tr>
                <tr>
                    <td><strong>Deduction </strong></td>
                    <td><strong>: <?php print '₱' . $print_data->interest; ?></strong></td>
                </tr>
                <tr>
                    <td><strong>Accident Insurance </strong></td>
                    <td><strong>: ₱0.00</strong></td>
                </tr>
                <tr>
                    <td><strong>Total Release Amount </strong></td>
                    <td><strong>: <?php print '₱' . number_format($print_data->loan_amount - $print_data->interest, 2, '.', ''); ?></strong></td>
                </tr>
            </table>
            <hr style="border: 2px solid black; margin: auto;"/>
            <h1 class="font-weight-700 text-center" style="color:black; margin-top:-1%; margin:auto;">Promissory Note</h1>
            <div class="text-darker text-left">
                <strong style="font-size: 115%;">Payment Terms & Conditions:</strong>
                <p style="font-size: 115%;">
                    <?php

                        if ($print_data->first_cutoff_payment != null || $print_data->second_cutoff_payment) {
                            ?>
                            <strong class="font-weight-700">Period of Loan:</strong> This loan shall endure for a period of <strong class="font-weight-700 text-underline"><?php print $print_data->terms; ?> month(s).</strong><br/>
                            The <strong class="font-weight-700">Borrower</strong> promises to pay the <strong class="font-weight-700">Lender</strong> the amount of <strong class="font-weight-700 text-underline">₱ <?php print $print_data->loan_amount; ?></strong> (every <strong class="font-weight-700 text-underline"><?php print date('jS', strtotime($print_data->first_cutoff_payment)) . ' & ' . date('jS', strtotime($print_data->second_cutoff_payment)); ?></strong> of the month) beginning on <strong class="font-weight-700 text-underline"><?php print date('F d, Y', strtotime($print_data->first_cutoff_payment)); ?></strong> until <strong class="font-weight-700 text-underline"> <?php print date('F d, Y', strtotime($print_data->date_end_loan)); ?>.</strong>
                            <br/><strong class="font-weight-700">Late Payment:</strong> Any payment not remunerated within its due date shall be subject to a belatedly charge of <strong class="font-weight-700 text-danger">1%</strong> of principal amount of <strong class="font-weight-700">₱ <?php print $print_data->cutoff; ?> (<?php print number_format($print_data->cutoff * 0.01, 2, '.', ''); ?>)</strong> per day as penalty after. <strong class="font-weight-700">PAY ON TIME TO AVOID PENALTIES.</strong>
                            <?php
                        } else if ($print_data->weekly_cutoff_payment != null) {
                            ?>
                            <strong class="font-weight-700">Period of Loan:</strong> This loan shall endure for a period of <strong class="font-weight-700 text-underline"><?php print $print_data->terms; ?> month(s).</strong><br/>
                            The <strong class="font-weight-700">Borrower</strong> promises to pay the <strong class="font-weight-700">Lender</strong> the amount of <strong class="font-weight-700 text-underline">₱ <?php print $print_data->loan_amount; ?></strong> (every <strong class="font-weight-700 text-underline"><?php print $print_data->weekday_cutoff; ?></strong> of the week) beginning on <strong class="font-weight-700 text-underline"><?php print date('F d, Y', strtotime($print_data->weekly_cutoff_payment)); ?></strong> of the month until <strong class="font-weight-700 text-underline"> <?php print date('F d, Y', strtotime($print_data->date_end_loan)); ?>.</strong>
                            <br/><strong class="font-weight-700">Late Payment:</strong> Any payment not remunerated within its due date shall be subject to a belatedly charge of <strong class="font-weight-700 text-danger">1%</strong> of principal amount of <strong class="font-weight-700">₱ <?php print $print_data->cutoff; ?> (<?php print number_format($print_data->cutoff * 0.01, 2, '.', ''); ?>)</strong> per day as penalty after. <strong class="font-weight-700">PAY ON TIME TO AVOID PENALTIES.</strong>
                            <?php
                        } else if($print_data->monthly_cutoff_payment != null) {
                            ?>
                            <strong class="font-weight-700">Period of Loan:</strong> This loan shall endure for a period of <strong class="font-weight-700 text-underline"><?php print $print_data->terms; ?> month(s).</strong><br/>
                            The <strong class="font-weight-700">Borrower</strong> promises to pay the <strong class="font-weight-700">Lender</strong> the amount of <strong class="font-weight-700 text-underline">₱ <?php print $print_data->loan_amount; ?></strong> (every <strong class="font-weight-700 text-underline"><?php print date('jS', strtotime($print_data->monthly_cutoff_payment)); ?></strong> of the month) beginning on <strong class="font-weight-700 text-underline"><?php print date('F d, Y', strtotime($print_data->monthly_cutoff_payment)); ?></strong> of the month until <strong class="font-weight-700 text-underline"> <?php print date('F d, Y', strtotime($print_data->date_end_loan)); ?>.</strong>
                            <br/><strong class="font-weight-700">Late Payment:</strong> Any payment not remunerated within its due date shall be subject to a belatedly charge of <strong class="font-weight-700 text-danger">1%</strong> of principal amount of <strong class="font-weight-700">₱ <?php print $print_data->cutoff; ?> (<?php print number_format($print_data->monthly_cutoff * 0.01, 2, '.', ''); ?>)</strong> per day as penalty after. <strong class="font-weight-700">PAY ON TIME TO AVOID PENALTIES.</strong>
                            <?php
                        } else if($print_data->one_time_cutoff_payment != null) {
                            ?>
                            <strong class="font-weight-700">Period of Loan:</strong> This loan shall endure for a period of <strong class="font-weight-700 text-underline"><?php print $print_data->terms; ?> month(s).</strong><br/>
                            The <strong class="font-weight-700">Borrower</strong> promises to pay the <strong class="font-weight-700">Lender</strong> the amount of <strong class="font-weight-700 text-underline">₱ <?php print $print_data->loan_amount; ?></strong> beginning on <strong class="font-weight-700 text-underline"><?php print date('F d, Y', strtotime($print_data->one_time_cutoff_payment)); ?></strong> of the month until <strong class="font-weight-700 text-underline"> <?php print date('F d, Y', strtotime($print_data->date_end_loan)); ?>.</strong>
                            <br/><strong class="font-weight-700">Late Payment:</strong> Any payment not remunerated within its due date shall be subject to a belatedly charge of <strong class="font-weight-700 text-danger">1%</strong> of principal amount of <strong class="font-weight-700">₱ <?php print $print_data->one_time_cutoff; ?> (<?php print number_format($print_data->one_time_cutoff * 0.01, 2, '.', ''); ?>)</strong> per day as penalty after. <strong class="font-weight-700">PAY ON TIME TO AVOID PENALTIES.</strong>
                            <?php
                        }
                    
                    ?>
                    <br/><br/><strong class="font-weight-700">Add Personal Accident Insurance (P145.00) </strong> <strong class="font-weight-700 ml-5"><input type="checkbox"/> Yes</strong> <strong class="font-weight-700 ml-5"><input type="checkbox"/> No</strong>
                </p>
            </div>
            <div class="text-left text-darker align-items-center">
                <table class="table-bordered col-12">
                    <tr>
                        <td style="font-size: 110%;" rowspan="6">
                            <span class="">Beneficiary Full Name</span>
                            <br/>
                            <span>First Name :</span><br/>
                            <span>Middle Name :</span><br/>
                            <span>Surname : </span><br/>
                        </td>                                    
                        <td style="font-size: 110%;">COVERAGE </td>
                        <td style="font-size: 110%;">LIMITS</td>
                    </tr>
                    <tr>
                        <td style="font-size: 110%;">Loss of life Assistance (due to COVID-19)  </td>
                        <td style="font-size: 110%;">Php 100,000.00</td>
                    </tr>
                    <tr>
                        <td style="font-size: 110%;">Daily Hospital Income Benefits ( due to COVID-19)</td>
                        <td style="font-size: 110%;">Php 750.00/day</td>
                    </tr>
                    <tr>
                        <td style="font-size: 110%;">Loss of life Cash Assistance (due to Dengue and Chikungunya)</td>
                        <td style="font-size: 110%;">Php 50,000.00</td>
                    </tr>
                    <tr>
                        <td style="font-size: 110%;">Accident Death</td>
                        <td style="font-size: 110%;">Php 100,000.00</td>
                    </tr>
                    <tr>
                        <td style="font-size: 110%;">Medical Reimbursement( accidental injuries)</td>
                        <td style="font-size: 110%;">Up to Php. 12,500.00</td>
                    </tr>
                </table>
            </div>
            <div class="table text-center text-darker">
                <table class="table-borderless col-md-12">
                    <tr>
                        <td>
                            <p class="text-darker" style="font-size: 120%;">
                                _________________________________ <br/>
                                Signature Over Printed Name       <br/>
                                <strong>BORROWER</strong>
                            </p>
                        </td>
                        <td>
                            <p class="text-darker" style="font-size: 120%;">
                                _________________________________ <br/>
                                Signature Over Printed Name       <br/>
                                <strong>LENDER</strong>
                            </p>
                        </td>
                    </tr>
                </table>
                <div class="col-md-12 text-left text-dark mt--3">
                    <p style="font-size: 110%;">BEFORE ME, a Notary Public personally appeared both parties who are known to me and to know to be same person who acknowledge under oath that the same is their own freewill and voluntary act and deed. </p>
                    <p style="font-size: 110%;">
                        DOC. NO. : ____________ <br/>
                        PAGE NO. : ___________ <br/>
                        BOOK NO. : ___________ <br/>
                        SERIES OF : ___________ <br/>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
{{--
<div class="header bg-gradient-primary mt--4 py-7 py-lg-6">
    <div class="col-md-12 center">
        <div class="card border-0 login-box text-center">
            <div class="col-md-12">
                <div class="col-md-12">
                    <div class="col-md-12">
                        <img src="{{ URL::to('/img/brand/CASLOANLOGO.png') }}" style="width:35%; margin-top:1%;"/>
                        <div class="mt-1" style="width:50%; margin: auto;">
                            <p style="font-size:100%; color:black;">Alexander St. Brgy. Poblacion Urdaneta PANGASINAN 2428 <br/>Business Hours – 07:00AM – 05:00PM (Mon to Sat) <br/> Contact #: +639156655526 | Non VAT Reg. TIN 439-906-266-001</p>
                        </div>
                        <h1 class="font-weight-700 text-center" style="color:black; margin-top:-1%; margin:auto;">Loan Agreement <hr style="border: 2px solid black; margin: auto;"/></h1>
                        <p class="text-justify" style="color:black; margin-top: 1.5%; font-size: 115%;">                            
                            On this <strong class="font-weight-700"><?php print date('jS', strtotime($print_data->date_of_release)); ?>  day</strong> of  <strong class="font-weight-700" style="text-decoration: underline;"><?php print date('Y') . ' ' . date('F'); ?>,</strong> I  <strong class="font-weight-700" style="text-decoration: underline;">{{ $print_data->client_name }}</strong> with an address at <strong class="font-weight-700" style="text-decoration: underline;">{{ $print_data->client_address }}</strong> herein after referred to as the <strong class="font-weight-700">“Borrower”</strong> promises to pay <strong class="font-weight-700">“Cas Loan & Financial Support Services”</strong> herein after referred to as the <strong class="font-weight-700">“Lender”</strong> , the principal amount of <strong class="font-weight-700"><?php print '₱' . $print_data->loan_amount; ?></strong> with <strong class="font-weight-700"><?php print $print_data->interest_percentage; ?> interest</strong>.
                        </p>
                    </div>
                    <div class="col-md-12 text-left text-dark" style="font-size: 115%;">
                        <table>
                            <tr>
                                <td><strong>Loan Amount </strong></td>
                                <td><strong>: <?php print '₱' . $print_data->loan_amount; ?></strong></td>
                            </tr>
                            <tr>
                                <td><strong>Interest </strong></td>
                                <td><strong>: <?php print $print_data->interest_percentage; ?></strong></td>
                            </tr>
                            <tr>
                                <td><strong>Deduction </strong></td>
                                <td><strong>: <?php print '₱' . $print_data->interest; ?></strong></td>
                            </tr>
                            <tr>
                                <td><strong>Accident Insurance </strong></td>
                                <td><strong>: ₱0.00</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Total Release Amount </strong></td>
                                <td><strong>: <?php print '₱' . number_format($print_data->loan_amount - $print_data->interest, 2, '.', ''); ?></strong></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-12 text-left text-dark">
                        <hr style="border: 2px solid black; margin: auto;"/>
                        <h1 class="font-weight-700 text-center" style="color:black; margin-top:-1%; margin:auto;">Promissory Note</h1>
                    </div>
                    <div class="col-md-12 text-left text-dark">
                        <strong style="font-size: 115%;">Payment Terms & Conditions:</strong>
                        <p style="font-size: 115%;">
                            <?php

                                if ($print_data->first_cutoff_payment != null || $print_data->second_cutoff_payment) {
                                    ?>
                                    <strong class="font-weight-700">Period of Loan:</strong> This loan shall endure for a period of <strong class="font-weight-700 text-underline"><?php print $print_data->terms; ?> month(s).</strong><br/>
                                    The <strong class="font-weight-700">Borrower</strong> promises to pay the <strong class="font-weight-700">Lender</strong> the amount of <strong class="font-weight-700 text-underline">₱ <?php print $print_data->loan_amount; ?></strong> (every <strong class="font-weight-700 text-underline"><?php print date('jS', strtotime($print_data->first_cutoff_payment)) . ' & ' . date('jS', strtotime($print_data->second_cutoff_payment)); ?></strong> of the month) beginning on <strong class="font-weight-700 text-underline"><?php print date('F d, Y', strtotime($print_data->first_cutoff_payment)); ?></strong> until <strong class="font-weight-700 text-underline"> <?php print date('F d, Y', strtotime($print_data->date_end_loan)); ?>.</strong>
                                    <br/><strong class="font-weight-700">Late Payment:</strong> Any payment not remunerated within its due date shall be subject to a belatedly charge of <strong class="font-weight-700 text-danger">1%</strong> of principal amount of <strong class="font-weight-700">₱ <?php print $print_data->cutoff; ?> (<?php print number_format($print_data->cutoff * 0.01, 2, '.', ''); ?>)</strong> per day as penalty after. <strong class="font-weight-700">PAY ON TIME TO AVOID PENALTIES.</strong>
                                    <?php
                                } else if ($print_data->weekly_cutoff_payment != null) {
                                    ?>
                                    <strong class="font-weight-700">Period of Loan:</strong> This loan shall endure for a period of <strong class="font-weight-700 text-underline"><?php print $print_data->terms; ?> month(s).</strong><br/>
                                    The <strong class="font-weight-700">Borrower</strong> promises to pay the <strong class="font-weight-700">Lender</strong> the amount of <strong class="font-weight-700 text-underline">₱ <?php print $print_data->loan_amount; ?></strong> (every <strong class="font-weight-700 text-underline"><?php print $print_data->weekday_cutoff; ?></strong> of the week) beginning on <strong class="font-weight-700 text-underline"><?php print date('F d, Y', strtotime($print_data->weekly_cutoff_payment)); ?></strong> of the month until <strong class="font-weight-700 text-underline"> <?php print date('F d, Y', strtotime($print_data->date_end_loan)); ?>.</strong>
                                    <br/><strong class="font-weight-700">Late Payment:</strong> Any payment not remunerated within its due date shall be subject to a belatedly charge of <strong class="font-weight-700 text-danger">1%</strong> of principal amount of <strong class="font-weight-700">₱ <?php print $print_data->cutoff; ?> (<?php print number_format($print_data->cutoff * 0.01, 2, '.', ''); ?>)</strong> per day as penalty after. <strong class="font-weight-700">PAY ON TIME TO AVOID PENALTIES.</strong>
                                    <?php
                                } else if($print_data->monthly_cutoff_payment != null) {
                                    ?>
                                    <strong class="font-weight-700">Period of Loan:</strong> This loan shall endure for a period of <strong class="font-weight-700 text-underline"><?php print $print_data->terms; ?> month(s).</strong><br/>
                                    The <strong class="font-weight-700">Borrower</strong> promises to pay the <strong class="font-weight-700">Lender</strong> the amount of <strong class="font-weight-700 text-underline">₱ <?php print $print_data->loan_amount; ?></strong> (every <strong class="font-weight-700 text-underline"><?php print date('jS', strtotime($print_data->monthly_cutoff_payment)); ?></strong> of the month) beginning on <strong class="font-weight-700 text-underline"><?php print date('F d, Y', strtotime($print_data->monthly_cutoff_payment)); ?></strong> of the month until <strong class="font-weight-700 text-underline"> <?php print date('F d, Y', strtotime($print_data->date_end_loan)); ?>.</strong>
                                    <br/><strong class="font-weight-700">Late Payment:</strong> Any payment not remunerated within its due date shall be subject to a belatedly charge of <strong class="font-weight-700 text-danger">1%</strong> of principal amount of <strong class="font-weight-700">₱ <?php print $print_data->cutoff; ?> (<?php print number_format($print_data->monthly_cutoff * 0.01, 2, '.', ''); ?>)</strong> per day as penalty after. <strong class="font-weight-700">PAY ON TIME TO AVOID PENALTIES.</strong>
                                    <?php
                                } else if($print_data->one_time_cutoff_payment != null) {
                                    ?>
                                    <strong class="font-weight-700">Period of Loan:</strong> This loan shall endure for a period of <strong class="font-weight-700 text-underline"><?php print $print_data->terms; ?> month(s).</strong><br/>
                                    The <strong class="font-weight-700">Borrower</strong> promises to pay the <strong class="font-weight-700">Lender</strong> the amount of <strong class="font-weight-700 text-underline">₱ <?php print $print_data->loan_amount; ?></strong> beginning on <strong class="font-weight-700 text-underline"><?php print date('F d, Y', strtotime($print_data->one_time_cutoff_payment)); ?></strong> of the month until <strong class="font-weight-700 text-underline"> <?php print date('F d, Y', strtotime($print_data->date_end_loan)); ?>.</strong>
                                    <br/><strong class="font-weight-700">Late Payment:</strong> Any payment not remunerated within its due date shall be subject to a belatedly charge of <strong class="font-weight-700 text-danger">1%</strong> of principal amount of <strong class="font-weight-700">₱ <?php print $print_data->one_time_cutoff; ?> (<?php print number_format($print_data->one_time_cutoff * 0.01, 2, '.', ''); ?>)</strong> per day as penalty after. <strong class="font-weight-700">PAY ON TIME TO AVOID PENALTIES.</strong>
                                    <?php
                                }
                            
                            ?>
                            <br/><br/><strong class="font-weight-700">Add Personal Accident Insurance (P145.00) </strong> <strong class="font-weight-700 ml-5"><input type="checkbox"/> Yes</strong> <strong class="font-weight-700 ml-5"><input type="checkbox"/> No</strong>
                        </p>
                        <div class="table">
                            <table class="table-bordered col-md-12" >
                                <tr>
                                    <td rowspan="0" style="font-size: 110%;">
                                        <strong>Beneficiary Full Name</strong>
                                                                        <br/>
                                                                        <br/>
                                                                        <br/>
                                                                        <br/>
                                    </td>                                    
                                    <td style="font-size: 110%;">COVERAGE </td>
                                    <td style="font-size: 110%;">LIMITS</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 110%;">Loss of life Assistance (due to COVID-19)  </td>
                                    <td style="font-size: 110%;">Php 100,000.00</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 110%;">Daily Hospital Income Benefits ( due to COVID-19)</td>
                                    <td style="font-size: 110%;">Php 750.00/day</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 110%;">Loss of life Cash Assistance (due to Dengue and Chikungunya)</td>
                                    <td style="font-size: 110%;">Php 50,000.00</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 110%;">Accident Death</td>
                                    <td style="font-size: 110%;">Php 100,000.00</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 110%;">Medical Reimbursement( accidental injuries)</td>
                                    <td style="font-size: 110%;">Up to Php. 12,500.00</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="table col-md-12 text-center text-dark center mt-2">
                    <table class="table-borderless col-md-12">
                        <tr>
                            <td>
                                <p class="text-dark" style="font-size: 120%;">
                                    _________________________________ <br/>
                                    Signature Over Printed Name       <br/>
                                    <strong>BORROWER</strong>
                                </p>
                            </td>
                            <td>
                                <p class="text-dark" style="font-size: 120%;">
                                    _________________________________ <br/>
                                    Signature Over Printed Name       <br/>
                                    <strong>LENDER</strong>
                                </p>
                            </td>
                        </tr>
                    </table>
                    <div class="col-md-12 text-left text-dark mt--3">
                        <p  class="text-dark" style="font-size: 120%;">BEFORE ME, a Notary Public personally appeared both parties who are known to me and to know to be same person who acknowledge under oath that the same is their own freewill and voluntary act and deed. </p>
                        <p  class="text-dark" style="font-size: 120%;">
                            DOC. NO. : ____________ <br/>
                            PAGE NO. : ___________ <br/>
                            BOOK NO. : ___________ <br/>
                            SERIES OF : ___________ <br/>
                        </p>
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
--}}
@endsection


@push('js')

<script>
    $(document).ready(function(){

        $('#btn_print').click(function(){

            var printButton = document.getElementById("btn_print");
            printButton.style.visibility = 'hidden';
            window.print();           
            printButton.style.visibility = 'visible';

        });

    });
</script>

@endpush




