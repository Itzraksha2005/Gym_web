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
                                <a href="{{ url('admin/addtrainerform') }}" class="text-white">Add Trainer</a>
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
                                                            <th>Name</th>
                                                            <th>Photo</th>
                                                            <th>Specialization</th>
                                                            <th>bio</th>
                                                            <th>Phone number</th>
                                                            <th>Experience</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        @foreach ($trainer as $value)
                                                        <tr>
                                                            <th scope="row">1</th>
                                                            <td>{{$value->name}}</td>
                                                            <td>{{$value->photo}}</td>
                                                            <td>{{ $value->specialization}}</td>
                                                            <td>{{ $value->bio}}</td>
                                                            <td>{{ $value->phone}}</td>
                                                            <td>{{ $value->experience}}</td>
                                                      
                                                            <td>
                                                               <span> <a href="{{ url('admin/trainerdetail/'.$value->id) }}"><i class="fa-solid fa-pen-to-square"></i></a></span>
                                                                <span><a href="{{ url('admin/deltrainer/'.$value->id) }}"><i class="fa-solid fa-trash"></i></a></span>
                                                            </td>
                                                           
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                                <div>
                                                    {{ $trainer->links() }}
                                                </div>
                                            </div>

                                        </div>
                                    </div>
</div>
    </div>
</div>
@endsection