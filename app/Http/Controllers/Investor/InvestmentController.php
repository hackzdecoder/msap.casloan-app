<?php

namespace App\Http\Controllers\Investor;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Auth, Response;
use Mail;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Investment;
use App\Models\BankTransfer;
use App\Models\DepositSlip;
use App\Models\EWallet;
use App\Models\Profit;
use App\Models\Transaction;
use App\Models\User;
use \DateTime;
use DB;

date_default_timezone_set("Asia/Manila");

class InvestmentController extends Controller
{
    public function indexemail(){

        return view('investor.email.index');

    }

    public function index(){

        $ewallet = [
            'ewallet' => DB::table('e_wallets')->where('user_id', auth()->user()->id)->first(),
        ];

        $cashout_id = [
            'cashout_data' => DB::table('slots')                   
                    ->join('users', 'slots.user_id', '=', 'users.id')
                    ->join('bank_transfers', 'slots.user_id', '=', 'bank_transfers.user_id')
                    ->where('users.id', '=', auth()->user()->id)
                    ->first(),
        ];        

        return view('investor.investments.index')
                                ->with($ewallet)
                                ->with($cashout_id);
    }

    public function lists(){

        $data = DB::table('profits')->where('user_id', auth()->user()->id)->get();

        return datatables()->of($data)

        ->addColumn('date_of_deposit', function($data){

            if ($data->date_of_deposit == null) {

                return '<span class="badge badge-warning">Date not available</span>';

            } else {
                
                $date = new DateTime($data->date_of_deposit);
                return $date->format('F d, Y');
            }

        })

        ->addColumn('cashout_date', function($data){

            if ($data->cashout_date == null) {

                return '<span class="badge badge-warning">Date not available</span>';

            } else {
                
                $date = new DateTime($data->cashout_date);
                return $date->format('F d, Y');

            }
            
        })

        ->addColumn('cashout_amount', function($data){
            return '₱ ' . $amount = number_format(abs($data->cashout_amount), 2, '.', ',');
            // return '';
        })

        ->addColumn('status', function($data){

            if ($data->status == 0) {

                return '<span class="badge badge-danger">Cashout Requested</span>';

            } else if ($data->status == 1) {

                return '<span class="badge badge-info">To Claim</span>';

            } else if ($data->status == 2) {

                return '<span class="badge badge-success">Claimed</span>';

            }
            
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
                <a href="#" class="dropdown-item view_invest" id="view_invest" data-id="'.$data->transaction_id.'" data-toggle="modal" data-target="#view_details">
                    <span class="dd-text">View Details</span>
                </a>
            </div>';
                
        })

        ->rawColumns(['date_of_deposit', 'cashout_date', 'cashout_amount', 'status', 'action'])
        ->addIndexColumn()
        ->make(true);

    }

    public function viewInvest(Request $request){

        $data = DB::table('profits')
                   ->LeftJoin('transactions', 'transactions.transaction_id', '=', 'profits.transaction_id')
                   ->where('profits.transaction_id', '=', $request->transaction_id)
                   ->first();

        $transferType = array(0 => "",
                              1 =>  "Bank", 
                              2 =>  "Money Transfer", 
                              3 =>  "G Cash");

        $BankName = array(0 => "",
                          1 => "MetroBank ", 
                          2 => "Banco De Oro (BDO)", 
                          3 => "Land Bank",
                          4 => "Philippine National Bank (PNB)",
                          5 => "EastWest Bank",
                          6 => "Union Bank",
                          7 => "Security Bank",
                          8 => "China Bank",
                          9 => "BPI (Bank of the Philippine Islands)",
                          10 => "UCPB (United Coconut Planters Bank)",
                          11 => "PS Bank (Philippine Savings Bank)");
        
        $moneyTransfer = array(0 => "",
                               1 =>  "M Lhuillier", 
                               2 =>  "Cebuana", 
                               3 =>  "Palawan",
                               4 => "Western Union");

        $date_of_deposit = new DateTime($data->date_of_deposit);

        $date_of_cashout = new DateTime($data->cashout_date);

        $date_claim = new DateTime($data->date_claim);

        $storeImage = \File::allFiles(public_path('img/deposit_slips'));

        $outputImage = '';
        
        if ($data->deposit_slip == null) {

            $outputImage .= 'No preview available';

        } else {

            $outputImage .= '<img src="'. asset('img/deposit_slips/' . $data->deposit_slip) .'" class="img-thumbnail" style="height:auto; width:auto;"/>';

        }

        if ($transferType[$data->transfer_type] == "Bank") {

            return Response::json([
                'user_id'           => $data->user_id,
                'transaction_id'    => $data->transaction_id,
                'proof_of_deposit'  => $outputImage,
                'transfer_type'     => $transferType[$data->transfer_type],
                'bank_name'         => $BankName[$data->transfer_name],
                'account_name'      => $data->account_name,
                'account_no'        => $data->account_number,
                'control_no'        => null,
                'gcash'             => null,
                'date_of_cashout'   => date('F d, Y', strtotime($data->cashout_date)),
                'time_of_cashout'   => $data->cashout_time,
                'date_of_deposit'   => date('F d, Y', strtotime($data->date_of_deposit)),
                'time_of_deposit'   => $data->time_of_deposit,                
                'date_of_claim'     => date('F d, Y', strtotime($data->date_claim)),
                'time_of_claim'     => $data->time_claim,
                'remarks'           => $data->remarks,
                'valid_id'          => $data->valid_id,                
                'amount'            => number_format($data->cashout_amount, 2, '.', ','),
                'status'            => $data->status,
            ]);

        } else if ($transferType[$data->transfer_type] == "Money Transfer") {

            return Response::json([
                'user_id'           => $data->user_id,
                'transaction_id'    => $data->transaction_id,
                'transfer_type'     => $transferType[$data->transfer_type],
                'proof_of_deposit'  => $outputImage,
                'gcash'             => null,                
                'account_name'      => null,
                'account_no'        => null,
                'control_no'        => $data->control_no,
                'date_of_cashout'   => date('F d, Y', strtotime($data->cashout_date)),
                'time_of_cashout'   => $data->cashout_time,
                'date_of_deposit'   => date('F d, Y', strtotime($data->date_of_deposit)),
                'time_of_deposit'   => $data->time_of_deposit,                
                'date_of_claim'     => date('F d, Y', strtotime($data->date_claim)),
                'time_of_claim'     => $data->time_claim,
                'remarks'           => $data->remarks,                
                'valid_id'          => $data->valid_id,
                'amount'            => number_format($data->cashout_amount, 2, '.', ''),                
                'status'            => $data->status,
            ]);

        } else if ($transferType[$data->transfer_type] == "G Cash") {

            return Response::json([                
                'user_id'           => $data->user_id,
                'transaction_id'    => $data->transaction_id,
                'transfer_type'     => $transferType[$data->transfer_type],
                'proof_of_deposit'  => $outputImage,
                'gcash'             => $data->transfer_name,                
                'account_name'      => null,
                'account_no'        => null,
                'control_no'        => null,
                'date_of_cashout'   => date('F d, Y', strtotime($data->cashout_date)),
                'time_of_cashout'   => $data->cashout_time,
                'date_of_deposit'   => date('F d, Y', strtotime($data->date_of_deposit)),
                'time_of_deposit'   => $data->time_of_deposit,                
                'date_of_claim'     => date('F d, Y', strtotime($data->date_claim)),
                'time_of_claim'     => $data->time_claim,
                'remarks'           => $data->remarks,                
                'valid_id'          => $data->valid_id,
                'amount'            => number_format($data->cashout_amount, 2, '.', ''),                
                'status'            => $data->status,
            ]);

        }

    }

    public function cashout(Request $request){       

        $ewallet_update = EWallet::where('user_id', $request->user_id)->first();

        $transfer_name = BankTransfer::where('user_id', $request->user_id)->first();

        $user = User::where('id', $request->user_id)->first();

        $quarter = Profit::where('user_id', $request->user_id)->count();

        if ($ewallet_update->ewallet_amount < $request->amount) {

            return Response::json([
                'status' => 'warning',
                'message' => 'Insufifient Amount',
            ]);

        } else {

            $transferType = array(0 => "",
                                  1 =>  "Bank", 
                                  2 =>  "Money Transfer", 
                                  3 =>  "G Cash");

            $BankName = array(0  => "",
                              1  => "MetroBank ", 
                              2  => "Banco De Oro (BDO)", 
                              3  => "Land Bank",
                              4  => "Philippine National Bank (PNB)",
                              5  => "EastWest Bank",
                              6  => "Union Bank",
                              7  => "Security Bank",
                              8  => "China Bank",
                              9  => "BPI (Bank of the Philippine Islands)",
                              10 => "UCPB (United Coconut Planters Bank)",
                              11 => "PS Bank (Philippine Savings Bank)");
            
            $moneyTransfer = array(0 => "",
                                   1 =>  "M Lhuillier", 
                                   2 =>  "Cebuana", 
                                   3 =>  "Palawan",
                                   4 => "Western Union");

            if ($transferType[$transfer_name->transfer_type] == "Bank") {

                $generate_id = md5($this->generateID());

                Profit::create([
                    'transaction_id'    =>  $generate_id,
                    'user_id'           =>  $request->user_id,
                    'deposit_slip'      =>  null,
                    'profit_date'       =>  date('Y-m-d', strtotime($ewallet_update->profit_date . '- 3 months')),
                    'date_of_deposit'   =>  null,
                    'time_of_deposit'   =>  null,
                    'profit_amount'     =>  $ewallet_update->ewallet_amount,
                    'cashout_date'      =>  date('Y-m-d'),
                    'cashout_time'      =>  date('h:i:a'),
                    'cashout_amount'    =>  $request->amount,
                    'date_claim'        =>  null,
                    'time_claim'        =>  null,
                    'status'            =>  FALSE,
                    'quarter'           =>  $quarter,
                ]);

                Transaction::create([
                    'transaction_id'    =>  $generate_id,
                    'user_id'           =>  $request->user_id,
                    'transfer_type'     =>  $transfer_name->transfer_type,
                    'transfer_name'     =>  $transfer_name->transfer_name,
                    'account_number'    =>  $transfer_name->account_number,
                    'account_name'      =>  $transfer_name->account_name,
                    'control_no'        =>  null,
                    'gcash_no'          =>  null,
                    'valid_id'          =>  $transfer_name->valid_id,
                    'remarks'           =>  null,
                ]);

                $ewallet_update->ewallet_amount = abs($request->amount - $ewallet_update->ewallet_amount);
                $ewallet_update->save();

                $email = array(
                    'email'=> $user->email,
                    'name' => $user->name,
                );

                Mail::send('investor.email.index', $email, function($message) use ($email){

                    $message->to('mylenecaschuan@yahoo.com');
                    $message->cc('sagerpj311@gmail.com');
                    $message->subject("MSAP Cashout Request");
                    
                });

                return Response::json([
                    'status' => 'success',
                    'message' => 'Cashout has been requested, please wait on further notice',
                ]);

            } else if ($transferType[$transfer_name->transfer_type] == "Money Transfer") {

                $generate_id = md5($this->generateID());

                Profit::create([
                    'transaction_id'    =>  $generate_id,
                    'user_id'           =>  $request->user_id,
                    'deposit_slip'      =>  null,
                    'profit_date'       =>  date('Y-m-d', strtotime($ewallet_update->profit_date . '- 3 months')),
                    'date_of_deposit'   =>  null,
                    'time_of_deposit'   =>  null,
                    'profit_amount'     =>  $ewallet_update->ewallet_amount,
                    'cashout_date'      =>  date('Y-m-d'),
                    'cashout_time'      =>  date('h:i:a'),
                    'cashout_amount'    =>  $request->amount,
                    'date_claim'        =>  null,
                    'time_claim'        =>  null,
                    'status'            =>  FALSE,
                    'quarter'           =>  $quarter,
                ]);

                Transaction::create([
                    'transaction_id'    =>  $generate_id,
                    'user_id'           =>  $request->user_id,
                    'transfer_type'     =>  $transfer_name->transfer_type,
                    'transfer_name'     =>  $transfer_name->transfer_name,
                    'account_number'    =>  null,
                    'account_name'      =>  null,
                    'control_no'        =>  null,
                    'gcash_no'          =>  null,
                    'valid_id'          =>  $transfer_name->valid_id,
                    'remarks'           =>  null,
                ]);

                $ewallet_update->ewallet_amount = abs($request->amount - $ewallet_update->ewallet_amount);
                $ewallet_update->save();

                $email = array(
                    'email'=> $user->email,
                    'name' => $user->name,
                );

                Mail::send('investor.email.index', $email, function($message) use ($email){

                    $message->to('mylenecaschuan@yahoo.com');
                    $message->cc('sagerpj311@gmail.com');
                    $message->subject("MSAP Cashout Request");
                    
                });

                return Response::json([
                    'status' => 'success',
                    'message' => 'Cashout has been requested, please wait on further notice',
                ]);

            } else if ($transferType[$transfer_name->transfer_type] == "G Cash") {

                $generate_id = md5($this->generateID());

                Profit::create([
                    'transaction_id'    =>  $generate_id,
                    'user_id'           =>  $request->user_id,
                    'deposit_slip'      =>  null,
                    'profit_date'       =>  date('Y-m-d', strtotime($ewallet_update->profit_date . '- 3 months')),
                    'date_of_deposit'   =>  null,
                    'time_of_deposit'   =>  null,
                    'profit_amount'     =>  $ewallet_update->ewallet_amount,
                    'cashout_date'      =>  date('Y-m-d'),
                    'cashout_time'      =>  date('h:i:a'),
                    'cashout_amount'    =>  $request->amount,
                    'date_claim'        =>  null,
                    'time_claim'        =>  null,
                    'status'            =>  FALSE,
                    'quarter'           =>  $quarter,
                ]);

                Transaction::create([
                    'transaction_id'    =>  $generate_id,
                    'user_id'           =>  $request->user_id,
                    'transfer_type'     =>  $transfer_name->transfer_type,
                    'transfer_name'     =>  $transfer_name->transfer_name,
                    'account_number'    =>  null,
                    'account_name'      =>  null,
                    'control_no'        =>  null,
                    'gcash_no'          =>  $transfer_name->transfer_name,
                    'valid_id'          =>  $transfer_name->valid_id,
                    'remarks'           =>  null,
                ]);

                $ewallet_update->ewallet_amount = abs($request->amount - $ewallet_update->ewallet_amount);
                $ewallet_update->save();

                $email = array(
                    'email'=> $user->email,
                    'name' => $user->name,
                );

                Mail::send('investor.email.index', $email, function($message) use ($email){

                    $message->to('mylenecaschuan@yahoo.com');
                    $message->cc('sagerpj311@gmail.com');
                    $message->subject("MSAP Cashout Request");
                    
                });

                return Response::json([
                    'status' => 'success',
                    'message' => 'Cashout has been requested, please wait on further notice',
                ]);

            }

        }

    }

    public function viewCashout(Request $request){

        // print $request->user_id;

    }

    public function claimCashout(Request $request){

        $claim_status = Profit::where('user_id', $request->claim_id)->where('transaction_id', $request->transaction_id)->first();

        $claim_status->date_claim = date('Y-m-d');
        $claim_status->time_claim = date('h:i:a');
        $claim_status->status = 2;
        $claim_status->save();

        return Response::json([
            'status' => 'success',
            'message' => 'Successfully Claimed',
        ]);

    }    

    protected function generateID($length = 50) {

        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
        $charactersLength = strlen($characters);
        $randomID = '';

        for ($i = 0; $i < $length; $i++) {
            $randomID .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomID;

    }

}
