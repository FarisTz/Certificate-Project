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

    <form class="row g-3" action="{{ route('store.student') }}" method="POST">
        @csrf
  <div class="col-md-6">
    <label for="student_name" class="form-label">Student name</label>
    <input type="text" name="student_name" value="{{ old('student_name') }}" class="form-control" id="student_name">
     <strong class="text-danger" >{{ $errors->first('student_name') }}</strong>
  </div>
  <div class="col-md-6">
    <label for="registration_number" class="form-label">Registration Number</label>
    <input type="text" name="registration_number" value="{{ old('registration_number') }}" class="form-control" id="registration_number">
     <strong class="text-danger" >{{ $errors->first('registration_number') }}</strong>
  </div>
  <div class="col-md-6">
   <label for="college" class="form-label">College Name</label>
    <select name="college_id" id="college" class="form-select">
      <option disabled selected>Choose...</option>
      @foreach($colleges as $college)
        <option value="{{ $college->id }}">{{ $college->college_name }}</option>
      @endforeach
    </select>
     <strong class="text-danger" >{{ $errors->first('college_id') }}</strong>
  </div>
  <div class="col-md-6">
    <label for="course" class="form-label">Course</label>
    <select name="course_id" id="course" class="form-select">
      <option disabled selected>Choose...</option>
      @foreach($courses as $course)
        <option value="{{ $course->id }}">{{ $course->course_name }}</option>
      @endforeach
    </select>
     <strong class="text-danger" >{{ $errors->first('course_id') }}</strong>
  </div>
  <div class="col-md-6">
   <label for="level" class="form-label">Level</label>
    <select name="level" id="level" class="form-select">
      <option disabled selected>Choose...</option>
      <option  value="Certificate" >Certificate</option>
        <option value="Diploma">Diploma</option>
        <option value="Degree">Degree</option>
    </select>
     <strong class="text-danger" >{{ $errors->first('level') }}</strong>
  </div>
  <div class="col-md-6">
    <label for="department" class="form-label">Department</label>
    <select name="department_id" id="department" class="form-select">
      <option disabled selected>Choose...</option>
      @foreach($departments as $department)
        <option value="{{ $department->id }}">{{ $department->department_name }}</option>
      @endforeach
    </select>
     <strong class="text-danger" >{{ $errors->first('department_id') }}</strong>
  </div>
  <div class="col-md-6">
   <label for="gender" class="form-label">Gender</label>
    <select name="gender" id="gender" class="form-select">
      <option disabled selected>Choose...</option>
      <option value="male">Male</option>
      <option value="female">Female</option>
      <option value="other">Other</option>
    </select>
     <strong class="text-danger" >{{ $errors->first('gender') }}</strong>
  </div>
  <div class="col-md-6">
    <label for="email" class="form-label">Email</label>
    <input type="email" name="email" value="{{ old('email') }}" class="form-control" id="email">
     <strong class="text-danger" >{{ $errors->first('email') }}</strong>
  </div>

  <div class="col-md-6">
    <label for="mobile" class="form-label">Mobile</label>
    <input type="text" name="mobile" value="{{ old('mobile') }}" class="form-control" id="mobile">
     <strong class="text-danger" >{{ $errors->first('mobile') }}</strong>
  </div>
  <div class="col-md-6">
    <label for="address" class="form-label">Address</label>
    <input type="text" name="address" value="{{ old('address') }}" class="form-control" id="address">
     <strong class="text-danger" >{{ $errors->first('address') }}</strong>
  </div>

  <div class="col-md-6">
    <label for="start_date" class="form-label">Start Date</label>
    <input type="date" name="start_date" class="form-control" id="start_date">
     <strong class="text-danger" >{{ $errors->first('start_date') }}</strong>
  </div>
  <div class="col-md-6">
    <label for="end_date" class="form-label">End Date</label>
    <input type="date"  name="end_date" class="form-control" id="end_date">
    <strong class="text-danger" >{{ $errors->first('end_date') }}</strong>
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

