<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth, Response;

use App\Models\Client;
use App\Models\Loan;
use App\Models\PaymentHistory;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\User;
use App\Models\CapitalFund;
use App\Models\Slot;
use App\Models\Investment;


class DashboardController extends Controller
{
    public function index(){

        $gross_sales = [
            'gross_sales' => Loan::where('loan_status', '!=', 0)->sum('interest') + Payment::sum('penalty'),
        ];

        $net_sales = [
            'net_sales' => Loan::where('loan_status', '!=', 0)->sum('interest') + Payment::sum('penalty') - Expense::sum('amount'),
        ];

        $expenses = [
            'expenses' => Expense::sum('amount'),
        ];

        $interest = [
            'interest' => Loan::where('loan_status', '!=', 0)->sum('interest'),
        ];

        $penalties = [
            'penalties' => Payment::sum('penalty'),
        ];

        $loans = [
            'loans' => Loan::where('loan_status', '!=', 0)->sum('loan_amount'),
        ];

        $investors = [
            'investors' => User::where('user_type', 'investor')->count(),
        ];

        $approved = [
            'approved' => Client::where('application_loan_status', 1)->count(),
        ];

        $cancelled = [
            'cancelled' => Loan::where('loan_status', 2)->count(),
        ];
        
        $pending = [
            'pending' => Loan::where('loan_status', 0)->count(),
        ];

        $capital = [
            'capital' => Investment::where('invest_status', 1)->sum('investment_amount') + Investment::where('invest_status', 1)->sum('investment_amount'),
        ];

        $total_fund = [
            'total_fund' => Investment::where('invest_status', 1)->sum('investment_amount') + Investment::where('invest_status', 1)->sum('investment_amount') - Loan::where('loan_status', '!=', 0)->sum('loan_amount') + Payment::sum('payment_amount'),
        ];

        $principal_collections = [
            'principal_collections' => Payment::sum('payment_amount'),
        ];

        $remaining_collections = [
            'remaining_collections' => Loan::where('loan_status', '!=', 0)->sum('loan_amount') - Payment::sum('payment_amount'),
        ];

        return view('admin.dashboard.index')
               ->with($gross_sales)
               ->with($net_sales)
               ->with($expenses)
               ->with($penalties)
               ->with($loans)
               ->with($investors)
               ->with($approved)
               ->with($cancelled)
               ->with($pending)
               ->with($total_fund)
               ->with($capital)
               ->with($principal_collections)
               ->with($remaining_collections)
               ->with($interest);

    }

    public function capital(){

        return view('admin.dashboard.capital');

    }

    public function lists(){

        $data = CapitalFund::get();
    
        return datatables()->of($data)

        ->addColumn('amount', function($data){
            return '₱ ' .  number_format($data->amount, 2, '.', ',');
        })

        ->addColumn('date_of_deposit', function($data){
            return date('F d, Y', strtotime($data->date_of_deposit));
        })

        ->addColumn('action', function($data){

            return '

                <a class="nav-link pr-0 btn btn-primary btn-sm" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <div class="media align-items-center">
                        <div class="media-body ml-2 d-none d-lg-block">
                            <span style="margin:12px; margin-left:-10px" class="mb-0 text-sm font-weight-bold text-white">Action
                                <i class="fa fa-caret-down"></i>
                            </span>
                        </div>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-left">                
                    <a href="#" class="dropdown-item view-details">                        
                        <span class="dd-text"><i class="fas fa-cogs mr-1"></i> View Details</span>
                    </a>
                </div>';

        })

        ->rawColumns(['amount', 'date_of_deposit', 'action'])
        ->addIndexColumn()
        ->make(true);

    }
    
}
