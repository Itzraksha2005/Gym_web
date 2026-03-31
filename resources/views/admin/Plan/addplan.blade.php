@extends('admin.Adminlayout')
@section('content')
<div class="container mt-4">
    <div class="row">

    <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ url('dashboard') }}">Dashboard</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
            @if (isset($member_plan_detail))
           Update Membership Plan
            @else
           Add Membership Plan
           @endif
        </li>
    </ol>
</nav>

        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="sub-title">Membership Plan Details Form</h4>
                </div>
                <div class="card-body">
                    <form action="{{isset($member_plan_detail->id)? url('admin/addupdateplan/'.$member_plan_detail->id): url('admin/addupdateplan/'.'0') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <!-- Name -->

                        @if ($errors->any())

                        <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>

                        
                        @endif
                        <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Name</label>
                            <div class="col-sm-10">
                                <input type="text" name="plan_name" class="form-control" value="{{ isset($member_plan_detail)? $member_plan_detail->plan_name:'' }}" placeholder="Enter  Plan name" required>
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Price</label>
                            <div class="col-sm-10">
                                <input type="number" name="plan_price" class="form-control" value="{{ isset($member_plan_detail)? $member_plan_detail->plan_price:'' }}" placeholder="Enter price" required>
                            </div>
                        </div>

                       

                        <!-- Phone -->
                        <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Duration</label>
                            <div class="col-sm-10">
                                <input type="text" name="plan_duration" class="form-control" value="{{ isset($member_plan_detail)? $member_plan_detail->plan_duration:'' }}"  placeholder="Enter Duration" required>
                            </div>
                        </div>

                        <!-- Plan -->
                        <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Description</label>
                            <div class="col-sm-10">
                            <textarea type="text" name="plan_description"   class="form-control" required>
{{ isset($member_plan_detail)? $member_plan_detail->plan_description:'' }}
                            </textarea>
                               
                            </div>
                        </div>



         
                        <!-- Submit Button -->
                        <div class="form-group row">
                            <div class="col-sm-10 offset-sm-2">
                                <button type="submit" class="btn btn-primary">
                                {{ isset($member_plan_detail) ? 'Update Plan' : 'Save ' }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection