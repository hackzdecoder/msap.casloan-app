<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;

class RouteController extends Controller
{ 

    public function dashboard(){

        return $this->checkpoint('.dashboard');

    }

    public function account(){

        return $this->checkpoint('.account');

    }

    public function checkpoint($controller) {

        return redirect()->route(Auth::user()->user_type . $controller);

    }

}
