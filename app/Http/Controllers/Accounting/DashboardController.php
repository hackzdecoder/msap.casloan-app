<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth, Response;

use App\Models\Client;
use App\Models\Loan;
use App\Models\PaymentHistory;
use App\Models\Expense;
use App\Models\User;
use App\Models\Slot;
use App\Models\Payment;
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

        return view('accounting.dashboard.index')
                            ->with($gross_sales)
                            ->with($net_sales)
                            ->with($expenses)
                            ->with($penalties)
                            ->with($loans)
                            ->with($approved)
                            ->with($cancelled)
                            ->with($pending)
                            ->with($total_fund)
                            ->with($capital)
                            ->with($principal_collections)
                            ->with($remaining_collections)
                            ->with($interest);

    }
}
