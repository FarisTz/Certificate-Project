@extends('admin.admin_master')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
           <div class="card mt-4">
  <div class="card-header">
    <h3>Add Students
    <a href="{{ route('all.student') }}" class="btn btn-primary float-end">Back</a>
    </h3>
  </div>
  <div class="card-body">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form class="row g-3" action="{{ route('update.student', $student->id) }}" method="POST">
        @csrf
  <div class="col-md-6">
    <label for="student_name" class="form-label">Student name</label>
    <input type="text" name="student_name" value="{{ old('student_name', $student->student_name) }}" class="form-control" id="student_name">
  </div>
  <div class="col-md-6">
    <label for="registration_number" class="form-label">Registration Number</label>
    <input type="text" name="registration_number" value="{{ old('registration_number', $student->registration_number) }}" class="form-control" id="registration_number">
  </div>
  <div class="col-md-6">
   <label for="college" class="form-label">College Name</label>
    <select name="college" id="college" class="form-select">
      <option selected>Choose...</option>
      <option value="blah" >...</option>
    </select>
  </div>
  <div class="col-md-6">
    <label for="course_name" class="form-label">Course name</label>
    <input type="text" name="course_name" value="{{ old('course_name', $student->course_name) }}" class="form-control" id="course_name">
  </div>
  <div class="col-md-6">
   <label for="level" class="form-label">Level</label>
    <select name="level" id="level" class="form-select">
      <option selected>Choose...</option>
      <option  value="blah" >...</option>
    </select>
  </div>
  <div class="col-md-6">
    <label for="department" class="form-label">Department</label>
    <select name="department" id="department" class="form-select">
      <option selected>Choose...</option>
      <option value="blah">...</option>
    </select>
  </div>
  <div class="col-md-6">
   <label for="gender" class="form-label">Gender</label>
    <select name="gender" id="gender" class="form-select">
      <option selected>Choose...</option>
      <option value="male">Male</option>
      <option value="female">Female</option>
      <option value="other">Other</option>
    </select>
  </div>
  <div class="col-md-6">
    <label for="email" class="form-label">Email</label>
    <input type="email" name="email" value="{{ old('email', $student->email) }}" class="form-control" id="email">
  </div>

  <div class="col-md-6">
    <label for="mobile" class="form-label">Mobile</label>
    <input type="text" name="mobile" value="{{ old('mobile', $student->mobile) }}" class="form-control" id="mobile">
  </div>
  <div class="col-md-6">
    <label for="address" class="form-label">Address</label>
    <input type="text" name="address" value="{{ old('address', $student->address) }}" class="form-control" id="address">
  </div>

  <div class="col-md-6">
    <label for="start_date" class="form-label">Start Date</label>
    <input type="date" name="start_date" class="form-control" id="start_date" value="{{ old('start_date', $student->start_date) }}">
  </div>
  <div class="col-md-6">
    <label for="end_date" class="form-label">End Date</label>
    <input type="date" name="end_date" class="form-control" id="end_date" value="{{ old('end_date', $student->end_date) }}">
  </div>


  <div class="col-12">
    <button type="submit" class="btn btn-primary">Add Student</button>
  </div>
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

