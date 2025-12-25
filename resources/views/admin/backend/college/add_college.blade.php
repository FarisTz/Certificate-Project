@extends('admin.admin_master')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
           <div class="card mt-4">
  <div class="card-header">
    <h3>Add College
    <a href="{{ route('all.college') }}" class="btn btn-primary float-end">Back</a>
    </h3>
  </div>
  <div class="card-body">
    <form action="{{ route('store.college') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="college_name" class="form-label">College Name</label>
            <input type="text" class="form-control" id="college_name" name="college_name" required>
        </div>
        <div class="mb-3">
            <label for="college_abbr" class="form-label">Abbreviation</label>
            <input type="text" class="form-control" id="college_abbreviation" name="college_abbreviation" required>
        </div>
        <div class="mb-3">
            <label for="college_location" class="form-label">Location</label>
            <input type="text" class="form-control" id="location" name="location" required>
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

