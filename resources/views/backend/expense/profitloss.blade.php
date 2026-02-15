@extends('backend.layouts.master')
@section('title','Profit Loss')
@section('content')
<div id="content" class="content">
    <div class="row">
        <div class="col-12">
            <div class="panel panel-default">
                <div class="panel-heading justify-content-between">
                    <h4>Profit Loss</h4>
                </div>
                <div class="panel-body table-responsive">
                    @if (\Session::has('success'))
                    <div class="alert alert-success">
                        {!! \Session::get('success') !!}
                    </div>
                    @endif
                    <table id="example" class="table table-striped table-bordered table-td-valign-middle w-100 example">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th class="text-nowrap">Product Name</th>
                                <th class="text-nowrap">Incoming Total</th>
                                <th class="text-nowrap">Outgoing Total</th>
                                <th class="text-nowrap">Profit</th>
                                <th class="text-nowrap">Loss</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($profitloss as $row)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td class="text-nowrap">{{$row->product_name}}</td>
                                <td class="text-nowrap">{{$row->total_purchase ?? 0}}</td>
                                <td class="text-nowrap">{{$row->total_sold ?? 0}}</td>
                                <td class="text-nowrap">{{$row->profits ?? 0}}</td>
                                <td class="text-nowrap">{{$row->losses ?? 0}}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan='6'><center>No Data!</center></td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<link href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css" rel="stylesheet" />
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js" defer></script>
<script>
$(document).ready(function() {
    $('.example').DataTable();
});
</script>
@endsection