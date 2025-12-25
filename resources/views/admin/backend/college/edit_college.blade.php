@extends('admin.admin_master')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
           <div class="card mt-4">
  <div class="card-header">
    <h3>Update College
    <a href="{{ route('all.college') }}" class="btn btn-primary float-end">Back</a>
    </h3>
  </div>
  <div class="card-body">
    <form action="{{ route('update.college' , $college->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="college_name" class="form-label">College Name</label>
            <input type="text" class="form-control" id="college_name" name="college_name" value="{{ $college->college_name }}" required>
        </div>
        <div class="mb-3">
            <label for="college_abbreviation" class="form-label">College Abbreviation</label>
            <input type="text" class="form-control" id="college_abbreviation" name="college_abbreviation" value="{{ $college->college_abbreviation }}" required>
        </div>
        <div class="mb-3">
            <label for="location" class="form-label">Location</label>
            <input type="text" class="form-control" id="location" name="location" value="{{ $college->location }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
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

