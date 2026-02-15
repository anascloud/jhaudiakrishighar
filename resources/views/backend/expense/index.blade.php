@extends('backend.layouts.master')
@section('title','Expense List')
@section('content')
<div id="content" class="content">
    <div class="row">
        <div class="col-12">
            <div class="panel panel-default">
                <div class="panel-heading justify-content-between">
                    <h4>Expense list</h4>
                    <a href="{{url('expense/new')}}" class="btn btn-primary">Add new</a>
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
                                <th class="text-nowrap">Expense Type</th>
                                <th class="text-nowrap">Amount</th>
                                <th class="text-nowrap">Date</th>
                                <th class="text-nowrap">Action </th>
                            </tr>
                        </thead>
                        <tbody>
                            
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
        var table = $('.example').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('expense.index') }}",
            columns: [
                {
                    "data": 'DT_RowIndex',
                    orderable: false, 
                    searchable: false
                },
                {data: 'expense_type', name: 'expense_type'},
                {data: 'expense_amount', name: 'expense_amount'},
                {data: 'postingdate', name: 'postingdate'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ]
        });
        $(document.body).on('click', '.editdata', function() {
            var id = $(this).data('rowid');
            if(id > 0 && confirm("Sure to edit?")){
                window.location.href = "{{url('expense/new')}}?id=" + id;
            }
            else{
                return false;
            }
        });
        $(document.body).on('click', '.deletedata', function() {
            var id = $(this).data('rowid');
            if(id > 0 && confirm("Sure to delete?")){
                window.location.href = "{{url('expense/delete')}}?id=" + id;
            }
            else{
                return false;
            }
        });
    });
</script>
@endsection