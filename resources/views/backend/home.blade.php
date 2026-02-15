@extends('backend.layouts.master')
@section('title','Admin Panel')
@section('content')
<div id="content" class="content">
    <div class="row my-3 mx-2">
        <div class="col-md-3">
            <div class="card border-success border">
                <div class="card-body">
                    <h5 class="card-title text-success d-flex justify-content-between">
                        <a href="{{ route('incoming') }}" style="text-decoration: underline">Incoming Total:</a>
                        <span>
                            <span id="total_incoming">{{$total_incoming}}</span> BDT
                        </span>
                    </h5>
                    <p class="card-text">
                        <div class="row">
                            <div class="col-md-6 col-sm-6">
                                <label for="">From:</label>
                                <input type="date" class="form-control" id="incoming-from" />
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <label for="">To:</label>
                                <input type="date" class="form-control" id="incoming-to" />
                            </div>
                        </div>
                    </p>
                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col-->

        <div class="col-md-3">
            <div class="card border-success border">
                <div class="card-body">
                    <h5 class="card-title text-success d-flex justify-content-between">
                        <a href="{{ route('outgoing') }}" style="text-decoration: underline">Outgoing Total:</a>
                        <span>
                            <span id="total_outgoing">{{$total_outgoing}}</span> BDT
                        </span>
                    </h5>
                    <p class="card-text">
                        <div class="row">
                            <div class="col-md-6 col-sm-6">
                                <label for="">From:</label>
                                <input type="date" class="form-control" id="outgoing-from" />
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <label for="">To:</label>
                                <input type="date" class="form-control" id="outgoing-to" />
                            </div>
                        </div>
                    </p>
                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col-->

        <div class="col-md-3">
            <div class="card border-success border">
                <div class="card-body">
                    <h5 class="card-title text-success d-flex justify-content-between">
                        <a href="{{ route('expense') }}" style="text-decoration: underline">Expense Total:</a>
                        <span>
                            <span id="total_expense">{{$total_expense}}</span> BDT
                        </span>
                    </h5>
                    <p class="card-text">
                        <div class="row">
                            <div class="col-md-6 col-sm-6">
                                <label for="">From:</label>
                                <input type="date" class="form-control" id="expense-from" />
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <label for="">To:</label>
                                <input type="date" class="form-control" id="expense-to" />
                            </div>
                        </div>
                    </p>
                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col-->
        <div class="col-md-3">
            <div class="card border-success border">
                <div class="card-body">
                    <h5 class="card-title text-success d-flex justify-content-between">
                        <a href="{{ route('profitloss') }}" style="text-decoration: underline">Profit/Loss Total:</a>
                        <span>
                            <span id="total_profit">{{($total_incoming - $total_outgoing) - $total_expense}}</span> BDT
                        </span>
                    </h5>
                    <p class="card-text">
                        <div class="row">
                            <div class="col-md-6 col-sm-6">
                                <label for="">From:</label>
                                <input type="date" class="form-control" id="profit-from" />
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <label for="">To:</label>
                                <input type="date" class="form-control" id="profit-to" />
                            </div>
                        </div>
                    </p>
                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col-->
    </div>
    <div class="row my-3 mx-2">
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

$("#incoming-from").change(function() {
    const incoming_from = this.value;
});

$("#incoming-from, #incoming-to").change(function() {
    evaluateIncomingTotal();
});

function evaluateIncomingTotal() {
    const incomingFrom = $("#incoming-from").val();
    const incomingTo = $("#incoming-to").val();
    $.ajax({
        url: '{{ url('incoming-summary') }}',
        method: 'POST',
        data: {
            _token: "{{ csrf_token() }}",
            incoming_from: incomingFrom,
            incoming_to: incomingTo
        },
        success:function(response)
        {
            $('#total_incoming').html(response.total_incoming.toFixed(2));
        },
        error: function(response) {
            console.log("response", response);
        }
    });
}

$("#outgoing-from, #outgoing-to").change(function() {
    evaluateOutgoingTotal();
});

function evaluateOutgoingTotal() {
    const outgoingFrom = $("#outgoing-from").val();
    const outgoingTo = $("#outgoing-to").val();
    $.ajax({
        url: '{{ url('outgoing-summary') }}',
        method: 'POST',
        data: {
            _token: "{{ csrf_token() }}",
            outgoing_from: outgoingFrom,
            outgoing_to: outgoingTo
        },
        success:function(response)
        {
            $('#total_outgoing').html(response.total_outgoing.toFixed(2));
        },
        error: function(response) {
            console.log("response", response);
        }
    });
}
$("#expense-from, #expense-to").change(function() {
    evaluateExpenseTotal();
});

function evaluateExpenseTotal() {
    const expenseFrom = $("#expense-from").val();
    const expenseTo = $("#expense-to").val();
    $.ajax({
        url: '{{ url('expense-summary') }}',
        method: 'POST',
        data: {
            _token: "{{ csrf_token() }}",
            expense_from: expenseFrom,
            expense_to: expenseTo
        },
        success:function(response)
        {
            $('#total_expense').html(response.total_expense.toFixed(2));
        },
        error: function(response) {
            console.log("response", response);
        }
    });
}
$("#profit-from, #profit-to").change(function() {
    evaluateProfitTotal();
});

function evaluateProfitTotal() {
    const profitFrom = $("#profit-from").val();
    const profitTo = $("#profit-to").val();
    $.ajax({
        url: '{{ url('profit-summary') }}',
        method: 'POST',
        data: {
            _token: "{{ csrf_token() }}",
            profit_from: profitFrom,
            profit_to: profitTo
        },
        success:function(response)
        {
            $('#total_profit').html(response.total_profit.toFixed(2));
        },
        error: function(response) {
            console.log("response", response);
        }
    });
}
</script>
@endsection