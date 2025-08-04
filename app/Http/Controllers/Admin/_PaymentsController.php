<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth, Response;
use DB;

use App\Models\Payment;
use App\Models\Client;
use App\Models\Loan;
use App\Models\PaymentHistory;
use App\Models\CollateralReport;
use \DateTime;

class PaymentsController extends Controller
{

    public function index(){

        return view('admin.payments.index');

    }

    public function lists() {

        $data = Payment::get();

        return datatables()->of($data)

        ->addColumn('reference_no', function($data){
            return '<strong>'.$data->loan->reference_no.'</strong>';
        })

        ->addColumn('name', function($data){
            return $data->client->client_name;
        })

        ->addColumn('status', function($data){

            if ($data->loan->loan_status == 0) {

                return '<span class="badge badge-warning">Pending</span>';

            }

            else if ($data->loan->loan_status == 1) {

                return '<span class="badge badge-info">On Going</span>';

            }

            else if ($data->loan->loan_status == 2) {

                return '<span class="badge badge-danger">Cancelled</span>';

            }

            else if ($data->loan->loan_status == 3) {

                return '<span class="badge badge-danger">Paid</span>';

            }
            
        })

        ->addColumn('processed_by', function($data){
            return $data->created_by;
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
                    <a href="#" class="dropdown-item" id="edit_payment" data-reference-no="'.$data->loan_reference_no.'" data-client-id="'.$data->client_id.'" data-toggle="modal" data-target="#edit_details" data-backdrop="static" data-keyboard="false">
                        <span class="dd-text"><i class="fas fa-edit"></i> Edit Details</span>
                    </a>
                    <a href="#" class="dropdown-item" id="view-payment-history" data-id="'.$data->loan_reference_no.'" data-toggle="modal" data-target="#view_details" data-backdrop="static" data-keyboard="false">
                        <span class="dd-text"><i class="fas fa-file-alt"></i> Payment Details</span>
                    </a>
                    <a href="client/print-statement-of-account/'.$data->client_id.'" target="_blank" class="dropdown-item" id="">
                        <span class="dd-text"><i class="fas fa-print"></i> Print Statement of Account</span>
                    </a>
                </div>';
                
        })

        ->rawColumns(['reference_no', 'name', 'status', 'processed_by' ,'action'])
        ->addIndexColumn()
        ->make(true);
        
    }

    public function historyLists(Request $request){

        $data = PaymentHistory::where('loan_reference_no', $request->id)->get();

        return datatables()->of($data)

        ->addColumn('date_last_payment', function($data){
            return date("F d, Y", strtotime($data->date_of_payment));
        })

        ->addColumn('last_payment', function($data){
            return $data->payment_amount;
        })

        ->rawColumns(['date_last_payment', 'last_payment', 'total_payments', 'total_balance'])
        ->addIndexColumn()
        ->make(true);

    }

    public function createPayment(Request $request) {

        $search = $request->search;
        $array = array();

        if($search == null){

            return false;

        } else {

            $loan = Loan::orderby('id','desc')
                        ->where('reference_no','LIKE','%'.$search.'%')
                        ->where('loan_status','=',1)->get();

            foreach ($loan as $loan_data) {

                $client = Client::where('client_id', '=', $loan_data->client_id)->get();

                foreach($client as $client_data){

                    $array[] = array(

                        'client_name'               =>          $client_data->client_name,
                        'client_id'                 =>          $client_data->client_id,
                        'reference_no'              =>          $loan_data->reference_no,

                        'loan_type' =>  ($client_data->type_of_loan == 1 ? "Business Loan" 
                                    :   ($client_data->type_of_loan == 2 ? "Salary Loan" 
                                    :   ($client_data->type_of_loan == 3 ? "OR CR Loan" 
                                    :   ($client_data->type_of_loan == 4 ? "Property Loan"
                                    :   ($client_data->type_of_loan == 5 ? "Teachers Loan"  
                                    :   ""))))),

                        'terms' => ($client_data->terms == 1 ? "1 Month(s)"
                                : ($client_data->terms == 2 ? "2 Months"
                                : ($client_data->terms == 3 ? "3 Months" 
                                : ($client_data->terms == 4 ? "4 Months" 
                                : ($client_data->terms == 5 ? "5 Months" 
                                : ($client_data->terms == 6 ? "6 Months"
                                : ($client_data->terms == 7 ? "7 Months"
                                : ($client_data->terms == 8 ? "8 Months"
                                : ($client_data->terms == 9 ? "9 Months" 
                                : ($client_data->terms == 10 ? "10 Months"
                                : ($client_data->terms == 11 ? "11 Months"
                                : ($client_data->terms == 12 ? "12 Months"
                                : "")))))))))))),

                        'loan_amount'                   =>      $loan_data->loan_amount,
                        'date_of_released'              =>      date('F d, Y', strtotime($loan_data->date_of_release)),
                        'date_of_maturity'              =>      date('F d, Y', strtotime($loan_data->date_end_loan)),

                        'first_cutoff_payment'          =>      $loan_data->first_cutoff_payment,
                        'second_cutoff_payment'         =>      $loan_data->second_cutoff_payment,
                        'format_fcp'                    =>      date('jS', strtotime($loan_data->first_cutoff_payment)),
                        'format_scp'                    =>      date('jS', strtotime($loan_data->second_cutoff_payment)),
                        
                        'weekly_cutoff_payment'         =>      $loan_data->weekly_cutoff_payment,
                        'format_wd'                     =>      'Every ' . date('l', strtotime($loan_data->weekly_cutoff_payment)) . ' of the week',

                        'monthly_cutoff_payment'        =>      $loan_data->monthly_cutoff_payment,
                        'format_mcp'                    =>      date('jS', strtotime($loan_data->monthly_cutoff_payment)) . ' of the month',

                        'one_time_cutoff_payment'       =>      $loan_data->one_time_cutoff_payment,
                        'format_otcp'                   =>      date('F d, Y', strtotime($loan_data->one_time_cutoff_payment . '+ 1 months')),

                        'per_cutoff_payment'            =>      $loan_data->cutoff,
                        'per_weekly_cutoff_payment'     =>      $loan_data->weekly_cutoff,
                        'per_monthly_cutoff_payment'    =>      $loan_data->monthly_cutoff,
                        'per_one_time_cutoff_payment'   =>      $loan_data->one_time_cutoff,

                        'total_payments'                =>      $loan_data->total_payments,
                        'total_payable_amount'          =>      $loan_data->total_payable_amount,

                        'penalty'                       =>      $loan_data->penalty_count,

                        'interest'                      =>      $loan_data->interest,
                        'interest_percentage'           =>      $loan_data->interest_percentage,

                    );

                }
                
            }

        }

        return response()->json($array);

    }

    public function storePayment(Request $request) {

        $data = DB::table('loans')
                  ->leftJoin('clients', 'loans.client_id', '=', 'clients.client_id')
                  ->where('loans.client_id', '=', $request->client_loan_id)
                  ->first();

        if ($data->date_first_payment == null) {

            if ($data->first_cutoff_payment != null) {

                $payment_id = md5($data->loan_id);
                $payment_amount = number_format($request->payment_amount, 2, '.', '');
                $total_payment_amount = number_format($data->total_payable_amount + $request->penalty_amount - $payment_amount, 2, '.', '');

                $realTime_first_cutoff = date('Y-m-d', strtotime($data->first_cutoff_payment . "+ 1 months"));
                $realTimeDate = Loan::where('client_id', $request->client_loan_id)->first();
                $realTimeDate->first_cutoff_payment     =   $realTime_first_cutoff;
                $realTimeDate->date_first_payment       =   $request->date_of_payment;
                $realTimeDate->total_payable_amount     =   $total_payment_amount;
                $realTimeDate->total_payments           =   number_format($realTimeDate->total_payments + $payment_amount, 2, '.', '');
                $realTimeDate->save();

                if ($realTimeDate->total_payable_amount == 0.00) {

                    $realTimeDate->loan_status = 3;
                    $realTimeDate->total_payments = $data->total_payments + $payment_amount;
                    $realTimeDate->save();

                } else if ($payment_amount > $realTimeDate->total_payable_amount){

                    $realTimeDate->loan_status = 3;
                    $realTimeDate->total_payments = $data->total_payments + $payment_amount;
                    $realTimeDate->total_payable_amount = "0.00";
                    $realTimeDate->save();
                    
                }

                $payment_data = Payment::create([
                    'client_id'             =>  $request->client_loan_id,
                    'payments_id'           =>  $payment_id,
                    'loan_reference_no'     =>  $request->loan_id,
                    'invoice_no'            =>  $request->invoice_no,
                    'date_of_payment'       =>  $request->date_of_payment,
                    'payment_amount'        =>  $payment_amount,
                    'total_ammortization'   =>  $data->loan_amount,
                    'penalty'               =>  $request->penalty_amount,
                    'created_by'            =>  auth()->user()->name,
                ]);

                $payment_data_history = PaymentHistory::create([
                    'client_id'             =>  $request->client_loan_id,
                    'payments_id'           =>  $payment_id,
                    'loan_reference_no'     =>  $request->loan_id,
                    'invoice_no'            =>  $request->invoice_no,
                    'date_of_payment'       =>  $request->date_of_payment,
                    'payment_amount'        =>  $payment_amount,
                    'total_ammortization'   =>  $data->loan_amount,
                    'penalty'               =>  $request->penalty_amount,
                    'mode_payment'          =>  $data->first_cutoff_payment,
                    'created_by'            =>  auth()->user()->name,
                ]);

                return Response::json([
                    'status' => 'success', 
                    'message' => 'Successfully Submitted', 
                ]);

            } else if ($data->weekly_cutoff_payment != null) {

                $payment_id = md5($data->loan_id);
                $payment_amount = number_format($request->payment_amount, 2, '.', '');
                $total_payment_amount = number_format($data->total_payable_amount + $request->penalty_amount - $payment_amount, 2, '.', '');

                $realTime_weekly_cutoff = date('Y-m-d', strtotime($data->weekly_cutoff_payment . "+ 1 week"));

                $realTimeDate = Loan::where('client_id', $request->client_loan_id)->first();
                $realTimeDate->weekly_cutoff_payment    =   $realTime_weekly_cutoff;
                $realTimeDate->date_first_payment       =   $request->date_of_payment;
                $realTimeDate->total_payable_amount     =   $total_payment_amount;
                $realTimeDate->total_payments           =   number_format($realTimeDate->total_payments + $payment_amount, 2, '.', '');
                $realTimeDate->save();

                if ($realTimeDate->total_payable_amount == 0.00){

                    $realTimeDate->loan_status = 3;
                    $realTimeDate->total_payments = $data->total_payments + $payment_amount;
                    $realTimeDate->save();

                } else if ($payment_amount > $realTimeDate->total_payable_amount){

                    $realTimeDate->loan_status = 3;
                    $realTimeDate->total_payments = $data->total_payments + $payment_amount;
                    $realTimeDate->total_payable_amount = "0.00";
                    $realTimeDate->save();
                    
                }
                
                $payment_data = Payment::create([
                    'client_id'             =>  $request->client_loan_id,
                    'payments_id'           =>  $payment_id,
                    'loan_reference_no'     =>  $request->loan_id,
                    'invoice_no'            =>  $request->invoice_no,
                    'date_of_payment'       =>  $request->date_of_payment,
                    'payment_amount'        =>  $payment_amount,
                    'total_ammortization'   =>  $data->loan_amount,
                    'penalty'               =>  $request->penalty_amount,
                    'created_by'            =>  auth()->user()->name,
                ]);

                $payment_data_history = PaymentHistory::create([
                    'client_id'             =>  $request->client_loan_id,
                    'payments_id'           =>  $payment_id,
                    'loan_reference_no'     =>  $request->loan_id,
                    'invoice_no'            =>  $request->invoice_no,
                    'date_of_payment'       =>  $request->date_of_payment,
                    'payment_amount'        =>  $payment_amount,
                    'total_ammortization'   =>  $data->loan_amount,
                    'penalty'               =>  $request->penalty_amount,
                    'mode_payment'          =>  $data->weekly_cutoff_payment,
                    'created_by'            =>  auth()->user()->name,
                ]);

                return Response::json([
                    'status' => 'success', 
                    'message' => 'Successfully Submitted', 
                ]);
                

             } else if ($data->monthly_cutoff_payment != null) {

                $payment_id = md5($data->loan_id);
                $payment_amount = number_format($request->payment_amount, 2, '.', '');
                $total_payment_amount = number_format($data->total_payable_amount + $request->penalty_amount - $payment_amount, 2, '.', '');

                $realTime_monthly_cutoff = date('Y-m-d', strtotime($data->monthly_cutoff_payment . "+ 1 month"));

                $realTimeDate = Loan::where('client_id', $request->client_loan_id)->first();
                $realTimeDate->monthly_cutoff_payment   =   $realTime_monthly_cutoff;
                $realTimeDate->date_first_payment       =   $request->date_of_payment;
                $realTimeDate->total_payable_amount     =   $total_payment_amount;
                $realTimeDate->total_payments           =   number_format($realTimeDate->total_payments + $payment_amount, 2, '.', '');
                $realTimeDate->save();

                if ($realTimeDate->total_payable_amount == 0.00){

                    $realTimeDate->loan_status = 3;
                    $realTimeDate->total_payments = $data->total_payments + $payment_amount;
                    $realTimeDate->save();

                } else if ($payment_amount > $realTimeDate->total_payable_amount){

                    $realTimeDate->loan_status = 3;
                    $realTimeDate->total_payments = $data->total_payments + $payment_amount;
                    $realTimeDate->total_payable_amount = "0.00";
                    $realTimeDate->save();
                    
                }
                
                $payment_data = Payment::create([
                    'client_id'             =>  $request->client_loan_id,
                    'payments_id'           =>  $payment_id,
                    'loan_reference_no'     =>  $request->loan_id,
                    'invoice_no'            =>  $request->invoice_no,
                    'date_of_payment'       =>  $request->date_of_payment,
                    'payment_amount'        =>  $payment_amount,
                    'total_ammortization'   =>  $data->loan_amount,
                    'penalty'               =>  $request->penalty_amount,
                    'created_by'            =>  auth()->user()->name,
                ]);

                $payment_data_history = PaymentHistory::create([
                    'client_id'             =>  $request->client_loan_id,
                    'payments_id'           =>  $payment_id,
                    'loan_reference_no'     =>  $request->loan_id,
                    'invoice_no'            =>  $request->invoice_no,
                    'date_of_payment'       =>  $request->date_of_payment,
                    'payment_amount'        =>  $payment_amount,
                    'total_ammortization'   =>  $data->loan_amount,
                    'penalty'               =>  $request->penalty_amount,
                    'mode_payment'          =>  $data->monthly_cutoff_payment,
                    'created_by'            =>  auth()->user()->name,
                ]);

                return Response::json([
                    'status' => 'success', 
                    'message' => 'Successfully Submitted', 
                ]);

            } else if ($data->one_time_cutoff_payment != null) {

                $payment_id = md5($data->loan_id);
                $payment_amount = number_format($request->payment_amount, 2, '.', '');
                $total_payment_amount = number_format($data->total_payable_amount - $payment_amount, 2, '.', '');

                $realTime_one_time_cutoff = $data->one_time_cutoff_payment;

                $realTimeDate = Loan::where('client_id', $request->client_loan_id)->first();
                $realTimeDate->one_time_cutoff_payment  =   $realTime_one_time_cutoff;
                $realTimeDate->date_first_payment       =   $request->date_of_payment;
                $realTimeDate->total_payable_amount     =   $total_payment_amount;
                $realTimeDate->total_payments           =   number_format($realTimeDate->total_payments + $payment_amount, 2, '.', '');
                $realTimeDate->save();


                if ($realTimeDate->total_payable_amount == 0.00) {

                    $realTimeDate->loan_status = 3;
                    $realTimeDate->total_payments = $data->total_payments + $payment_amount;
                    $realTimeDate->save();

                } else if ($payment_amount > $realTimeDate->total_payable_amount){

                    $realTimeDate->loan_status = 3;
                    $realTimeDate->total_payments = $data->total_payments + $payment_amount;
                    $realTimeDate->total_payable_amount = "0.00";
                    $realTimeDate->save();
                    
                }
                
                $payment_data = Payment::create([
                    'client_id'             =>  $request->client_loan_id,
                    'payments_id'           =>  $payment_id,
                    'loan_reference_no'     =>  $request->loan_id,
                    'invoice_no'            =>  $request->invoice_no,
                    'date_of_payment'       =>  $request->date_of_payment,
                    'payment_amount'        =>  $payment_amount,
                    'total_ammortization'   =>  $data->loan_amount,
                    'penalty'               =>  $request->penalty_amount,
                    'created_by'            =>  auth()->user()->name,
                ]);

                $payment_data_history = PaymentHistory::create([
                    'client_id'             =>  $request->client_loan_id,
                    'payments_id'           =>  $payment_id,
                    'loan_reference_no'     =>  $request->loan_id,
                    'invoice_no'            =>  $request->invoice_no,
                    'date_of_payment'       =>  $request->date_of_payment,
                    'payment_amount'        =>  $payment_amount,
                    'total_ammortization'   =>  $data->loan_amount,
                    'penalty'               =>  $request->penalty_amount,
                    'mode_payment'          =>  $data->one_time_cutoff_payment,
                    'created_by'            =>  auth()->user()->name,
                ]);

                return Response::json([
                    'status' => 'success', 
                    'message' => 'Successfully Submitted', 
                ]);

            }

        } else {

            if ($data->first_cutoff_payment != null) {

                if ($data->first_cutoff_payment > $data->second_cutoff_payment) {

                    $payment_id = md5($data->loan_id);
                    $payment_amount = number_format($request->payment_amount, 2, '.', '');
                    $total_payment_amount = number_format($data->total_payable_amount + $request->penalty_amount - $payment_amount, 2, '.', '');
    
                    $realTime_second_cutoff = date('Y-m-d', strtotime($data->second_cutoff_payment . "+ 1 months"));

                    $realTimeDate = Loan::where('client_id', $request->client_loan_id)->first();
                    $realTimeDate->second_cutoff_payment = $realTime_second_cutoff;
                    $realTimeDate->total_payable_amount = $total_payment_amount;
                    $realTimeDate->total_payments = number_format($realTimeDate->total_payments + $payment_amount, 2, '.', '');
                    $realTimeDate->save();

                    if ($realTimeDate->total_payable_amount == 0.00){

                        $realTimeDate->loan_status = 3;
                        $realTimeDate->total_payments = $data->total_payments + $payment_amount;
                        $realTimeDate->save();
    
                    } else if ($payment_amount > $realTimeDate->total_payable_amount){
    
                        $realTimeDate->loan_status = 3;
                        $realTimeDate->total_payments = $data->total_payments + $payment_amount;
                        $realTimeDate->total_payable_amount = "0.00";
                        $realTimeDate->save();
                        
                    }

                    $paymentRealTimeDate = Payment::where('client_id', $request->client_loan_id)->first();
                    $paymentRealTimeDate->date_of_payment =  $request->date_of_payment;
                    $paymentRealTimeDate->invoice_no =  $request->invoice_no;
                    $paymentRealTimeDate->payment_amount =  $request->payment_amount;
                    $paymentRealTimeDate->save();
    
                    $payment_data_history = PaymentHistory::create([
                        'client_id'             =>  $request->client_loan_id,
                        'payments_id'           =>  $payment_id,
                        'loan_reference_no'     =>  $request->loan_id,
                        'invoice_no'            =>  $request->invoice_no,
                        'date_of_payment'       =>  $request->date_of_payment,
                        'payment_amount'        =>  $payment_amount,
                        'total_ammortization'   =>  $data->loan_amount,
                        'penalty'               =>  $request->penalty_amount,
                        'mode_payment'          =>  $data->second_cutoff_payment,
                        'created_by'            =>  auth()->user()->name,
                    ]);

                    return Response::json([
                        'status' => 'success', 
                        'message' => 'Successfully Submitted', 
                    ]);

                } else if ($data->second_cutoff_payment > $data->first_cutoff_payment) {

                    $payment_id = md5($data->loan_id);
                    $payment_amount = number_format($request->payment_amount, 2, '.', '');
                    $total_payment_amount = number_format($data->total_payable_amount + $request->penalty_amount - $payment_amount, 2, '.', '');
    
                    $realTime_first_cutoff = date('Y-m-d', strtotime($data->first_cutoff_payment . "+ 1 months"));                    

                    $realTimeDate = Loan::where('client_id', $request->client_loan_id)->first();
                    $realTimeDate->first_cutoff_payment = $realTime_first_cutoff;
                    $realTimeDate->date_first_payment = $request->date_of_payment;
                    $realTimeDate->total_payable_amount = $total_payment_amount;
                    $realTimeDate->total_payments = number_format($realTimeDate->total_payments + $payment_amount, 2, '.', '');
                    $realTimeDate->save();

                    if ($realTimeDate->total_payable_amount == 0.00){

                        $realTimeDate->loan_status = 3;
                        $realTimeDate->total_payments = $data->total_payments + $payment_amount;
                        $realTimeDate->save();
    
                    } else if ($payment_amount > $realTimeDate->total_payable_amount){
    
                        $realTimeDate->loan_status = 3;
                        $realTimeDate->total_payments = $data->total_payments + $payment_amount;
                        $realTimeDate->total_payable_amount = "0.00";
                        $realTimeDate->save();
                        
                    }

                    $paymentRealTimeDate = Payment::where('client_id', $request->client_loan_id)->first();
                    $paymentRealTimeDate->date_of_payment =  $request->date_of_payment;
                    $paymentRealTimeDate->invoice_no =  $request->invoice_no;
                    $paymentRealTimeDate->payment_amount =  $request->payment_amount;
                    $paymentRealTimeDate->save();
    
                    $payment_data_history = PaymentHistory::create([
                        'client_id'             =>  $request->client_loan_id,
                        'payments_id'           =>  $payment_id,
                        'loan_reference_no'     =>  $request->loan_id,
                        'invoice_no'            =>  $request->invoice_no,
                        'date_of_payment'       =>  $request->date_of_payment,
                        'payment_amount'        =>  $payment_amount,
                        'total_ammortization'   =>  $data->loan_amount,
                        'penalty'               =>  $request->penalty_amount,
                        'mode_payment'          =>  $data->first_cutoff_payment,
                        'created_by'            =>  auth()->user()->name,
                    ]);

                    return Response::json([
                        'status' => 'success', 
                        'message' => 'Successfully Submitted', 
                    ]);

                }

            } else if ($data->weekly_cutoff_payment != null) {

                $payment_id = md5($data->loan_id);
                $payment_amount = number_format($request->payment_amount, 2, '.', '');
                $total_payment_amount = number_format($data->total_payable_amount + $request->penalty_amount - $payment_amount, 2, '.', '');

                $realTime_weekly_cutoff = date('Y-m-d', strtotime($data->weekly_cutoff_payment . "+ 1 week"));

                $realTimeDate = Loan::where('client_id', $request->client_loan_id)->first();
                $realTimeDate->weekly_cutoff_payment     =   $realTime_weekly_cutoff;
                $realTimeDate->date_first_payment        =   $request->date_of_payment;
                $realTimeDate->total_payable_amount      =   $total_payment_amount;
                $realTimeDate->total_payments            =   number_format($realTimeDate->total_payments + $payment_amount, 2, '.', '');
                $realTimeDate->save();

                if ($realTimeDate->total_payable_amount == 0.00){

                    $realTimeDate->loan_status = 3;
                    $realTimeDate->total_payments = $data->total_payments + $payment_amount;
                    $realTimeDate->save();

                } else if ($payment_amount > $realTimeDate->total_payable_amount){

                    $realTimeDate->loan_status = 3;
                    $realTimeDate->total_payments = $data->total_payments + $payment_amount;
                    $realTimeDate->total_payable_amount = "0.00";
                    $realTimeDate->save();
                    
                }

                $paymentRealTimeDate = Payment::where('client_id', $request->client_loan_id)->first();
                $paymentRealTimeDate->date_of_payment =  $request->date_of_payment;
                $paymentRealTimeDate->invoice_no =  $request->invoice_no;
                $paymentRealTimeDate->payment_amount =  $request->payment_amount;
                $paymentRealTimeDate->save();

                $payment_data_history = PaymentHistory::create([
                    'client_id'             =>  $request->client_loan_id,
                    'payments_id'           =>  $payment_id,
                    'loan_reference_no'     =>  $request->loan_id,
                    'invoice_no'            =>  $request->invoice_no,
                    'date_of_payment'       =>  $request->date_of_payment,
                    'payment_amount'        =>  $payment_amount,
                    'total_ammortization'   =>  $data->loan_amount,
                    'penalty'               =>  $request->penalty_amount,
                    'mode_payment'          =>  $data->weekly_cutoff_payment,
                    'created_by'            =>  auth()->user()->name,
                ]);

                return Response::json([
                    'status' => 'success', 
                    'message' => 'Successfully Submitted', 
                ]);

            } else if ($data->monthly_cutoff_payment != null) {

                $payment_id = md5($data->loan_id);
                $payment_amount = number_format($request->payment_amount, 2, '.', '');
                $total_payment_amount = number_format($data->total_payable_amount + $request->penalty_amount - $payment_amount, 2, '.', '');

                $realTime_monthly_cutoff = date('Y-m-d', strtotime($data->monthly_cutoff_payment . "+ 1 month"));

                $realTimeDate = Loan::where('client_id', $request->client_loan_id)->first();
                $realTimeDate->monthly_cutoff_payment   =   $realTime_monthly_cutoff;
                $realTimeDate->date_first_payment       =   $request->date_of_payment;
                $realTimeDate->total_payable_amount     =   $total_payment_amount;
                $realTimeDate->total_payments           =   number_format($realTimeDate->total_payments + $payment_amount, 2, '.', '');
                $realTimeDate->save();

                if ($realTimeDate->total_payable_amount == 0.00){

                    $realTimeDate->loan_status = 3;
                    $realTimeDate->total_payments = $data->total_payments + $payment_amount;
                    $realTimeDate->save();

                } else if ($payment_amount > $realTimeDate->total_payable_amount){

                    $realTimeDate->loan_status = 3;
                    $realTimeDate->total_payments = $data->total_payments + $payment_amount;
                    $realTimeDate->total_payable_amount = "0.00";
                    $realTimeDate->save();
                    
                }

                $paymentRealTimeDate = Payment::where('client_id', $request->client_loan_id)->first();
                $paymentRealTimeDate->date_of_payment =  $request->date_of_payment;
                $paymentRealTimeDate->invoice_no =  $request->invoice_no;
                $paymentRealTimeDate->payment_amount =  $request->payment_amount;
                $paymentRealTimeDate->save();

                $payment_data_history = PaymentHistory::create([
                    'client_id'             =>  $request->client_loan_id,
                    'payments_id'           =>  $payment_id,
                    'loan_reference_no'     =>  $request->loan_id,
                    'invoice_no'            =>  $request->invoice_no,
                    'date_of_payment'       =>  $request->date_of_payment,
                    'payment_amount'        =>  $payment_amount,
                    'total_ammortization'   =>  $data->loan_amount,
                    'penalty'               =>  $request->penalty_amount,
                    'mode_payment'          =>  $data->monthly_cutoff_payment,
                    'created_by'            =>  auth()->user()->name,
                ]);

                return Response::json([
                    'status' => 'success', 
                    'message' => 'Successfully Submitted', 
                ]);

            }

        }

    }

    public function editPayment(Request $request){

        $edit_payment = DB::table('clients')
                      ->leftJoin('loans', 'clients.client_id', '=', 'loans.client_id')
                      ->leftJoin('payments', 'clients.client_id', '=', 'payments.client_id')
                      ->where('clients.client_id', '=', $request->client_id)->first();

        return Response::json([
            'reference_no'              => $edit_payment->loan_reference_no,
            'client_name'               => $edit_payment->client_name,
            'client_contact_no'         => $edit_payment->client_contact_no,
            'loan_amount'               => $edit_payment->loan_amount,
            'total_payments'            => $edit_payment->total_payments,
            'payment_amount'            => $edit_payment->payment_amount,
            'total_payable_amount'      => $edit_payment->total_payable_amount,
            'date_of_payment'           => $edit_payment->date_of_payment,
            'first_cutoff_payment'      => $edit_payment->first_cutoff_payment,
            'weekly_cutoff_payment'     => $edit_payment->weekly_cutoff_payment,
            'monthly_cutoff_payment'    => $edit_payment->monthly_cutoff_payment,
            'one_time_cutoff_payment'   => $edit_payment->one_time_cutoff_payment,
        ]);

    }

    public function updatePayment(Request $request) {

        $loan_payable = Loan::where('reference_no', $request->reference_id)->first();

        if ($request->edit_payment_amount > $loan_payable->loan_amount) {

            return Response::json([
                'status' => 'warning', 
                'message' => 'Payment Amount Exceeded', 
            ]);

        } else {

            return Response::json([
                'status' => 'warning', 
                'message' => 'Temporary Unavailable', 
            ]);

        }

    }

    public function collateral(){

        return view('admin.payments.collateral_reports');

    }

    public function printStatementOfAccount(Request $request){

        $print_data = [
            'print_data' => DB::table('loans')
                         ->leftJoin('clients', 'loans.client_id', '=', 'clients.client_id')
                         ->where('loans.client_id', '=', $request->id)->first(),
        ];

        $payment = [
            'payment' => PaymentHistory::where('client_id', $request->id)->get(),
        ];

        $total_payment = [
            'total_payment' => PaymentHistory::where('client_id', $request->id)->sum('payment_amount'),
        ];

        $penalty = [
            'penalty' => PaymentHistory::where('client_id', $request->id)->sum('penalty'),
        ];

        return view('admin.payments.statement_of_account')
                ->with($print_data)
                ->with($payment)
                ->with($total_payment)
                ->with($penalty);

    }

    public function paymentSummary(){

        return view('admin.payments.payment-summary');

    }

}
