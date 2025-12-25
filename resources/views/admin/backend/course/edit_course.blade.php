@extends('admin.admin_master')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
           <div class="card mt-4">
  <div class="card-header">
    <h3>Update Courses
    <a href="{{ route('all.course') }}" class="btn btn-primary float-end">Back</a>
    </h3>
  </div>
  <div class="card-body">
    <form action="{{ route('update.course',$course->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="department_name" class="form-label">Course Name</label>
            <input type="text" class="form-control" id="department_name" name="course_name" value="{{ $course->course_name }}" required>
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
