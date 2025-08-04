<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use DB;

class ResetPasswordController extends Controller
{
    public function resetPassword(Request $request){

        $email = $request->input('email');
        $plain = $request->input('password');
        $password=bcrypt($plain);

        $reset = DB::update('UPDATE users set password = ?, generated_password = ? WHERE email = "'.$email.'"', [$password, $plain]);

        if ($reset ==  true) {

            print "<script>
                        Swal.fire({
                            icon: 'success',
                            html: 'Password has benn successfully resetted',
                            confirmButtonText: `OK`,
                        })
                   </script>";

            return view('auth.login');

        }

    }
}
