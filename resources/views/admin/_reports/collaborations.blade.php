@extends('layouts.report')

@section('content')
<div class="col-md-12 col-lg-12 text-center py-5">
    <img src="{{ URL::to('/img/brand/CASLOANLOGO.png') }}" style="width:25%; margin-top:-4.5%;"/>
    <div class="mt-4" style="width:90%; margin: auto;">
        <strong style="font-size:100%; color:black;">Collaboration Report</strong>
    </div>
</div>
<div class="table col-md-11 center table-responsive align-items-center mt--3">
    <table class="table-bordered border-dark col-md-12">
        
        <tr>
            <td><strong>Ref #</strong></td>
            <td><strong>Name</strong></td>
            <td><strong>Loan</strong></td>
            <td><strong>Released</strong></td>
            <td colspan="2"><strong>Terms</strong> / <strong>Interest</strong></td>
            <td><strong>Deduction</strong></td>
            <td><strong>Released Amount</strong></td>
            <td colspan="12"></td>
        </tr>


        @foreach ($client as $data)

            <tr>
                <td colspan="8"><strong></strong></td>
                <td colspan="6" class="text-center" style="background-color:#ffb6c1;"><strong>PAYMENT</strong></td>
            </tr>

            <tr>
                <td rowspan="2"><strong>{{ $data->reference_no }}</strong></td>
                <td rowspan="2">{{ $data->client_name }}</td>
                <td rowspan="2">₱ {{ $data->loan_amount }}</td>
                <td rowspan="2">{{ date('F d, Y', strtotime($data->date_of_release)) }}</td>
                <td rowspan="2">{{ $data->terms }}</td>
                <td rowspan="2">{{ $data->interest_percentage }}</td>
                <td rowspan="2">₱ {{ $data->interest }}</td>
                <td rowspan="2">₱ {{ number_format($data->loan_amount - $data->interest, 2, '.', '') }}</td>

                @foreach($payment_history as $payments)
                    @if($data->client_id == $payments->client_id)
                        @if($data->first_cutoff_payment != null || $data->second_cutoff_payment != null)
                            <td style="background-color:#CF9FFF;"><strong>{{ date('F d, Y', strtotime($payments->mode_payment)) }}</strong></td>
                        @elseif($data->weekly_cutoff_payment != null)
                            <td style="background-color:#CF9FFF;"><strong>{{ date('F d, Y', strtotime($payments->mode_payment)) }}</strong></td>
                        @elseif($data->monthly_cutoff_payment != null)
                            <td style="background-color:#CF9FFF;"><strong>{{ date('F d, Y', strtotime($payments->mode_payment)) }}</strong></td>
                        @elseif($data->one_time_cutoff_payment != null)
                            <td style="background-color:#CF9FFF;"><strong>{{ date('F d, Y', strtotime($payments->mode_payment)) }}</strong></td>
                            <td rowspan="3"><strong>One Time Payment</strong></td>
                        @endif
                    @endif                    
                @endforeach

            </tr>

            <tr>
                @foreach($payment_history as $payments)                
                    @if($data->client_id == $payments->client_id)
                        <td style="color: red;"><strong>₱ {{ $payments->payment_amount }}</strong></td>
                    @endif
                @endforeach
            </tr>

            <tr>
                <td colspan="8" class="text-right"><strong>DATE OF SETTLEMENT</strong></td>
                @foreach($payment_history as $payments)                
                    @if($data->client_id == $payments->client_id)
                        <td style="background-color:#90EE90;"><strong>{{ date('F d, Y', strtotime($payments->date_of_payment)) }}</strong></td>
                    @endif
                @endforeach
            </tr>

        @endforeach
        
        
    </table>

    
</div>

@endsection
