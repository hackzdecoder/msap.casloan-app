<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Slot;
use App\Models\User;
use App\Models\Investment;

class SlotController extends Controller
{
    public function index(){

        return view('investor.slots.index');

    }

    public function lists(){

        $data = Investment::where('user_id', auth()->user()->id)->get();

        return datatables()->of($data)

        ->addColumn('effective_date', function($data){
            return date('F d, Y', strtotime($data->date_registration));
        })

        ->addColumn('email', function($data){
            return $data->users->email;
        })
        
        ->addColumn('number_of_slot', function($data){
            return number_format($data->slot_amount . $data->investment_amount, 2, '.', ',');
        })
        
        ->addColumn('status', function($data){           

            if ($data->invest_status == 1) {

                return '<span class="badge badge-success text-capitalize">Active</span>';
            }

            else {

                return '<span class="badge badge-warning">Pending</span>';

            }

        })        

        ->rawColumns(['effective_date', 'email', 'number_of_slot', 'status'])
        ->addIndexColumn()
        ->make(true);


    }

}
