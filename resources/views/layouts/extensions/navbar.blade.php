<!-- Top navbar -->
<nav class="navbar navbar-top navbar-expand-md navbar-dark" id="navbar-main">
    <div class="container-fluid">
        <!-- Brand -->
        <button hidden="true" data-toggle="collapse" style="background:linear-gradient(87deg, #5e72e4 0, #5e72e4 100%) !important; border:0px" onclick="openNav()">
            <span class="navbar-toggler-icon"></span>
        </button>
        <!-- Form -->        
        <ul  class="navbar-nav align-items-center d-none d-md-flex">        
            <li class="nav-item mb-0">
                <span class="mb-0 text-m font-weight-bold text-white">Welcome {{ auth()->user()->name }}!</span>
                <label class="mb-0 text-sm text-capitalize text-white ml-1">
                    (
                        <?php 

                            $user = auth()->user()->user_type;

                            if ($user == 'investor') {

                                $investor_type = array(1 => "Adjustable", 2 => "Fix");

                                print auth()->user()->user_type . ' - ' . $investor_type[auth()->user()->investor_type];
                                
                            } else {

                                print auth()->user()->user_type;

                            }
                            
                        ?>
                    )
                </label>
            </li>
        </ul>
        <!-- User -->
        <ul class="navbar-nav align-items-center d-none d-md-flex">
            <li class="nav-item dropdown">
                <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">                    
                    <i class="fas fa-bell mr--100"><span class="badge" style="position: absolute;
                    margin-left: -16px;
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
            
            <li class="nav-item dropdown">
                <a class="nav-link pr-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <div class="media align-items-center">
                        <span class="avatar avatar-sm rounded-circle">
                            <img alt="Image placeholder" src="{{ asset('argon') }}/img/brand/favicon.png">
                        </span>                        
                        <div class="media-body ml-2 d-none d-lg-block">
                            <span class="mb-0 text-sm text-capitalize  font-weight-bold">{{ auth()->user()->name }}</span>
                        </div>                         
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right">
                    <a href="#" class="dropdown-item my_profile">
                        <i class="ni ni-single-02"></i>
                        <span>{{ __('My profile') }}</span>
                    </a>
                    <a href="#" class="dropdown-item change_password">
                        <i class="ni ni-settings-gear-65"></i>
                        <span>{{ __('Change Password') }}</span>
                    </a>
                    <div class="dropdown-divider"></div>                    
                    <a href="{{ route('logout') }}" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="ni ni-button-power"></i>
                        <span>{{ __('Logout') }}</span>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </li>
        </ul>
    </div>
</nav>