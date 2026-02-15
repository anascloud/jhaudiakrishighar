<?php

namespace App\Http\Controllers;

use DB;
use Carbon\Carbon;
use DataTables;
use App\Models\Application;
use Illuminate\Http\Request;

class ProductController extends Controller
{   
    public function index()
    {   
        $data['products'] = Application::where('status', 'Active')->orderBy('id', 'ASC')->get();
        return view('backend.products.index', $data);
    }
    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = Application::select('id','product_name','category')->where('status', 'Active');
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
    public function newProduct(Request $request)
    {   
        $data['job'] = DB::table('applications')->find($request->id);
        return view('backend.products.create', $data);
    }
    public function storeProduct(Request $request)
    {   
        // return $request->all();
        $data['product_name'] = $request->name;
        $data['category'] = $request->category;
        $data['created_by'] = auth()->user()->id;
        $data['created_at'] = Carbon::now();
        $job = DB::table('applications')->find($request->id);
        if($job){
            DB::table('applications')->where('id', $request->id)->update($data);
            return redirect()->route('products')->with('success', 'Product updated successfully!');
        }else{
            DB::table('applications')->insert($data);
            return redirect()->route('products')->with('success', 'Product added successfully!');
        }
    }
    public function deleteProduct(Request $request)
    {   
        // return $request->all();
        $data['updated_by'] = auth()->user()->id;
        $data['status'] = 'Inactive';
        $job = DB::table('applications')->find($request->id);
        if($job){
            DB::table('applications')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Product deleted successfully!');
        }
    }
}
