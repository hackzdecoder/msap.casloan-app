<?php

namespace App\Http\Controllers\Accounting;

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

    /**
     * Create or update a record matching the attributes, and fill it with values.
     *
     * @param  array  $attributes
     * @param  array  $values
     * @return \Illuminate\Database\Eloquent\Model
     */

    public function index(){

        return view('admin.payments.index');

    }

    public function lists() {

        $data = Client::get();

        return datatables()->of($data)

        ->addColumn('reference_no', function($data){
            return '<strong>'.$data->loan->reference_no.'</strong>';
        })

        ->addColumn('name', function($data){
            return $data->client_name;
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
                    <a href="'.route('accounting.payments.create', ['id' => $data->client_id]).'" class="dropdown-item">
                        <span class="dd-text"><i class="fas fa-file-alt"></i> Payments</span>
                    </a>
                </div>';
                
        })

        ->rawColumns(['reference_no', 'name', 'status', 'processed_by' ,'action'])
        ->addIndexColumn()
        ->make(true);
        
    }

    protected function generateID($length = 12) {

        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
        $charactersLength = strlen($characters);
        $randomID = '';

        for ($i = 0; $i < $length; $i++) {
            $randomID .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomID;

    }

    public function create_payment(Request $request, $id) {

        $date_now = date('Y-m-d');

        $payment_details = Loan::where('client_id', $id)->first();
        $client_details = Client::where('client_id', $id)->first();
        $transaction_details = Payment::where('client_id', $payment_details->client_id)->orderBy('id', 'ASC')->get();
        $insurance = 0;        

        $last_paid = Payment::where('client_id', $payment_details->client_id)->orderBy('id', 'DESC')->value('date_of_payment');
        $remaining_principal = Payment::where('client_id', $payment_details->client_id)->orderBy('id', 'DESC')->value('remaining_principal');
        $remaining_penalty = Payment::where('client_id', $payment_details->client_id)->orderBy('id', 'DESC')->value('penalty');
        $payment_amount = Payment::where('client_id', $payment_details->client_id)->orderBy('id', 'DESC')->value('payment_amount');

        return view('accounting.payments.create',
                ['client_details'        =>  $client_details,
                 'payment_details'       =>  $payment_details,
                 'transaction_details'   =>  $transaction_details,
                 'remaining_penalty'     =>  $remaining_penalty,
                 'remaining_principal'   =>  $remaining_principal,
                 'payment_amount'        =>  $payment_amount,
                 'last_paid'             =>  $last_paid]);

    }

    public function store_payment(Request $request) {

        $loan = Loan::where('client_id', $request->client_id)->first();

        Payment::create([
            'client_id'         =>  $request->client_id,
            'payments_id'       =>  md5($this->generateID()),
            'loan_reference_no' =>  $request->ref_no,
            'invoice_no'        =>  $request->invoice_no,
            'cutoff_payment'    =>  $request->principal,
            'due_date'          =>  $request->due_date,
            'date_of_payment'   =>  $request->date_payment,            
            'remaining_principal' =>  $request->remaining_balance,
            'days_penalty'      =>  $request->days_delayed,
            'penalty'           =>  $request->penalty,
            'payment_amount'    =>  $request->add_payment,
            'created_by'        =>  auth()->user()->name,
        ]);

        if ($loan->first_cutoff_payment == null || $loan->first_cutoff_payment) {

            if ($loan->second_cutoff_payment > $loan->first_cutoff_payment) {

                $loan->first_cutoff_payment = date('Y-m-d', strtotime($loan->first_cutoff_payment . '+ 1 months'));
                $loan->every_cutoff = $loan->every_cutoff + $request->cutoff_count;

            } else if ($loan->first_cutoff_payment > $loan->second_cutoff_payment) {

                $loan->second_cutoff_payment = date('Y-m-d', strtotime($loan->second_cutoff_payment . '+ 1 months'));
                $loan->every_cutoff = $loan->every_cutoff + $request->cutoff_count;
                
            }

        } elseif ($loan->weekly_cutoff_payment == null) {

            $loan->weekly_cutoff_payment = date('Y-m-d', strtotime($loan->weekly_cutoff_payment . '+ 1 week'));
            $loan->every_cutoff = $loan->every_cutoff + $request->cutoff_count;

        } elseif ($loan->monthly_cutoff_payment == null) {

            $loan->monthly_cutoff_payment = date('Y-m-d', strtotime($loan->monthly_cutoff_payment . '+ 1 months'));
            $loan->every_cutoff = $loan->every_cutoff + $request->cutoff_count;

        }

        $loan->date_payment = $request->date_payment;
        $loan->save();

        return Response::json([
            'status' => 'success', 
            'message' => 'Successfully Submitted', 
        ]);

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

    // public function collateral(){

    //     return view('accounting.payments.collateral_reports');

    // }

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

        return view('accounting.payments.statement_of_account')
                ->with($print_data)
                ->with($payment)
                ->with($total_payment)
                ->with($penalty);

    }

    public function paymentSummary(){

        return view('accounting.payments.payment-summary');

    }

    public function temp(){

        if ($payment_details->second_cutoff_payment > $payment_details->first_cutoff_payment) {

            if ($date_now > $payment_details->date_payment) {

                if ($date_now > $payment_details->second_cutoff_payment) {

                    // Payment::create([
                    //     'client_id'         =>  $payment_details->client_id,
                    //     'payments_id'       =>  md5($this->generateID()),
                    //     'loan_reference_no' =>  $payment_details->reference_no,
                    //     'invoice_no'        =>  null,
                    //     'due_date'          =>  $payment_details->first_cutoff_payment,
                    //     'date_of_payment'   =>  null,
                    //     'days_penalty'      =>  $days_penalty,
                    //     'penalty'           =>  0.00,
                    //     'payment_amount'    =>  0.00,
                    //     'created_by'        =>  null,
                    // ]);

                }
                
            }
            

        } else if ($payment_details->first_cutoff_payment > $payment_details->second_cutoff_payment) {

            if ($date_now > $payment_details->date_payment) {

                if ($date_now > $payment_details->first_cutoff_payment) {

                    

                }
                
            }
            

        } else if($payment_details->weekly_cutoff_payment > $weekly){
            

        } else if($payment_details->monthly_cutoff_payment > $monthly){
            

        } else if($payment_details->one_time_cutoff_payment > $onetime){
            

        }

    }

}
