<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth, Response;
use DB;

use App\Models\User;
use App\Models\Payment;
use App\Models\Client;
use App\Models\Loan;
use App\Models\Slot;
use App\Models\BankTransfer;
use App\Models\EWallet;
use App\Models\DepositSlip;
use App\Models\SubReceiver;
use App\Models\SubBankTransfer;
use App\Models\Profit;
use App\Models\UpgradeAccount;
use App\Models\UpgradeBankTransfer;
use App\Models\Investment;
use App\Models\Transaction;

date_default_timezone_set("Asia/Manila");

class SlotController extends Controller
{

    public function index(){

        return view('admin.slots.index');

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

    protected function generateFileImageName($length = 5) {

        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomID = '';

        for ($i = 0; $i < $length; $i++) {
            $randomID .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomID;

    }

    protected function generatePassword($length = 12) {

        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
        $charactersLength = strlen($characters);
        $randomID = '';

        for ($i = 0; $i < $length; $i++) {
            $randomID .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomID;

    }

    public function lists(){

        // $data = Slot::get();

        $data = Profit::get();

        return datatables()->of($data)

        ->addColumn('name', function($data){
            return $data->user->name;
        })

        ->addColumn('contact_no', function($data){
            return $data->user->phone_number;
        })

        ->addColumn('cashout_date', function($data){
            
            if ($data->cashout_date == null) {

                return '<span>Date is not yet available</span>';
                
            } else {

                return date('F d, Y', strtotime($data->cashout_date)) . '<br/><small>'.$data->cashout_time.'</small>';
                
            }
            
        })

        ->addColumn('email', function($data){
            return $data->user->email;
        })

        ->addColumn('transaction_status', function($data){           

            if ($data->status == 0) {

                return '<span class="badge badge-danger">Cashout Requested</span>';

            } else if ($data->status == 1) {

                return '<span class="badge badge-info">To Claim</span>';

            } else if ($data->status == 2) {

                return '<span class="badge badge-success">Claimed</span>';

            }

        })

        ->addColumn('action', function($data){

            if ($data->status == 0) {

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
                        <a href="slots/deposit/'.$data->transaction_id.'" class="dropdown-item">
                            <span class="dd-text"><i class="fas fa-money-bill-wave mr-1"></i> Deposit</span>
                        </a>
                    </div>';

            } else if ($data->status == 1) {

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
                        <a href="slots/deposit/'.$data->transaction_id.'" class="dropdown-item">
                            <span class="dd-text"><i class="fas fa-link mr-1"></i> View Info</span>
                        </a>
                    </div>';

            } else if ($data->status == 2) {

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
                        <a href="slots/deposit/'.$data->transaction_id.'" class="dropdown-item">
                            <span class="dd-text"><i class="fas fa-link mr-1"></i> View Info</span>
                        </a>
                    </div>';

            }
                
        })

        ->rawColumns(['name', 'contact_no', 'email', 'cashout_date', 'transaction_status', 'action'])
        ->addIndexColumn()
        ->make(true);
        
    }

    public function deposit($id){

        $deposit_id = Profit::LeftJoin('transactions', 'profits.transaction_id', 'transactions.transaction_id')
                    ->LeftJoin('slots', 'profits.user_id', 'slots.user_id')
                    ->where('profits.transaction_id', $id)
                    ->first();

        return view('admin.slots.deposit', ['edit_data' => $deposit_id]);

    }

    public function depositCreate(Request $request){

        $image = $request->file('file');

        $folder = public_path('img/deposit_slips');

        $fileName = date('Y') . $this->generateFileImageName() . '.' . $image->extension();

        $image->move($folder, $fileName);

        $profit = Profit::where('transaction_id', $request->transaction_id)->first();
        $transaction = Transaction::where('transaction_id', $request->transaction_id)->first();

        $profit->deposit_slip = $fileName;
        $profit->status = 1;
        $profit->date_of_deposit = date('Y-m-d');
        $profit->time_of_deposit = date('h:i:a');
        $profit->save();

        $transaction->control_no = $request->control_no;
        $transaction->remarks = $request->remarks;
        $transaction->save();

        return response()->json(['file' => $fileName]);

    }

    public function addSlot(){

        $investor_code = [
            'investor_code' => Slot::select('id')->orderBy('id', 'DESC')->value('id') + 1,
        ];

        $sub_receiver = [
            'sub_receiver' => DB::table('sub_receivers')
                                ->join('sub_bank_transfers', 'sub_receivers.id', '=', 'sub_bank_transfers.id')
                                ->where('sub_receivers.status', 0)
                                ->orderBy('sub_receivers.id', 'DESC')
                                ->first(),
        ];

        return view('admin.slots.add_slot')
                ->with($investor_code)
                ->with($sub_receiver);

    }

    public function create(Request $request) {

        $validate_email = User::where('email', $request->email_address)->value('email');

        if ($request->email_address == $validate_email) {

            return Response::json([
                'status' => 'warning', 
                'message' => 'Please try another valid email address',
            ]);
            
        }

        else {
            
            $id = date('Y') . $this->generateID();

            $generatePassword = $this->generatePassword();

            $user = User::create([
                'user_type'         => 'investor',
                'investor_type'     => $request->investor_type,
                'name'              => $request->full_name,
                'phone_number'      => $request->contact_no,
                'email'             => $request->email_address,                
                'password'          => Hash::make($generatePassword),
                'generated_password'=> $generatePassword,
                'status'            => TRUE,
            ]);

            $slot = Slot::create([
                'user_id'               => $user->id,
                'slot_id'               => $id,
                'investor_code'         => $request->investor_code,
                'address'               => $request->address,
                'slot_amount'           => $request->slot_amount,
                'investment_amount'     => $request->investment_amount,
                'date_registration'     => $request->date_of_registration,
                'terms'                 => $request->terms,
                'date_of_start_contract'=> $request->date_of_start_contract,
                'end_of_contract'       => $request->end_of_contract,
                'account_status'        => TRUE,
            ]);

            $invest = Investment::create([
                'user_id'               => $user->id,
                'slot_id'               => $id,
                'investor_code'         => $request->investor_code,
                'address'               => $request->address,
                'slot_amount'           => $request->slot_amount,
                'investment_amount'     => $request->investment_amount,
                'date_registration'     => $request->date_of_registration,
                'invest_status'         => FALSE,
            ]);

            $bank_transfer = BankTransfer::create([
                'user_id'               => $user->id,
                'bank_transfer_id'      => date('Y') . $this->generateID(),
                'transfer_type'         => $request->transfer_type . $request->sub_transfer_type,
                'transfer_name'         => $request->bank_account . $request->money_transfer . $request->gcash. $request->sub_gcash . $request->sub_bank_account . $request->sub_money_transfer,
                'account_name'          => $request->account_name,
                'account_number'        => $request->account_no,
                'valid_id'              => $request->valid_id,
            ]);

            $ewallet = EWallet::create([
                'user_id'               => $user->id,
                'ewallet_amount'        => 0,
                'profit_date'           => date('Y-m-d', strtotime($request->date_of_start_contract . '+ 3 months')),
            ]);

            $deposit = DepositSlip::create([
                'user_id'               => $user->id,
                'transaction_code'      => date('Y') . $this->generateID(),
                'image'                 => null,
                'control_number'        => null,
                'remarks'               => null,
                'deposit_status'        => null,
            ]);

            $sub_receiver_data = SubReceiver::where('status', 0)->first();

            if ($sub_receiver_data == true) {

                $update_status_receiver = SubReceiver::where('status', 0)->first();
                $SubBankTransfer = SubBankTransfer::where('status', 0)->first();
                $update_status_receiver->status = 1;
                $SubBankTransfer->status = 1;
                $update_status_receiver->save();
                $SubBankTransfer->save();

            }

            return Response::json([
                'status' => 'success', 
                'message' => 'Successfully Registered', 
            ]);

        }

    }

    public function withSubReceiver(Request $request){

        $id = date('Y') . $this->generateID();

        $user_id = User::select('id')->orderBy('id', 'DESC')->value('id') + 1;        

        $image = $request->file('file');

        $folder = public_path('img/valid_ids');

        $fileName = $this->generateFileImageName() . '.' . $image->extension();

        $image->move($folder, $fileName);

        $sub_receiver = SubReceiver::create([
            'user_id'               => $user_id,
            'sub_receiver_name'     => $request->sub_name,
            'sub_contact_no'        => $request->sub_contact_no,
            'sub_address'           => $request->sub_address,
            'sub_valid_id'          => $fileName,
            'status'                => 0,
        ]);

        $sub_bank_transfer = SubBankTransfer::create([
            'sub_bank_transfer_id'  => $id,
            'sub_user_id'           => $user_id,
            'sub_transfer_type'     => $request->sub_transfer_type,
            'sub_transfer_name'     => $request->sub_gcash . $request->sub_bank_account . $request->sub_money_transfer,
            'sub_account_number'    => $request->sub_account_no,
            'sub_account_name'      => $request->sub_account_name,
            'status'                => 0,
        ]);

        return response()->json(['file' => $fileName]);

        return Response::json([
            'status' => 'success', 
            'message' => 'Successfully Registered', 
        ]);

    }

    public function updateAccount(Request $request) {

        $info = Slot::where('user_id', $request->user_id)->first();        
        $investor_details = User::where('id', $request->user_id)->first();

        $investor_details->name = $request->full_name;
        $investor_details->phone_number = $request->contact_no;
        $info->address = $request->address;
        
        $investor_details->save();        
        $info->save();

        return Response::json([
            'status' => 'success', 
            'message' => 'Successfully Updated',
        ]);

    }

    public function updateSubReceiver(Request $request){

        $sub_receiver = SubReceiver::where('user_id', $request->user_id)->first();

        $sub_receiver->sub_receiver_name = $request->sub_receiver_name;
        $sub_receiver->sub_contact_no = $request->sub_contact_no;
        $sub_receiver->sub_address = $request->sub_address; 

        $sub_receiver->save();        

        return Response::json([
            'status' => 'success', 
            'message' => 'Successfully Updated',
        ]);

    }

    public function updateTransfer(Request $request) {

        // echo $request->bank_account;

        $info = Slot::where('user_id', $request->user_id)->first();
        $transfer_details = BankTransfer::where('user_id', $request->user_id)->first();
        $sub_transfer = SubBankTransfer::where('sub_user_id', $request->user_id)->first();

        if ($sub_transfer == true) {

            $sub_transfer->sub_transfer_type = $request->transfer_type;
            $sub_transfer->sub_transfer_name = $request->bank_account . $request->money_transfer . $request->gcash;
            $sub_transfer->sub_account_number = $request->account_no;
            $sub_transfer->sub_account_name = $request->account_name;
            $sub_transfer->save();

        }

        $info->slot_amount = $request->slot_amount;
        $info->investment_amount = $request->investment_amount;
        $info->date_registration = $request->date_of_registration;
        $info->terms = $request->terms;
        $info->date_of_start_contract = $request->date_of_start_contract;
        $info->end_of_contract = $request->end_of_contract;

        $transfer_details->transfer_type = $request->transfer_type;
        $transfer_details->transfer_name = $request->bank_account . $request->money_transfer . $request->gcash;
        $transfer_details->account_name = $request->account_name;
        $transfer_details->account_number = $request->account_no;        

        $info->save();        
        $transfer_details->save();

        return Response::json([
            'status' => 'success', 
            'message' => 'Successfully Updated',
        ]);

    }

    public function updateSubValidID(Request $request){

        $sub_receiver = SubReceiver::where('user_id', $request->user_id)->first();

        $image = $request->file('file');

        $folder = public_path('img/valid_ids');

        $fileName = $this->generateFileImageName() . '.' . $image->extension();

        $image->move($folder, $fileName);

        $sub_receiver->sub_valid_id = $fileName;
        $sub_receiver->save();

        return response()->json(['file' => $fileName]);

    }

    public function viewInvestors() {

        $data = Slot::get();

        return datatables()->of($data)

        ->addColumn('investor_code', function($data){
            return $data->investor_code;
        })

        ->addColumn('name', function($data){
            return $data->users->name;
        })

        ->addColumn('contact_no', function($data){
            return $data->users->phone_number;
        })

        ->addColumn('email', function($data){
            return $data->users->email;
        })

        ->addColumn('account_status', function($data){
            if ($data->account_status == 1) {

                return '<span class="badge badge-success text-capitalize">ACTIVE</span>';
            }

            else {

                return '<span class="badge badge-warning">INACTIVE</span>';

            }
        })

        ->addColumn('date_of_registration', function($data){
            return date("F d, Y", strtotime($data->date_registration));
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
                    <a href="slots/manage-investor/'.$data->slot_id.'" class="dropdown-item">                        
                        <span class="dd-text"><i class="fas fa-cogs mr-1"></i> Manage Account</span>
                    </a>
                    <a href="'. route('admin.slots.upgrade_account', ['id' => $data->slot_id]) .'" class="dropdown-item">                        
                        <span class="dd-text"><i class="fas fa-upload mr-1"></i> Upgrade Account</span>
                    </a>
                </div>';

        })

        ->rawColumns(['investor_code', 'name', 'contact_no', 'email', 'account_status', 'date_of_registration', 'action'])
        ->addIndexColumn()
        ->make(true);

    }

    public function manageInvestor($id){

        $slot_id = DB::table('slots')
                    ->join('users', 'slots.user_id', '=', 'users.id')
                    ->join('bank_transfers', 'slots.user_id', '=', 'bank_transfers.user_id')
                    ->where('slots.slot_id', '=', $id)
                    ->first();

        return view('admin.slots.manage_investor', ['manage' => $slot_id]);
        
    }

    public function upgrade_account($id){

        $slot_id = DB::table('slots')                   
                    ->join('users', 'slots.user_id', '=', 'users.id')
                    ->join('bank_transfers', 'slots.user_id', '=', 'bank_transfers.user_id')
                    ->where('slots.slot_id', '=', $id)
                    ->first();

        return view('admin.slots.upgrade_account', ['edit_data' => $slot_id]);

    }

    public function upgrade(Request $request) {

        $slot = UpgradeAccount::create([
            'user_id'               => $request->user_id,
            'slot_id'               => $request->slot_id,
            'investor_code'         => $request->investor_code,
            'address'               => $request->address,
            'slot_amount'           => $request->slot_amount,
            'investment_amount'     => $request->investment_amount,
            'effective_date'        => $request->date_effective_date,
            'date_requested'        => $request->date_requested,
            'upgrade_status'        => 0,
        ]);

        $bank_transfer = UpgradeBankTransfer::create([
            'user_id'               => $request->user_id,
            'bank_transfer_id'      => $request->slot_id,
            'transfer_type'         => $request->transfer_type . $request->sub_transfer_type,
            'transfer_name'         => $request->bank_account . $request->money_transfer . $request->gcash. $request->sub_gcash . $request->sub_bank_account . $request->sub_money_transfer,
            'account_name'          => $request->account_name,
            'account_number'        => $request->account_no,
            'valid_id'              => $request->valid_id,
        ]);

        $invest = Investment::create([
            'user_id'               => $request->user_id,
            'slot_id'               => $request->slot_id,
            'investor_code'         => $request->investor_code,
            'address'               => $request->address,
            'slot_amount'           => $request->slot_amount,
            'investment_amount'     => $request->investment_amount,
            'date_registration'     => $request->date_effective_date,
            'invest_status'         => 0,
        ]);

        $sub_receiver_data = SubReceiver::where('status', 0)->first();

        if ($sub_receiver_data == true) {

            $update_status_receiver = SubReceiver::where('status', 0)->first();
            $SubBankTransfer = SubBankTransfer::where('status', 0)->first();
            $update_status_receiver->status = 1;
            $SubBankTransfer->status = 1;
            $update_status_receiver->save();
            $SubBankTransfer->save();

        }

        return Response::json([
            'status' => 'success', 
            'message' => 'Successfully Upgraded', 
        ]);

    }


}
