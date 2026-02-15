@extends('backend.layouts.master')
@section('title','Outgoing List')
@section('content')
@php 
    $selectedItems = request()->get('productName');
@endphp
<div id="content" class="content">
    <div class="row">
        <div class="col-12">
            <div class="panel panel-default">
                <div class="panel-heading justify-content-between">
                    <h4>Outgoing list</h4>
                    <div class="btn-group">
                        <a href="javascript:;" class="btn btn-success" id="filtercon">Filter</a>
                        <a href="{{url('outgoing/new')}}" class="btn btn-primary">Add new</a>
                    </div>
                </div>
                <div class="row px-4 py-2 filtersec" style="display:none;">
                    <form class="row justify-content-between w-100 ">
                        <div class="form-group col-md-3">
                            <label for="startDate">Selling date from</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        <i class="fa fa-calendar"></i>
                                    </span>
                                </div>
                                <input type="text" id="startDate" name="startDate" autocomplete="off"
                                    class="form-control" placeholder="Start date">
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="endDate">Selling date to</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        <i class="fa fa-calendar"></i>
                                    </span>
                                </div>
                                <input type="text" id="endDate" name="endDate" class="form-control"
                                    placeholder="End date" autocomplete="off">
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="product_name">Product Name</label>
                            <select name="productName[]" class="form-control product_name selectpicker" multiple
                                data-live-search="true">
                                <option value="" disabled>Select Product</option>
                                @foreach(@$products as $row)
                                <option value="{{$row->id}}"
                                    <?php if($selectedItems && in_array( $row->id, $selectedItems )){?>
                                    selected="selected" <?php } ?>>{{$row->product_name}}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <div class="btn-group col-md-3 text-center mt-3">
                                <br />
                                <button id="filterBtn" type="submit"
                                    class="btn btn-success ml-2 filterBtn btn-sm mt-2">Submit</button>
                                <a href="{{url('incoming')}}"
                                    class="btn btn-danger ml-2 filterBtn btn-sm mt-2">Clear</a>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="panel-body table-responsive">
                    @if (\Session::has('success'))
                        <div class="alert alert-success">
                            {!! \Session::get('success') !!}
                        </div>
                    @endif
                    @if (\Session::has('warning'))
                        <div class="alert alert-warning">
                            {!! \Session::get('warning') !!}
                        </div>
                    @endif
                    <table id="example" class="table table-striped table-bordered table-td-valign-middle w-100 example">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th class="text-nowrap">Product Name</th>
                                <th class="text-nowrap">Price</th>
                                <th class="text-nowrap">Quantity</th>
                                <th class="text-nowrap">Total</th>
                                <th class="text-nowrap">Selling Date</th>
                                <th class="text-nowrap">Action </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($outgoings as $row)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td class="text-nowrap">{{@$row->product_name}}</td>
                                <td class="text-nowrap">{{@$row->selling_price}}</td>
                                <td class="text-nowrap">{{@$row->selling_quantity}}</td>
                                <td class="text-nowrap">{{@$row->selling_total_taka}}</td>
                                <td class="text-nowrap">{{date('d-m-Y',strtotime($row->selling_date))}}</td>
                                <td class="text-nowrap">
                                    <a href="#" class="btn btn-xs btn-primary editdata" data-rowid="{{$row->id}}">Edit</a>
                                    <button data-rowid="{{$row->id}}" class="btn btn-xs btn-danger deletedata">Delete</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<link href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css" rel="stylesheet" />
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js" defer></script>
<script>
    $(document).ready(function() {
        var table = $('.example').DataTable(
            // {
            //     processing: true,
            //     serverSide: true,
            //     ajax: "{{ route('outgoings.index') }}",
            //     columns: [
            //         {
            //             "data": 'DT_RowIndex',
            //             orderable: false, 
            //             searchable: false
            //         },
            //         {data: 'product_name', name: 'product_name'},
            //         {data: 'selling_total_taka', name: 'selling_total_taka'},
            //         {data: 'selling_price', name: 'selling_price'},
            //         {data: 'selling_quantity', name: 'selling_quantity'},
            //         {data: 'postingdate', name: 'postingdate'},
            //         {data: 'action', name: 'action', orderable: false, searchable: false},
            //     ]
            // }
        );
        $(document.body).on('click', '.editdata', function() {
            var id = $(this).data('rowid');
            if(id > 0 && confirm("Sure to edit?")){
                window.location.href = "{{url('outgoing/new')}}?id=" + id;
            }
            else{
                return false;
            }
        });
        $(document.body).on('click', '.deletedata', function() {
            var id = $(this).data('rowid');
            if(id > 0 && confirm("Sure to delete?")){
                window.location.href = "{{url('outgoing/delete')}}?id=" + id;
            }
            else{
                return false;
            }
        });
        $(document.body).on('click', '#filtercon', function() {
            $('.filtersec').toggle();
        });
    });
</script>
@endsection