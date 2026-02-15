<?php

namespace App\Http\Controllers;

use DB;
use Carbon\Carbon;
use DataTables;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {   
        return view('backend.expense.index');
    }
    public function newExpense(Request $request)
    {   
        $data['job'] = DB::table('expense')
        ->select('*')
        ->where('id', $request->id)->first();
        return view('backend.expense.create', $data);
    }
    public function storeExpense(Request $request)
    {   
        // return $request->all();
        $data['expense_type'] = $request->expense_type;
        $data['expense_amount'] = $request->expense_amount;
        $data['created_by'] = auth()->user()->id;
        $data['expense_date'] = date("Y-m-d", strtotime($request->expense_date));
        $data['created_at'] = Carbon::now();
        $job = DB::table('expense')->find($request->id);
        if($job){
            DB::table('expense')->where('id', $request->id)->update($data);
            return redirect()->route('expense')->with('success', 'Expense updated successfully!');
        }else{
            DB::table('expense')->insert($data);
            return redirect()->route('expense')->with('success', 'Expense added successfully!');
        }
    }
    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('expense')
                    ->select('*', DB::raw("DATE_FORMAT(expense_date, '%d-%M-%Y') as postingdate"))
                    ->where('status', 'Active');

            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($row) {
                        $html = '<a href="#" class="btn btn-xs btn-primary editdata" data-rowid="'.$row->id.'">Edit</a> ';
                        $html .= '<button data-rowid="'.$row->id.'" class="btn btn-xs btn-danger deletedata">Delete</button>';
                        return $html;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
        
        return view('users');
    }
    public function deleteExpense(Request $request)
    {   
        // return $request->all();
        $data['updated_by'] = auth()->user()->id;
        $data['status'] = 'Inactive';
        $job = DB::table('expense')->find($request->id);
        if($job){
            DB::table('expense')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Expense deleted successfully!');
        }
    }
    public function profitloss(Request $request)
    {   
        $data['profitloss'] = DB::table('applications')
        ->joinSub('select product_id, SUM(incoming.total_purchase) total from incoming group by product_id', 'incoming', 'applications.id', '=', 'incoming.product_id', 'left')
        ->joinSub('select product_id, SUM(outgoing.selling_total_taka) totals, SUM(outgoing.profit) profits, SUM(outgoing.loss) losses from outgoing group by product_id', 'outgoing', 'applications.id', '=', 'outgoing.product_id', 'left')
        ->select('applications.product_name', 'incoming.total as total_purchase', 'outgoing.totals as total_sold', 'outgoing.profits', 'outgoing.losses')
        ->where('incoming.total', '>', 0)
        ->get();
        // return $data['profitloss'];
        return view('backend.expense.profitloss', $data);
    }
    public function balanceQuantity(Request $request, $pid)
    {   
        $incoming_quantity_total = DB::table('incoming')
                                    ->select('incoming_quantity')
                                    ->where('product_id', $pid)
                                    ->pluck('incoming_quantity')
                                    ->sum();
        $outgoing_quantity_total = DB::table('outgoing')
                                    ->select('selling_quantity')
                                    ->where('product_id', $pid)
                                    ->pluck('selling_quantity')
                                    ->sum();
        $incoming_price = DB::table('incoming')
                                    ->select('incoming_price')
                                    ->where('product_id', $pid)
                                    ->pluck('incoming_price')
                                    ->first();
        return response()->json([
            'balance_quantity' => $incoming_quantity_total - $outgoing_quantity_total,
            'incoming_price' => $incoming_price 
        ]);
    }
    public function expenseSummary(Request $request)
    {   
        $expense_from = $request->input('expense_from');
        $expense_to = $request->input('expense_to');

        $query = DB::table('expense');

        if (!empty($expense_from)) {
            $query->where('expense_date', '>=', $expense_from);
        }

        if (!empty($expense_to)) {
            $query->where('expense_date', '<=', $expense_to);
        }

        $data['total_expense'] = $query->sum('expense_amount');

        return response()->json($data);
    }
    public function profitSummary(Request $request)
    {   
        $profit_from = $request->input('profit_from');
        $profit_to = $request->input('profit_to');

        $incomingQuery = DB::table('incoming');
        if (!empty($profit_from)) {
            $incomingQuery->where('purchase_date', '>=', $profit_from);
        }
        if (!empty($profit_to)) {
            $incomingQuery->where('purchase_date', '<=', $profit_to);
        }
        $total_incoming = $incomingQuery->sum('total_purchase');
        
        $outgoingQuery = DB::table('outgoing');
        if (!empty($profit_from)) {
            $outgoingQuery->where('selling_date', '>=', $profit_from);
        }
        if (!empty($profit_to)) {
            $outgoingQuery->where('selling_date', '<=', $profit_to);
        }
        $total_outgoing = $outgoingQuery->sum('selling_total_taka');
        
        $expenseQuery = DB::table('expense');
        if (!empty($profit_from)) {
            $expenseQuery->where('expense_date', '>=', $profit_from);
        }
        if (!empty($profit_to)) {
            $expenseQuery->where('expense_date', '<=', $profit_to);
        }
        $total_expense = $expenseQuery->sum('expense_amount');


        $data['total_profit'] = ($total_incoming - $total_outgoing) - $total_expense;

        return response()->json($data);
    }
}
