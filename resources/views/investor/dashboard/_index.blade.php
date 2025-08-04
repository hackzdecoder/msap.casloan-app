@extends('layouts.app')

@section('content')
<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    @if(auth()->user()->investor_type == 1)
        <div class="container col-11 mt--100">
            <div class="row">
                <div class="col-md-6 db__box">
                    <div class="dbox dbox--color-1 bg-info" >
                        <div class="dbox__body">
                            <span class="dbox__count">{{ $gross_sales }}</span>
                            <span class="dbox__title">Total Gross Sales</span>
                        </div>                    
                        <div class="dbox__action">
                        </div>				
                    </div>
                </div>
                <div class="col-md-6 db__box">
                    <div class="dbox dbox--color-1 bg-primary">
                        <div class="dbox__body">
                            <span class="dbox__count">{{ $net_sales }}</span>
                            <span class="dbox__title">Total Net Sales</span>
                        </div>                    
                        <div class="dbox__action">
                        </div>				
                    </div>
                </div>
                <div class="col-md-6 db__box">
                    <div class="dbox dbox--color-1 bg-warning">
                        <div class="dbox__body">
                            <span class="dbox__count">{{ $expenses }}</span>
                            <span class="dbox__title">Total Expenses</span>
                        </div>                    
                        <div class="dbox__action">
                        </div>				
                    </div>
                </div>
                <div class="col-md-6 db__box">
                    <div class="dbox dbox--color-1 bg-danger">
                        <div class="dbox__body">
                            <span class="dbox__count">{{ $penalties }}</span>
                            <span class="dbox__title">Total Penalties</span>
                        </div>                    
                        <div class="dbox__action">
                        </div>				
                    </div>
                </div>
                <div class="col-md-6 db__box">
                    <div class="dbox dbox--color-1 bg-success">
                        <div class="dbox__body">
                            <span class="dbox__count">{{ $approved }}</span>
                            <span class="dbox__title">Approved</span>
                        </div>                    
                        <div class="dbox__action">
                        </div>				
                    </div>
                </div>
                <div class="col-md-6 db__box">
                    <div class="dbox dbox--color-1 bg-danger">
                        <div class="dbox__body">
                            <span class="dbox__count">{{ $cancelled }}</span>
                            <span class="dbox__title">Cancelled</span>
                        </div>                    
                        <div class="dbox__action">
                        </div>				
                    </div>
                </div>            
            </div>
        </div>
        @elseif(auth()->user()->investor_type == 2)
        <div class="container col-11 mt--100">
            <div class="row">
                <div class="col-md-6 db__box">
                    <div class="dbox dbox--color-1 bg-info" >
                        <div class="dbox__body">
                            <span class="dbox__count">{{ number_format(5000, 2, '.', '') }}</span>
                            <span class="dbox__title">Total Profit Income</span>
                        </div>                    
                        <div class="dbox__action">
                        </div>				
                    </div>
                </div>
                <div class="col-md-6 db__box">
                    <div class="dbox dbox--color-1 bg-primary">
                        <div class="dbox__body">
                            <span class="dbox__count">{{ number_format(10000, 2, '.', '') }}</span>
                            <span class="dbox__title">Invesment Amount</span>
                        </div>                    
                        <div class="dbox__action">
                        </div>				
                    </div>
                </div>
                <div class="col-md-6 db__box">
                    <div class="dbox dbox--color-1 bg-warning">
                        <div class="dbox__body">
                            <span class="dbox__count">{{ number_format(50000, 2, '.', '') }}</span>
                            <span class="dbox__title">1st Quarter</span>
                        </div>                    
                        <div class="dbox__action">
                        </div>				
                    </div>
                </div>
                <div class="col-md-6 db__box">
                    <div class="dbox dbox--color-1 bg-danger">
                        <div class="dbox__body">
                            <span class="dbox__count">{{ number_format(0, 2, '.', '') }}</span>
                            <span class="dbox__title">Emergency Loan</span>
                        </div>                    
                        <div class="dbox__action">
                        </div>				
                    </div>
                </div>
                <div class="col-md-6 db__box">
                    <div class="dbox dbox--color-1 bg-success">
                        <div class="dbox__body">
                            <span class="dbox__count">{{ number_format(15000, 2, '.', '') }}</span>
                            <span class="dbox__title">Total Cashout</span>
                        </div>                    
                        <div class="dbox__action">
                        </div>				
                    </div>
                </div>
                <div class="col-md-6 db__box">
                    <div class="dbox dbox--color-1 bg-primary">
                        <div class="dbox__body">
                            <span class="dbox__count">{{ number_format(2000, 2, '.', '') }}</span>
                            <span class="dbox__title">E-Wallet</span>
                        </div>                    
                        <div class="dbox__action">
                        </div>				
                    </div>
                </div>            
            </div>
        </div>
    @endif
    <div hidden="true" class="separator separator-bottom separator-skew zindex-100">
        <svg x="0" y="0" viewBox="0 0 2560 100" preserveAspectRatio="none" version="1.1" xmlns="http://www.w3.org/2000/svg">
            <polygon class="fill-default" points="2560 0 2560 100 0 100"></polygon>
        </svg>
    </div>
</div>
@endsection
