<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth, Response;

use App\Models\Loan;
use App\Models\Client;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\EWallet;
use App\Models\Slot;
use App\Models\User;
use App\Models\Profit;
use App\Models\Investment;
use App\Models\UpgradeAccount;


use DB;

class DashboardController extends Controller
{

    protected function generate_profit() {

        $user = Slot::where('user_id', auth()->user()->id)->first();
        $ewallet = EWallet::where('user_id', auth()->user()->id)->first();        
        $date_upgrade = UpgradeAccount::where('user_id', auth()->user()->id)->where('upgrade_status', 0)->orderBy('id', 'DESC')->first();

        $fix = Investment::where('user_id', auth()->user()->id)->sum('investment_amount');
        $adjustable = Investment::where('user_id', auth()->user()->id)->sum('slot_amount');

        $net_income = 373887;

        if (auth()->user()->investor_type == 1) {

            if ($date_upgrade == null) {

                $date = date('Y-m-d');
                $date_today = date('Y-m-d', strtotime($date));
                $date_profit = $ewallet->profit_date;

                if ($date_today >= $date_profit) {

                    $profit_total = abs($ewallet->ewallet_amount + ($net_income * $user->slot / 300));
                    $ewallet->ewallet_amount = $profit_total;
                    $ewallet->profit_date = date('Y-m-d', strtotime($date_profit . '+ 3 months'));
                    $ewallet->save();

                }

            } else {

                $date = date('Y-m-d');
                $date_today = date('Y-m-d', strtotime($date));
                $date_profit = $ewallet->profit_date;

                if ($date_today >= $date_profit) {

                    $profit_total = abs($ewallet->ewallet_amount + ($net_income * $user->slot / 300));
                    $ewallet->ewallet_amount = $profit_total;
                    $ewallet->profit_date = date('Y-m-d', strtotime($date_profit . '+ 3 months'));
                    $ewallet->save();

                }

                if ($date_today >= $date_upgrade->effective_date) {

                    $invest = Investment::where('user_id', auth()->user()->id)->orderBy('id', 'DESC')->first();
                    $invest->invest_status = 1;
                    $invest->save();

                    $upgrade = UpgradeAccount::where('user_id', auth()->user()->id)->orderBy('id', 'DESC')->first();
                    $upgrade->upgrade_status = 1;
                    $upgrade->save();
                    
                    $ewallet->profit_date = date('Y-m-d', strtotime($date_upgrade->effective_date . '+ 3 months'));
                    $ewallet->save();

                }


            }

        }

        if (auth()->user()->investor_type == 2) {

            if ($date_upgrade == null) {

                $date = date('Y-m-d');                                                                
                $date_today = date('Y-m-d', strtotime($date));
                $date_profit = $ewallet->profit_date;                                 

                if ($date_today >= $date_profit) {

                    $ewallet->ewallet_amount = $ewallet->ewallet_amount + $fix * 0.1002;
                    $ewallet->profit_date = date('Y-m-d', strtotime($date_profit . '+ 3 months'));
                    $ewallet->save();

                }

            } else {

                $date = date('Y-m-d');                                                                
                $date_today = date('Y-m-d', strtotime($date));
                $date_profit = $ewallet->profit_date;

                if ($date_today >= $date_profit) {

                    $ewallet->ewallet_amount = $ewallet->ewallet_amount + $fix * 0.1002;
                    $ewallet->profit_date = date('Y-m-d', strtotime($date_profit . '+ 3 months'));
                    $ewallet->save();

                } 
                
                if ($date_today >= $date_upgrade->effective_date) {

                    $invest = Investment::where('user_id', auth()->user()->id)->orderBy('id', 'DESC')->first();
                    $invest->invest_status = 1;
                    $invest->save();

                    $upgrade = UpgradeAccount::where('user_id', auth()->user()->id)->orderBy('id', 'DESC')->first();
                    $upgrade->upgrade_status = 1;
                    $upgrade->save();
                    
                    $ewallet->profit_date = date('Y-m-d', strtotime($date_upgrade->effective_date . '+ 3 months'));
                    $ewallet->save();

                }

            }

        }

    }

    public function index(){

        $this->generate_profit();

        $gross_sales = [
            'gross_sales' => Loan::where('loan_status', '!=', 0)->sum('interest') + Payment::sum('penalty'),
        ];

        $net_sales = [
            'net_sales' => Loan::where('loan_status', '!=', 0)->sum('interest') + Payment::sum('penalty') - Expense::sum('amount'),
        ];

        $expenses = [
            'expenses' => Expense::sum('amount'),
        ];

        $interest_collection = [
            'interest_collection' => Loan::where('loan_status', '!=', 0)->sum('interest'),
        ];

        $penalties = [
            'penalties' => Payment::sum('penalty'),
        ];

        $approved = [
            'approved' => Client::where('application_loan_status', 1)->count(),
        ];

        $cancelled = [
            'cancelled' => Loan::where('loan_status', 2)->count(),
        ];

        $invesment_amount = [
            'invesment_amount' => Investment::where('user_id', '=', auth()->user()->id)->first(),            
        ];

        $fix_investment = [
            'fix_investment' => Investment::where('user_id', '=', auth()->user()->id)->where('invest_status', 1)->sum('investment_amount'),
            
        ];

        $adjustable_investment = [
            'adjustable_investment' => Investment::where('user_id', '=', auth()->user()->id)->where('invest_status', 1)->sum('slot_amount'),
            
        ];

        $slot_amount = [
            'slot_amount' => Slot::where('user_id', '=', auth()->user()->id)->first(),            
        ];

        // $ewallet_adjustable = [
        //     'ewallet_adjustable' => EWallet::where('user_id', auth()->user()->id)->first(),
        // ];

        $principal_collections = [
            'principal_collections' => Payment::sum('payment_amount'),
        ];

        $remaining_collections = [
            'remaining_collections' => Loan::where('loan_status', '!=', 0)->sum('loan_amount') - Payment::sum('payment_amount'),
        ];

        $profit_income = [
            'profit_income' => Profit::where('user_id', auth()->user()->id)->get(),
        ];
        
        $total_profit = [
            'total_profit' => Profit::where('user_id', auth()->user()->id)->sum('profit_amount'),
        ];
        
        $total_cashout = [
            'total_cashout' => Profit::where('user_id', auth()->user()->id)->sum('cashout_amount'),
        ];

        $ewallet = [
            'ewallet' => EWallet::where('user_id', '=', auth()->user()->id)->first(),
        ];

        return view('investor.dashboard.index')
                            ->with($gross_sales)
                            ->with($net_sales)
                            ->with($expenses)
                            ->with($penalties)
                            ->with($approved)
                            ->with($cancelled)
                            ->with($ewallet)
                            ->with($invesment_amount)
                            ->with($fix_investment)
                            ->with($adjustable_investment)
                            ->with($slot_amount)
                            ->with($principal_collections)
                            ->with($remaining_collections)
                            ->with($interest_collection)
                            ->with($profit_income)
                            ->with($total_profit)
                            ->with($total_cashout);
            
    }

}
