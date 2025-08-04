<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth, Response;
use DB;

use App\Models\Client;
use App\Models\Loan;
use App\Models\PaymentHistory;

class ReportController extends Controller
{
    public function index(){

        return view('accounting.reports.loans_report');

    }

    public function loansReportLists() {

        $data = DB::table('clients')
                    ->leftJoin('loans', 'clients.client_id', '=', 'loans.client_id')
                    ->where('loans.loan_status', '=', 1)->get();

        return datatables()->of($data)

        ->addColumn('reference_no', function($data) {
            return $data->reference_no;
        })

        ->addColumn('client_name', function($data) {
            return $data->client_name;
        })

        ->addColumn('terms', function($data) {
            return $data->terms . ' month(s)';
        })

        ->addColumn('loan_amount', function($data) {
            return $data->loan_amount;
        })

        ->addColumn('action', function($data) {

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
                    <a href="reports/loan-payments/'.$data->reference_no.'" class="dropdown-item">
                        <span class="dd-text"><i class="fas fa-file-alt"></i> View Details</span>
                    </a>
                </div>';
                
        })

        ->rawColumns(['reference_no', 'client_name', 'terms', 'loan_amount', 'action'])
        ->addIndexColumn()
        ->make(true);

    }

    public function loanPayments(Request $request, $id){

        $payments = [
            'payments' => DB::table('clients')
                       ->leftJoin('loans', 'clients.client_id', '=', 'loans.client_id')
                       ->leftJoin('payment_histories', 'clients.client_id', '=', 'payment_histories.client_id')
                       ->orderBy('payment_histories.date_of_payment', 'desc')
                       ->where('loans.reference_no', '=', $id)
                       ->where('loans.loan_status', '=', 1)->get(),
        ];

        return view('accounting.reports.payment_report')
                ->with($payments);

    }

    public function collaborations(){

        $client = [
            'client' => DB::table('clients')
                     ->leftJoin('loans', 'clients.client_id', '=', 'loans.client_id')
                     ->orderBy('loans.reference_no', 'desc')
                     ->where('clients.application_loan_status', '=', 1)
                     ->get(),
        ];

        $payment_history = [
            'payment_history' => PaymentHistory::orderBy('date_of_payment')->get(),
        ];

        return view('accounting.reports.collaborations')
               ->with($client)
               ->with($payment_history);
        }

    
        public function quarterly(){

            // --------------------------1st Quarter---------------------------//
    
            $f_total_released = abs(Loan::where('loan_status', '!=', 0)->where('month', 'January')->sum('loan_amount')   +
                                    Loan::where('loan_status', '!=', 0)->where('month', 'February')->sum('loan_amount')  +
                                    Loan::where('loan_status', '!=', 0)->where('month', 'March')->sum('loan_amount'))     
                                    -                            
                                   (Loan::where('loan_status', '!=', 0)->where('month', 'January')->sum('interest')      +
                                    Loan::where('loan_status', '!=', 0)->where('month', 'February')->sum('interest')     +
                                    Loan::where('loan_status', '!=', 0)->where('month', 'March')->sum('interest'));
    
            // $f_total_interest = Loan::where('month', 'January')
            //                         ->OrWhere('month', 'February')
            //                         ->OrWhere('month', 'March')
            //                         ->where('loan_status', 1)
            //                         ->where('loan_status', 3)
            //                         ->sum('interest');
    
            $f_total_interest = Loan::where('loan_status', '!=', 0)->where('month', 'January')->sum('interest')          +
                                Loan::where('loan_status', '!=', 0)->where('month', 'February')->sum('interest')         +
                                Loan::where('loan_status', '!=', 0)->where('month', 'March')->sum('interest');
    
            $f_total_penalty =  PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'January')->sum('payment_histories.penalty')       +
                                PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'February')->sum('payment_histories.penalty')      +
                                PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'March')->sum('payment_histories.penalty');
    
            $f_total_principal = PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'January')->sum('payment_histories.payment_amount')    +
                                PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'February')->sum('payment_histories.payment_amount')   +
                                PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'March')->sum('payment_histories.payment_amount');
    
            $f_total_remaining_collection = Loan::where('loan_status','!=', 0)->where('month', 'January')->sum('total_payable_amount')          +
                                            Loan::where('loan_status','!=', 0)->where('month', 'February')->sum('total_payable_amount')         +
                                            Loan::where('loan_status','!=', 0)->where('month', 'March')->sum('total_payable_amount');
    
            
            
            // --------------------------2nd Quarter---------------------------//
    
            $s_total_released = abs((Loan::where('loan_status', '!=', 0)->where('month', 'April')->sum('loan_amount')    +
                                     Loan::where('loan_status', '!=', 0)->where('month', 'May')->sum('loan_amount')      +
                                     Loan::where('loan_status', '!=', 0)->where('month', 'June')->sum('loan_amount'))      
                                     -                            
                                    (Loan::where('loan_status', '!=', 0)->where('month', 'April')->sum('interest')       +
                                     Loan::where('loan_status', '!=', 0)->where('month', 'May')->sum('interest')         +
                                     Loan::where('loan_status', '!=', 0)->where('month', 'June')->sum('interest')));
    
    
            $s_total_interest = Loan::where('loan_status', '!=', 0)->where('month', 'April')->sum('interest')            +
                                Loan::where('loan_status', '!=', 0)->where('month', 'May')->sum('interest')              +
                                Loan::where('loan_status', '!=', 0)->where('month', 'June')->sum('interest');
    
    
            $s_total_penalty =  PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'April')->sum('payment_histories.penalty')             +
                                PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'May')->sum('payment_histories.penalty')               +
                                PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'June')->sum('payment_histories.penalty');
    
    
            $s_total_principal = PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'April')->sum('payment_histories.payment_amount')    +
                                PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'May')->sum('payment_histories.payment_amount')      +
                                PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'June')->sum('payment_histories.payment_amount');
    
    
            $s_total_remaining_collection = Loan::where('loan_status', '!=', 0)->where('month', 'April')->sum('total_payable_amount')          +
                                            Loan::where('loan_status', '!=', 0)->where('month', 'May')->sum('total_payable_amount')            +
                                            Loan::where('loan_status', '!=', 0)->where('month', 'June')->sum('total_payable_amount');
    
            
            
            // --------------------------3rd Quarter---------------------------//
    
            $t_total_released = abs((Loan::where('loan_status', '!=', 0)->where('month', 'July')->sum('loan_amount')          +
                                     Loan::where('loan_status', '!=', 0)->where('month', 'August')->sum('loan_amount')        +
                                     Loan::where('loan_status', '!=', 0)->where('month', 'September')->sum('loan_amount'))      
                                     -                            
                                    (Loan::where('loan_status', '!=', 0)->where('month', 'July')->sum('interest')             +
                                     Loan::where('loan_status', '!=', 0)->where('month', 'August')->sum('interest')           +
                                     Loan::where('loan_status', '!=', 0)->where('month', 'September')->sum('interest')));
    
    
            $t_total_interest = Loan::where('loan_status', '!=', 0)->where('month', 'July')->sum('interest')                 +
                                Loan::where('loan_status', '!=', 0)->where('month', 'August')->sum('interest')               +
                                Loan::where('loan_status', '!=', 0)->where('month', 'September')->sum('interest');
    
    
            $t_total_penalty =  PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'July')->sum('payment_histories.penalty')        +
                                PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'August')->sum('payment_histories.penalty')      +
                                PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'September')->sum('payment_histories.penalty');
    
    
            $t_total_principal = PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'July')->sum('payment_histories.payment_amount')           +
                                PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'August')->sum('payment_histories.payment_amount')         +
                                PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'September')->sum('payment_histories.payment_amount');
    
    
            $t_total_remaining_collection = Loan::where('loan_status', '!=', 0)->where('month', 'July')->sum('total_payable_amount')              +
                                            Loan::where('loan_status', '!=', 0)->where('month', 'August')->sum('total_payable_amount')            +
                                            Loan::where('loan_status', '!=', 0)->where('month', 'September')->sum('total_payable_amount');
    
                                            
                                            
            // --------------------------4th Quarter---------------------------//
    
            $ft_total_released = abs((Loan::where('loan_status', '!=', 0)->where('month', 'October')->sum('loan_amount')          +
                                      Loan::where('loan_status', '!=', 0)->where('month', 'November')->sum('loan_amount')         +
                                      Loan::where('loan_status', '!=', 0)->where('month', 'December')->sum('loan_amount'))      
                                     -                            
                                    (Loan::where('loan_status', '!=', 0)->where('month', 'October')->sum('interest')              +
                                     Loan::where('loan_status', '!=', 0)->where('month', 'November')->sum('interest')             +
                                     Loan::where('loan_status', '!=', 0)->where('month', 'December')->sum('interest')));
    
    
            $ft_total_interest = Loan::where('loan_status', '!=', 0)->where('month', 'October')->sum('interest')                  +
                                 Loan::where('loan_status', '!=', 0)->where('month', 'November')->sum('interest')                 +
                                 Loan::where('loan_status', '!=', 0)->where('month', 'December')->sum('interest');
    
    
            $ft_total_penalty =  PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'October')->sum('payment_histories.penalty')           +
                                PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'November')->sum('payment_histories.penalty')          +
                                PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'December')->sum('payment_histories.penalty');
    
    
            $ft_total_principal = PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'October')->sum('payment_histories.payment_amount')       +
                                PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'November')->sum('payment_histories.payment_amount')      +
                                PaymentHistory::leftJoin('loans', function($join) {
                                    $join->on('payment_histories.client_id', '=', 'loans.client_id');
                                })->where('loans.month', 'December')->sum('payment_histories.payment_amount');
    
    
            $ft_total_remaining_collection = Loan::where('loan_status', '!=', 0)->where('month', 'October')->sum('total_payable_amount')              +
                                             Loan::where('loan_status', '!=', 0)->where('month', 'November')->sum('total_payable_amount')             +
                                             Loan::where('loan_status', '!=', 0)->where('month', 'December')->sum('total_payable_amount');
    
    
            $profit = [
                // First Quarter
                'f_total_released'    =>  number_format($f_total_released, 2, '.', ''),
                'f_total_interest'    =>  number_format($f_total_interest, 2, '.', ''),
                'f_total_penalty'     =>  number_format($f_total_penalty, 2, '.', ''),
                'f_total_principal'   =>  number_format($f_total_principal, 2, '.', ''),
                'f_total_remaining_collection'  =>  number_format($f_total_remaining_collection, 2, '.', ''),
    
                // Second Quarter
                's_total_released'      =>  number_format($s_total_released, 2, '.', ''),
                's_total_interest'      =>  number_format($s_total_interest, 2, '.', ''),
                's_total_penalty'       =>  number_format($s_total_penalty, 2, '.', ''),
                's_total_principal'     =>  number_format($s_total_principal, 2, '.', ''),
                's_total_remaining_collection'   =>  number_format($s_total_remaining_collection, 2, '.', ''),
    
                // 3rd Quarter
                't_total_released'      =>  number_format($t_total_released, 2, '.', ''),
                't_total_interest'      =>  number_format($t_total_interest, 2, '.', ''),
                't_total_penalty'       =>  number_format($t_total_penalty, 2, '.', ''),
                't_total_principal'     =>  number_format($t_total_principal, 2, '.', ''),
                't_total_remaining_collection'   =>  number_format($t_total_remaining_collection, 2, '.', ''),
    
                // 4th Quarter
                'ft_total_released'      =>  number_format($ft_total_released, 2, '.', ''),
                'ft_total_interest'      =>  number_format($ft_total_interest, 2, '.', ''),
                'ft_total_penalty'       =>  number_format($ft_total_penalty, 2, '.', ''),
                'ft_total_principal'     =>  number_format($ft_total_principal, 2, '.', ''),
                'ft_total_remaining_collection'   =>  number_format($ft_total_remaining_collection, 2, '.', ''),
            ];        
    
            return view('admin.reports.quarterly')
                    ->with($profit);
    
        }
    
        public function quarterly_lists(){
    
            $data = DB::table('clients')
                        ->leftJoin('loans', 'clients.client_id', '=', 'loans.client_id')
                        ->leftJoin('payments', 'clients.client_id', '=', 'payments.client_id')
                        ->where('loans.loan_status', '!=', 0)
                        ->where('clients.application_loan_status', '!=', 0)->get();
    
            return datatables()->of($data)
    
            ->addColumn('client_name', function($data) {
                return $data->client_name;
            })
    
            ->addColumn('loan_amount', function($data) {
                return $data->loan_amount;
            })
    
            ->addColumn('date_released', function($data) {
                return date('F d, Y', strtotime($data->date_of_release));
            })
    
            ->addColumn('terms', function($data) {
                return $data->terms . ' month(s)';
            })
    
            ->addColumn('loan_interest', function($data) {
                return $data->interest_percentage;
            })
    
            ->addColumn('penalty', function($data) {
                return $data->penalty;
            })
    
            ->addColumn('interest_amount', function($data) {
                return $data->interest;
            })
    
            ->addColumn('total_ammortization', function($data) {
                return $data->loan_amount;
            })
    
            ->addColumn('status', function($data){
    
                if ($data->loan_status == 0) {
    
                    return '<span class="badge badge-warning">Pending</span>';
    
                }
    
                else if ($data->loan_status == 1) {
    
                    return '<span class="badge badge-info">On Going</span>';
    
                }
    
                else if ($data->loan_status == 2) {
    
                    return '<span class="badge badge-danger">Cancelled</span>';
    
                }
    
                else if ($data->loan_status == 3) {
    
                    return '<span class="badge badge-danger">Paid</span>';
    
                }
                
            })
    
            ->rawColumns(['client_name', 'loan_amount', 'date_released', 'terms', 'loan_interest', 'penalty', 'interest_amount', 'total_ammortization', 'status'])
            ->addIndexColumn()
            ->make(true);
    
        }
}


