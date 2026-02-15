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

// Route::get('/', function () {
//     return view('home');

Route::post('users', [App\Http\Controllers\DashboardPagesController::class, 'update'])->name('application.update');
Route::get('changed-data', [App\Http\Controllers\DashboardPagesController::class, 'changedData']);
Route::post('deleted-data', [App\Http\Controllers\DashboardPagesController::class, 'deletedData']);

Route::get('application-form', [App\Http\Controllers\PageController::class, 'application_form'])->name('application.form');
Route::post('application-store', [App\Http\Controllers\PageController::class, 'application_store'])->name('application.from.store');

Route::get('birth', [App\Http\Controllers\PageController::class, 'birth'])->name('birth');
Route::get('death', [App\Http\Controllers\PageController::class, 'death'])->name('death');
Route::get('number', [App\Http\Controllers\PageController::class, 'number'])->name('number');
Route::get('admit', [App\Http\Controllers\PageController::class, 'admit'])->name('admit');
Route::get('certificate', [App\Http\Controllers\PageController::class, 'certificate'])->name('certificate');
Route::get('registration', [App\Http\Controllers\PageController::class, 'registration'])->name('registration');
Route::get('status', [App\Http\Controllers\PageController::class, 'status'])->name('statuse');
Route::get('reset', [App\Http\Controllers\PageController::class, 'reset'])->name('reset');
Route::get('complain', [App\Http\Controllers\PageController::class, 'complain'])->name('complain');
Route::post('check/status', [App\Http\Controllers\PageController::class, 'check_status'])->name('check.status');

Auth::routes();
Route::group(['middleware' => 'auth'], function()
{
    Route::get('profile', [App\Http\Controllers\PageController::class, 'profile'])->name('profile');
    Route::post('user/update', [App\Http\Controllers\PageController::class, 'userUpddate'])->name('user.upddate');
    Route::post('astatus/change', [App\Http\Controllers\PageController::class, 'astatuschange'])->name('astatus.change');
    Route::post('adm/change', [App\Http\Controllers\PageController::class, 'admchange'])->name('adm.change');
    Route::get('applications', [App\Http\Controllers\PageController::class, 'applications'])->name('applications');
    Route::get('user/application/{id}', [App\Http\Controllers\PageController::class, 'invoice'])->name('user.invoice');
    Route::get('user/applicationdetails/{id}', [App\Http\Controllers\PageController::class, 'invoicedetails'])->name('user.invoicedetails');
});
Route::group(['middleware' => 'admin'], function()
{   
    Route::get('/', [App\Http\Controllers\DashboardPagesController::class, 'index'])->name('home');
    Route::get('home', [App\Http\Controllers\DashboardPagesController::class, 'index'])->name('home');
    Route::get('users', [App\Http\Controllers\DashboardPagesController::class, 'users'])->name('users');
    Route::get('products', [App\Http\Controllers\ProductController::class, 'index'])->name('products');
    Route::get('productlist', [App\Http\Controllers\ProductController::class, 'list'])->name('products.index');
    Route::get('product/new', [App\Http\Controllers\ProductController::class, 'newProduct'])->name('product.new');
    Route::post('product/new', [App\Http\Controllers\ProductController::class, 'storeProduct'])->name('product.store');
    Route::get('product/delete', [App\Http\Controllers\ProductController::class, 'deleteProduct'])->name('product.delete');

    Route::get('incoming', [App\Http\Controllers\IncomingController::class, 'index'])->name('incoming');
    Route::get('incominglist', [App\Http\Controllers\IncomingController::class, 'list'])->name('incomings.index');
    Route::get('incoming/new', [App\Http\Controllers\IncomingController::class, 'newIncoming'])->name('incoming.new');
    Route::post('incoming/new', [App\Http\Controllers\IncomingController::class, 'storeIncoming'])->name('incoming.store');
    Route::get('autocomplete-search', [App\Http\Controllers\IncomingController::class, 'autocompleteSearch'])->name('autocompleteSearch');
    Route::get('incoming/delete', [App\Http\Controllers\IncomingController::class, 'deleteIncoming'])->name('incoming.delete');
    Route::post('incoming-summary', [App\Http\Controllers\IncomingController::class, 'incomingSummary'])->name('incoming.summary');

    Route::get('outgoing', [App\Http\Controllers\OutgoingController::class, 'index'])->name('outgoing');
    Route::get('outgoing/new', [App\Http\Controllers\OutgoingController::class, 'newOutgoing'])->name('outgoing.new');
    Route::post('outgoing/new', [App\Http\Controllers\OutgoingController::class, 'storeOutgoing'])->name('outgoing.store');
    Route::get('outgoinglist', [App\Http\Controllers\OutgoingController::class, 'list'])->name('outgoings.index');
    Route::get('outgoing/delete', [App\Http\Controllers\OutgoingController::class, 'deleteOutgoing'])->name('outgoing.delete');
    Route::post('outgoing-summary', [App\Http\Controllers\OutgoingController::class, 'outgoingSummary'])->name('outgoing.summary');

    Route::get('expense', [App\Http\Controllers\ExpenseController::class, 'index'])->name('expense');
    Route::get('expense/new', [App\Http\Controllers\ExpenseController::class, 'newExpense'])->name('expense.new');
    Route::post('expense/new', [App\Http\Controllers\ExpenseController::class, 'storeExpense'])->name('expense.store');
    Route::get('expenselist', [App\Http\Controllers\ExpenseController::class, 'list'])->name('expense.index');
    Route::get('expense/delete', [App\Http\Controllers\ExpenseController::class, 'deleteExpense'])->name('expense.delete');
    Route::get('balance_quantity/{id}', [App\Http\Controllers\ExpenseController::class, 'balanceQuantity'])->name('balance.quantity');
    Route::post('expense-summary', [App\Http\Controllers\ExpenseController::class, 'expenseSummary'])->name('expense.summary');
    

    Route::get('profitloss', [App\Http\Controllers\ExpenseController::class, 'profitloss'])->name('profitloss');
    Route::post('profit-summary', [App\Http\Controllers\ExpenseController::class, 'profitSummary'])->name('profit.summary');


    Route::get('admin/applications', [App\Http\Controllers\DashboardPagesController::class, 'applications'])->name('admin.applications');
    Route::get('admin/application/{id}', [App\Http\Controllers\DashboardPagesController::class, 'application'])->name('admin.application');
    Route::get('admin/applicationd/{id}', [App\Http\Controllers\DashboardPagesController::class, 'invoice'])->name('admin.invoice');
});