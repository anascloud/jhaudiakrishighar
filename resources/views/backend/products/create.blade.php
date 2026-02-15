@extends('backend.layouts.master')
@section('title','Add new product')
@section('content')
<div id="content" class="content">
    <div class="row">
        <div class="col-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                            Add new product
                    </h4>
                    <div class="panel-heading-btn">
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
                    </div>
                </div>
                <form action="{{url('product/new')}}" method="post">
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
                                    <label for="">Product Name <span class="text-danger">*</span></label>
                                    <input type="hidden" name="id" value="{{@$job->id}}">
                                    <input type="text" name="name" value="{{@$job->product_name}}" placeholder="Enter product name" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Category <span class="text-danger">*</span></label>
                                    <select name="category" value="{{@$job->category}}" class="form-control" required>
                                        <option disabled>Select</option>
                                        <option value="Electrical"
                                            {{ @$job->category == 'Electrical' ? 'selected' : ''}}>
                                            Electrical
                                        </option>
                                        <option value="Sanitary"
                                            {{ @$job->category == 'Sanitary' ? 'selected' : ''}}>
                                            Sanitary
                                        </option>
                                        <option value="Hardware"
                                            {{ @$job->category == 'Hardware' ? 'selected' : ''}}>
                                            Hardware
                                        </option>
                                        <option value="Others"
                                            {{ @$job->category == 'Others' ? 'selected' : ''}}>
                                            Others
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <div class="text-right">
                            <a href="{{url('products')}}" class="btn btn-primary">Back to list</a>
                            <button type="submit" class="btn btn-success">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        var city = $('#city').val();
        var location_selected = $('#location_selected').val();
        getLocation(city);
        $('#city').on("change", function(e) {
            var city = $(this).val();
            getLocation(city);
        });
        function getLocation(city){
            if(city > 0){
                $.ajax({
                    url: '{{ url('get-location') }}/' + city,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        var len = response.length;
                        $('#location').empty();
                        $('#location').append("<option value=''>Select</option>");
                        for (var i = 0; i < len; i++) {
                            var id = response[i]['id'];
                            var name = response[i]['name'];
                            if(location_selected == response[i]['id']){
                                $('#location').append("<option value='" + id + "' selected='selected'>" +
                                name + "</option>");
                            }else{
                                $('#location').append("<option value='" + id + "'>" +
                                name + "</option>");
                            }
                        }
                    }
                });
            }
        }
    });
</script>
@endsection