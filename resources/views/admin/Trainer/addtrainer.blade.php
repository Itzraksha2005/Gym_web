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
           Add Trainer
        </li>
    </ol>
</nav>

        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="sub-title">Trainer Details Form</h4>
                </div>
                <div class="card-body">
                    <form action="{{isset($trainer->id)? url('admin/addupdatetrainer/'.$trainer->id): url('admin/addupdatetrainer/'.'0') }}" method="POST" enctype="multipart/form-data">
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
                                <input type="text" name="name" class="form-control" value="{{ isset($trainer)? $trainer->name:'' }}" placeholder="Enter name" required>
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Phone</label>
                            <div class="col-sm-10">
                                <input type="number" name="phone" class="form-control" value="{{ isset($trainer)? $trainer->phone:'' }}" placeholder="Enter phone" required>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">photo</label>
                            <div class="col-sm-10">
                                <input type="file" name="photo" class="form-control" value=""  placeholder="Enter email" >

                                @if(isset($trainer) && $trainer->photo)
                                <img src="{{ asset('adminassets/uploads/trainer/'.$trainer->photo) }}" alt="" class="w-3 h-3">
                               @endif
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Specialization</label>
                            <div class="col-sm-10">
                                <input type="text" name="specialization" class="form-control" value="{{ isset($trainer)? $trainer->specialization:'' }}"  placeholder="Enter specialization" required>
                            </div>
                        </div>

                        <!-- Plan -->
                        <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Bio</label>
                            <div class="col-sm-10">
                            <textarea type="text" name="bio"   class="form-control" required>
{{ isset($trainer)? $trainer->bio:'' }}
                            </textarea>
                               
                            </div>
                        </div>


                        <!-- Expiry Date -->
                        <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Experience</label>
                            <div class="col-sm-10">
                                <input type="text" name="experience"  value="{{ isset($trainer)? $trainer->experience:'' }}" class="form-control" required>
                            </div>
                        </div>
         
                        <!-- Submit Button -->
                        <div class="form-group row">
                            <div class="col-sm-10 offset-sm-2">
                                <button type="submit" class="btn btn-primary">
                                {{ isset($trainer) ? 'Update Trainer' : 'Save ' }}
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