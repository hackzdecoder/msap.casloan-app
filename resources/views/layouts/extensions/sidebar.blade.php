<nav class="span navbar navbar-vertical fixed-left navbar-expand-md navbar-light bg-white" id="sidenav-main">    
    <div class="container-fluid">
        <!-- Toggler -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#sidenav-collapse-main" aria-controls="sidenav-main" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <!-- Brand -->        
        <div class="navbar-brand pt-0">
            <h2 class="text-center mb--3 ml-3" style="font-size: 40px;">MSAP</h2>
            <label class="mt-3 text-muted text-center mb--4 ml-3" style="font-size: 12px;">Monitoring System Access for Partnership</label>
            {{-- <img sty src="{{ asset('argon') }}/img/brand/CASLOANLOGO.png" class="logo-navbar-brand-img" alt="logo"> --}}            
        </div>        
        <!-- User -->
        <ul class="nav align-items-center d-md-none">            
            <li class="nav-item dropdown">
                <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <div class="media align-items-center">
                        <span class="avatar avatar-sm rounded-circle">
                            <img alt="Image placeholder" src="{{ asset('argon') }}/img/brand/favicon.png">
                        </span>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right">
                    <div class=" dropdown-header noti-title">
                        <h6 class="text-overflow m-0">{{ __('Welcome!') }} <label class="text-muted">{{ auth()->user()->name }}</label></h6>
                    </div>
                    <a href="#" class="dropdown-item">
                        <i class="ni ni-single-02"></i>
                        <span>{{ __('My profile') }}</span>
                    </a>
                    <a href="#" class="dropdown-item">
                        <i class="ni ni-settings-gear-65"></i>
                        <span>{{ __('Change Password') }}</span>
                    </a>
                    <div class="dropdown-divider"></div>                    
                    <a href="{{ route('logout') }}" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="ni ni-button-power"></i>
                        <span>{{ __('Logout') }}</span>
                    </a>                  
                </div>
            </li>
        </ul>
        <ul class="navbar-nav align-items-center d-md-none">
            <li class="nav-item dropdown">
                <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">                    
                    <i class="fas fa-bell mr--100"><span class="badge" style="position: absolute;
                    margin-left: -15px;
                    margin-top : 1%;
                    padding: 4px 4px;
                    border-radius: 50%;
                    background: red;
                    color: white;"> </span></i>
                </a>
                <div class="dropdown-menu dropdown-menu-xl  dropdown-menu-right  py-0 overflow-hidden">
                    <!-- Dropdown header -->
                    <div class="px-3 py-3">
                        <h6 class="text-sm text-muted m-0">You have <strong class="text-primary">1</strong> notifications.</h6>
                    </div>
                    <!-- List group -->
                    <div class="list-group list-group-flush">
                        <a href="#!" class="list-group-item list-group-item-action">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <!-- Avatar -->
                                    <img alt="Image placeholder" src="{{ URL::to('/img/theme/team-4-800x800.jpg') }}" class="avatar rounded-circle">
                                </div>
                                <div class="col ml--2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h4 class="mb-0 text-sm">John Snow</h4>
                                        </div>
                                        <div class="text-right text-muted">
                                            <small>2 hrs ago</small>
                                        </div>
                                    </div>
                                    <p class="text-sm mb-0">Let's meet at Starbucks at 11:30. Wdyt?</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- View all -->
                    <a href="#!" class="dropdown-item text-center text-primary font-weight-bold py-3">View all</a>
                </div>
            </li>
        </ul>
        <!-- Collapse -->
        <div class="collapse navbar-collapse" id="sidenav-collapse-main">
            <!-- Collapse header -->
            <div class="navbar-collapse-header d-md-none">
                <div class="row">
                    <div class="col-6 collapse-brand">
                        <a class="" href="">
                            <h2 class="text-center mb--3" style="font-size: 40px;">MSAP</h2>
                            <label class="mt-3 text-sm text-center mb--4">Monitoring System Access for Partnership</label>
                            {{-- <img sty src="{{ asset('argon') }}/img/brand/CASLOANLOGO.png" class="logo-navbar-brand-img" alt="logo"> --}}
                        </a>
                    </div>
                    <div class="col-6 collapse-close">
                        <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#sidenav-collapse-main" aria-controls="sidenav-main" aria-expanded="false" aria-label="Toggle sidenav">
                            <span></span>
                            <span></span>
                        </button>
                    </div>
                </div>
            </div>
            <hr class="my-3 mt--3">
            <!-- Navigation -->
            @if(auth()->user()->user_type == "admin")
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="{{ route('admin.dashboard') }}" role="button" aria-expanded="false">
                            <i class="fas fa-tachometer-alt" style="color: #5e72e4;"></i>
                            <span class="nav-link-text"  style="color: rgba(0, 0, 0, 0.9);">{{ __('Dashboard') }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="{{ route('admin.clients') }}" role="button" aria-expanded="false">
                            <i class="fas fa-users" style="color: #5e72e4;"></i>
                            <span class="nav-link-text"  style="color: rgba(0, 0, 0, 0.9);">{{ __('Clients') }}&nbsp;<span hidden class="red-notif"></span></span>
                        </a>
                    </li>                    
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="{{ route('admin.payments') }}" role="button" aria-expanded="false">
                            <i class="fas fa-money-bill-wave" style="color: #5e72e4;"></i>
                            <span class="nav-link-text"  style="color: rgba(0, 0, 0, 0.9);">{{ __('Payments') }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="{{ route('admin.slots') }}" role="button" aria-expanded="false">
                            <i class="fas fa-briefcase" style="color: #5e72e4;"></i>
                            <span class="nav-link-text"  style="color: rgba(0, 0, 0, 0.9);">{{ __('Invesments') }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="{{ route('admin.expenses') }}" role="button" aria-expanded="false">
                            <i class="fas fa-coins" style="color: #5e72e4;"></i>
                            <span class="nav-link-text"  style="color: rgba(0, 0, 0, 0.9);">{{ __('Expenses') }}&nbsp;<span hidden class="red-notif"></span></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="#navbar-settings" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-examples3">
                            <i class="fas fa-chart-bar" style="color: #5e72e4;"></i>
                            <span class="nav-link-text" style="color: rgba(0, 0, 0, 0.9);">{{ __('Reports') }}</span>
                        </a>
                        <div class="collapse" id="navbar-settings">
                            <ul class="nav nav-sm flex-column">
                            <li class="nav-item" style="margin-bottom: -11px; margin-top: -4%; line-height: 105%;">
                                    <a class="nav-link" href="{{ route('admin.loans.reports') }}">
                                        {{ __('Loan Summary') }}
                                    </a>
                                </li>
                                <li class="nav-item" style="margin-bottom: -11px; line-height: 105%;">
                                    <a class="nav-link" href="{{ route('admin.loans.quarterly') }}">
                                        {{ __('Quarterly') }}
                                    </a>
                                </li>
                                <li class="nav-item" style="margin-bottom: -11px; line-height: 105%;">
                                    <a class="nav-link" href="{{ route('admin.loans.investors') }}">
                                        {{ __('Investors') }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="{{ route('admin.system_management') }}" role="button" aria-expanded="false">
                            <i class="fas fa-cogs" style="color: #5e72e4;"></i>
                            <span class="nav-link-text"  style="color: rgba(0, 0, 0, 0.9);">{{ __('System Management') }}</span>
                        </a>                        
                    </li>
                </ul>
                @elseif(auth()->user()->user_type == "accounting")
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="{{ route('accounting.dashboard') }}" role="button" aria-expanded="false">
                            <i class="fas fa-tachometer-alt" style="color: #5e72e4;"></i>
                            <span class="nav-link-text"  style="color: rgba(0, 0, 0, 0.9);">{{ __('Dashboard') }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="{{ route('accounting.clients') }}" role="button" aria-expanded="false">
                            <i class="fas fa-users" style="color: #5e72e4;"></i>
                            <span class="nav-link-text"  style="color: rgba(0, 0, 0, 0.9);">{{ __('Clients') }}&nbsp;<span hidden class="red-notif"></span></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="{{ route('accounting.payments') }}" role="button" aria-expanded="false">
                            <i class="fas fa-money-bill-wave" style="color: #5e72e4;"></i>
                            <span class="nav-link-text"  style="color: rgba(0, 0, 0, 0.9);">{{ __('Payments') }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="{{ route('accounting.expenses') }}" role="button" aria-expanded="false">
                            <i class="fas fa-coins" style="color: #5e72e4;"></i>
                            <span class="nav-link-text"  style="color: rgba(0, 0, 0, 0.9);">{{ __('Expenses') }}&nbsp;<span hidden class="red-notif"></span></span>
                        </a>
                    </li>
                    {{--
                        <li class="nav-item">
                            <a class="nav-link collapsed" href="#navbar-settings" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-examples3">
                                <i class="fas fa-chart-bar" style="color: #5e72e4;"></i>
                                <span class="nav-link-text" style="color: rgba(0, 0, 0, 0.9);">{{ __('Reports') }}</span>
                            </a>
                            <div class="collapse" id="navbar-settings">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item" style="margin-bottom: -11px; line-height: 105%;">
                                        <a class="nav-link" href="">
                                            {{ __('Loan Summary') }}
                                        </a>
                                    </li>
                                    <li class="nav-item" style="margin-bottom: -11px; line-height: 105%;">
                                        <a class="nav-link" target="_blank" href="">
                                            {{ __('Collaborations') }}
                                        </a>
                                    </li>
                                    <li class="nav-item" style="margin-bottom: -11px; line-height: 105%;">
                                        <a class="nav-link" href="">
                                            {{ __('Quarterly') }}
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    --}}
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="{{ route('accounting.system_management') }}" role="button" aria-expanded="false">
                            <i class="fas fa-cogs" style="color: #5e72e4;"></i>
                            <span class="nav-link-text"  style="color: rgba(0, 0, 0, 0.9);">{{ __('System Management') }}</span>
                        </a>                        
                    </li>
                </ul>
                @elseif(auth()->user()->user_type == "investor")
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="{{ route('dashboard') }}" role="button" aria-expanded="false">
                            <i class="fas fa-tachometer-alt" style="color: #5e72e4;"></i>
                            <span class="nav-link-text"  style="color: rgba(0, 0, 0, 0.9);">{{ __('Dashboard') }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="{{route('investor.investments')}}" role="button" aria-expanded="false">
                            <i class="fas fa-money-bill-wave" style="color: #5e72e4;"></i>
                            <span class="nav-link-text"  style="color: rgba(0, 0, 0, 0.9);">{{ __(' E Wallet') }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="{{route('investor.slots')}}" role="button" aria-expanded="false">
                            <i class="fas fa-briefcase" style="color: #5e72e4;"></i>
                            <span class="nav-link-text"  style="color: rgba(0, 0, 0, 0.9);">{{ __('My Investments') }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link collapsed termsAndCondition" href="#" role="button" aria-expanded="false">
                            <i class="fas fa-file-alt" style="color: #5e72e4;"></i>
                            <span class="nav-link-text"  style="color: rgba(0, 0, 0, 0.9);">{{ __('Terms & Condition') }}</span>
                        </a>
                    </li>
                </ul>
            @endif
            <!-- Navigation -->
            <!-- Divider -->
            <hr class="my-3">
            
        </div>
    </div>
</nav>