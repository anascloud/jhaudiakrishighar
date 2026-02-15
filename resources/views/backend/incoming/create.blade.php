@extends('backend.layouts.master')
@section('title','Add new')
@section('content')
<div id="content" class="content">
    <div class="row">
        <div class="col-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                        Add new
                    </h4>
                    <div class="panel-heading-btn">
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default"
                            data-click="panel-expand"><i class="fa fa-expand"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success"
                            data-click="panel-reload"><i class="fa fa-redo"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning"
                            data-click="panel-collapse"><i class="fa fa-minus"></i></a>
                    </div>
                </div>
                <form action="{{url('incoming/new')}}" method="post">
                    @csrf
                    <div class="panel-body">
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
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Purchase Date <span class="text-danger">*</span></label>
                                    <input type="text" name="purchase_date" class="form-control datepicker"
                                        autocomplete="off" required @if(@$job->purchase_date != null &&
                                    @$job->purchase_date != "1970-01-01")
                                    value="<?php echo date('d-m-Y', strtotime(@$job->purchase_date)); ?>"
                                    @endif
                                    >
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Product Name <span class="text-danger">*</span></label>
                                    <input type="hidden" name="id" value="{{@$job->id}}">
                                    <input type="hidden" id="product_id" name="product_id" value="{{@$job->product_id}}"
                                        autocomplete="off">
                                    <input type="text" id="product" class="form-control" name="product_name"
                                        value="{{@$job->product_name}}" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Unit Price <span class="text-danger">*</span></label>
                                    <input type="number" name="price" id="price" placeholder="Enter price"
                                        class="form-control" value="{{@$job->incoming_price}}" step="any" autocomplete="off"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Quantity <span class="text-danger">*</span></label>
                                    <input type="number" name="quantity" id="quantity" placeholder="Enter quantity"
                                        value="{{@$job->incoming_quantity}}" class="form-control" step="any" autocomplete="off"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Total Taka <span class="text-danger">*</span></label>
                                    <input type="number" name="total_taka" id="total_taka" class="form-control"
                                        value="{{@$job->selling_total_taka}}" step="any" autocomplete="off" required readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <div class="text-right">
                            <a href="{{url('incoming')}}" class="btn btn-primary">Back to list</a>
                            <button type="submit" class="btn btn-success">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
<script>
$(document).ready(function() {
    $(".datepicker").datepicker({
        dateFormat: "dd-mm-yy"
    });
    $("#product").autocomplete({
        source: "{{ url('autocomplete-search') }}",
        minLength: 1,
        select: function(event, ui) {
            $("#product_id").val(ui.item.id);
        }
    });
    $("#price, #quantity").keyup(function() {
        evaluateTotal();
    });

    function evaluateTotal() {
        var a = $("#price").val();
        var b = $("#quantity").val();
        var c = a * b;
        if (c > 0) {
            $("#total_taka").val(c);
        } else {
            $("#total_taka").val(0);
        }
    }
});
</script>
@endsection