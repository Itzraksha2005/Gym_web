@extends('admin.adminlayout')
@section('content')
    <div class="container">
        <div class="row">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ url('admin/dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        view Member
                    </li>
                </ol>
            </nav>

            <div class="col-12 mb-3">
                <button type="submit" class="btn btn-primary">
                    <a href="{{ url('admin/memberform') }}" class="text-white">Add Memeber</a>
                </button>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Member table</h5>
                        <!-- <span>use class <code>table</code> inside table element</span> -->
                        <div class="card-header-right">
                            <ul class="list-unstyled card-option">
                                <li><i class="icofont icofont-simple-left "></i></li>
                                <li><i class="icofont icofont-maximize full-card"></i></li>
                                <li><i class="icofont icofont-minus minimize-card"></i></li>
                                <li><i class="icofont icofont-refresh reload-card"></i></li>
                                <li><i class="icofont icofont-error close-card"></i></li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-block table-border-style">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Plan</th>
                                        <th>Phone</th>
                                        <th>Trainer</th>
                                        <th>Join date</th>
                                        <th>Exp date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($member as $value)
                                        <tr>
                                            <th scope="row">{{ $loop->iteration }}</th>
                                            <td>{{$value->name}}</td>
                                            <td>{{$value->email}}</td>
                                            <td>{{ $value->plan}}</td>
                                            <td>{{ $value->phone}}</td>
                                            <td>{{ $value->trainer_id}}</td>
                                            <td>{{ $value->join_date}}</td>
                                            <td>{{ $value->expiry_date}}</td>
                                            <td>
                                                @if($value->status == 'active')
                                                    <span class="badge bg-success">Active</span>
                                                @elseif($value->status == 'expired')
                                                    <span class="badge bg-danger">Expired</span>
                                                @else
                                                    <span class="badge bg-secondary">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span> <a href="{{ url('admin/memberdetail/' . $value->id) }}"><i
                                                            class="fa-solid fa-pen-to-square"></i></a></span>
                                                <span><a href="{{ url('admin/delmember/' . $value->id) }}"><i
                                                            class="fa-solid fa-trash"></i></a></span>
                                                <span><a href="{{ url('admin/mailform/' . $value->id) }}"><i
                                                            class="fa-solid fa-envelope"></i></a></span>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div>
                                {{ $member->links() }}
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection