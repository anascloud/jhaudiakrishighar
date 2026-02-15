<?php

namespace App\Http\Controllers;

use DB;
use Carbon\Carbon;
use DataTables;
use App\Models\Application;
use Illuminate\Http\Request;

class IncomingController extends Controller
{
    public function index(Request $request)
    {
        $data['products'] = Application::where('status', 'Active')->orderBy('id', 'ASC')->get();

        $query = DB::table('incoming')
            ->leftJoin('applications', 'incoming.product_id', 'applications.id')
            ->select('applications.product_name', 'incoming.*', DB::raw("DATE_FORMAT(incoming.purchase_date, '%d-%M-%Y') as postingdate"))
            ->where('incoming.status', 'Active');
        if ($request->productName && $request->productName > 0) {
            $query = $query->whereIn('incoming.product_id', $request->productName);
        }
        $data['incomings'] = $query->get();
        return view('backend.incoming.index', $data);
    }
    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('incoming')
                ->leftJoin('applications', 'incoming.product_id', 'applications.id')
                ->select('applications.product_name', 'incoming.*', DB::raw("DATE_FORMAT(incoming.purchase_date, '%d-%M-%Y') as postingdate"))
                ->where('incoming.status', 'Active');


            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $html = '<a href="#" class="btn btn-xs btn-primary editdata" data-rowid="' . $row->id . '">Edit</a> ';
                    $html .= '<button data-rowid="' . $row->id . '" class="btn btn-xs btn-danger deletedata">Delete</button>';
                    return $html;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('users');
    }
    public function newIncoming(Request $request)
    {
        $data['job'] = DB::table('incoming')
            ->leftJoin('applications', 'incoming.product_id', 'applications.id')
            ->select('incoming.*', 'applications.product_name')
            ->where('incoming.id', $request->id)->first();
        return view('backend.incoming.create', $data);
    }
    public function storeIncoming(Request $request)
    {
        // return $request->all();
        //check if product exists
        $pdata = DB::table('applications')->where('id', $request->product_id)->where('product_name', $request->product_name)->first();
        if (!$pdata) {
            return redirect()->back()->with('warning', 'Product not found!');
        }
        $data['product_id'] = $request->product_id;
        $data['incoming_price'] = $request->price;
        $data['incoming_quantity'] = $request->quantity;
        $data['total_purchase'] = $request->price * $request->quantity;
        $data['created_by'] = auth()->user()->id;
        $data['purchase_date'] = date("Y-m-d", strtotime($request->purchase_date));
        $data['created_at'] = Carbon::now();
        $job = DB::table('incoming')->find($request->id);
        if ($job) {
            DB::table('incoming')->where('id', $request->id)->update($data);
            return redirect()->route('incoming')->with('success', 'Incoming updated successfully!');
        } else {
            DB::table('incoming')->insert($data);
            return redirect()->route('incoming')->with('success', 'Incoming added successfully!');
        }
    }
    public function autocompleteSearch(Request $request)
    {
        $data = Application::select("product_name as value", "id")
            ->where('product_name', 'LIKE', '%' . $request->get('term') . '%')
            ->get();

        return response()->json($data);
    }
    public function deleteIncoming(Request $request)
    {
        // return $request->all();
        $data['updated_by'] = auth()->user()->id;
        $data['status'] = 'Inactive';
        $job = DB::table('incoming')->find($request->id);
        if ($job) {
            DB::table('incoming')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Incoming deleted successfully!');
        }
    }
    public function incomingSummary(Request $request)
    {   
        $incoming_from = $request->input('incoming_from');
        $incoming_to = $request->input('incoming_to');

        $query = DB::table('incoming');

        if (!empty($incoming_from)) {
            $query->where('purchase_date', '>=', $incoming_from);
        }

        if (!empty($incoming_to)) {
            $query->where('purchase_date', '<=', $incoming_to);
        }

        $data['total_incoming'] = $query->sum('total_purchase');

        return response()->json($data);
    }
}