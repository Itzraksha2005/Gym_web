@extends('admin.adminlayout')
@section('content')
<div class="container">
    <div class="row">
    <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ url('dashboard') }}">Dashboard</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
           view Trainer
        </li>
    </ol>
</nav>

        <div class="col-12 mb-3">
        <button type="submit" class="btn btn-primary">
                                <a href="{{ url('admin/addplanform') }}" class="text-white">Add Plan</a>
                                </button>
        </div>
<div class="col-12">
<div class="card">
                                        <div class="card-header">
                                            <h5>Member table</h5>
                                            <!-- <span>use class <code>table</code> inside table element</span> -->
                                            <div class="card-header-right">    <ul class="list-unstyled card-option">        <li><i class="icofont icofont-simple-left "></i></li>        <li><i class="icofont icofont-maximize full-card"></i></li>        <li><i class="icofont icofont-minus minimize-card"></i></li>        <li><i class="icofont icofont-refresh reload-card"></i></li>        <li><i class="icofont icofont-error close-card"></i></li>    </ul></div>
                                        </div>
                                        <div class="card-block table-border-style">
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Plan name</th>
                                                            <th>Plan Price</th>
                                                            <th>Plan duration</th>
                                                            <th>Plan description</th>
                                                           
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        @foreach ($member_plan as $value)
                                                        <tr>
                                                            <th scope="row">1</th>
                                                            <td>{{$value->plan_name}}</td>
                                                            <td>{{$value->plan_price}}</td>
                                                            <td>{{ $value->plan_duration}}</td>
                                                            <td>{{ $value->plan_description}}</td>

                                                      
                                                            <td>
                                                               <span> <a href="{{ url('admin/plandetail/'.$value->id) }}"><i class="fa-solid fa-pen-to-square"></i></a></span>
                                                                <span><a href="{{ url('admin/delplan/'.$value->id) }}"><i class="fa-solid fa-trash"></i></a></span>
                                                            </td>
                                                           
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                                <div>
                                                    {{ $member_plan->links() }}
                                                </div>
                                            </div>

                                        </div>
                                    </div>
</div>
    </div>
</div>
@endsection