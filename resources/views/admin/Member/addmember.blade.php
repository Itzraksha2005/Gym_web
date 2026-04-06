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
           Add Member
        </li>
    </ol>
</nav>

        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="sub-title">Members Details Form</h4>
                </div>
                <div class="card-body">
                    <form action="{{isset($member)? url('admin/addupdatememeber/'.$member->id): url('admin/addupdatememeber/'.'0') }}" method="POST">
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
                                <input type="text" name="name" class="form-control" value="{{ isset($member)? $member->name:'' }}" placeholder="Enter name" >
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Email</label>
                            <div class="col-sm-10">
                                <input type="email" name="email" class="form-control" value="{{ isset($member)? $member->email:'' }}"  placeholder="Enter email" >
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Phone</label>
                            <div class="col-sm-10">
                                <input type="text" name="phone" class="form-control" value="{{ isset($member)? $member->phone:'' }}"  placeholder="Enter phone number" >
                            </div>
                        </div>

                        <!-- Plan -->
                        <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Plan</label>
                            <div class="col-sm-10">
                            <select name="plan" class="form-control">
    <option value="">Select Plan</option>
    @foreach ($plan as $value)
        <option value="{{ $value->plan_name }}"
            {{ old('plan', isset($member) ? $member->plan : '') == $value->plan_name ? 'selected' : '' }}>
            {{ $value->plan_name }}
        </option>
    @endforeach
</select>
                            </div>
                        </div>


                          <!-- Trainer -->
                          <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Trainer</label>
                            <div class="col-sm-10">
                            <select name="trainer" class="form-control">
    <option value="">Select Trainer</option>
    @foreach ($trainer as $value)
        <option value="{{ $value->id }}"
            {{ old('trainer', isset($member) ? $member->trainer_id : '') == $value->name ? 'selected' : '' }}>
            {{ $value->name }}
        </option>
    @endforeach
</select>
                            </div>
                        </div>


                        <!-- Join Date -->
                        <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Join Date</label>
                            <div class="col-sm-10">
                                <input type="date" name="join_date" value="{{ isset($member)? $member->join_date:'' }}" class="form-control" >
                            </div>
                        </div>

                        <!-- Expiry Date -->
                        <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Expiry Date</label>
                            <div class="col-sm-10">
                                <input type="date" name="expiry_date"  value="{{ isset($member)? $member->expiry_date:'' }}" class="form-control" >
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                        <label class="col-sm-2 col-form-label">Status</label>

                        <div class="col-sm-10">
                        <select name="status" class="form-control">
                        <option value="active" {{ isset($member) && $member->status=='active' ? 'selected' : '' }}>Active</option>
    <option value="inactive" {{ isset($member) && $member->status=='inactive' ? 'selected' : '' }}>Inactive</option>

</select>
</div>
</div>
                        <!-- Submit Button -->
                        <div class="form-group row">
                            <div class="col-sm-10 offset-sm-2">
                                <button type="submit" class="btn btn-primary">
                                {{ isset($member) ? 'Update User' : 'Save User' }}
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