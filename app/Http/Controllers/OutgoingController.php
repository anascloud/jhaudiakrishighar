<?php

namespace App\Http\Controllers;

use DB;
use Carbon\Carbon;
use DataTables;
use App\Models\Application;
use Illuminate\Http\Request;

class OutgoingController extends Controller
{
    public function index(Request $request)
    {   
        $data['products'] = Application::where('status', 'Active')->orderBy('id', 'ASC')->get();

        $query = DB::table('outgoing')
        ->leftJoin('applications', 'outgoing.product_id', 'applications.id')
        ->select('applications.product_name','outgoing.*', DB::raw("DATE_FORMAT(outgoing.selling_date, '%d-%M-%Y') as postingdate"))
        ->where('outgoing.status', 'Active');

        if($request->productName && $request->productName > 0){
            $query = $query->whereIn('outgoing.product_id', $request->productName);
        }

        $data['outgoings'] = $query->get();

        return view('backend.outgoing.index', $data);
    }
    public function newOutgoing(Request $request)
    {   
        $data['job'] = DB::table('outgoing')
        ->leftJoin('applications', 'outgoing.product_id', 'applications.id')
        ->select('outgoing.*','applications.product_name')
        ->where('outgoing.id', $request->id)->first();
        return view('backend.outgoing.create', $data);
    }
    public function storeOutgoing(Request $request)
    {   
        // return $request->all();
        //check if product exists
        $pdata = DB::table('applications')->where('id', $request->product_id)->where('product_name', $request->product_name)->first();
        if (!$pdata) {
            return redirect()->back()->with('warning', 'Product not found!');
        }
        if($request->quantity > $request->balance_quantity){
            return redirect()->back()->with('warning', 'Out of Stock!');
        }
        $data['product_id'] = $request->product_id;
        $data['selling_total_taka'] = $request->total_taka;
        $data['selling_price'] = $request->price;
        $data['selling_quantity'] = $request->quantity;
        $data['profit'] = $request->profit;
        $data['loss'] = $request->loss;
        $data['created_by'] = auth()->user()->id;
        $data['selling_date'] = date("Y-m-d", strtotime($request->selling_date));
        $data['created_at'] = Carbon::now();
        $job = DB::table('outgoing')->find($request->id);
        if($job){
            DB::table('outgoing')->where('id', $request->id)->update($data);
            return redirect()->route('outgoing')->with('success', 'Outgoing updated successfully!');
        }else{
            DB::table('outgoing')->insert($data);
            return redirect()->route('outgoing')->with('success', 'Outgoing added successfully!');
        }
    }
    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('outgoing')
                    ->leftJoin('applications', 'outgoing.product_id', 'applications.id')
                    ->select('outgoing.*','applications.product_name', DB::raw("DATE_FORMAT(outgoing.selling_date, '%d-%M-%Y') as postingdate"))
                    ->where('outgoing.status', 'Active');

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
    public function deleteOutgoing(Request $request)
    {   
        // return $request->all();
        $data['updated_by'] = auth()->user()->id;
        $data['status'] = 'Inactive';
        $job = DB::table('outgoing')->find($request->id);
        if($job){
            DB::table('outgoing')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Outgoing deleted successfully!');
        }
    }
    public function outgoingSummary(Request $request)
    {   
        $outgoing_from = $request->input('outgoing_from');
        $outgoing_to = $request->input('outgoing_to');

        $query = DB::table('outgoing');

        if (!empty($outgoing_from)) {
            $query->where('selling_date', '>=', $outgoing_from);
        }

        if (!empty($outgoing_to)) {
            $query->where('selling_date', '<=', $outgoing_to);
        }

        $data['total_outgoing'] = $query->sum('selling_total_taka');

        return response()->json($data);
    }
}
