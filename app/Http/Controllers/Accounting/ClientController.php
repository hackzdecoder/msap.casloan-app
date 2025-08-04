<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Auth, Response;

use App\Models\Client;
use App\Models\Loan;
use DB;
use PDF;

class ClientController extends Controller
{

    public function index(){

        return view('accounting.clients.index');

    }

    public function create(){

        return view('accounting.clients.create');

    }

    public function lists(){
        
        // $data = Client::get();

        $data = Loan::get();

        return datatables()->of($data)

            ->addColumn('reference_no', function($data){
                return '<strong>'.$data->reference_no.'</strong>';
            })

            ->addColumn('client_name', function($data){
                return $data->client->client_name;
            })

            ->addColumn('contact_number', function($data){
                return $data->client->client_contact_no;
            })

            ->addColumn('approval_status', function($data){

                if ($data->client->application_loan_status == 0) {

                    return '<span class="badge badge-warning">Not yet approved</span>';

                } else if ($data->client->application_loan_status == 1) {

                    return '<span class="badge badge-success">Approved</span>';

                } else if ($data->client->application_loan_status == 2) {

                    return '<span class="badge badge-danger">Declined</span>';

                }

               
            })

            ->addColumn('processed_by', function($data){

                return $data->client->created_by;

            })

            ->addColumn('action', function($data){

                if ($data->loan_status == 0) {

                        return '<a class="nav-link pr-0 btn btn-primary btn-sm" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <div class="media align-items-center">
                                        <div class="media-body ml-2 d-none d-lg-block">
                                            <span style="margin:12px; margin-left:-10px" class="mb-0 text-sm font-weight-bold text-white">Action
                                                <i class="fa fa-caret-down"></i>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                                <div class="dropdown-menu dropdown-menu-left">
                                    <a href="#" class="dropdown-item" id="view_loan" data-id="'.$data->client_id.'" data-toggle="modal" data-target="#loan_details" data-backdrop="static" data-keyboard="false">
                                        <span class="dd-text"><i class="fas fa-file-alt"></i> View Details</span>
                                    </a>
                                    <a href="#" class="dropdown-item" id="edit_client" data-id="'.$data->client_id.'" data-toggle="modal" data-target="#edit_details" data-backdrop="static" data-keyboard="false">
                                        <span class="dd-text"><i class="fas fa-edit"></i> Edit Details</span>
                                    </a>
                                </div>';

                } else {
                    
                        return '<a class="nav-link pr-0 btn btn-primary btn-sm" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <div class="media align-items-center">
                                        <div class="media-body ml-2 d-none d-lg-block">
                                            <span style="margin:12px; margin-left:-10px" class="mb-0 text-sm font-weight-bold text-white">Action
                                                <i class="fa fa-caret-down"></i>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                                <div class="dropdown-menu dropdown-menu-left">
                                    <a href="#" class="dropdown-item" id="view_loan" data-id="'.$data->client_id.'" data-toggle="modal" data-target="#loan_details" data-backdrop="static" data-keyboard="false">
                                        <span class="dd-text"><i class="fas fa-file-alt"></i> View Details</span>
                                    </a>                               
                                    <a href="client/reset-loan/'.$data->client_id.'" class="dropdown-item" id="reset_loan">
                                        <span class="dd-text"><i class="fas fa-redo-alt"></i> Renew</span>
                                    </a>
                                    <a href="client/print-loan-aggreement/'.$data->client_id.'" target="_blank" class="dropdown-item">
                                        <span class="dd-text"><i class="fas fa-print"></i> Print Loan Agreement</span>
                                    </a>
                                </div>';

                }

                
            })

        ->rawColumns(['reference_no', 'client_name', 'contact_number', 'approval_status', 'processed_by', 'action'])
        ->addIndexColumn()
        ->make(true);
        
    }

    public function showReferenceNumber($id){

        $reference_no = [
            'ref_no' => str_pad(Client::select('id')->orderBy('id', 'DESC')->value('id') + 1, 8, "0", STR_PAD_LEFT),
        ];

        return view('accounting.clients.create')->with($reference_no);

    }

    public function store(Request $request) {

        $hash_client_id = $request->reference_no;
        $setHashClientID = md5($hash_client_id);
        $loadID = md5($setHashClientID);
        $setHashLoanID = md5($loadID);

        Client::create([
            'client_id'             => $setHashClientID,
            'client_name'           => $request->client_name,
            'client_contact_no'     => $request->contact_no,
            'client_address'        => $request->address,
            'client_work'           => $request->work,
            'type_of_loan'          => $request->type_of_loan,
            'terms'                 => $request->terms,
            'requirements'          => $request->selectedRequirements,
            'application_loan_status' => TRUE,
            'created_by'              => auth()->user()->name,
            'updated_by'              => auth()->user()->user_type,
        ]);

        Loan::create([
            'client_id'             => $setHashClientID,
            'loan_id'               => $setHashLoanID,
            'application_date'      => $request->date_of_application,
            'reference_no'          => $request->reference_no,
            'loan_amount'           => $request->totalPayableAmount,
            'date_of_release'       => $request->date_of_release,
            'date_first_payment'    => null,
            'date_end_loan'         => $request->date_of_end_loan,
            'interest'              => $request->totalInterest,
            'interest_percentage'   => $request->interestPercentage,
            'penalty_count'         => $request->totalPenalty,
            'loan_status'           => TRUE,
            'remarks'               => TRUE,
            'total_ammortization'   => $request->totalPayableAmount,
            'remaining_amortization'=> 0.00,
            'date_payment'          => $request->first_cutoff ?? $request->weekly_cutoff ?? $request->monthly_cutoff ?? $request->one_time_payment,
            'every_cutoff'          => $request->every_cutoff,
            'cutoff'                => $request->totalCutOffPayment,
            'first_cutoff_payment'  => $request->first_cutoff,
            'second_cutoff_payment' => $request->second_cutoff,
            'weekly_cutoff'         => $request->totalWeeklyPayment,
            'weekday_cutoff'        => $request->dayOfTheWeek,
            'weekly_cutoff_payment' => $request->weekly_cutoff,
            'monthly_cutoff'        => $request->totalMonthlyPayment,
            'monthly_cutoff_payment'=> $request->monthly_cutoff,
            'one_time_cutoff'           => $request->totalPayableAmount,
            'one_time_cutoff_payment'   => $request->one_time_payment,
            'month'                     => date('F', strtotime($request->date_of_release)),
            'year'                      => date('Y', strtotime($request->date_of_release)),
            'updated_by'                => auth()->user()->user_type,
        ]);

        return Response::json([
            'status' => 'success', 
            'message' => 'Successfully Submitted', 
        ]);

    }

    public function showLoanDetails(Request $request){

        $data = DB::table('loans')
                   ->leftJoin('clients', 'loans.client_id', '=', 'clients.client_id')
                   ->where('loans.client_id', '=', $request->id)->first();
        $requirements = Client::where('client_id', $request->id)->value('requirements');

        $typeOfLoan = array(0 =>  "",
                            1 =>  "Business Loan", 
                            2 =>  "Salary Loan", 
                            3 =>  "OR CR Loan", 
                            4 =>  "Property Loan", 
                            5 =>  "Teacher's Loan");

             $terms = array(0 => "",
                            1 =>  "1 Month", 
                            2 =>  "2 Months", 
                            3 =>  "3 Months", 
                            4 =>  "4 Months", 
                            5 =>  "5 Months",
                            6 =>  "6 Months",
                            7 =>  "7 Months",
                            8 =>  "8 Months",
                            9 =>  "9 Months",
                            10 => "10 Months",
                            11 => "11 Months",
                            12 => "12 Months");

        return Response::json([

            'client_id'              => $data->client_id,
            'reference_no'           => $data->reference_no,
            'client_name'            => $data->client_name,
            'application_date'       => $data->application_date,
            'date_of_release'        => $data->date_of_release,
            'date_first_payment'     => $data->date_first_payment,

            'first_cutoff_payment'   => $data->first_cutoff_payment,
            'second_cutoff_payment'  => $data->second_cutoff_payment,
            'format_fcp'             => date('jS', strtotime($data->first_cutoff_payment)),
            'format_scp'             => date('jS', strtotime($data->second_cutoff_payment)),

            'weekly_cutoff_payment'  => $data->weekly_cutoff_payment,
            'format_wcp'             => date('l', strtotime($data->weekly_cutoff_payment)),

            'monthly_cutoff_payment' => $data->monthly_cutoff_payment,
            'format_mcp'             => date('jS', strtotime($data->monthly_cutoff_payment)),

            'one_time_cutoff_payment'=> $data->one_time_cutoff_payment,
            'format_otcp'            => date('F d, Y', strtotime($data->one_time_cutoff_payment)),

            'date_end_loan'         => $data->date_end_loan,
            'address'               => $data->client_address,
            'contact_no'            => $data->client_contact_no,
            'type_of_loan'          => $typeOfLoan[$data->type_of_loan],
            'term'                  => $terms[$data->terms],
            'loan_amount'           => $data->loan_amount,
            'interests'             => $data->interest,
            'status'                => $data->loan_status,
            'requirements'          => $requirements,

        ]);

    }

    public function approvedLoan(Request $request){

        $request->schedule_date_of_release;

        $loan_data = Loan::where('client_id', $request->id)->first();
        $client_data = Client::where('client_id', $request->id)->first();

        $client_data->application_loan_status = 1;
        $client_data->save();

        $loan_data->date_of_release = $request->schedule_date_of_release;
        $loan_data->loan_status = 1;
        $loan_data->month = date('F', strtotime($request->schedule_date_of_release));
        $loan_data->year = date('Y', strtotime($request->schedule_date_of_release));
        $loan_data->save();

        return Response::json([
            'status' => 'success', 
            'message' => 'Successfully Approved',
        ]);

    }

    public function declineLoan(Request $request){

        $loan_data = Loan::where('client_id', $request->id)->first();
        $client_data = Client::where('client_id', $request->id)->first();

        $client_data->application_loan_status = 2;
        $client_data->save();

        $loan_data->date_of_release = $request->schedule_date_of_release;
        $loan_data->loan_status = 2;
        $loan_data->save();

        return Response::json([
            'status' => 'success', 
            'message' => 'Successfully Declined',
        ]);

    }

    public function editClient(Request $request) {
        
        $edit_data = DB::table('loans')
              ->leftJoin('clients', 'loans.client_id', '=', 'clients.client_id')
              ->where('loans.client_id', '=', $request->id)->first();

        $requirements = Client::where('client_id', $request->id)->value('requirements');

        $typeOfLoan = array(0 => "",
                            1 => "Business Loan", 
                            2 => "Salary Loan", 
                            3 => "OR CR Loan", 
                            4 => "Property Loan", 
                            5 => "Teacher's Loan");

             $terms = array(0 => "",
                            1 => "1 Month", 
                            2 => "2 Months", 
                            3 => "3 Months", 
                            4 => "4 Months", 
                            5 => "5 Months",
                            6 => "6 Months",
                            7 => "7 Months",
                            8 => "8 Months",
                            9 => "9 Months",
                            10 => "10 Months",
                            11 => "11 Months",
                            12 => "12 Months");

        return Response::json([

            'client_id'             => $edit_data->client_id,
            'client_name'           => $edit_data->client_name,            
            'address'               => $edit_data->client_address,
            'contact_no'            => $edit_data->client_contact_no,
            'client_work'           => $edit_data->client_work,
            'application_date'      => $edit_data->application_date,
            // 'date_of_release'       => $edit_data->date_of_release,
            'end_of_loan'           => $edit_data->date_end_loan,
            'type_of_loan'          => $edit_data->type_of_loan,
            'terms'                 => $edit_data->terms,
            'loan_amount'           => $edit_data->loan_amount,
            'interests'             => $edit_data->interest,
            'status'                => $edit_data->loan_status,
            'requirements'          => $requirements,

            'first_cutoff_payment'  => $edit_data->first_cutoff_payment,
            'second_cutoff_payment' => $edit_data->second_cutoff_payment,

            'weekly_cutoff_payment'     => $edit_data->weekly_cutoff_payment,
            'every_week_day'            => $edit_data->weekday_cutoff,
            'monthly_cutoff_payment'    => $edit_data->monthly_cutoff_payment,
            'one_time_cutoff_payment'   => $edit_data->one_time_cutoff_payment,

            'interest'                  => $edit_data->interest,
            'interest_percentage'       => $edit_data->interest_percentage,

        ]);

    }

    public function updateClient(Request $request) {

        $update_client = Client::where('client_id', $request->client_id)->first();
        $update_loan = Loan::where('client_id', $request->client_id)->first();

        $update_client->client_name = $request->edit_client_name;
        $update_client->client_contact_no = $request->edit_contact_no;
        $update_client->client_address = $request->edit_address;
        $update_client->client_work = $request->edit_work;
        $update_client->client_work = $request->edit_work;
        $update_client->save();

        $update_loan->first_cutoff_payment = $request->edit_first_cutoff;
        $update_loan->second_cutoff_payment = $request->edit_second_cutoff;

        $update_loan->weekly_cutoff_payment = $request->edit_weekly_cutoff;
        $update_loan->weekday_cutoff = $request->editDayOfTheWeek;

        $update_loan->monthly_cutoff_payment = $request->edit_monthly_cutoff;

        $update_loan->one_time_cutoff_payment = $request->edit_one_time_cutoff;

        $update_loan->application_date = $request->edit_date_of_application;
        // $update_loan->date_of_release = $request->edit_date_of_release;
        $update_loan->date_end_loan = $request->edit_end_of_loan;
        $update_loan->save();

        return Response::json([
            'status' => 'success', 
            'message' => 'Successfully Updated',
        ]);

    }

    public function renewLoan(Request $request){

        $renew_refno = Client::where('client_id', $request->id)->count();

        $renew_data = DB::table('loans')
                        ->leftJoin('clients', 'loans.client_id', '=', 'clients.client_id')
                        ->where('loans.client_id', '=', $request->id)->first();

        return view('accounting.clients.reset', ['renew_data' => $renew_data, 'renew_refno' => $renew_refno]);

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

    public function storeRenewLoan(Request $request) {
        
        $loadID = md5($this->generateID());
        $setHashLoanID = md5($loadID);

        Client::create([
            'client_id'             => $request->client_renew_id,
            'client_name'           => $request->client_name,
            'client_contact_no'     => $request->contact_no,
            'client_address'        => $request->address,
            'client_work'           => $request->work,
            'type_of_loan'          => $request->type_of_loan,
            'terms'                 => $request->terms,
            'requirements'          => $request->selectedRequirements,
            'application_loan_status' => TRUE,
            'created_by'              => auth()->user()->name,
            'updated_by'              => auth()->user()->user_type,
        ]);

        Loan::create([
            'client_id'             => $request->client_renew_id,
            'loan_id'               => $setHashLoanID,
            'application_date'      => $request->date_of_application,
            'reference_no'          => $request->reference_no,
            'loan_amount'           => $request->totalPayableAmount,
            'date_of_release'       => $request->date_of_release,
            'date_first_payment'    => null,
            'date_end_loan'         => $request->date_of_end_loan,
            'interest'              => $request->totalInterest,
            'interest_percentage'   => $request->interestPercentage,
            'penalty_count'         => $request->totalPenalty,
            'loan_status'           => TRUE,
            'remarks'               => TRUE,
            'total_ammortization'   => $request->totalPayableAmount,
            'remaining_amortization'=> 0.00,
            'date_payment'          => $request->first_cutoff ?? $request->weekly_cutoff ?? $request->monthly_cutoff ?? $request->one_time_payment,
            'every_cutoff'          => $request->every_cutoff,
            'cutoff'                => $request->totalCutOffPayment,
            'first_cutoff_payment'  => $request->first_cutoff,
            'second_cutoff_payment' => $request->second_cutoff,
            'weekly_cutoff'         => $request->totalWeeklyPayment,
            'weekday_cutoff'        => $request->dayOfTheWeek,
            'weekly_cutoff_payment' => $request->weekly_cutoff,
            'monthly_cutoff'        => $request->totalMonthlyPayment,
            'monthly_cutoff_payment'=> $request->monthly_cutoff,
            'one_time_cutoff'           => $request->totalPayableAmount,
            'one_time_cutoff_payment'   => $request->one_time_payment,
            'month'                     => date('F', strtotime($request->date_of_release)),
            'year'                      => date('Y', strtotime($request->date_of_release)),
            'updated_by'                => auth()->user()->user_type,
        ]);

        return Response::json([
            'status' => 'success', 
            'message' => 'Successfully Submitted', 
        ]);

    }

    // public function generatePDF($id){

    //     $print_data = DB::table('loans')
    //                 ->leftJoin('clients', 'loans.client_id', '=', 'clients.client_id')
    //                 ->where('loans.client_id', '=', $id)->first();

    //     $printLoanAgreement = '
    //         <div class="col-md-12 center">
    //             <div class="card border-0 login-box text-center">
    //                 <div class="col-md-12">
    //                     <div class="col-md-12">
    //                         <div class="col-md-12 mt-3">
    //                             <img src="{{ public_path("/img/brand/CASLOANLOGO.png") }}" style="width:35%;"/>
    //                         </div>
    //                     </div>
    //                 </div>
    //             </div>
    //         </div>        
    //     ';

    //     $pdf = \App::make('dompdf.wrapper');
    //     $pdf->loadHTML($printLoanAgreement);
    //     return $pdf->stream();

    // }

    public function printLoanAgreement(Request $request){

        $print_data = [
            'print_data' => DB::table('loans')
                         ->leftJoin('clients', 'loans.client_id', '=', 'clients.client_id')
                         ->leftJoin('payment_histories', 'loans.client_id', '=', 'payment_histories.client_id')
                         ->where('loans.client_id', '=', $request->id)->first(),
        ];

        return view('accounting.clients.loan_agreement')->with($print_data);

    }

    
}
