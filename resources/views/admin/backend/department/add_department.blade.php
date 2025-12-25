@extends('admin.admin_master')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
           <div class="card mt-4">
  <div class="card-header">
    <h3>Add Departments
    <a href="{{ route('all.department') }}" class="btn btn-primary float-end">Back</a>
    </h3>
  </div>
  <div class="card-body">

    <form action="{{ route('store.department') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="department_name" class="form-label">Department Name</label>

            <input type="text" class="form-control" id="department_name" name="department_name">
            @error('department_name')
        <div class="alert alert-danger">{{ $message }}</div>
         @enderror
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
  </div>
</div>
        </div>
    </div>
</div>
  </div>
</div>
</div>

@endsection

