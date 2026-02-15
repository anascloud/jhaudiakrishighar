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
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
                    </div>
                </div>
                <form action="{{url('outgoing/new')}}" method="post">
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
                                    <label for="">Selling Date <span class="text-danger">*</span></label>
                                    <input type="text" name="selling_date" class="form-control datepicker" autocomplete="off" required
                                    @if(@$job->selling_date != null && @$job->selling_date != "1970-01-01")
                                        value="<?php echo date('d-m-Y',strtotime(@$job->selling_date)); ?>"
                                    @endif
                                    >
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Product Name <span class="text-danger">*</span></label>
                                    <input type="hidden" name="id" value="{{@$job->id}}">
                                    <input type="hidden" id="product_id" name="product_id" class="form-control" value="{{@$job->product_id}}" autocomplete="off" required>
                                    <input type="text" id="product" name="product_name" class="form-control" value="{{@$job->product_name}}" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Unit Price <span class="text-danger">*</span></label>
                                    <input type="number" name="price" id="price" placeholder="Enter price" class="form-control" value="{{@$job->selling_price}}" step="any" autocomplete="off" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Quantity <span class="text-danger">*</span></label>
                                    <input type="number" name="quantity" id="quantity" placeholder="Enter quantity" value="{{@$job->selling_quantity}}" class="form-control" step="any" autocomplete="off" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Total <span class="text-danger">*</span></label>
                                    <input type="number" name="total_taka" id="total_taka" class="form-control" value="{{@$job->selling_total_taka}}" step="any" autocomplete="off" required readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Balance Quantity <span class="text-danger">*</span></label>
                                    <input type="number" name="balance_quantity" id="balance_quantity" value="{{@$job->balance_quantity}}" class="form-control" autocomplete="off" required readonly>
                                    <input type="hidden" name="incoming_price" id="incoming_price" value="{{@$job->incoming_price}}" class="form-control" autocomplete="off" required readonly>
                                    <input type="hidden" name="profit" id="profit" value="{{@$job->profit}}" class="form-control" autocomplete="off" required readonly>
                                    <input type="hidden" name="loss" id="loss" value="{{@$job->loss}}" class="form-control" autocomplete="off" required readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <div class="text-right">
                            <a href="{{url('outgoing')}}" class="btn btn-primary">Back to list</a>
                            <button type="submit" class="btn btn-success">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="{{asset('backend')}}/assets/js/jquery.min.js" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
<script>
    $(document).ready(function() {
        $(".datepicker").datepicker({
            dateFormat: "dd-mm-yy"
        });
        $("#product").autocomplete({
            source: "{{ url('autocomplete-search') }}",
            minLength: 1,
            select: function( event, ui ) {
                const product_id = ui.item.id;
                $("#product_id").val(product_id);
                $.ajax({
                    url: "{{ url('balance_quantity') }}/" + product_id,
                    type: "GET",
                    success: function(response) {
                        $("#balance_quantity").val(response.balance_quantity);
                        $("#incoming_price").val(response.incoming_price);
                    },
                });
            }
        });
        $("#price, #quantity").keyup(function(){
            evaluateTotal();
        });

        function evaluateTotal() {
            var a=$("#price").val();
            var ip=$("#incoming_price").val();
            var b=$("#quantity").val();
            var total = a * b;
            var exact_total = ip * b;
            if(total > 0) {
                $("#total_taka").val(total);
            }else{
                $("#total_taka").val(0);
            }
            if(total > exact_total){
                $("#profit").val(total - exact_total);
                $("#loss").val(0);
            }else{
                $("#loss").val(exact_total - total);
                $("#profit").val(0);
            }
        }
    });
</script>
@endsection