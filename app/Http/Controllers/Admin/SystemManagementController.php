<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Auth, Response;

use App\Models\Loan;
use App\Models\PaymentHistory;
use App\Models\Slot;
use App\Models\Expense;
use App\Models\User;
use App\Models\CapitalFund;

class SystemManagementController extends Controller
{

    public function index(){

        $gross_sales = [
            'gross_sales' => Loan::where('loan_status', 1)->sum('interest') + PaymentHistory::sum('penalty'),
        ];

        $net_sales = [
            'net_sales' => Loan::where('loan_status', 1)->sum('interest') + PaymentHistory::sum('penalty') - Expense::sum('amount'),
        ];

        $investment = [
            'investment' => Slot::sum('investment_amount') + Slot::sum('slot_amount'),
        ];

        return view('admin.system-management.index')
                                ->with($gross_sales)
                                ->with($net_sales)
                                ->with($investment);

    }

    public function addCapital(Request $request){

        $create = CapitalFund::create([

            'amount' => $request->capital_amount,
            'date_of_deposit' => $request->date_of_deposit,

        ]);

        return Response::json([
            'status' => 'success', 
            'message' => 'Successfully Submitted', 
        ]);

    }

    

}
