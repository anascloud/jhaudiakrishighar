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
                <form action="{{url('expense/new')}}" method="post">
                    @csrf
                    <div class="panel-body">
                        @if (\Session::has('success'))
                        <div class="alert alert-success">
                            {!! \Session::get('success') !!}
                        </div>
                        @endif
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Expense Date <span class="text-danger">*</span></label>
                                    <input type="hidden" name="id" value="{{@$job->id}}">
                                    <input type="text" name="expense_date" class="form-control datepicker" autocomplete="off" required
                                    @if(@$job->expense_date != null && @$job->expense_date != "1970-01-01")
                                        value="<?php echo date('d-m-Y',strtotime(@$job->expense_date)); ?>"
                                    @endif
                                    >
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Expense Type <span class="text-danger">*</span></label>
                                    <select name="expense_type" value="{{@$job->category}}" class="form-control" required>
                                        <option disabled>Select</option>
                                        <option value="Entertainment"
                                            {{ @$job->expense_type == 'Entertainment' ? 'selected' : ''}}>
                                            Entertainment
                                        </option>
                                        <option value="Rent"
                                            {{ @$job->expense_type == 'Rent' ? 'selected' : ''}}>
                                            Rent
                                        </option>
                                        <option value="Employee Salary"
                                            {{ @$job->expense_type == 'Employee Salary' ? 'selected' : ''}}>
                                            Employee Salary
                                        </option>
                                        <option value="Others"
                                            {{ @$job->expense_type == 'Others' ? 'selected' : ''}}>
                                            Others
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Amount <span class="text-danger">*</span></label>
                                    <input type="number" name="expense_amount" placeholder="Enter amount" class="form-control" value="{{@$job->expense_amount}}" autocomplete="off" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <div class="text-right">
                            <a href="{{url('expense')}}" class="btn btn-primary">Back to list</a>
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
            select: function( event, ui ) {
                $("#product_id").val(ui.item.id);
            }
        });
    });
</script>
@endsection