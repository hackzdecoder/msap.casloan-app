<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Response;

use App\Models\DepositSlip;
use App\Models\Ewallet;

class ImageProcessController extends Controller
{

    public function __construct(){


    }

    public function uploadDepositSlip(Request $request){

        // $image = $request->file('file');

        // $folder = public_path('img/deposit_slips');

        // $fileName = date('Y') . $this->generateID() . '.' . $image->extension();

        // $image->move($folder, $fileName);

        // return response()->json(['file' => $fileName]);

    }

    protected function generateID($length = 10) {

        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomString;

    }

    
}
