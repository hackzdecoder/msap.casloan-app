<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::post('login/auth', [App\Http\Controllers\Auth\LoginController::class, 'authenticate'])->name('login');
Route::post('logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
Route::get('logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::post('password-update', [App\Http\Controllers\ResetPasswordController::class, 'resetPassword'])->name('password-update');
Route::get('password-update', function(){
    return view('auth.login');
});

Auth::routes();

Route::group(['middleware' => ['auth']] , function() {

    Route::get('/', [App\Http\Controllers\RouteController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [App\Http\Controllers\RouteController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/admin', [App\Http\Controllers\RouteController::class, 'account'])->name('account');
    Route::get('/dashboard/investor', [App\Http\Controllers\RouteController::class, 'account'])->name('account');
    Route::get('/dashboard/accounting', [App\Http\Controllers\RouteController::class, 'account'])->name('account');

});

Route::group(['prefix'=>'admin', 'as'=>'admin.', 'namespace'=>'Admin', 'middleware'=>['App\Http\Middleware\Admin','auth']], function(){

    Route::get('/', [App\Http\Controllers\RouteController::class, 'dashboard'])->name('dashboard');
    Route::get('dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');


    Route::get('dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('dashboard/capital', [App\Http\Controllers\Admin\DashboardController::class, 'capital'])->name('dashboard.capital');
    Route::get('dashboard/capital-lists', [App\Http\Controllers\Admin\DashboardController::class, 'lists'])->name('dashboard.lists');


    Route::get('client/', [App\Http\Controllers\Admin\ClientController::class, 'index'])->name('clients');
    Route::get('client/lists', [App\Http\Controllers\Admin\ClientController::class, 'lists'])->name('client.lists_details');    
    Route::get('client/{id}', [App\Http\Controllers\Admin\ClientController::class, 'showReferenceNumber'])->name('create.reference_no');
    Route::get('client/create', [App\Http\Controllers\Admin\ClientController::class, 'create'])->name('client.create');    
    Route::post('client/create/store', [App\Http\Controllers\Admin\ClientController::class, 'store'])->name('client.store');
    Route::post('client/loan-details', [App\Http\Controllers\Admin\ClientController::class, 'showLoanDetails'])->name('client.loan_details');
    Route::get('client/approve-loan/{id}', [App\Http\Controllers\Admin\ClientController::class, 'approvedLoan'])->name('client.approve_loan');
    Route::post('client/decline-loan/{id}', [App\Http\Controllers\Admin\ClientController::class, 'declineLoan'])->name('client.decline_loan');
    Route::post('client/edit-client', [App\Http\Controllers\Admin\ClientController::class, 'editClient'])->name('client.edit_client');
    Route::post('client/update-client', [App\Http\Controllers\Admin\ClientController::class, 'updateClient'])->name('client.update_client');
    Route::get('client/reset-loan/{id}', [App\Http\Controllers\Admin\ClientController::class, 'renewLoan'])->name('client.reset_loan');
    Route::post('client/create/store-new-loan', [App\Http\Controllers\Admin\ClientController::class, 'storeRenewLoan'])->name('client.renew_store');
    Route::get('client/print-loan-aggreement/{id}', [App\Http\Controllers\Admin\ClientController::class, 'printLoanAgreement'])->name('client.print_loan_agreement');


    Route::get('payments/', [App\Http\Controllers\Admin\PaymentsController::class, 'index'])->name('payments');
    Route::get('payments/lists', [App\Http\Controllers\Admin\PaymentsController::class, 'lists'])->name('payments.lists_details');
    Route::get('payments-history/lists/{id}', [App\Http\Controllers\Admin\PaymentsController::class, 'historyLists'])->name('payments.history_lists');    
    Route::get('payments/client-lists', [App\Http\Controllers\Admin\PaymentsController::class, 'clientLists'])->name('payments.client_lists');
    Route::get('payments/create-payment/{id}', [App\Http\Controllers\Admin\PaymentsController::class, 'create_payment'])->name('payments.create');    
    Route::post('payments/to-pay', [App\Http\Controllers\Admin\PaymentsController::class, 'store_payment'])->name('payments.to_pay');
    Route::get('payments/collateral', [App\Http\Controllers\Admin\PaymentsController::class, 'collateral'])->name('payments.collateral');
    Route::get('payments/show/collateral-reports', [App\Http\Controllers\Admin\PaymentsController::class, 'collateralReports'])->name('payments.collateral_reports');
    Route::get('payments/show/summary', [App\Http\Controllers\Admin\PaymentsController::class, 'paymentSummary'])->name('payments.summary');
    Route::post('payments/edit-payment', [App\Http\Controllers\Admin\PaymentsController::class, 'editPayment'])->name('payments.edit_payment');
    Route::get('client/print-statement-of-account/{id}', [App\Http\Controllers\Admin\PaymentsController::class, 'printStatementOfAccount'])->name('client.print_statement_of_account');

    
    Route::get('slots/', [App\Http\Controllers\Admin\SlotController::class, 'index'])->name('slots');
    Route::get('slots/lists', [App\Http\Controllers\Admin\SlotController::class, 'lists'])->name('slots.lists');
    Route::get('slots/add', [App\Http\Controllers\Admin\SlotController::class, 'addSlot'])->name('slots.add');    
    Route::post('slots/create', [App\Http\Controllers\Admin\SlotController::class, 'create'])->name('slots.create');    
    Route::get('slots/deposit/{id}', [App\Http\Controllers\Admin\SlotController::class, 'deposit'])->name('slots.deposit');
    Route::post('slots/deposit-slip', [App\Http\Controllers\Admin\SlotController::class, 'depositCreate'])->name('slots.deposit_slip');
    Route::get('slots/manage-investor/{id}', [App\Http\Controllers\Admin\SlotController::class, 'manageInvestor'])->name('slots.manage_investor');
    Route::get('slots/view-investors', [App\Http\Controllers\Admin\SlotController::class, 'viewInvestors'])->name('slots.view_investors');
    Route::post('slots/with-sub-receiver', [App\Http\Controllers\Admin\SlotController::class, 'withSubReceiver'])->name('slots.add_sub_receiver');    
    Route::post('slots/update-account', [App\Http\Controllers\Admin\SlotController::class, 'updateAccount'])->name('slots.update_account');
    Route::post('slots/update-sub-receiver', [App\Http\Controllers\Admin\SlotController::class, 'updateSubReceiver'])->name('slots.update_sub_receiver');
    Route::post('slots/update-transfer', [App\Http\Controllers\Admin\SlotController::class, 'updateTransfer'])->name('slots.update_transfer');
    Route::post('slots/update-sub-valid-id', [App\Http\Controllers\Admin\SlotController::class, 'updateSubValidID'])->name('slots.update_sub_valid_id');
    Route::get('slots/upgrade-account/{id}', [App\Http\Controllers\Admin\SlotController::class, 'upgrade_account'])->name('slots.upgrade_account');
    Route::post('slots/upgrade', [App\Http\Controllers\Admin\SlotController::class, 'upgrade'])->name('slots.upgrade');


    Route::get('expenses/', [App\Http\Controllers\Admin\ExpensesController::class, 'index'])->name('expenses');
    Route::get('expenses/show/admin-expenses-lists', [App\Http\Controllers\Admin\ExpensesController::class, 'lists'])->name('expenses.lists_details');
    Route::post('expenses/add', [App\Http\Controllers\Admin\ExpensesController::class, 'add_expense'])->name('expenses.create');
    Route::post('expenses/edit-expenses', [App\Http\Controllers\Admin\ExpensesController::class, 'edit_expenses'])->name('expenses.create');
    Route::post('expenses/update', [App\Http\Controllers\Admin\ExpensesController::class, 'update_expenses'])->name('expenses.update');
    Route::post('expenses/remove', [App\Http\Controllers\Admin\ExpensesController::class, 'remove_expenses'])->name('expenses.remove');
    

    Route::get('reports/', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('loans.reports');
    Route::get('reports/loans-lists', [App\Http\Controllers\Admin\ReportController::class, 'loansReportLists'])->name('loans.loans_lists');
    Route::get('reports/loan-payments/{id}', [App\Http\Controllers\Admin\ReportController::class, 'loanPayments'])->name('loans.loan_payments');
    // Route::get('reports/collaborations', [App\Http\Controllers\Admin\ReportController::class, 'collaborations'])->name('loans.collaborations');
    Route::get('reports/quarterly', [App\Http\Controllers\Admin\ReportController::class, 'quarterly'])->name('loans.quarterly');
    Route::get('reports/quarterly-lists', [App\Http\Controllers\Admin\ReportController::class, 'quarterly_lists'])->name('loans.quarterly_lists');
    Route::get('reports/investors', [App\Http\Controllers\Admin\ReportController::class, 'investors'])->name('loans.investors');
    Route::get('reports/investors-lists', [App\Http\Controllers\Admin\ReportController::class, 'investors_lists'])->name('loans.investors-lists');


    Route::get('system-management/', [App\Http\Controllers\Admin\SystemManagementController::class, 'index'])->name('system_management');
    Route::get('system-management/lists', [App\Http\Controllers\Admin\SystemManagementController::class, 'lists'])->name('system_management.lists');
    Route::post('system-management/add-capital', [App\Http\Controllers\Admin\SystemManagementController::class, 'addCapital'])->name('system_management.add_capital');
    Route::get('system-management/capital-lists', [App\Http\Controllers\Admin\SystemManagementController::class, 'capitalLists'])->name('system_management.lists');
});

Route::group(['prefix'=>'accounting', 'as'=>'accounting.', 'namespace'=>'Accounting', 'middleware'=>['App\Http\Middleware\Accounting','auth']], function(){

    Route::get('/', [App\Http\Controllers\RouteController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [App\Http\Controllers\Accounting\DashboardController::class, 'index'])->name('dashboard');


    Route::get('client/', [App\Http\Controllers\Accounting\ClientController::class, 'index'])->name('clients');
    Route::get('client/lists', [App\Http\Controllers\Accounting\ClientController::class, 'lists'])->name('client.lists-of-details');
    Route::get('client/{id}', [App\Http\Controllers\Accounting\ClientController::class, 'showReferenceNumber'])->name('create.reference_no');    
    Route::get('client/create', [App\Http\Controllers\Accounting\ClientController::class, 'create'])->name('create.client');
    Route::post('client/create/store', [App\Http\Controllers\Accounting\ClientController::class, 'store'])->name('client.store');
    Route::post('client/loan-details', [App\Http\Controllers\Accounting\ClientController::class, 'showLoanDetails'])->name('client.loan_details');
    Route::get('client/reset-loan/{id}', [App\Http\Controllers\Accounting\ClientController::class, 'renewLoan'])->name('client.reset_loan');
    Route::post('client/create/store-new-loan', [App\Http\Controllers\Accounting\ClientController::class, 'storeRenewLoan'])->name('client.renew_store');
    Route::get('client/print-loan-aggreement/{id}', [App\Http\Controllers\Accounting\ClientController::class, 'printLoanAgreement'])->name('client.print_loan_agreement');

    
    Route::get('payments/', [App\Http\Controllers\Accounting\PaymentsController::class, 'index'])->name('payments');
    Route::get('payments/lists', [App\Http\Controllers\Accounting\PaymentsController::class, 'lists'])->name('payments.lists_details');
    Route::get('payments-history/lists/{id}', [App\Http\Controllers\Accounting\PaymentsController::class, 'historyLists'])->name('payments.history_lists');    
    Route::get('payments/client-lists', [App\Http\Controllers\Accounting\PaymentsController::class, 'clientLists'])->name('payments.client_lists');
    Route::get('payments/create-payment/{id}', [App\Http\Controllers\Accounting\PaymentsController::class, 'create_payment'])->name('payments.create');    
    Route::post('payments/to-pay', [App\Http\Controllers\Accounting\PaymentsController::class, 'store_payment'])->name('payments.to_pay');
    Route::get('payments/collateral', [App\Http\Controllers\Accounting\PaymentsController::class, 'collateral'])->name('payments.collateral');
    Route::get('payments/show/collateral-reports', [App\Http\Controllers\Accounting\PaymentsController::class, 'collateralReports'])->name('payments.collateral_reports');
    Route::get('payments/show/summary', [App\Http\Controllers\Accounting\PaymentsController::class, 'paymentSummary'])->name('payments.summary');
    Route::post('payments/edit-payment', [App\Http\Controllers\Accounting\PaymentsController::class, 'editPayment'])->name('payments.edit_payment');
    Route::get('client/print-statement-of-account/{id}', [App\Http\Controllers\Accounting\PaymentsController::class, 'printStatementOfAccount'])->name('client.print_statement_of_account');


    Route::get('expenses/', [App\Http\Controllers\Accounting\ExpensesController::class, 'index'])->name('expenses');
    Route::get('expenses/show/accounting-expenses-lists', [App\Http\Controllers\Accounting\ExpensesController::class, 'lists'])->name('expenses.lists_details');
    Route::post('expenses/add', [App\Http\Controllers\Accounting\ExpensesController::class, 'add_expense'])->name('expenses.create');
    Route::post('expenses/edit-expenses', [App\Http\Controllers\Accounting\ExpensesController::class, 'edit_expenses'])->name('expenses.create');
    Route::post('expenses/update', [App\Http\Controllers\Accounting\ExpensesController::class, 'update_expenses'])->name('expenses.update');
    Route::post('expenses/remove', [App\Http\Controllers\Accounting\ExpensesController::class, 'remove_expenses'])->name('expenses.remove');


    Route::get('reports/', [App\Http\Controllers\Accounting\ReportController::class, 'index'])->name('loans.reports');
    Route::get('reports/loans-lists', [App\Http\Controllers\Accounting\ReportController::class, 'loansReportLists'])->name('loans.loans_lists');
    Route::get('reports/loan-payments/{id}', [App\Http\Controllers\Accounting\ReportController::class, 'loanPayments'])->name('loans.loan_payments');
    Route::get('report/collaborations', [App\Http\Controllers\Accounting\ReportController::class, 'collaborations'])->name('loans.collaborations');
    Route::get('reports/quarterly', [App\Http\Controllers\Accounting\ReportController::class, 'quarterly'])->name('loans.quarterly');
    Route::get('reports/quarterly-lists', [App\Http\Controllers\Accounting\ReportController::class, 'quarterly_lists'])->name('loans.quarterly_lists');
    


    Route::get('system-management/', [App\Http\Controllers\Accounting\SystemManagementController::class, 'index'])->name('system_management');

});

Route::group(['prefix'=>'investor', 'as'=>'investor.', 'namespace'=>'Investor', 'middleware'=>['App\Http\Middleware\Investor','auth']], function(){

    Route::get('/', [App\Http\Controllers\RouteController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [App\Http\Controllers\Investor\DashboardController::class, 'index'])->name('dashboard');
    

    Route::get('slots/', [App\Http\Controllers\Investor\SlotController::class, 'index'])->name('slots');
    Route::get('slots/lists', [App\Http\Controllers\Investor\SlotController::class, 'lists'])->name('slots.lists');


    Route::get('investments/', [App\Http\Controllers\Investor\InvestmentController::class, 'index'])->name('investments');
    Route::get('investments/lists', [App\Http\Controllers\Investor\InvestmentController::class, 'lists'])->name('investments.lists');
    Route::post('investments/view-invest', [App\Http\Controllers\Investor\InvestmentController::class, 'viewInvest'])->name('investments.invest');
    Route::post('investments/cashout', [App\Http\Controllers\Investor\InvestmentController::class, 'cashout'])->name('investments.cashout');
    Route::post('investments/view-cashout', [App\Http\Controllers\Investor\InvestmentController::class, 'viewCashout'])->name('investments.view_cashout');
    Route::post('investments/claim-cashout', [App\Http\Controllers\Investor\InvestmentController::class, 'claimCashout'])->name('investments.claim_cashout');
    Route::get('investments/e-wallet', [App\Http\Controllers\Investor\InvestmentController::class, 'eWallet'])->name('investments.e_wallet');

    
    Route::get('email/', [App\Http\Controllers\Investor\InvestmentController::class, 'indexemail'])->name('email');

});