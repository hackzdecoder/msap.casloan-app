<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Session;
use Auth, Response;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */

    protected $redirectTo = RouteServiceProvider::DEFAULT;

    /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function authenticate(Request $request) {

        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        //$credentials = $request->only('email', 'password');
        $credentials = [
            'email' => $request->email, 
            'password' => $request->password, 
            'status' => TRUE, 
        ];

        if (Auth::attempt($credentials)) {
            //return redirect()->intended('admin.home');
            return Response::json(['route'=>route('dashboard')]);
        }

        //return redirect('login.admin')->with('error', 'Oppes! You have entered invalid credentials');
        return Response::json(['credential'=>'E-mail or Password is invalid']);
    }

    // public function __construct()
    // {
    //     $this->middleware('guest')->except('logout');
    // }

    public function logout(Request $request){

        Auth::logout();
        Session::flush();
        return redirect('login');
        
    }

}
