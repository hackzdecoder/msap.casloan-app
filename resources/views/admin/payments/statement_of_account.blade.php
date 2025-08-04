@extends('layouts.printer', ['class' => 'bg-default'])

@section('content')        
<div class="container text-center bg-white">
    <div class="col-md-12">
        <div class="form-group">
            <div class="col-12 text-right">
                <a href="" class="btn btn-primary btn-sm" id="btn_print"><i class="fas fa-print"></i> Print</a>
            </div>
        </div>
        <div class="col-md-12 col-lg-12 text-center text-dark">
            <div style="margin-top: -2%;">
                <p style="font-size:100%; color:black;">
                    Business Hours – 07:00AM – 05:00PM (Mon to Sat) <br/> Contact #: +639156655526 | Non VAT Reg. TIN 439-906-266-001
                    <br><strong>STATEMENT OF ACCOUNT</strong>
                </p>
            </div>
        </div>
        <div class="col-md-12 text-dark">
            <table class="text-left col-md-12">
                <tr>
                    <td style="font-size:115%;">Customer Name: <strong>{{ $print_data->client_name }}</strong></td>
                    <td style="font-size:115%;" class="text-right">Run Date: <strong>{{ print date('F d, Y') }}</strong></td>
                </tr>
                <tr>
                    <td style="font-size:115%;">Customer Contact #: {{ $print_data->client_contact_no }}</td>
                    <td></td>
                </tr>
                <tr>
                    <td style="font-size:115%;">Address: {{ $print_data->client_address }}</td>
                    <td></td>
                </tr>
                <tr>
                    <td style="font-size:115%;">Reference #: {{ $print_data->reference_no }}</td>
                    <td></td>
                </tr>
            </table>
        </div><br/>
        <div class="col-md-12 text-dark">
            <table class="text-left col-md-12 table-bordered">
                <tr>
                    <td style="font-size:115%;">Loan Amount: <strong>₱ {{ $print_data->loan_amount }}</strong></td>
                    <td style="font-size:115%;">Date of Released: <strong>{{ date('F d, Y', strtotime($print_data->date_of_release)) }}</strong></td>
                    <td style="font-size:115%;">Maturity Date: <strong>₱ {{ date('F d, Y', strtotime($print_data->date_end_loan)) }}</strong></td>
                </tr>
                <tr>
                    <td style="font-size:115%;">Add Interest: <strong>₱ {{ $print_data->interest }}</strong></td>
                    <td style="font-size:115%;">Terms: <strong> {{ $print_data->terms }} MONTHS</strong></td>
                    <td style="font-size:115%;">Amortization : <strong>₱ {{ $print_data->interest }}</strong></td>
                </tr>
                <tr>
                    <td style="font-size:115%;">Initial Balance: <strong>₱ {{ $print_data->total_payable_amount }}</strong></td>
                    <td style="font-size:115%;">Total Payment: <strong>₱ {{ $print_data->total_payments }}</strong></td>
                    <td style="font-size:115%;">
                        Status : 
                        <strong>
                            <?php

                                if ($print_data->loan_status == 0) {
                                    ?>
                                        <span>PENDING</span>
                                    <?php
                                } else if ($print_data->loan_status == 1) {
                                    ?>
                                        <span>ON GOING</span>
                                    <?php
                                } else if ($print_data->loan_status == 2) {
                                    ?>
                                        <span>DECLINED</span>
                                    <?php
                                }
                            
                            ?>
                        </strong>
                    </td>
                </tr>
                <tr>
                    <td style="font-size:115%;">Pending Paid: <strong>₱ {{ $penalty }}</strong></td>
                    <td style="font-size:115%;">Penalty Paid: <strong> </strong></td>
                    <td style="font-size:115%;">As of Today, {{ date('M. d, Y') }}</td>
                </tr>
            </table>
        </div>
        <div class="table col-md-12 text-dark mt-4">
            <table class="table-flush text-left col-md-12">
                <thead>
                    <tr>
                        <th style="font-size:70%;">Date Paid</th>
                        <th style="font-size:70%;">Due Date</th>
                        <th style="font-size:70%;">Invoice #</th>
                        <th style="font-size:70%;"># of Delayed</th>
                        <th style="font-size:70%;">Amount Paid</th>
                        <th style="font-size:70%;">Penalty</th>
                        <th style="font-size:70%;">Amortization</th>
                        <th style="font-size:70%;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payment as $details)
                        <tr>
                            <td style="font-size:95%;">{{ $details->date_of_payment }}</td>
                            <td style="font-size:95%;">{{ $details->mode_payment }}</td>
                            <td style="font-size:95%;">{{ $details->invoice_no }}</td>
                            <td style="font-size:95%;">
                                <?php

                                    if ($details->date_of_payment > $details->mode_payment) {

                                        $date_settlement = new DateTime($details->mode_payment);
                                        $date_pay = new DateTime($details->date_of_payment);
                                        $interval = $date_settlement->diff($date_pay);
                                        echo abs($interval->format('%R%a'));

                                    } else {

                                        echo 0;
                                        
                                    }

                                ?>
                            </td>
                            <td style="font-size:95%;">
                                <?php

                                    if ($details->date_of_payment > $details->mode_payment) {

                                        print '₱ ' . number_format($details->payment_amount - $details->penalty, 2, '.', '');

                                    } else {

                                        print '₱ ' . number_format($details->payment_amount, 2, '.', '');
                                        
                                    }

                                ?>
                            </td>
                            <td style="font-size:95%;">₱ {{ $details->penalty }}</td>
                            <td style="font-size:95%;">₱ {{ $details->payment_amount }}</td>
                            <td style="font-size:95%;">₱ {{ $details->payment_amount }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td><strong>Balance:</strong> {{ number_format($penalty, 2, '.', '') }}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td style="font-size:95%;">TOTALS</td>
                        <td style="font-size:95%;">₱ {{ number_format($total_payment - $penalty, 2, '.', '') }}</td>
                        <td style="font-size:95%;">₱ <span>{{ $penalty }}</span></td>
                        <td></td>
                        <td style="font-size:95%;">₱ {{ number_format($total_payment, 2, '.', '') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="col-md-12 text-dark text-left text-sm" style="margin-top: -2%">
            <table class="table-borderless col-md-6">
                <tr>
                    <td style="font-size:115%;"><span>Loan Amount:</span></td>
                    <td style="font-size:115%;"><strong>₱ {{ $print_data->loan_amount }}</strong></td>
                </tr>
                <tr>
                    <td style="font-size:115%;"><span>Less: Paid Amortization: </span></td>
                    <td style="font-size:115%;"><strong>₱ {{ number_format($total_payment - $penalty, 2, '.', '') }}</strong></td>
                </tr>
                <tr>
                    <td style="font-size:115%;"><span>Discount Penalty: </span></td>
                    <td style="font-size:115%;"><strong> {{ number_format(0, 2, '.', '') }}</strong></td>
                </tr>
                <tr>
                    <td style="font-size:115%;"><span>Add: Penalty Due: </span></td>
                    <td style="font-size:115%;"><strong>₱ {{ number_format($penalty, 2, '.', '') }}</strong></td>
                </tr>
                <tr>
                    <td style="font-size:115%;"><span>Ending Balance: </span></td>
                    <td style="font-size:115%;"><strong class="text-underline">₱ {{ number_format(abs(($total_payment - $penalty) + $penalty - $print_data->loan_amount), 2, '.', '') }}</strong> as of {{ date('F d, Y') }}</td>
                </tr>
            </table>
        </div>
        <div class="table col-md-12 text-dark mt-4 text-left text-sm">
            <table class="table-condensed col-md-12">
                <tr>
                    <td style="font-size:115%;"><span>Date of Settlement </span></td>
                    <td style="font-size:115%;"><span>Payment Amount </span></td>
                    <td style="font-size:115%;"><span>Date of Payment </span></td>
                    <td style="font-size:115%;"><span>Penalty </span></td>
                </tr>
                @foreach($payment as $details)
                    <tr>                    
                        <td style="font-size:115%;"><span>{{ $details->mode_payment }} </span></td>
                        <td style="font-size:115%;"><span>{{ $details->payment_amount }} </span></td>
                        <td style="font-size:115%;"><span>{{ $details->date_of_payment }} </span></td>
                        <td style="font-size:115%;"><span>{{ $details->penalty }} </span></td>
                    </tr>
                @endforeach
                <tr>
                    <td style="font-size:115%;"></td>
                    <td style="font-size:115%;"></td>
                    <td style="font-size:115%;">Amount due : ₱ {{ number_format(abs(($total_payment - $penalty) + $penalty - $print_data->loan_amount), 2, '.', '') }}</td>
                    <td style="font-size:115%;">as of {{ date('F d, Y') }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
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
