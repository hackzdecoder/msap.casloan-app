<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth, Response;

use App\Models\Expense;

class ExpensesController extends Controller
{

    /**
     * Create or update a record matching the attributes, and fill it with values.
     *
     * @param  array  $attributes
     * @param  array  $values
     * @return \Illuminate\Database\Eloquent\Model
     */

    public function index(){

        return view('admin.expenses.index');

    }

    public function lists(){

        $data = Expense::orderBy('id', 'DESC')->get();

        return datatables()->of($data)

            ->addColumn('name', function($data){
                return $data->name;
            })

            ->addColumn('description', function($data){
                return $data->description;
            })

            ->addColumn('amount', function($data){
                return number_format($data->amount, 2, '.', ',');
            })
            
            ->addColumn('type_expenses', function($data){
                if($data->type_expenses == 1){
                    
                    return 'Voucher';
                    
                } else if($data->type_expenses == 2) {
                    
                    return 'With Tax Receipt';
                    
                }
                
            })
            
            ->addColumn('date_expenses', function($data){
                return $data->date_expenses;
            })
            
            ->addColumn('tin_no', function($data){
                
                if ($data->tin_no == null) {
                    
                    return '<span class="badge badge-info">No data</span>';
                    
                } else {
                    
                    return $data->tin_no;
                    
                }
                
            })
            
            ->addColumn('invoice_no', function($data){
                
                if ($data->invoice_no == null) {
                    
                    return '<span class="badge badge-info">No data</span>';
                    
                } else {
                    
                    return $data->invoice_no;
                    
                }
                
            })
            
            ->addColumn('action', function($data){

                return '
                    <a class="nav-link pr-0 btn btn-primary btn-sm col-md-12" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <div class="media align-items-center">
                            <div class="media-body ml-2 d-none d-lg-block">
                                <span style="margin:12px; margin-left:-10px" class="mb-0 text-sm font-weight-bold text-white">Action
                                    <i class="fa fa-caret-down"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-left">
                        <a href="#" class="dropdown-item" data-id="'.$data->id.'" data-toggle="modal" data-target="#editExpenses" id="expenses" data-backdrop="static" data-keyboard="false">
                            <span class="dd-text">Edit</span>
                        </a><a href="#" class="dropdown-item" data-id="'.$data->id.'" id="btn-remove">
                            <span class="dd-text" >Remove</span>
                        </a>
                    </div>';
                    
            })

        ->rawColumns(['name', 'description', 'amount', 'type_expenses', 'type_expenses', 'date_expenses', 'tin_no', 'invoice_no', 'action'])
        ->addIndexColumn()
        ->make(true);
        
    }

    public function add_expense(Request $request){

        Expense::create([
            'name'              => auth()->user()->name,
            'description'       => $request->description,
            'amount'            => $request->amount,
            'type_expenses'     => $request->type_expenses,
            'date_expenses'     => $request->date_expenses,
            'tin_no'            => $request->tin_no,
            'invoice_no'        => $request->invoice_no,
            'created_by'        => auth()->user()->name,
        ]);

        return Response::json([
            'status' => 'success', 
            'message' => 'Successfully Saved',
        ]);

    }

    public function edit_expenses(Request $request){

        $data = Expense::where('id', $request->id)->first();

        return Response::json([
            'id' => $data->id,
            'name' => $data->name, 
            'description' => $data->description,
            'amount' => $data->amount,
        ]);

    }

    public function update_expenses(Request $request){

        $data = Expense::where('id', $request->id)->first();

        Expense::updateOrCreate(
            ['id'          => $request->id],
            ['name'        => $request->edit_name,
             'description' => $request->edit_description,
             'amount'      => $request->edit_amount],
        );

        return Response::json([
            'status' => 'success', 
            'message' => 'Successfully Updated',
        ]);

    }

    public function remove_expenses(Request $request) {

        $data = Expense::where('id', $request->id)->delete();

        return Response::json([
            'status' => 'success', 
            'message' => 'Successfully Deleted',
        ]);

    }

}
