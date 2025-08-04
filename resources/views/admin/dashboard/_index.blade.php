
<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container col-11">
        <div class="row mt--100">
            <div class="col-md-4 db__box">
                <div class="dbox dbox--color-1 bg-info" >
                    <div class="dbox__body">
                        <span class="dbox__count">{{ number_format($gross_sales, 2, '.', '') }}</span>
                        <span class="dbox__title">Total Gross Sales</span>
                    </div>                    
                    <div class="dbox__action">
                    </div>				
                </div>
            </div>
            <div class="col-md-4 db__box">
                <div class="dbox dbox--color-1 bg-primary">
                    <div class="dbox__body">
                        <span class="dbox__count">{{ number_format($net_sales, 2, '.', '') }}</span>
                        <span class="dbox__title">Total Net Sales</span>
                    </div>                    
                    <div class="dbox__action">
                    </div>				
                </div>
            </div>
            <div class="col-md-4 db__box">
                <div class="dbox dbox--color-1 bg-primary">
                    <div class="dbox__body">
                        <span class="dbox__count">{{ number_format(0, 2, '.', '') }}</span>
                        <span class="dbox__title">Capital Fund</span>
                    </div>                    
                    <div class="dbox__action">
                    </div>				
                </div>
            </div>
            <div class="col-md-3 db__box">
                <div class="dbox dbox--color-1 bg-info">
                    <div class="dbox__body">
                        <span class="dbox__count">{{ number_format($loans, 2, '.', '') }}</span>
                        <span class="dbox__title">Total Loans</span>
                    </div>                    
                    <div class="dbox__action">
                    </div>				
                </div>
            </div>
            <div class="col-md-3 db__box">
                <div class="dbox dbox--color-1 bg-warning">
                    <div class="dbox__body">
                        <span class="dbox__count">{{ number_format($expenses, 2, '.', '') }}</span>
                        <span class="dbox__title">Total Expenses</span>
                    </div>                    
                    <div class="dbox__action">
                    </div>				
                </div>
            </div>
            <div class="col-md-3 db__box">
                <div class="dbox dbox--color-1 bg-danger">
                    <div class="dbox__body">
                        <span class="dbox__count">{{ number_format($penalties, 2, '.', '') }}</span>
                        <span class="dbox__title">Total Penalties</span>
                    </div>                    
                    <div class="dbox__action">
                    </div>				
                </div>
            </div>
            <div class="col-md-3 db__box">
                <div class="dbox dbox--color-1 bg-primary">
                    <div class="dbox__body">
                        <span class="dbox__count">{{ number_format(0, 2, '.', '') }}{{--$total_fund--}}</span>
                        <span class="dbox__title">Total Fund</span>
                    </div>                    
                    <div class="dbox__action">
                    </div>				
                </div>
            </div>            
            <div class="col-md-3 db__box">
                <div class="dbox dbox--color-1 bg-success">
                    <div class="dbox__body">
                        <span class="dbox__count">{{ $approved }}</span>
                        <span class="dbox__title">Approved</span>
                    </div>                    
                    <div class="dbox__action">
                    </div>				
                </div>
            </div>            
            <div class="col-md-3 db__box">
                <div class="dbox dbox--color-1 bg-danger">
                    <div class="dbox__body">
                        <span class="dbox__count">{{ $cancelled }}</span>
                        <span class="dbox__title">Cancelled</span>
                    </div>                    
                    <div class="dbox__action">
                    </div>				
                </div>
            </div>
            <div class="col-md-3 db__box">
                <div class="dbox dbox--color-1 bg-danger">
                    <div class="dbox__body">
                        <span class="dbox__count">{{ $pending }}</span>
                        <span class="dbox__title">Pending</span>
                    </div>                    
                    <div class="dbox__action">
                    </div>				
                </div>
            </div>
            <div class="col-md-3 db__box">
                <div class="dbox dbox--color-1 bg-info">
                    <div class="dbox__body">
                        <span class="dbox__count">{{ $investors }}</span>
                        <span class="dbox__title">Total Investors</span>
                    </div>                    
                    <div class="dbox__action">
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