@extends('layouts.app')

@section('content')
<div class="header bg-gradient-primary mt--4 py-7 py-lg-8" >
    <div class="separator separator-bottom separator-skew zindex-100">
        <svg x="0" y="0" viewBox="0 0 2560 100" preserveAspectRatio="none" version="1.1" xmlns="http://www.w3.org/2000/svg">
            <polygon class="fill-default" points="2560 0 2560 100 0 100"></polygon>
        </svg>
    </div>
</div>
<div class="container mt--9 pb-6">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow border-0 login-box">
                {{-- <div class="card-header">{{ __('Login') }}</div> --}}
                <div class="card-body px-md-5 py-md-4">
                    <div class="text-center text-muted mb-4">
                        <h1 class="text-bold text-l" style="font-size: 50px;">MSAP</h1>
                        {{--<a class="navbar-brand" href="" >
                                <img sty src="{{ asset('argon') }}/img/brand/CASLOANLOGO.png" class="logo-navbar-brand-img" alt="logo">
                            </a>--}}
                        <label>Monitoring System Access for Partnership</label>
                    </div>
                    <form id="login-form">
                        @csrf
                        <div class="form form-group row">                        
                            {{-- <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label> --}}
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="ni ni-email-83"></i></span>
                                </div>
                                <input id="email" type="email" placeholder="Email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>                                
                                {{--
                                    @error('email')
                                        <span class="invalid-feedback text-center" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                --}}
                            </div>                           
                            <label id="errEmail" class="error text-danger font-weight-bold text-sm ml-2" for="email"></label>
                        </div>

                        <div class="form-group row">
                            {{-- <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label> --}}
                            
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="ni ni-lock-circle-open"></i></span>
                                </div>
                                <input id="password" type="password" placeholder="Password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                            </div>
                            <label id="errPassword" class="error text-danger font-weight-bold text-sm ml-2" for="password"></label>                            
                            {{--
                                @error('password')
                                    <span class="invalid-feedback text-center" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            --}}
                        </div>
                        <div class="form-group row">
                            <div class="text-center col-md-12">
                                <button type="submit" class="col-md-12 btn btn-primary btn-login" id="btn-login">
                                    {{ __('Sign in') }}
                                </button>
                                @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                        {{-- 
                            <div class="form-group row">
                                <div class="col-md-6 offset-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                        <label class="form-check-label" for="remember">
                                            {{ __('Remember Me') }}
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <div class="col-md-8 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        {{ __('Login') }}
                                    </button>

                                    @if (Route::has('password.request'))
                                        <a class="btn btn-link" href="{{ route('password.request') }}">
                                            {{ __('Forgot Your Password?') }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        --}}
                    </form>
                    <div class="row align-items-center ml-1">
                        <div class="col-xl-12">
                            <div class="copyright text-center text-xl-left text-muted">
                                &copy; {{ now()->year }} <a href="#" class="font-weight-bold" target="_blank">CAS Loan & Financial Support Services</a>
                                {{-- &amp; --}}
                                <a hidden href="#" class="font-weight-bold ml-2" target="_blank">Team</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
